<?php

namespace App\Http\Repositories\PrimeAI;

use OpenAI;
use Exception;

class ChatAIRepository
{
    protected $client;

    public function __construct()
    {
        $this->client = OpenAI::client(env('OPENAI_API_KEY', ''));
    }

    public function handleChatAITopic($userMessage)
    {
        try {
            $response = $this->client->chat()->create([
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a helpful assistant.'],
                    ['role' => 'user', 'content' => $userMessage],
                ],
            ]);

            $reply = $response->choices[0]->message->content ?? 'Sorry, I could not generate a response.';

        } catch (Exception $e) {
            if (str_contains($e->getMessage(), 'exceeded your current quota')) {
                $reply = "⚠️ AI isn't available right now due to quota limits but I can still help with other tasks. (e.g generate a document, create an ID, generate a report)";
            } else {
                $reply = "⚠️ AI can't answer that right now but I can still help with other tasks. (e.g generate a document, create an ID, generate a report)";
            }
        }

        return response()->json([
            'reply' => $reply
        ]);
    }

}
