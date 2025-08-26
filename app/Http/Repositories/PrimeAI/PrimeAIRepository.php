<?php

namespace App\Http\Repositories\PrimeAI;

use App\Models\ChatAISession;
use Illuminate\Support\Facades\DB;
use Log;

class PrimeAIRepository
{
    public $greetings = [
        "hello",
        "hi",
        "hi there",
        "greetings",
        "good day",
    ];

    public $greetingReplies = [
        "Hello 👋",
        "Hi there! 😊",
        "Hey! How’s it going?",
        "Greetings 🙌",
        "Good day!",
    ];

    public $thankYous = [
        "thank you",
        "thanks",
        "ty",
        "thx",
        "thank u",
        "many thanks",
        "thanks a lot",
        "thanks so much",
        "thanks buddy",
        "thanks bro",
        "thanks man",
        "thanks mate",
        "cheers",
        "appreciate it",
        "much obliged",
    ];

    public $thankYouReplies = [
        "You're welcome! 🙌",
        "Anytime! 😊",
        "Glad I could help! 👍",
        "No problem at all! 😉",
        "Always here to help! 🤝",
        "Don’t mention it! 😎",
        "Happy to help! 🌟",
    ];

    public $textsToIgnore = [
        "its",
        "it is",
        "for",
        "for the",
        "for a",
        "for an",
        "this is",
        "that is",
        "there is",
        "there are",
        "please",
        "kindly",
        "can you",
        "could you",
        "i need",
        "i want",
        "i would like",
        "request for",
        "make me",
        "create",
        "generate",
        "give me",
        "issue",
        "provide",
        "need",
        "want",
        "show me",
    ];


    public function isThankYou(string $message): bool
    {
        foreach ($this->thankYous as $thank) {
            if (stripos($message, $thank) !== false) {
                return true;
            }
        }
        return false;
    }

    public function randomThankYouReply(): string
    {
        return $this->thankYouReplies[array_rand($this->thankYouReplies)];
    }

    public function isGreeting(string $message): bool
    {
        $lower = strtolower(trim($message));
        return in_array($lower, $this->greetings, true);
    }

    public function randomGreetingReply(): string
    {
        return $this->greetingReplies[array_rand($this->greetingReplies)];
    }

    public function updateSessionState($sessionId, $state)
    {
        Log::info("ChatAIRepository: Updated session state for session_id: $sessionId", [
            'session_id' => $sessionId,
            'state' => $state,
        ]);

        return ChatAISession::updateOrCreate(
            ['session_id' => $sessionId],
            [
                'state' => $state,
                'updated_at' => now(),
            ]
        );
    }

    public function detectTopic(string $userMessage, array &$state): void
    {
        $keywords = [
            'generate_documents' => ['document', 'documents', 'certificate', 'certificates', 'certification', 'certifications'],
            'generate_identifications' => ['id', 'identification', 'identification card'],
            'generate_reports' => ['report', 'reports'],
        ];

        $resetWords = [
            'redo',
            'restart',
            'start again',
            'start over',
            'another',
            'new',
            'create again',
            'do again',
            'reset',
            'make another',
            'generate another',
            'let\'s redo',
        ];

        $lowerMessage = strtolower($userMessage);

        foreach ($keywords as $topic => $words) {
            foreach ($words as $word) {
                if (preg_match('/\b' . preg_quote($word, '/') . '\b/i', $lowerMessage)) {

                    // Check if message contains reset keywords
                    $wantsReset = false;
                    foreach ($resetWords as $reset) {
                        if (str_contains($lowerMessage, $reset)) {
                            $wantsReset = true;
                            break;
                        }
                    }

                    // If switching topics or wants reset → clear topic state
                    if ($wantsReset || $state['active_topic'] !== $topic) {
                        $state['topics'][$topic] = []; // clear old state
                        $state['topics'][$topic]['step'] = 'start'; // set fresh step
                    }

                    $state['active_topic'] = $topic;
                    return;
                }
            }
        }
    }


    public function getSessionState($sessionId)
    {
        $record = ChatAISession::where('session_id', $sessionId)->first();

        if (!$record) {
            ChatAISession::insert([
                'session_id' => $sessionId,
                'state' => json_encode(
                    ["active_topic" => "greet",]
                )
            ]);
            $record = ChatAISession::where('session_id', $sessionId)->first();
        }

        return $record->state;
    }

    public function cleanInput(string $message): string
    {
        // normalize spacing and lowercase for detection
        $cleaned = strtolower(trim($message));

        foreach ($this->textsToIgnore as $ignore) {
            // remove the phrase if it appears at start or as a word
            $pattern = '/\b' . preg_quote($ignore, '/') . '\b/i';
            $cleaned = preg_replace($pattern, '', $cleaned);
        }

        // cleanup extra spaces
        $cleaned = trim(preg_replace('/\s+/', ' ', $cleaned));

        return ucfirst($cleaned);
    }
}
