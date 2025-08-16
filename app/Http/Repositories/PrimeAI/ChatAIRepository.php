<?php

namespace App\Http\Repositories\PrimeAI;

use App\Models\ChatAISession;
use Illuminate\Support\Facades\DB;
use Log;

class ChatAIRepository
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
        "this is",
        "that is",
        "for",
        "about",
        "regarding",
        "with",
        "on behalf of",
        "belonging to",
        "named",
        "by",
        "on",
        "from",
        "to",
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
            'generate_documents' => ['document', 'certificate'],
            'generate_identifications' => ['id', 'identification', 'card', 'badge'],
            'generate_reports' => ['report', 'summary', 'statistics', 'analytics'],
        ];

        foreach ($keywords as $topic => $words) {
            foreach ($words as $word) {
                if (stripos($userMessage, $word) !== false) {
                    // ✅ Reset topic if it already exists
                    $state['topics'][$topic] = [
                        'step' => 'start'
                    ];

                    // ✅ Make this the active topic
                    $state['active_topic'] = $topic;

                    return; // stop after first match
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
