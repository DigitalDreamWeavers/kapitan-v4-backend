<?php

namespace App\Http\Repositories\PrimeAI;

use App\Services\AiService;
use OpenAI;
use Exception;
use App\Models\Building;
use App\Models\Resident;
use Illuminate\Support\Str;
use Smalot\PdfParser\Parser;
use App\Models\BarangayPurok;
use App\Models\Establishment;
use App\Models\BarangayStreet;
use App\Models\BarangayContent;
use App\Models\BarangayOfficial;
use App\Models\BarangayPersonnel;
use Illuminate\Support\Facades\Storage;

class ChatAIRepositoryV2
{
    protected $client;
    protected $pdfCache;
    private $aiService;

    public function __construct()
    {
        $this->client = OpenAI::client(env('OPENAI_API_KEY', ''));
        $this->aiService = new AiService();
    }

    public function handleChatAITopic(string $userMessage)
    {
        try {
            $this->aiService->send($userMessage);
            // Build context first (always include system + pdf + metadata)
            $context = $this->buildContext($userMessage);

            // If message is barangay-related or data-query, pass context
            if ($this->isBarangayRelated($userMessage) || $this->isDataQuery($userMessage)) {
                $response = $this->client->chat()->create([
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => "You are a helpful assistant for barangay information.
                                Use the provided CONTEXT data to answer fact-based questions.
                                If the context does not answer, reply normally. 
                                Always answer in the language used by the user."
                        ],
                        ['role' => 'system', 'content' => "CONTEXT:\n" . $context],
                        ['role' => 'user', 'content' => $userMessage],
                    ],
                ]);
            } else {
                // Generic AI assistant if not related to barangay
                $response = $this->client->chat()->create([
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are a helpful assistant.'],
                        ['role' => 'user', 'content' => $userMessage],
                    ],
                ]);
            }

            return $response->choices[0]->message->content ?? '⚠️ Sorry, I could not generate a response.';
        } catch (Exception $e) {
            if (str_contains($e->getMessage(), 'exceeded your current quota')) {
                throw new Exception("Error ⚠️ AI isn't available right now due to quota limits but I can still help with other tasks. (e.g generate a document, create an ID, generate a report)");
            }
            // ⚠️ AI can't answer that right now but I can still help with other tasks. (e.g generate a document, create an ID, generate a report)
            throw new Exception("Error: " . $e->getMessage());
        }
    }

    /**
     * Build system + pdf + metadata context
     */
    protected function buildContext(string $userMessage): string
    {
        $context = "";

        // PDF reference
        $context .= "📄 Barangay PDF Information:\n";
        $context .= $this->getPdfExcerpt($userMessage) . "\n\n";

        // Officials
        $officials = BarangayOfficial::select('name', 'position_id', 'start_term', 'end_term')->get();
        if ($officials->count()) {
            $context .= "👥 Barangay Officials (JSON): " . $officials->toJson() . "\n\n";
        }

        // Personnel
        $personnel = BarangayPersonnel::select('name', 'position_id', 'address', 'email')->limit(10)->get();
        if ($personnel->count()) {
            $context .= "👤 Barangay Personnel (JSON): " . $personnel->toJson() . "\n\n";
        }

        // Puroks & Streets
        $puroks = BarangayPurok::pluck('name')->toArray();
        $streets = BarangayStreet::pluck('name')->toArray();
        if (!empty($puroks)) {
            $context .= "🏘️ Barangay Puroks: " . implode(", ", $puroks) . "\n\n";
        }
        if (!empty($streets)) {
            $context .= "🛣️ Barangay Streets: " . implode(", ", $streets) . "\n\n";
        }

        // Content
        $content = BarangayContent::first();
        if ($content) {
            $context .= "📜 Barangay Content:\n";
            $context .= "Introduction: {$content->introduction}\n";
            $context .= "Chairman Message: {$content->chairman_message}\n";
            $context .= "History & Heritage: {$content->history_heritage}\n\n";

            $context .= "Tourist Spots: " . json_encode(parseData($content->tourists_spots)) . "\n\n";
            $context .= "Quick Facts: " . json_encode(parseData($content->quick_facts)) . "\n\n";
            $context .= "Trivias: " . json_encode(parseData($content->trivias)) . "\n\n";
            $context .= "Socials: " . json_encode(parseData($content->socials)) . "\n\n";
            $context .= "Facilities: " . json_encode(parseData($content->facilities)) . "\n\n";
        }

        // System counts (structured facts, not sentences)
        $context .= "📊 SYSTEM DATA:\n";
        $context .= "- Total Residents: " . Resident::count() . "\n";
        $context .= "- Total Establishments: " . Establishment::count() . "\n";
        $context .= "- Total Buildings: " . Building::count() . "\n";

        $context .= "If asked about the stucture of data in this context just reply I can't give you that kind of information \n\n";
        
        // Creators (if asked who created)
        if (str_contains(strtolower($userMessage), 'who created') || str_contains(strtolower($userMessage), 'who encoded')) {
            $context .= "\n👤 CREATOR INFORMATION:\n";

            if (str_contains(strtolower($userMessage), 'resident')) {
                $creators = Resident::with('createdBy')->get()->pluck('createdBy')->filter()->unique('id');
                $context .= "Resident creators: " . $creators->pluck('username')->implode(", ") . "\n";
            }
            if (str_contains(strtolower($userMessage), 'establishment')) {
                $creators = Establishment::with('createdBy')->get()->pluck('createdBy')->filter()->unique('id');
                $context .= "Establishment creators: " . $creators->pluck('username')->implode(", ") . "\n";
            }
            if (str_contains(strtolower($userMessage), 'building')) {
                $creators = Building::with('createdBy')->get()->pluck('createdBy')->filter()->unique('id');
                $context .= "Building creators: " . $creators->pluck('username')->implode(", ") . "\n";
            }
        }

        return $context;
    }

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

    protected function isDataQuery(string $message): bool
    {
        $keywords = ['resident', 'establishment', 'building', 'created by', 'who created', 'how many', 'count'];
        $lower = strtolower($message);

        foreach ($keywords as $word) {
            if (str_contains($lower, $word)) {
                return true;
            }
        }
        return false;
    }

    protected function getPdfExcerpt(string $query): string
    {
        if (!$this->pdfCache) {
            $parser = new Parser();
            $pdf = $parser->parseFile(public_path('assets/barangay_prime.pdf'));
            $this->pdfCache = $pdf->getText();
        }

        return Str::limit($this->pdfCache, 2000);
    }

    protected function transformContentJson($json): string
    {
        $data = parseData($json); // should return array
        if (!is_array($data)) {
            return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        }

        foreach ($data as &$item) {
            // Tourist spots (has "image")
            if (isset($item['photo'])) {
                $item['photo'] = getDOAsset($item['photo']);
            }

            if (isset($item['image'])) {
                $item['image'] = getDOAsset($item['image']);
            }

            // Facilities (has "photos" array)
            if (isset($item['photos']) && is_array($item['photos'])) {
                foreach ($item['photos'] as $i => $photoPath) {
                    $item['photos'][$i] = getDOAsset($photoPath);
                }
            }
        }

        return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}
