<?php

namespace App\Http\Repositories\PrimeAI;

use App\Models\Resident;
use App\Models\BarangayDocument;
use App\Models\BarangayTemplate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Repositories\PrimeAI\ChatAIRepository;
use App\Http\Repositories\Base\BarangayDocumentRepository;

class BarangayDocumentAIRepository
{
    private $barangayDocumentRepository;
    private $chatAIRepository;

    public function __construct()
    {
        $this->barangayDocumentRepository = new BarangayDocumentRepository();
        $this->chatAIRepository = new ChatAIRepository();
    }

    public function generateDocument($state, $sessionId)
    {
        $content = $state['topics']['generate_documents']['document']['content']['body'];

        // Replace inputs
        foreach ($state['topics']['generate_documents']['document']['inputs'] as &$inputDef) {
            $label = $inputDef['label'];
            if (isset($state['topics']['generate_documents']['inputs'][$label])) {
                $inputDef['value'] = $state['topics']['generate_documents']['inputs'][$label];
            }
        }

        // Replace resident
        $content = str_replace('{{resident_full_name}}', $state['topics']['generate_documents']['resident']['full_name'], $content);

        $template = tenant()->templates()->find($state['topics']['generate_documents']['document']['id']);

        $constituent = Resident::find($state['topics']['generate_documents']['resident']['id']);

        $newDocument = BarangayDocument::create([
            'barangay_profile_id' => tenant('id'),
            'code' => $this->barangayDocumentRepository->generateCode($template),
            'constituent_type_id' => $state['topics']['generate_documents']['document']['constituent_type']['id'],
            'constituent_type' => get_class($constituent),
            'constituent_id' => $constituent->id,
            'template_type' => get_class($template),
            'template_id' => $template->id,
            'view' => $state['topics']['generate_documents']['document']['view']
                ? json_encode($state['topics']['generate_documents']['document']['view'])
                : null,
            'options' => $state['topics']['generate_documents']['document']['options']
                ? json_encode($state['topics']['generate_documents']['document']['options'])
                : null,
            'content' => $state['topics']['generate_documents']['document']['content']
                ? json_encode($state['topics']['generate_documents']['document']['content'])
                : null,
            'inputs' => $state['topics']['generate_documents']['document']['inputs']
                ? json_encode($state['topics']['generate_documents']['document']['inputs'])
                : null,
            'tables' => $state['topics']['generate_documents']['document']['tables']
                ? json_encode($state['topics']['generate_documents']['document']['tables'])
                : null,
            'approvals' => $state['topics']['generate_documents']['document']['approvals']
                ? json_encode($state['topics']['generate_documents']['document']['approvals'])
                : null,
            'left_signature' => $state['topics']['generate_documents']['document']['left_signature'],
            'right_signature' => $state['topics']['generate_documents']['document']['right_signature'],
            'created_by' => Auth::id()
        ]);
        // Delete session from DB
        // DB::table('sessions')->where('id', $sessionId)->delete();

        $pdfFile = $this->barangayDocumentRepository->download($newDocument->id);

        $pdfData = json_decode($pdfFile->content(), true);

        return response()->json([
            'reply' => "✅ Document generated: " . ($pdfData['path'] ?? 'No path found')
        ]);
    }

    private function askForInputs($state, $sessionId)
    {
        $documentInputs = $state['topics']['generate_documents']['document']['inputs'] ?? [];
        $provided = parseData($state['topics']['generate_documents']['inputs']) ?? [];

        $missing = array_filter($documentInputs, function ($input) use ($provided) {
            return empty($provided[$input['label']]);
        });

        if (empty($missing)) {
            $state['topics']['generate_documents']['step'] = 'generate_document';
            $this->chatAIRepository->updateSessionState($sessionId, $state);
            return $this->generateDocument($state, $sessionId);
        }

        $next = reset($missing);
        $state['topics']['generate_documents']['step'] = 'ask_inputs';
        $this->chatAIRepository->updateSessionState($sessionId, $state);

        return response()->json([
            'reply' => "Please provide: {$next['label']}"
        ]);
    }

    public function parseInputsFromMessage($message, $inputs)
    {
        $data = [];
        foreach ($inputs as $input) {
            $label = strtolower($input['label']);
            if (preg_match("/{$label}[: ]+([^\n]+)/i", strtolower($message), $matches)) {
                $data[$input['label']] = trim($matches[1]);
            }
        }
        return $data;
    }

    public function handleDocumentTopic(string $userMessage, array $state, string $sessionId)
    {
        $step = $state['topics']['generate_documents']['step'];

        // Step 0: Greeting / Start
        if ($step === 'start') {
            $state['topics']['generate_documents']['step'] = 'ask_document';
            $this->chatAIRepository->updateSessionState($sessionId, $state);

            return response()->json([
                'reply' => "👋 Hello! What document would you like to generate? (e.g., Indigency)"
            ]);
        }

        // Step 1: Document lookup
        if ($step === 'ask_document') {
            $templates = BarangayTemplate::where('name', 'like', "%{$userMessage}%")->get();

            if ($templates->count() === 1) {
                $document = $templates->first();
                $state['topics']['generate_documents']['document'] = $document->toArray();
                $state['topics']['generate_documents']['step'] = 'ask_resident';

                $this->chatAIRepository->updateSessionState($sessionId, $state);

                return response()->json([
                    'reply' => "I found the document: **{$document->name}**. Who is this for? (Resident full name)"
                ]);
            } elseif ($templates->count() > 1) {
                $names = $templates->pluck('name')->implode(', ');
                return response()->json([
                    'reply' => "I found multiple templates: {$names}. Please be more specific."
                ]);
            }

            return response()->json([
                'reply' => "I couldn't find a matching document. Please provide a valid document name."
            ]);
        }

        // Step 2: Resident lookup
        if ($step === 'ask_resident') {

            $residents = Resident::whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$this->chatAIRepository->cleanInput($userMessage)}%"])->get();

            if ($residents->count() === 1) {
                $resident = $residents->first();

                $state['topics']['generate_documents']['resident'] = [
                    'id' => $resident->id,
                    'full_name' => $resident->fullName()
                ];
                $state['topics']['generate_documents']['inputs'] = [];
                $state['topics']['generate_documents']['step'] = 'ask_inputs';

                $this->chatAIRepository->updateSessionState($sessionId, $state);

                return $this->askForInputs($state, $sessionId);
            } elseif ($residents->count() > 1) {
                $names = $residents->map(fn($r) => "{$r->first_name} {$r->last_name}")->implode(', ');
                return response()->json([
                    'reply' => "I found multiple residents: {$names}. Please be more specific."
                ]);
            }

            return response()->json([
                'reply' => "I couldn't find that resident. Please provide the correct full name."
            ]);
        }

        // Step 3: Collect inputs
        if ($step === 'ask_inputs') {
            $docInputs = $state['topics']['generate_documents']['document']['inputs'] ?? [];
            $parsed = $this->parseInputsFromMessage($userMessage, $docInputs);

            $state['topics']['generate_documents']['inputs'] = array_merge(
                $state['topics']['generate_documents']['inputs'],
                $parsed
            );

            $this->chatAIRepository->updateSessionState($sessionId, $state);

            return $this->askForInputs($state, $sessionId);
        }

        // Step 4: Generate document
        if ($step === 'generate_document') {
            return $this->generateDocument($state, $sessionId);
        }

        return response()->json([
            'reply' => "⚠️ I'm not sure where we are in the document flow. Let's start again."
        ]);
    }
}
