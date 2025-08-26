<?php

namespace App\Http\Controllers;

use App\Http\Repositories\PrimeAI\BarangayIdentificationAIRepository;
use App\Http\Repositories\PrimeAI\ChatAIRepository;
use App\Http\Repositories\PrimeAI\PrimeAIRepository;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Repositories\PrimeAI\BarangayDocumentAIRepository;

class ChatController extends Controller
{
    private $barangayIdentificationAIRepository;
    private $barangayDocumentAIRepository;
    private $chatAIRepository;
    private $primeAIRepository;

    public function __construct()
    {
        $this->barangayDocumentAIRepository = new BarangayDocumentAIRepository();
        $this->barangayIdentificationAIRepository = new BarangayIdentificationAIRepository();
        $this->primeAIRepository = new PrimeAIRepository();
        $this->chatAIRepository = new ChatAIRepository();
    }


    public function handle(Request $request)
    {
        $sessionId = $request->input('session_id');
        $userMessage = trim($request->input('message'));

        $state = $this->primeAIRepository->getSessionState($sessionId);

        if ($state['active_topic'] === 'generate_documents') {
            $wordsToIgnore = ['certificate of'];

            if (!Str::contains(strtolower($userMessage), $wordsToIgnore)) {
                $this->primeAIRepository->detectTopic($userMessage, $state);
            }
        } elseif ($state['active_topic'] === 'generate_identifications') {
            $this->primeAIRepository->detectTopic($userMessage, $state);
        } elseif ($state['active_topic'] === 'generate_reports') {
            $this->primeAIRepository->detectTopic($userMessage, $state);
        } else {
            $this->primeAIRepository->detectTopic($userMessage, $state);
        }

        if ($this->primeAIRepository->isGreeting($userMessage)) {
            $state['active_topic'] = 'greet';
            $state['topics']['greet'] = [
                'step' => 'done',
            ];

            $reply = $this->primeAIRepository->randomGreetingReply() .
                " 👋 What would you like me to help with? (e.g., generate a document, create an ID, generate a report)";

            $this->primeAIRepository->updateSessionState($sessionId, $state);

            return response()->json([
                'reply' => $reply
            ]);
        }

        if ($this->primeAIRepository->isThankYou($userMessage)) {
            if (empty($state['topics'] ?? [])) {
                return response()->json([
                    'reply' => "I didn't do anything yet. How can I assist you?"
                ]);
            }

            $state['active_topic'] = 'thank_you';
            $state['topics']['thank_you'] = [
                'step' => 'done',
            ];

            $reply = $this->primeAIRepository->randomThankYouReply() . " 🙏 Would you like to do anything else?";

            $this->primeAIRepository->updateSessionState($sessionId, $state);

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
                $response = $this->barangayIdentificationAIRepository->handleIdentificationTopic($userMessage, $state, $sessionId);
                break;
            case 'generate_reports':
                $response = response()->json([
                    'reply' => "This feature is not yet implemented. I can only help with generating documents and identification cards for now."
                ]);
                break;
            default:
                $response = $this->chatAIRepository->handleChatAITopic($userMessage);
                break;
        }

        return $response;
    }
}


