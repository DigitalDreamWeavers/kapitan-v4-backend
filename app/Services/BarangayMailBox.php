<?php

namespace App\Services;

use App\Contracts\BarangayMailBoxContract;
use App\Helpers\HostingerMailParse;
use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Crypt;
use Log;
use Webklex\PHPIMAP\Client;
use Webklex\PHPIMAP\ClientManager;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Illuminate\Mail\Mailer as LaravelMailer;
use Illuminate\Mail\MailManager;

class BarangayMailBox implements BarangayMailBoxContract
{
    /**
     * Initializes an IMAP client for the authenticated user's barangay email account.
     *
     * @param string $password The password for the IMAP account. If empty, attempts to use the decrypted key from the barangay profile.
     * @return \Client|null Returns the initialized IMAP Client object on success, or null on failure.
     * @throws \Exception If IMAP initialization fails, the exception is caught, logged, and null is returned.
     */
    public static function initialize(string $password = ''): ?Client
    {
        try {
            $barangayProfile = auth()->user()->profile->barangayProfile;

            Log::channel('mailbox_logs')->info("[{$barangayProfile->code}] Initializing IMAP client");
            $config = config("imap.default");
            $cm = new ClientManager();

            $key = '';

            if ($barangayProfile->imap_key) {
                $key = Crypt::decrypt($barangayProfile->imap_key);
            } else {
                $key = $password;
            }

            $client = $cm->account('account_identifier');

            $client = $cm->make([
                'host' => $config['host'],
                'port' => $config['port'],
                'username' => $barangayProfile->email,
                'password' => $key,
                'encryption' => $config['encryption'],
                'authentication' => $config['authentication'],
            ]);

            $client->connect();
            Log::channel('mailbox_logs')->info("[{$barangayProfile->code}] IMAP client connected successfully to {$config['host']}");

            if (!$barangayProfile->imap_key) {
                $barangayProfile->update([
                    'imap_key' => Crypt::encrypt($password),
                ]);

                Log::channel('mailbox_logs')->info("[{$barangayProfile->code}] cached!");
            }

            return $client;
        } catch (Exception $e) {
            Log::channel('mailbox_logs')->error(`[{$barangayProfile->code}]: IMAP initialization failed: ` . $e->getMessage());

            return null;
        }
    }

    /**
     * Initializes an SMTP mailer for the authenticated user's barangay email account.
     *
     * @param string $password The password for the SMTP account. If empty, attempts to use the decrypted key from the barangay profile.
     * @return \LaravelMailer|null Returns the initialized LaravelMailer object on success, or null on failure.
     * @throws \Exception If SMTP initialization fails, the exception is caught, logged, and null is returned.
     */
    public static function initializeMailer(string $password = ''): ?LaravelMailer
    {
        $config = config("mail.barangay_smtp");
        try {
            $barangayProfile = auth()->user()->profile->barangayProfile;

            $key = '';

            $key = $barangayProfile->imap_key
                ? Crypt::decrypt($barangayProfile->imap_key)
                : $password;


            $config["host"] = 'smtp.hostinger.com';
            $config["port"] = 465;
            $config["encryption"] = 'ssl';
            $config["username"] = $barangayProfile->email;
            $config["password"] = $key;

            $transport = new EsmtpTransport(
                $config['host'],
                $config['port'],
                $config['encryption']
            );

            $transport->setUsername($config['username']);
            $transport->setPassword($config['password']);

            $laravelMailer = new LaravelMailer(
                'barangay_smtp',     // mailer name
                app('view'),         // Blade view factory
                $transport,          // transport interface, NOT SymfonyMailer
                app('events')        // event dispatcher
            );


            app(MailManager::class)->extend('barangay_smtp', function () use ($laravelMailer) {
                return $laravelMailer;
            });

            Log::channel('mailbox_logs')->info("[{$barangayProfile->code}] SMTP client connected successfully to {$config['host']}");
            return $laravelMailer;
        } catch (Exception $e) {
            Log::channel('mailbox_logs')->error("[{$barangayProfile->code}]: SMTP initialization failed: " . $e->getMessage());

            return null;
        }
    }

