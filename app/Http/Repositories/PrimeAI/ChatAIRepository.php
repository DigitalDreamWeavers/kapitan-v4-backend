<?php

namespace App\Http\Repositories\PrimeAI;

use OpenAI;
use Exception;
use Illuminate\Support\Str;
use Smalot\PdfParser\Parser;
use App\Models\BarangayPurok;
use App\Models\BarangayStreet;
use App\Models\BarangayContent;
use App\Models\BarangayOfficial;
use App\Models\BarangayPersonnel;

class ChatAIRepository
{
    protected $client;
    protected $pdfCache;

    public function __construct()
    {
        $this->client = OpenAI::client(env('OPENAI_API_KEY', ''));
    }

    /**
     * Handle general chat or barangay-related queries
     */
    public function handleChatAITopic(string $userMessage)
    {
        try {
            // Detect if this is a barangay-related query
            if ($this->isBarangayRelated($userMessage)) {
                $context = $this->buildBarangayContext($userMessage);

                $response = $this->client->chat()->create([
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are a helpful assistant for barangay information. Use the provided context if relevant. 
                                          If the context does not answer the user’s question, reply normally with your own knowledge.'
                        ],
                        [
                            'role' => 'system',
                            'content' => $context
                        ],
                        [
                            'role' => 'user',
                            'content' => $userMessage
                        ],
                    ],
                ]);
            } else {
                // Default: normal AI response
                $response = $this->client->chat()->create([
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are a helpful assistant.'],
                        ['role' => 'user', 'content' => $userMessage],
                    ],
                ]);
            }

            $reply = $response->choices[0]->message->content ?? 'Sorry, I could not generate a response.';

            return $reply;
        } catch (Exception $e) {
            if (str_contains($e->getMessage(), 'exceeded your current quota')) {
                throw new Exception("Error ⚠️ AI isn't available right now due to quota limits but I can still help with other tasks. (e.g generate a document, create an ID, generate a report)");
            } else {
                throw new Exception("Error ⚠️ AI can't answer that right now but I can still help with other tasks. (e.g generate a document, create an ID, generate a report)");
            }
        }
    }

    /**
     * Check if a query is barangay-related
     */
    protected function isBarangayRelated(string $message): bool
    {
        $keywords = ['barangay', 'kapitan', 'purok', 'chairman', 'official', 'barangay hall', 'barangay captain'];
        $lower = strtolower($message);

        foreach ($keywords as $word) {
            if (str_contains($lower, $word)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Build context string from PDF + database
     */
    protected function buildBarangayContext(string $userMessage): string
    {
        $context = "";

        // Add PDF text (limited)
        $context .= "📄 Barangay PDF Information:\n";
        $context .= $this->getPdfExcerpt($userMessage) . "\n\n";

        // Add officials
        $officials = BarangayOfficial::select('name', 'position_id', 'start_term', 'end_term')->get();
        if ($officials->count() > 0) {
            $context .= "👥 Barangay Officials:\n" . $officials->toJson() . "\n\n";
        }

        // Add personnel
        $personnel = BarangayPersonnel::select('name', 'position_id', 'address', 'email')->limit(10)->get();
        if ($personnel->count() > 0) {
            $context .= "👤 Barangay Personnel:\n" . $personnel->toJson() . "\n\n";
        }

        // Add Puroks & Streets
        $puroks = BarangayPurok::pluck('name')->toArray();
        $streets = BarangayStreet::pluck('name')->toArray();
        if (!empty($puroks)) {
            $context .= "🏘️ Barangay Puroks: " . implode(", ", $puroks) . "\n\n";
        }
        if (!empty($streets)) {
            $context .= "🛣️ Barangay Streets: " . implode(", ", $streets) . "\n\n";
        }

        // Add Content (history, etc.)
        $content = BarangayContent::first();
        if ($content) {
            $context .= "📜 Barangay Content:\n";
            $context .= "Introduction: {$content->introduction}\n";
            $context .= "Chairman Message: {$content->chairman_message}\n";
            $context .= "History & Heritage: {$content->history_heritage}\n";
        }

        return $context;
    }

    /**
     * Get an excerpt from the barangay PDF
     */
    protected function getPdfExcerpt(string $query): string
    {
        if (!$this->pdfCache) {
            $parser = new Parser();
            $pdf = $parser->parseFile(public_path('assets/barangay_prime.pdf'));
            $this->pdfCache = $pdf->getText();
        }

        // Simple matching: return first 2000 chars
        return Str::limit($this->pdfCache, 2000);
    }
}
