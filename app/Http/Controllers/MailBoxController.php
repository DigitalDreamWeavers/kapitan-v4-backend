<?php

namespace App\Http\Controllers;

use App\Contracts\BarangayMailBoxContract;
use App\Jobs\BarangayMailJob;
use App\Services\BarangayMailBox;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\UnauthorizedException;
use Log;

class MailBoxController extends Controller
{
    protected BarangayMailBoxContract $mailbox;

    public function __construct(BarangayMailBoxContract $mailbox)
    {
        $this->mailbox = $mailbox;
    }

    public function initialized(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'password' => 'required|string|min:6',
        ])->validate();

        try {

            $mailBox = $this->mailbox->initialize($validated['password']);

            if (!$mailBox)
                throw new UnauthorizedException("Unable to connect to the mailbox. Please check your email and password and try again.", 400);

            return response()->json([
                'message' => 'MailBox Initialized.',
                'status' => 'success'
            ]);

        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode() == 0 ? 500 : $e->getCode());
        }
    }

    public function compose(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'to' => 'required|array',
            'cc' => 'nullable|array',
            'bcc' => 'nullable|array',
            'reply_to' => 'nullable|array',
            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file',
            'subject' => 'required|string',
            'content' => 'required|string'
        ])->validate();

        try {

            $this->mailbox->compose($validated);

            return response()->json([
                'status' => 'success',
                'message' => 'Your email has been sent successfully.',
            ], 201);
        } catch (Exception $e) {
            Log::channel('mail_out_logs')->error("Mail send failed: " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'We were unable to send your email at this time. Please try again later.',
            ], 500);
        }
    }

    public function reply(Request $request, string $tenant, string $folderPath, string $messageId)
    {
        $validated = Validator::make($request->all(), [
            'content' => 'required|string',
            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file',
            'is_all' => 'nullable'
        ])->validate();

        try {

            $isReplyAll = $request->input('is_all') ? filter_var($request->input('is_all'), FILTER_VALIDATE_BOOLEAN) : false;

            $options = [
                'content' => $validated['content'],
                'attachments' => $validated['attachments']
            ];

            $this->mailbox->reply($folderPath, $messageId, $options, $isReplyAll);

            return response()->json([
                'status' => 'success',
                'message' => 'Your reply has been sent successfully.',
            ], 201);

        } catch (Exception $e) {
            Log::channel('mail_out_logs')->error("Mail reply failed: " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'We were unable to send your reply at this time. Please try again later.',
            ], 500);
        }
    }

    public function getFolderList()
    {
        try {
            $folderList = $this->mailbox->folderList();

            return response()->json([
                'message' => 'Fetch Folder List.',
                'list' => $folderList->toArray(),
                'status' => 'success'
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode() == 0 ? 500 : $e->getCode());
        }
    }

    public function getFolderMessages(string $tenant, string $folderPath)
    {

        try {
            $messages = $this->mailbox->getFolderMessages($folderPath);

            return response()->json([
                'message' => 'Fetched Folder Messages.',
                'list' => $messages->toArray(),
                'status' => 'success'
            ]);

        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode() == 0 ? 500 : $e->getCode());
        }
    }

    public function getMessage(string $tenant, string $folderPath, string $messageId)
    {
        try {
            $message = $this->mailbox->getMessage($folderPath, $messageId);

            return response()->json([
                'message' => 'Fetched Mail.',
                'mail' => $message,
                'status' => 'success'
            ]);

        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode() == 0 ? 500 : $e->getCode());
        }
    }

    public function forward(Request $request, string $tenant, string $folderPath, string $messageId)
    {
        $validated = Validator::make($request->all(), [
            'to' => 'required|array',
            'cc' => 'nullable|array',
            'bcc' => 'nullable|array',
            'content' => 'nullable|string',
            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file',
        ])->validate();

        try {
            $this->mailbox->forward($folderPath, $messageId, $validated);

            return response()->json([
                'status' => 'success',
                'message' => 'Your email has been forwarded successfully.',
            ], 201);

        } catch (Exception $e) {
            Log::channel('mail_out_logs')->error("Mail forward failed: " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'We were unable to forward your email at this time. Please try again later.',
            ], 500);
        }
    }


    public function moveMessage(Request $request, string $tenant, string $folderPath, string $messageId)
    {
        $validated = Validator::make($request->all(), [
            'target_folder' => 'required|string',
        ])->validate();

        try {
            $this->mailbox->moveMessage($folderPath, $messageId, $validated['target_folder']);

            return response()->json([
                'status' => 'success',
                'message' => 'Message moved successfully.',
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], $e->getCode() == 0 ? 500 : $e->getCode());
        }
    }

    public function deleteMessage(string $tenant, string $folderPath, string $messageId)
    {
        try {
            $this->mailbox->deleteMessage($folderPath, $messageId);

            return response()->json([
                'status' => 'success',
                'message' => 'Message deleted successfully.',
            ]);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], $e->getCode() == 0 ? 500 : $e->getCode());
        }
    }

}