    /**
     * Composes and sends an email using the barangay's email account.
     *
     * This method retrieves the barangay profile, sets up email headers and content based on the provided options,
     * initializes the mailer, and sends the email as HTML. If the mailer fails to initialize, it throws an exception.
     * Logs successful sends to the 'mail_out_logs' channel.
     *
     * @param array $options {
     *     Associative array of email options with the following keys:
     *
     *     @type string|array $options['to']        Recipient email address(es). Can be a single string or array of strings. Default: [].
     *     @type array        $options['cc']        Carbon copy email addresses. Array of strings. Default: [].
     *     @type array        $options['bcc']       Blind carbon copy email addresses. Array of strings. Default: [].
     *     @type array        $options['reply_to']  Reply-to email addresses. Array of strings. Default: [].
     *     @type array        $options['attachments'] File paths to attach. Array of strings. Default: [].
     *     @type string       $options['subject']   Email subject line. Default: 'No Subject'.
     *     @type string       $options['content']   HTML email body content. Default: ''.
     * }
     * @return void Returns nothing on success.
     * @throws \Exception If the mailer fails to initialize or send the email, with a message including the barangay code and subject.
     */
    public static function compose(array $options = []): void
    {
        $barangayProfile = auth()->user()->profile->barangayProfile;

        $from = $barangayProfile->email;
        $fromName = $barangayProfile->barangay->name ?? 'Barangay Org PH';

        $to = $options['to'] ?? [];
        $cc = $options['cc'] ?? [];
        $bcc = $options['bcc'] ?? [];
        $replyTo = $options['reply_to'] ?? [];
        $attachments = $options['attachments'] ?? [];

        $subject = $options['subject'] ?? 'No Subject';
        $content = $options['content'] ?? '';

        $mailer = BarangayMailBox::initializeMailer();

        if ($mailer) {
            $mailer->html($content, function ($message) use ($from, $fromName, $to, $cc, $bcc, $replyTo, $attachments, $subject) {
                $message->from($from, $fromName)
                    ->subject($subject);

                if (!empty($to))
                    $message->to($to);
                if (!empty($cc))
                    $message->cc($cc);
                if (!empty($bcc))
                    $message->bcc($bcc);
                if (!empty($replyTo))
                    $message->replyTo($replyTo);

                foreach ($attachments as $file) {
                    if ($file instanceof UploadedFile) {
                        $message->attachData(
                            file_get_contents($file->getRealPath()),
                            $file->getClientOriginalName(),
                            ['mime' => $file->getClientMimeType()]
                        );
                    }
                }
            });

            Log::channel('mail_out_logs')->info("[{$barangayProfile->code}] SENT A MAIL WITH SUBJECT [{$subject}]");

            return;
        }

        throw new Exception("[{$barangayProfile->code}] Failed to Sent the mail [{$subject}]", 400);
    }

    /**
     * Composes and sends a reply to an existing email in the specified folder.
     *
     * Retrieves the original email by message ID, determines recipients based on the reply type (normal or reply-all),
     * and composes a reply with appropriate headers and content. The subject is prefixed with "Re:" if not already present.
     * Calls composeWithReplyHeaders to send the email.
     *
     * @param string $folderPath The IMAP folder path containing the original email (e.g., 'INBOX').
     * @param string $messageId The unique message ID of the email to reply to.
     * @param array $options {
     *     Associative array of email options to override or supplement defaults, with the following keys:
     *
     *     @type string|array $options['to']        Recipient email address(es). Overridden by this method. Default: [].
     *     @type array        $options['cc']        Carbon copy email addresses. Overridden by this method. Default: [].
     *     @type array        $options['bcc']       Blind carbon copy email addresses. Default: [].
     *     @type array        $options['reply_to']  Reply-to email addresses. Default: [].
     *     @type array        $options['attachments'] File paths to attach. Default: [].
     *     @type string       $options['subject']   Email subject line. Overridden by this method. Default: 'Re: [original subject]'.
     *     @type string       $options['content']   HTML email body content. Default: ''.
     * }
     * @param bool $all If true, replies to all recipients (sender and all original recipients except the current user).
     *                  If false, replies only to the original sender. Default: false.
     * @return void Returns nothing on success.
     * @throws \Exception If the original email is not found (404) or if the mailer fails to send the email.
     */
    public static function reply(string $folderPath, string $messageId, array $options = [], bool $all = false): bool
    {
        $client = self::initialize();
        $folder = self::getFolder($client, $folderPath);


        $barangayProfile = auth()->user()->profile->barangayProfile;

        $original = $folder->query()->getMessage($messageId);

        if (!$original) {
            throw new Exception("Can't find the mail you are replying to.", 404);
        }

        $originalFrom = $original->getFrom()[0]->mail ?? null;
        $originalTo = collect($original->getTo()->toArray())->pluck('mail')->toArray();
        $originalCc = collect($original->getCc()->toArray())->pluck('mail')->toArray();
        $messageIdHeader = $original->getMessageId();

        $currentUser = $barangayProfile->email;

        if ($all) {
            // Reply All = sender + all recipients except yourself
            $to = array_unique(array_filter(
                array_merge([$originalFrom], $originalTo),
                fn($email) => $email !== $currentUser
            ));
            $cc = array_filter($originalCc, fn($email) => $email !== $currentUser);
        } else {
            // Normal Reply = just sender
            $to = [$originalFrom];
            $cc = [];
        }

        $subject = str_starts_with($original->getSubject(), "Re:")
            ? $original->getSubject()
            : "Re: " . $original->getSubject();

        $newOptions = array_merge($options, [
            'to' => $to,
            'cc' => $cc,
            'subject' => $subject,
            'attachments' => $options['attachments']
        ]);

        return self::composeWithReplyHeaders($newOptions, $original, $messageIdHeader, $barangayProfile);

    }

