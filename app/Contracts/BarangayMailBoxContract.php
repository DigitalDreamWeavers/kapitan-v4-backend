<?php

namespace App\Contracts;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Webklex\PHPIMAP\Client;
use Illuminate\Mail\Mailer as LaravelMailer;

interface BarangayMailBoxContract
{
    /**
     * Initialize IMAP client for the authenticated barangay profile.
     *
     * @param string $password
     * @return Client|null
     */
    public static function initialize(string $password = ''): ?Client;

    /**
     * Initialize SMTP mailer for the authenticated barangay profile.
     *
     * @param string $password
     * @return LaravelMailer|null
     */
    public static function initializeMailer(string $password = ''): ?LaravelMailer;

    /**
     * Compose and send an email (non-reply).
     *
     * @param array $options
     * @return void
     *
     * @throws \Exception On send failure.
     */
    public static function compose(array $options = []): void;

    /**
     * Reply to an existing message.
     *
     * @param string $folderPath
     * @param string $messageId
     * @param array $options
     * @param bool $all
     * @return void
     *
     * @throws \Exception If original message not found or send fails.
     */
    public static function reply(string $folderPath, string $messageId, array $options = [], bool $all = false): bool;

    /**
     * Return folder list (or null on failure).
     *
     * @return Collection|array|null
     */
    public static function folderList();

    /**
     * Get paginated messages from a folder.
     *
     * @param string $folderPath
     * @return LengthAwarePaginator
     *
     * @throws \Exception
     */
    public static function getFolderMessages(string $folderPath): LengthAwarePaginator;

    /**
     * Get a single message by message-id.
     *
     * @param string $folderPath
     * @param string $messageId
     * @return array|object
     *
     * @throws \Exception If not found.
     */
    public static function getMessage(string $folderPath, string $messageId);

    /**
     * Move a message to another folder.
     *
     * @param string $folderPath
     * @param string $to
     * @param string $messageId
     * @return mixed
     *
     * @throws \Exception
     */
    public static function moveMessage(string $folderPath, string $to, string $messageId);

    /**
     * Delete a message permanently (expunge).
     *
     * @param string $folderPath
     * @param string $messageId
     * @return mixed
     *
     * @throws \Exception
     */
    public static function deleteMessage(string $folderPath, string $messageId);

    /**
     * Disconnect / cleanup the IMAP client (clear stored key).
     *
     * @return bool
     */
    public static function destroy(): bool;

    public static function forward(string $folderPath, string $messageId, array $options = []): void;
}



