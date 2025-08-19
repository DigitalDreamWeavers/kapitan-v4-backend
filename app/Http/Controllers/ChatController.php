<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Repositories\PrimeAI\ChatAIRepository;
use App\Http\Repositories\Base\BarangayDocumentRepository;
use App\Http\Repositories\PrimeAI\BarangayDocumentAIRepository;

class ChatController extends Controller
{
    private $barnagayDocumentRepository;
    private $barangayDocumentAIRepository;
    private $chatAIRepository;

    public function __construct()
    {
        $this->barnagayDocumentRepository = new BarangayDocumentRepository();
        $this->barangayDocumentAIRepository = new BarangayDocumentAIRepository();
        $this->chatAIRepository = new ChatAIRepository();
    }


    public function handle(Request $request)
    {
        $sessionId = $request->input('session_id');
        $userMessage = trim($request->input('message'));

        $state = $this->chatAIRepository->getSessionState($sessionId);

        // Detect topic (may switch active topic)
        if ($state['active_topic'] === 'generate_documents') {
            $wordsToIgnore = ['certificate of'];

            if (!Str::contains(strtolower($userMessage), $wordsToIgnore)) {
                $this->chatAIRepository->detectTopic($userMessage, $state);
            }
        } elseif ($state['active_topic'] === 'generate_identifications') {
            $this->chatAIRepository->detectTopic($userMessage, $state);
        } elseif ($state['active_topic'] === 'generate_reports') {
            $this->chatAIRepository->detectTopic($userMessage, $state);
        } else {
            $this->chatAIRepository->detectTopic($userMessage, $state);
        }


        if ($this->chatAIRepository->isGreeting($userMessage)) {
            $state['active_topic'] = 'greet';
            $state['topics']['greet'] = [
                'step' => 'done',
            ];

            $reply = $this->chatAIRepository->randomGreetingReply() .
                " 👋 What would you like me to help with? (e.g., generate a document, create an ID, generate a report)";

            $this->chatAIRepository->updateSessionState($sessionId, $state);

            return response()->json([
                'reply' => $reply
            ]);
        }

        if ($this->chatAIRepository->isThankYou($userMessage)) {
            if (empty($state['topics'] ?? [])) {
                return response()->json([
                    'reply' => "I didn't do anything yet. How can I assist you?"
                ]);
            }

            // Otherwise mark thank_you topic
            $state['active_topic'] = 'thank_you';
            $state['topics']['thank_you'] = [
                'step' => 'done',
            ];

            $reply = $this->chatAIRepository->randomThankYouReply() . " 🙏 Would you like to do anything else?";

            $this->chatAIRepository->updateSessionState($sessionId, $state);

            return response()->json([
                'reply' => $reply
            ]);
        }


        $topic = $state['active_topic'];

        // Delegate
        switch ($topic) {
            case 'generate_documents':
                $response = $this->barangayDocumentAIRepository->handleDocumentTopic($userMessage, $state, $sessionId);
                break;
            case 'generate_identifications':
                $response = response()->json([
                    'reply' => "This feature is not yet implemented. I can only help with generating documents for now."
                ]);
                break;
            case 'generate_reports':
                $response = response()->json([
                    'reply' => "This feature is not yet implemented. I can only help with generating documents for now."
                ]);
                break;
            default:
                $response = response()->json([
                    'reply' => "❓ I don't know how to handle {$topic} yet."
                ]);
                break;
        }

        return $response;
    }
}