    /**
     * Retrieves a list of all available IMAP folders for the barangay's email account.
     *
     * Initializes the IMAP client and calls the getFolders() method on the client to fetch the folder structure.
     * If the client initialization fails, this method will return null.
     *
     * @return \Illuminate\Support\Collection|array|null Returns a collection or array of folder objects from the IMAP client,
     *                                                 or null if the IMAP client could not be initialized.
     */
    public static function folderList()
    {
        $client = self::initialize();

        return $client->getFolders();
    }

    /**
     * Retrieves a paginated list of email messages from an IMAP folder, ordered by date descending.
     *
     * Sets the maximum execution time to 120 seconds to allow for potentially long-running operations.
     * Initializes the IMAP client, accesses the specified folder, fetches all messages, and applies pagination.
     * Processes each message through HostingerMailParse::getSummary() to generate a summary.
     * Preserves query string parameters for pagination links.
     *
     * @param string $folderPath The IMAP folder path to retrieve messages from (e.g., 'INBOX').
     * @return \Illuminate\Pagination\LengthAwarePaginator A paginated collection of message summaries.
     * @throws \Exception If IMAP client initialization or folder access fails.
     */
    public static function getFolderMessages(string $folderPath): LengthAwarePaginator
    {
        ini_set('max_execution_time', 120);
        $per_page = request()->per_page ?? 10;

        $client = self::initialize();

        $folder = self::getFolder($client, $folderPath);

        $messages = $folder->query()->all()->fetchOrderDesc()->paginate($per_page)
            ->through(function ($message) {
                return HostingerMailParse::getSummary($message);
            })->withQueryString();

        return $messages;
    }

    /**
     * Retrieves a specific email message from an IMAP folder by its message ID.
     *
     * Initializes the IMAP client, accesses the specified folder, fetches the message, and marks it as seen.
     * Extracts basic sender information and attachments, then parses the message using HostingerMailParse.
     * If the message is not found, throws a 404 exception.
     *
     * @param string $folderPath The IMAP folder path to search in (e.g., 'INBOX').
     * @param string $messageId The unique message ID of the email to retrieve.
     * @return array|object The parsed message data returned by HostingerMailParse::parseMail().
     * @throws \Exception If the message is not found (404) or if IMAP operations fail.
     */
    public static function getMessage(string $folderPath, string $messageId)
    {
        $client = self::initialize();

        $folder = self::getFolder($client, $folderPath);

        $message = $folder->query()->getMessage($messageId);

        if (!$message)
            throw new Exception("Can't find the mail you are looking for.", 404);

        $from = $message->getFrom()[0]->mail ?? null;
        $fromName = $message->getFrom()[0]->personal ?? null;
        $date = $message->getFrom()[0]->date ?? null;
        $to = $message->getTo()[0]->mail ?? null;

        $attachments = $message->getAttachments();

        $message->setFlag('Seen');

        return HostingerMailParse::parseMail($message);
    }

