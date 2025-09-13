<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Repositories\PrimeAI\PrimeAIRepository;
use App\Http\Repositories\PrimeAI\ChatAIRepositoryV2;
use App\Http\Repositories\PrimeAI\BarangayDocumentAIRepository;
use App\Http\Repositories\PrimeAI\BarangayIdentificationAIRepository;

class ChatAIController extends Controller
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
        $this->chatAIRepository = new ChatAIRepositoryV2();
    }


    public function handle(Request $request)
    {
        DB::beginTransaction();
        try {
            $sessionId = $request->input('session_id');
            $userMessage = trim($request->input('message'));

            $state = $this->primeAIRepository->getSessionState($sessionId);

            $this->updateCredits();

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

                DB::commit();

                return response()->json([
                    'reply' => $reply,
                    'ai_credits' => tenant('ai_credits')
                ]);
            }

            // if ($this->primeAIRepository->isThankYou($userMessage)) {
            //     if (empty($state['topics'] ?? [])) {
            //         return response()->json([
            //             'reply' => "I didn't do anything yet. How can I assist you?",
            //             'ai_credits' => tenant('ai_credits')
            //         ]);
            //     }

            //     $state['active_topic'] = 'thank_you';
            //     $state['topics']['thank_you'] = [
            //         'step' => 'done',
            //     ];

            //     $reply = $this->primeAIRepository->randomThankYouReply() . " 🙏 Would you like to do anything else?";

            //     $this->primeAIRepository->updateSessionState($sessionId, $state);

            //     DB::commit();

            //     return response()->json([
            //         'reply' => $reply,
            //         'ai_credits' => tenant('ai_credits')
            //     ]);
            // }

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
                    $response = "This feature is not yet implemented. I can only help with generating documents and identification cards for now.";
                    break;
                default:
                    $response = $this->chatAIRepository->handleChatAITopic($userMessage);
                    break;
            }

            DB::commit();

            return response()->json([
                'reply' => $response,
                'ai_credits' => tenant('ai_credits')
            ]);
        } catch (Exception $e) {
            DB::rollBack();

            if (str_contains($e->getMessage(), 'Error')) {
                return response()->json([
                    'reply' => $e->getMessage(),
                    'ai_credits' => tenant('ai_credits')
                ], 500);
            }

            return response()->json([
                'error' => 'Error occured chatting with Prime AI: ' . $e->getMessage(),
                'reply' => 'Error occurred chatting with Prime AI. Please contact admin at admin@primex.ventures if the problem persists.',
                'ai_credits' => tenant('ai_credits')
            ], 500);
        }
    }

    private function updateCredits()
    {
        if (tenant('ai_credits') < 2) {
            throw new Exception('Error Insufficient AI credits');
        }

        tenant()->update([
            'ai_credits' => tenant('ai_credits') - 2
        ]);
    }
}


