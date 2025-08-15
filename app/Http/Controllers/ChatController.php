<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;
use App\Models\BarangayDocument;
use App\Models\BarangayTemplate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Repositories\Base\BarangayDocumentRepository;

class ChatController extends Controller
{
    private $barnagayDocumentRepository;

    public function __construct()
    {
        $this->barnagayDocumentRepository = new BarangayDocumentRepository();
    }

    private function generateDocument($state, $sessionId)
    {
        $content = $state['document']['content']['body'];

        // Replace inputs
        foreach ($state['document']['inputs'] as &$inputDef) {
            $label = $inputDef['label'];
            if (isset($state['inputs'][$label])) {
                $inputDef['value'] = $state['inputs'][$label];
            }
        }

        // Replace resident
        $content = str_replace('{{resident_full_name}}', $state['resident']['full_name'], $content);

        $template = tenant()->templates()->find($state['document']['id']);

        $constituent = Resident::find($state['resident']['id']);

        $newDocument = BarangayDocument::create([
            'barangay_profile_id' => tenant('id'),
            'code' => self::generateCode($template),
            'constituent_type_id' => $state['document']['constituent_type']['id'],
            'constituent_type' => get_class($constituent),
            'constituent_id' => $constituent->id,
            'template_type' => get_class($template),
            'template_id' => $template->id,
            'view' => $state['document']['view']
                ? json_encode($state['document']['view'])
                : null,
            'options' => $state['document']['options']
                ? json_encode($state['document']['options'])
                : null,
            'content' => $state['document']['content']
                ? json_encode($state['document']['content'])
                : null,
            'inputs' => $state['document']['inputs']
                ? json_encode($state['document']['inputs'])
                : null,
            'tables' => $state['document']['tables']
                ? json_encode($state['document']['tables'])
                : null,
            'approvals' => $state['document']['approvals']
                ? json_encode($state['document']['approvals'])
                : null,
            'left_signature' => $state['document']['left_signature'],
            'right_signature' => $state['document']['right_signature'],
            'created_by' => Auth::id()
        ]);
        // Delete session from DB
        // DB::table('sessions')->where('id', $sessionId)->delete();

        $pdfFile = $this->barnagayDocumentRepository->download($newDocument->id);

        $pdfData = json_decode($pdfFile->content(), true);

        return response()->json([
            'reply' => "✅ Document generated: " . ($pdfData['path'] ?? 'No path found')
        ]);
    }

    private function getSessionState($sessionId)
    {
        $record = DB::table('sessions')->where('id', $sessionId)->first();

        if (!$record) {
            DB::table('sessions')->insert([
                'id' => $sessionId,
                'payload' => json_encode([
                    'step' => 'greet',
                    'document' => null,
                    'resident' => null,
                    'inputs' => []
                ]),
                'last_activity' => now()->timestamp
            ]);
            $record = DB::table('sessions')->where('id', $sessionId)->first();
        }

        return json_decode($record->payload, true);
    }

    public function generateCode($template)
    {
        $psgcCode = tenant()->barangay->psgc_code;

        $count = BarangayDocument::where('barangay_profile_id', tenant()->id)
            ->where('template_type', get_class($template))
            ->where('template_id', $template->id)
            ->withTrashed()
            ->count();

        return substr($template->name, 0, 3) . '-' . $psgcCode . '-' . leadingZeros($count + 1);
    }

    private function updateSessionState($sessionId, $state)
    {
        DB::table('sessions')->where('id', $sessionId)->update([
            'payload' => json_encode($state),
            'last_activity' => now()->timestamp
        ]);
    }

    private function askForInputs($state, $sessionId)
    {
        $documentInputs = $state['document']['inputs'] ?? [];
        $provided = parseData($state['inputs']) ?? [];

        $missing = array_filter($documentInputs, function ($input) use ($provided) {
            return empty($provided[$input['label']]);
        });

        if (empty($missing)) {
            $state['step'] = 'generate_document';
            $this->updateSessionState($sessionId, $state);
            return $this->generateDocument($state, $sessionId);
        }

        $next = reset($missing);
        $state['step'] = 'ask_inputs';
        $this->updateSessionState($sessionId, $state);

        return response()->json([
            'reply' => "Please provide: {$next['label']}"
        ]);
    }

    private function parseInputsFromMessage($message, $inputs)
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

    public function handle(Request $request)
    {
        $sessionId = $request->input('session_id');
        $userMessage = trim($request->input('message'));

        $state = $this->getSessionState($sessionId);

        // Step 0: Greeting
        if ($state['step'] === 'greet') {
            $state['step'] = 'ask_document';
            $this->updateSessionState($sessionId, $state);
            return response()->json([
                'reply' => "👋 Hello! I'm your virtual assistant. What document would you like to generate? (e.g., Indigency)"
            ]);
        }

        // Step 1: Document lookup
        if ($state['step'] === 'ask_document') {
            $templates = BarangayTemplate::where('name', 'like', "%{$userMessage}%")->get();

            if ($templates->count() === 1) {
                $document = $templates->first();
                $state['document'] = $document->toArray();
                $state['step'] = 'ask_resident';
                $this->updateSessionState($sessionId, $state);
                return response()->json([
                    'reply' => "I found the document: **{$document->name}**. Who is this document for? Please provide the resident's full name."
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
        if ($state['step'] === 'ask_resident') {
            $residents = Resident::whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$userMessage}%"])->get();

            if ($residents->count() === 1) {
                $resident = $residents->first();
                $state['resident'] = [
                    'id' => $resident->id,
                    'full_name' => $resident->fullName()
                ];
                $state['inputs'] = [];
                $state['step'] = 'ask_inputs';
                $this->updateSessionState($sessionId, $state);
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
        if ($state['step'] === 'ask_inputs') {
            $docInputs = $state['document']['inputs'] ?? [];
            $parsed = $this->parseInputsFromMessage($userMessage, $docInputs);
            $state['inputs'] = array_merge($state['inputs'], $parsed);
            $this->updateSessionState($sessionId, $state);
            return $this->askForInputs($state, $sessionId);
        }

        // Step 4: Generate document
        if ($state['step'] === 'generate_document') {
            return $this->generateDocument($state, $sessionId);
        }

        return response()->json([
            'reply' => "I'm not sure where we are in the process. Let's start over. What document would you like to generate?"
        ]);
    }
}