    /**
     * Moves an email message to a specified folder.
     *
     * This method initializes an IMAP client, retrieves the target folder, fetches the
     * specified message, and moves it to the destination folder. If the message or
     * folder is not found, an appropriate exception is thrown.
     *
     * @param string $folderPath The path of the source folder containing the message.
     * @param string $to The destination folder path where the message will be moved.
     * @param string $messageId The unique identifier of the message to move.
     *
     * @return mixed The moved message object.
     *
     * @throws Exception If the message is not found, throws an exception with message
     *                   "Can't find the mail you are looking for." and HTTP status code 404.
     * @throws Exception If the source folder is not found, throws an exception with message
     *                   "Can't find Folder {$folderPath}" and HTTP status code 400.
     */
    public static function moveMessage(string $folderPath, string $to, string $messageId)
    {
        $client = self::initialize();

        $folder = self::getFolder($client, $folderPath);

        $message = $folder->query()->getMessage($messageId);

        if (!$message)
            throw new Exception("Can't find the mail you are looking for.", 404);

        $message = $message->move($to);

        return $message;
    }

    /**
     * Deletes an email message from a specified folder.
     *
     * This method initializes an IMAP client, retrieves the folder, fetches the
     * specified message, and permanently deletes it (with expunge). If the message
     * or folder is not found, an appropriate exception is thrown.
     *
     * @param string $folderPath The path of the folder containing the message.
     * @param string $messageId The unique identifier of the message to delete.
     *
     * @return mixed The deleted message object.
     *
     * @throws Exception If the message is not found, throws an exception with message
     *                   "Can't find the mail you are looking for." and HTTP status code 404.
     * @throws Exception If the folder is not found, throws an exception with message
     *                   "Can't find Folder {$folderPath}" and HTTP status code 400.
     */
    public static function deleteMessage(string $folderPath, string $messageId)
    {
        $client = self::initialize();

        $folder = self::getFolder($client, $folderPath);

        $message = $folder->query()->getMessage($messageId);

        if (!$message)
            throw new Exception("Can't find the mail you are looking for.", 404);

        $message = $message->delete($expunge = true);

        return $message;
    }

    /**
     * Retrieves a folder by its path using the IMAP client.
     *
     * This protected method fetches the specified folder from the IMAP server. If the
     * folder does not exist, an exception is thrown.
     *
     * @param Client $client The initialized IMAP client instance.
     * @param string $folderPath The path of the folder to retrieve.
     *
     * @return mixed The folder object.
     *
     * @throws Exception If the folder is not found, throws an exception with message
     *                   "Can't find Folder {$folderPath}" and HTTP status code 400.
     */
    protected static function getFolder(Client $client, $folderPath)
    {
        $folder = $client->getFolderByPath($folderPath);
        if (!$folder)
            throw new Exception("Can't find Folder {$folderPath}", 400);

        return $folder;
    }

    /**
     * Forwards an existing email to new recipients.
     *
     * This method retrieves the original email by its message ID, then
     * re-sends it with new recipients. Optionally allows adding content
     * and attachments.
     *
     * @param string $folderPath The IMAP folder path containing the email.
     * @param string $messageId The unique message ID of the email to forward.
     * @param array $options {
     *     @type array        $options['to']        Recipient email addresses.
     *     @type array        $options['cc']        CC recipients (optional).
     *     @type array        $options['bcc']       BCC recipients (optional).
     *     @type string       $options['content']   Additional content (optional).
     *     @type array        $options['attachments'] Additional attachments (optional).
     * }
     *
     * @return bool
     *
     * @throws Exception If the original message is not found or sending fails.
     */
    public static function forward(string $folderPath, string $messageId, array $options = []): void
    {
        $client = self::initialize();
        $folder = self::getFolder($client, $folderPath);

        $barangayProfile = auth()->user()->profile->barangayProfile;

        $original = $folder->query()->getMessage($messageId);

        if (!$original) {
            throw new Exception("Can't find the mail you are forwarding.", 404);
        }

        $subject = str_starts_with($original->getSubject(), "Fwd:")
            ? $original->getSubject()
            : "Fwd: " . $original->getSubject();

        $forwardContent = ($options['content'] ?? '') .
            "<br><br>---------- Forwarded message ---------<br>" .
            "From: {$original->getFrom()[0]->mail}<br>" .
            "Date: {$original->getDate()}<br>" .
            "Subject: {$original->getSubject()}<br>" .
            "To: " . implode(', ', collect($original->getTo()->toArray())->pluck('mail')->toArray()) . "<br><br>" .
            $original->getHTMLBody();

        $newOptions = [
            'to' => $options['to'] ?? [],
            'cc' => $options['cc'] ?? [],
            'bcc' => $options['bcc'] ?? [],
            'subject' => $subject,
            'content' => $forwardContent,
            'attachments' => $options['attachments'] ?? []
        ];

        self::compose($newOptions);

        return;
    }

