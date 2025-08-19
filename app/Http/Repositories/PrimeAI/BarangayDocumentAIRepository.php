<?php

namespace App\Http\Repositories\PrimeAI;

use App\Models\Building;
use App\Models\Establishment;
use App\Models\Resident;
use App\Models\BarangayDocument;
use App\Models\BarangayTemplate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Repositories\PrimeAI\ChatAIRepository;
use App\Http\Repositories\Base\BarangayDocumentRepository;
use Str;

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

        $template = tenant()->templates()->find($state['topics']['generate_documents']['document']['id']);

        if ($state['topics']['generate_documents']['constituent_type']['id'] === 2) {
            $constituent = Resident::find($state['topics']['generate_documents']['constituent']['id']);
        } else if ($state['topics']['generate_documents']['constituent_type']['id'] === 3) {
            $constituent = Establishment::find($state['topics']['generate_documents']['constituent']['id']);
        } else if ($state['topics']['generate_documents']['constituent_type']['id'] === 4) {
            $constituent = Building::find($state['topics']['generate_documents']['constituent']['id']);
        }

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
            'reply' => "✅ Document generated: " . (
                isset($pdfData['path']) && $pdfData['path']
                ? "<a href=\"{$pdfData['path']}\" target=\"_blank\" class=\"text-blue-600 underline\">Click here</a>"
                : 'No path found'
            )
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

    protected function formatConstituentName($c, string $type): string
    {
        switch ($type) {
            case 'resident':
                return "{$c->first_name} {$c->last_name}";

            case 'establishment':
                return "{$c->name} (Owner: {$c->owner_name})";

            case 'building':
                // Assuming you have an array mapping classification codes to text
                $classificationText = $c->classifications[$c->classification] ?? $c->classification;
                return "{$c->owner_name} (Size: {$c->size}, Classification: {$classificationText})";

            default:
                return (string) $c->id;
        }
    }


    protected function handleConstituentSelection($constituents, $type, &$state, $sessionId)
    {
        $c = $constituents->first();
        $name = $this->formatConstituentName($c, $type);

        $state['topics']['generate_documents']['constituent'] = [
            'id' => $c->id,
            'name' => $name
        ];
        $state['topics']['generate_documents']['inputs'] = [];
        $state['topics']['generate_documents']['step'] = 'ask_inputs';
        unset($state['topics']['generate_documents']['substep']);

        $this->chatAIRepository->updateSessionState($sessionId, $state);

        return $this->askForInputs($state, $sessionId);

    }


    public function handleDocumentTopic(string $userMessage, array $state, string $sessionId)
    {
        $step = $state['topics']['generate_documents']['step'];

        // Step 0: Greeting / Start
        if ($step === 'start') {
            $state['topics']['generate_documents']['step'] = 'ask_constituent_type';
            $this->chatAIRepository->updateSessionState($sessionId, $state);

            return response()->json([
                'reply' => "👋 Hello! who will be the constituent for the docuemnt? (e.g., Resident, Establishment, Building)"
            ]);
        }

        // Step 1: Constituent lookup
        if ($step === 'ask_constituent_type') {
            $constituentTypes = [
                2 => ['resident', 'residents'],
                3 => ['establishment', 'establishments'],
                4 => ['building', 'buildings']
            ];

            foreach ($constituentTypes as $id => $names) {
                foreach ($names as $name) {
                    if (stripos($userMessage, $name) !== false) {
                        $state['topics']['generate_documents']['constituent_type'] = [
                            'id' => $id,
                            'name' => ucfirst($name)
                        ];
                        $state['topics']['generate_documents']['step'] = 'ask_document';
                        $this->chatAIRepository->updateSessionState($sessionId, $state);

                        return response()->json([
                            'reply' => "Great! What document do you want to generate for this {$state['topics']['generate_documents']['constituent_type']['name']}?"
                        ]);
                    }
                }
            }
        }

        // Step 2: Document lookup
        if ($step === 'ask_document') {
            // if (empty($state['topics']['generate_documents']['document'])) {
            //     $templates = BarangayTemplate::where('constituent_type_id', $state['topics']['generate_documents']['constituent_type']['id'])
            //         ->get();

            //     if ($templates->isEmpty()) {
            //         return response()->json([
            //             'reply' => "I couldn't find any documents for {$state['topics']['generate_documents']['constituent_type']['name']}. Please check with your admin."
            //         ]);
            //     }

            //     if ($templates->count() === 1) {
            //         $state['topics']['generate_documents']['document'] = $templates->first()->toArray();
            //         $state['topics']['generate_documents']['step'] = 'ask_constituent';
            //         $this->chatAIRepository->updateSessionState($sessionId, $state);

            //         return response()->json([
            //             'reply' => "I found 1 available template: **{$templates->first()->name}**. Who is this for? ({$state['topics']['generate_documents']['constituent_type']['name']})"
            //         ]);
            //     }

            //     $templateNames = $templates->pluck('name')->implode(', ');

            //     return response()->json([
            //         'reply' => "Here are the available documents for {$state['topics']['generate_documents']['constituent_type']['name']}: {$templateNames}. Please specify which one you want."
            //     ]);
            // }

            $templates = BarangayTemplate::
                where('name', 'like', "%{$userMessage}%")
                ->where('constituent_type_id', $state['topics']['generate_documents']['constituent_type']['id'])
                ->get();

            if ($templates->count() === 1) {
                $document = $templates->first();
                $state['topics']['generate_documents']['document'] = $document->toArray();
                $state['topics']['generate_documents']['step'] = 'ask_constituent';

                $this->chatAIRepository->updateSessionState($sessionId, $state);

                return $this->handleDocumentTopic($userMessage, $state, $sessionId);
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

        // Step 3: Constituent lookup
        if ($step === 'ask_constituent') {
            $typeId = $state['topics']['generate_documents']['constituent_type']['id'];

            // RESIDENT FLOW
            if ($typeId === 2) {
                $substep = $state['topics']['generate_documents']['substep'] ?? 'ask_owner';

                if ($substep == 'ask_owner') {
                    $state['topics']['generate_documents']['substep'] = 'filter_by_name';

                    $this->chatAIRepository->updateSessionState($sessionId, $state);

                    return response()->json([
                        'reply' => "To whom is this document addressed? Please provide the full name of the resident."
                    ]);
                }

                if ($substep == 'filter_by_name') {
                    $search = $this->chatAIRepository->cleanInput($userMessage);

                    $constituents = Resident::whereRaw(
                        "CONCAT(first_name, ' ', COALESCE(middle_name, ''), ' ', last_name) LIKE ?",
                        ["%{$search}%"]
                    )->get();

                    if ($constituents->isEmpty()) {
                        return response()->json([
                            'reply' => "I couldn't find any residents with the name **{$userMessage}**. Please provide a valid name."
                        ]);
                    }

                    if ($constituents->count() === 1) {
                        $constituent = $constituents->first();
                        return $this->handleConstituentSelection($constituent, 'resident', $state, $sessionId);
                    } elseif($constituents->count() > 1) {
                        // ✅ Display full name, skip middle if null
                        $names = $constituents
                            ->map(fn($c) => trim("{$c->first_name} " . ($c->middle_name ? "{$c->middle_name} " : '') . "{$c->last_name}"))
                            ->implode(', ');

                        return response()->json([
                            'reply' => "I found multiple residents with the name: {$names}. Please be more specific."
                        ]);
                    }
                }

            }

            // ESTABLISHMENT FLOW
            if ($typeId === 3) {
                $substep = $state['topics']['generate_documents']['substep'] ?? 'ask_owner';

                if ($substep === 'ask_owner') {
                    // First time: ask for owner name
                    $state['topics']['generate_documents']['substep'] = 'filter_by_owner';
                    $this->chatAIRepository->updateSessionState($sessionId, $state);

                    return response()->json([
                        'reply' => "Who is the owner of the establishment?"
                    ]);
                }

                if ($substep === 'filter_by_owner') {

                    $establishments = Establishment::where('owner_name', 'LIKE', "%{$this->chatAIRepository->cleanInput($userMessage)}%")->get();

                    if ($establishments->isEmpty()) {
                        $reply = "I couldn't find any establishments owned by **{$userMessage}**. Please provide a valid owner name.";
                    }

                    if ($establishments->count() === 1) {
                        // Normalize to the actual DB name
                        $state['topics']['generate_documents']['establishment_owner'] = $establishments->first()->owner_name;
                        $state['topics']['generate_documents']['substep'] = 'filter_by_name';
                        $this->chatAIRepository->updateSessionState($sessionId, $state);

                        $reply = "Got it. I found the establishment owned by **{$state['topics']['generate_documents']['establishment_owner']}**. Please specify the name of the establishment.";
                    } elseif($establishments->count() > 1) {
                        $names = $establishments->pluck('owner_name')->unique()->implode(', ');
                        $reply = "I found multiple establishments owned by: {$names}. Please be more specific.";
                    }

                    // Now ask for establishment name under that owner
                    return response()->json([
                        'reply' => $reply
                    ]);
                }

                if ($substep === 'filter_by_name') {

                    $establishments = Establishment::
                        where('owner_name', 'LIKE', "%{$state['topics']['generate_documents']['establishment_owner']}%")
                        ->where('name', 'LIKE', "%{$this->chatAIRepository->cleanInput($userMessage)}%")
                        ->get();

                    if ($establishments->isEmpty()) {
                        $reply = "I couldn't find any establishments owned by **{$state['topics']['generate_documents']['establishment_owner']}** with the name **{$userMessage}**. Please provide a valid name.";
                    }

                    if ($establishments->count() === 1) {
                        $constituent = $establishments->first();
                        return $this->handleConstituentSelection($constituent, 'establishment', $state, $sessionId);
                    } elseif($establishments->count() > 1) {
                        $names = $establishments->pluck('name')->unique()->implode(', ');
                        $reply = "I found multiple establishments with the name: {$names}. Please be more specific.";
                    }

                    return response()->json([
                        'reply' => $reply
                    ]);
                }
            }

            // BUILDING FLOW
            if ($typeId === 4) {
                $substep = $state['topics']['generate_documents']['substep'] ?? 'ask_owner';

                if ($substep === 'ask_owner') {
                    $state['topics']['generate_documents']['substep'] = 'filter_by_owner';

                    $this->chatAIRepository->updateSessionState($sessionId, $state);

                    return response()->json([
                        'reply' => "Who is the owner of the building?"
                    ]);
                }

                if ($substep === 'filter_by_owner') {
                    $ownerInput = $this->chatAIRepository->cleanInput($userMessage);

                    $state['topics']['generate_documents']['building_owner'] = $ownerInput;

                    $buildingOwners = Building::where('owner_name', 'LIKE', "%{$ownerInput}%")->get();

                    if ($buildingOwners->isEmpty()) {
                        return response()->json([
                            'reply' => "I couldn't find any buildings owned by **{$ownerInput}**. Please provide a valid owner name."
                        ]);
                    }

                    if ($buildingOwners->count() === 1) {
                        // Normalize to the actual DB name
                        $state['topics']['generate_documents']['building_owner'] = $buildingOwners->first()->owner_name;

                        $buildings = Building::where('owner_name', 'LIKE', "%{$state['topics']['generate_documents']['building_owner']}%")->get();

                        if ($buildings->count() === 1) {
                            $state['topics']['generate_documents']['substep'] = 'filter_by_size';
                            $this->chatAIRepository->updateSessionState($sessionId, $state);

                            $reply = "Got it. I found the buildings owned by **{$state['topics']['generate_documents']['building_owner']}**. Please specify the size of the lot for this owner.";
                        } elseif($buildings->count() > 1) {
                            $names = $buildings->pluck('size')->implode(', ');
                            $reply = "Got it. Please specify the size of the lot for owner **{$state['topics']['generate_documents']['building_owner']}**. Here are the buildings I found: " . $names;
                        }

                        return response()->json([
                            'reply' => $reply
                        ]);
                    } elseif($buildingOwners->count() > 1) {
                        // Deduplicate names
                        $names = $buildingOwners->pluck('owner_name')->unique()->implode(', ');
                        return response()->json([
                            'reply' => "I found multiple buildings owned by: {$names}. Please be more specific."
                        ]);
                    }
                }


                if ($substep === 'filter_by_size') {
                    $state['topics']['generate_documents']['substep'] = 'filter_by_classification';

                    $size = $this->chatAIRepository->cleanInput($userMessage);

                    $size = preg_replace('/\s+/', ' ', trim($size));

                    $size = Str::of($size)
                        ->replace(['square meters', 'sq m', 'sq. m', 'sqmeter', 'sqmtrs'], 'sqm')
                        ->lower()
                        ->value();

                    if (!Str::endsWith($size, 'sqm')) {
                        $size .= ' sqm';
                    }

                    $buildingSizes = Building::where('owner_name', 'LIKE', "%{$state['topics']['generate_documents']['building_owner']}%")
                        ->where('size', 'LIKE', "%{$size}%")
                        ->get();

                    if ($buildingSizes->isEmpty()) {
                        return response()->json([
                            'reply' => "I couldn't find any buildings with size **{$size}** owned by **{$state['topics']['generate_documents']['building_owner']}**. Please provide a valid size. (e.g. 12 sqm or 12)"
                        ]);
                    }

                    if ($buildingSizes->count() === 1) {
                        // Normalize to the actual DB name
                        $state['topics']['generate_documents']['building_size'] = $buildingSizes->first()->size;
                        $state['topics']['generate_documents']['substep'] = 'filter_by_classification';

                        $this->chatAIRepository->updateSessionState($sessionId, $state);

                        $buildings = Building::where('owner_name', 'LIKE', "%{$state['topics']['generate_documents']['building_owner']}%")
                            ->where('size', 'LIKE', "%{$state['topics']['generate_documents']['building_size']}%")
                            ->get();

                        if ($buildings->count() === 1) {
                            $reply = "Got it. I found the building owned by **{$state['topics']['generate_documents']['building_owner']}** with size **{$state['topics']['generate_documents']['building_size']}**. Please provide the classification of the building.";
                        } elseif($buildings->count() > 1) {
                            $names = $buildings->pluck('size')->unique()->implode(', ');
                            $reply = "Got it. I found multiple buildings with size: {$names}. Please be more specific.";
                        }

                        return response()->json([
                            'reply' => "Got it. Please provide the classification of the building."
                        ]);

                    } elseif($buildingSizes->count() > 1) {
                        $names = $buildingSizes->pluck('size')->unique()->implode(', ');
                        return response()->json([
                            'reply' => "I found multiple buildings with size: {$names}. Please be more specific."
                        ]);
                    }
                }

                if ($substep === 'filter_by_classification') {
                    $buildingModel = new Building();

                    $classifications = [
                        1 => ['LOT ONLY', 'LOT'],
                        2 => ['BUILDING ONLY', 'BUILDING'],
                        3 => ['LOT AND BUILDING', 'LOT AND BUILDING'],
                        4 => ['OTHER'],
                    ];

                    $owner = $state['topics']['generate_documents']['building_owner'];
                    $size = $state['topics']['generate_documents']['building_size'];

                    $classificationName = strtolower($this->chatAIRepository->cleanInput($userMessage));
                    $classificationId = null;

                    foreach ($classifications as $id => $names) {
                        foreach ($names as $name) {
                            if (strtolower($name) === $classificationName) {
                                $classificationId = $id;
                                break 2;
                            }
                        }
                    }


                    if ($classificationId === false) {
                        return response()->json([
                            'reply' => "I couldn't recognize the classification **{$classificationName}**. Please provide a valid one."
                        ]);
                    }

                    $buildings = $buildingModel->where('owner_name', 'LIKE', "%{$owner}%")
                        ->where('size', 'LIKE', "%{$size}%")
                        ->where('classification', $classificationId)
                        ->get();

                    if ($buildings->isEmpty()) {
                        return response()->json([
                            'reply' => "I couldn't find any buildings with size **{$size}** owned by **{$owner}** under classification **{$classificationName}**."
                        ]);
                    }

                    if ($buildings->count() === 1) {
                        $constituent = $buildings->first();
                        return $this->handleConstituentSelection($constituent, 'building', $state, $sessionId);
                    } else {
                        $classificationIds = $buildings->pluck('classification')->unique();

                        $classificationNames = $classificationIds->map(function ($id) use ($buildingModel) {
                            return $buildingModel->classifications[$id] ?? "Unknown ({$id})";
                        })->implode(', ');

                        return response()->json([
                            'reply' => "I found multiple buildings with classification: {$classificationNames}. Please be more specific."
                        ]);
                    }
                }

            }
        }

        // Step 4: Collect inputs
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

        // Step 5: Generate document
        if ($step === 'generate_document') {
            return $this->generateDocument($state, $sessionId);
        }

        return response()->json([
            'reply' => "⚠️ I'm not sure where we are in the document flow. Let's start again."
        ]);
    }
}