    /**
     * Disconnects and cleans up the IMAP client connection.
     *
     * This method updates the authenticated user's barangay profile to clear the IMAP
     * key, effectively disconnecting the session. It logs the success or failure of
     * the operation using the mailbox_logs channel.
     *
     * @return bool Returns true if the disconnection is successful, false otherwise.
     *
     * @throws Exception If an error occurs during the update process, logs the error
     *                   but does not throw the exception further.
     */
    public static function destroy(): bool
    {
        try {
            $barangayProfile = auth()->user()->profile->barangayProfile;

            $barangayProfile->update([
                'imap_key' => null,
            ]);

            Log::channel('mailbox_logs')->info("[{$barangayProfile->code}] IMAP client disconnected successfully");
            return true;
        } catch (Exception $e) {
            Log::channel('mailbox_logs')->error(`[{$barangayProfile->code}]: IMAP client failed to disconnect: ` . $e->getMessage());
            return false;
        }
    }

    /**
     * Composes and sends an email reply with threading headers.
     *
     * This method initializes a mailer instance and configures an email message with
     * reply headers, including In-Reply-To and References, to maintain email threading.
     * It supports HTML content, multiple recipients (to, cc, bcc), and file attachments.
     * The email is sent from the authenticated user's barangay profile email address.
     * A log entry is created upon successful sending, and an exception is thrown if
     * the mailer fails to initialize.
     *
     * @param array $options An array containing email details:
     *                       - content: The HTML content of the email (optional).
     *                       - to: The recipient email address(es).
     *                       - cc: Carbon copy recipient(s) (optional, default: empty array).
     *                       - bcc: Blind carbon copy recipient(s) (optional, default: empty array).
     *                       - subject: The subject of the email.
     *                       - attachments: Array of file paths to attach (optional, default: empty array).
     * @param mixed $original The original email object, used to retrieve References header.
     * @param string $messageIdHeader The Message-ID of the original email for threading.
     * @param mixed $barangayProfile The barangay profile containing the sender's email and code.
     *
     * @return bool Returns true if the email is successfully sent.
     *
     * @throws Exception If the mailer fails to initialize, throws an exception with
     *                   a message "Failed to send reply" and HTTP status code 400.
     */
    protected static function composeWithReplyHeaders(array $options, $original, string $messageIdHeader, $barangayProfile)
    {
        $mailer = self::initializeMailer();

        if ($mailer) {
            $mailer->html($options['content'] ?? '', function ($message) use ($options, $messageIdHeader, $original) {
                $message->from(auth()->user()->profile->barangayProfile->email)
                    ->to($options['to'])
                    ->cc($options['cc'] ?? [])
                    ->bcc($options['bcc'] ?? [])
                    ->subject($options['subject']);

                // Threading headers
                $message->getHeaders()
                    ->addTextHeader('In-Reply-To', $messageIdHeader)
                    ->addTextHeader('References', trim(($original->getReferences() ?? '') . ' ' . $messageIdHeader));

                if (!empty($options['attachments'])) {
                    foreach ($options['attachments'] as $file) {
                        if ($file instanceof UploadedFile) {
                            $message->attachData(
                                file_get_contents($file->getRealPath()),
                                $file->getClientOriginalName(),
                                ['mime' => $file->getClientMimeType()]
                            );
                        }
                    }
                }
            });

            Log::channel('mail_out_logs')->info("[{$barangayProfile->code}] SENT A MAIL WITH SUBJECT [{$options['subject']}]");

            return true;
        }

        throw new Exception("Failed to send reply", 400);
    }
}
