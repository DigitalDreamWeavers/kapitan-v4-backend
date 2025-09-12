<?php

namespace App\Http\Repositories\PrimeAI;

use App\Models\Building;
use App\Models\Establishment;
use App\Models\Resident;
use App\Models\BarangayDocument;
use App\Models\BarangayTemplate;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Repositories\PrimeAI\PrimeAIRepository;
use App\Http\Repositories\Base\BarangayDocumentRepository;
use Str;

class BarangayDocumentAIRepository
{
    private $barangayDocumentRepository;
    private $primeAIRepository;

    public function __construct()
    {
        $this->barangayDocumentRepository = new BarangayDocumentRepository();
        $this->primeAIRepository = new PrimeAIRepository();
    }

    public function generateDocument($state, $sessionId)
    {
        $template = tenant()->templates()->find($state['topics']['generate_documents']['document']['id']);

        if ($state['topics']['generate_documents']['constituent_type']['id'] === 2) {
            $constituent = Resident::find($state['topics']['generate_documents']['constituent']['id']);
        } else if ($state['topics']['generate_documents']['constituent_type']['id'] === 3) {
            $constituent = Establishment::find($state['topics']['generate_documents']['constituent']['id']);
        } else if ($state['topics']['generate_documents']['constituent_type']['id'] === 4) {
            $constituent = Building::find($state['topics']['generate_documents']['constituent']['id']);
        }

        // issuance date
        if ($state['topics']['generate_documents']['document']['options']['with_issuance_date'] == 1) {
            $state['topics']['generate_documents']['document']['content']['issuance_date'] = Carbon::now()->format('Y-m-d');
        }

        // expiration date
        if ($state['topics']['generate_documents']['document']['options']['with_expiration_date'] == 1) {
            $expirationOptions = $state['topics']['generate_documents']['document']['options']['expiration_date'];

            if (!empty($expirationOptions['specific'])) {
                $state['topics']['generate_documents']['document']['content']['expiration_date'] = Carbon::parse($expirationOptions['specific'])->format('Y-m-d');
            } else {
                $monthsToAdd = isset($expirationOptions['months']) ? (int) $expirationOptions['months'] : 12;
                $state['topics']['generate_documents']['document']['content']['expiration_date'] = Carbon::now()->addMonths($monthsToAdd)->format('Y-m-d');
            }
        }

        // barangay id
        if ($state['topics']['generate_documents']['document']['options']['with_barangay_id'] == 1) {
            $state['topics']['generate_documents']['document']['content']['barangay_id'] = tenant('code');
        }

        // constituent code
        if ($state['topics']['generate_documents']['document']['options']['with_res_cert_no'] === 1) {
            $state['topics']['generate_documents']['document']['content']['res_cert_no'] = $constituent->code;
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

        // reset the state
        $state['topics']['generate_documents'] = [
            'step' => 'start'
        ];

        $state['active_topic'] = null;

        $this->primeAIRepository->updateSessionState($sessionId, $state);

        return "✅ Document generated: " . (
            isset($pdfData['path']) && $pdfData['path']
            ? "<a href=\"{$pdfData['path']}\" target=\"_blank\" class=\"text-blue-600 underline\">Click here</a>"
            : 'No path found'
        );
    }

    private function askForInputs($state, $sessionId, $userMessage = null)
    {
        $documentInputs = $state['topics']['generate_documents']['document']['inputs'] ?? [];

        if (!isset($state['topics']['generate_documents']['missing_inputs'])) {
            $missingInputs = [];
            foreach ($documentInputs as $input) {
                if (empty($input['value'])) {
                    $missingInputs[] = $input['key'];
                }
            }
            $state['topics']['generate_documents']['missing_inputs'] = $missingInputs;
        }

        $missingInputs = $state['topics']['generate_documents']['missing_inputs'] ?? [];
        $lastAsked = $state['topics']['generate_documents']['last_input'] ?? null;

        $inputAnswer = $userMessage ? $this->primeAIRepository->cleanInput($userMessage) : null;

        if ($lastAsked && !empty($inputAnswer)) {
            foreach ($state['topics']['generate_documents']['document']['inputs'] as &$input) {
                if ($input['key'] === $lastAsked) {
                    $input['value'] = $inputAnswer;
                    break;
                }
            }
            unset($input);

            $missingInputs = [];
            foreach ($state['topics']['generate_documents']['document']['inputs'] as $input) {
                if (empty($input['value'])) {
                    $missingInputs[] = $input['key'];
                }
            }
            $state['topics']['generate_documents']['missing_inputs'] = $missingInputs;
        }

        if (empty($missingInputs)) {
            $state['topics']['generate_documents']['step'] = 'ask_options';
            unset($state['topics']['generate_documents']['last_input']);
            unset($state['topics']['generate_documents']['missing_inputs']);

            $this->primeAIRepository->updateSessionState($sessionId, $state);
            return $this->askOptions($state, $sessionId);
        }

        $nextInput = array_shift($missingInputs);
        $state['topics']['generate_documents']['missing_inputs'] = $missingInputs;
        $state['topics']['generate_documents']['last_input'] = $nextInput;

        $this->primeAIRepository->updateSessionState($sessionId, $state);

        $formattedInput = str_replace('_', ' ', $nextInput);
        $formattedInput = str_replace('input ', '', $formattedInput);
        $formattedInput = ucwords($formattedInput);

        return "Please provide: {$formattedInput}";
    }


    private function askOptions($state, $sessionId)
    {
        $options = $state['topics']['generate_documents']['document']['options'] ?? [];

        if (empty($options)) {
            $state['topics']['generate_documents']['step'] = 'generate_document';
            $this->primeAIRepository->updateSessionState($sessionId, $state);

            return $this->generateDocument($state, $sessionId);
        }

        // Define which options require extra inputs
        $optionsNeedToAsk = [
            'with_or_no' => ['or_no'],
            'with_ctc_no' => ['ctc_no', 'ctc_date']
        ];

        foreach ($options as $optKey => $optValue) {
            // only check boolean-ish values
            if (!is_numeric($optValue)) {
                continue;
            }

            // if option is enabled and needs to ask
            if ($optValue == 1 && isset($optionsNeedToAsk[$optKey])) {
                $missing = [];
                foreach ($optionsNeedToAsk[$optKey] as $requiredField) {
                    if (empty($state['topics']['generate_documents']['document']['content'][$requiredField] ?? null)) {
                        $missing[] = $requiredField;
                    }
                }

                if (!empty($missing)) {
                    // Switch to ask_option_inputs mode
                    $state['topics']['generate_documents']['step'] = 'ask_option_inputs';
                    $state['topics']['generate_documents']['current_option'] = $optKey;
                    $state['topics']['generate_documents']['missing_inputs'] = $missing;

                    // Prime the FIRST input to ask
                    $nextInput = array_shift($missing);
                    $state['topics']['generate_documents']['missing_inputs'] = $missing;
                    $state['topics']['generate_documents']['last_input'] = $nextInput;

                    $this->primeAIRepository->updateSessionState($sessionId, $state);

                    return "Please provide the value for **{$nextInput}**.";
                }
            }
        }

        // If no options need inputs, proceed
        $state['topics']['generate_documents']['step'] = 'generate_document';
        $this->primeAIRepository->updateSessionState($sessionId, $state);
        return $this->generateDocument($state, $sessionId);
    }

    private function askForOptionsInput($state, $sessionId, $userMessage)
    {
        $missingInputs = $state['topics']['generate_documents']['missing_inputs'] ?? [];

        // Save last provided input
        $lastAsked = $state['topics']['generate_documents']['last_input'] ?? null;
        if ($lastAsked && !empty($userMessage)) {
            if ($lastAsked === 'ctc_date') {
                try {
                    // Try to parse the date
                    $parsedDate = Carbon::parse($userMessage)->format('Y-m-d');
                    $state['topics']['generate_documents']['document']['content'][$lastAsked] = $parsedDate;
                } catch (\Exception $e) {
                    // Parsing failed → ask again
                    return "⚠️ Invalid date format. Please enter a valid date (e.g., `2025-08-06`, `Aug 6, 2025`, `August 6, 2025`).";
                }
            } else {
                // Default: store as plain string
                $state['topics']['generate_documents']['document']['content'][$lastAsked] = $userMessage;
            }
        }

        if (empty($missingInputs)) {
            // Done → back to ask_options (in case another option also needs inputs)
            $state['topics']['generate_documents']['step'] = 'ask_options';
            unset($state['topics']['generate_documents']['last_input']);

            $this->primeAIRepository->updateSessionState($sessionId, $state);
            return $this->handleDocumentTopic($userMessage, $state, $sessionId);
        }

        // Continue with the next missing input
        $nextInput = array_shift($missingInputs);
        $state['topics']['generate_documents']['missing_inputs'] = $missingInputs;
        $state['topics']['generate_documents']['last_input'] = $nextInput;

        $this->primeAIRepository->updateSessionState($sessionId, $state);

        $rawInput = $state['topics']['generate_documents']['last_input'];

        $formattedInput = str_replace('_', ' ', $rawInput);
        $formattedInput = ucwords($formattedInput);

        return "Please provide the value for **{$formattedInput}**.";
    }


    public function parseInputsFromMessage($message, $inputs)
    {
        $data = [];

        foreach ($inputs as $input) {
            $textsToIgnore = [
                "{$input['label']} is",
                "{$input['label']} is a",
                "{$input['label']} is an",
                "{$input['label']} is the",
                "{$input['label']} is for",
                "{$input['label']} is for the",
                "{$input['label']} is for a",
                "{$input['label']} is for an",
            ];

            // 🔹 Remove ignored texts (case-insensitive)
            $cleanedMessage = $message;
            foreach ($textsToIgnore as $ignore) {
                $pattern = '/\b' . preg_quote(strtolower($ignore), '/') . '\b/i';
                $cleanedMessage = preg_replace($pattern, '', strtolower($cleanedMessage));
            }

            // 🔹 Normalize spaces and trim
            $cleanedMessage = preg_replace('/\s+/', ' ', $cleanedMessage);
            $data[$input['label']] = trim($cleanedMessage);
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


    protected function handleConstituentSelection($constituent, $type, &$state, $sessionId)
    {
        $name = $this->formatConstituentName($constituent, $type);

        $state['topics']['generate_documents']['constituent'] = [
            'id' => $constituent->id,
            'name' => $name
        ];
        $state['topics']['generate_documents']['inputs'] = [];
        $state['topics']['generate_documents']['step'] = 'ask_inputs';
        unset($state['topics']['generate_documents']['substep']);

        $this->primeAIRepository->updateSessionState($sessionId, $state);

        return $this->askForInputs($state, $sessionId);
    }


    public function handleDocumentTopic(string $userMessage, array $state, string $sessionId)
    {
        $step = $state['topics']['generate_documents']['step'];

        // Step 0: Greeting / Start
        if ($step === 'start') {
            $state['topics']['generate_documents']['step'] = 'ask_constituent_type';
            $this->primeAIRepository->updateSessionState($sessionId, $state);

            return "👋 Hello! who will be the constituent for the document? (e.g., Resident, Establishment, Building)";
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
                        $this->primeAIRepository->updateSessionState($sessionId, $state);

                        $templates = BarangayTemplate::where('constituent_type_id', $id)->get();

                        if ($templates->isEmpty()) {
                            return "I couldn't find any documents for {$state['topics']['generate_documents']['constituent_type']['name']}. Please check with your admin.";
                        }

                        $names = $templates->pluck('name')->implode(', ');

                        return "Great! What document do you want to generate for this {$state['topics']['generate_documents']['constituent_type']['name']}? Here are the available documents: {$names}.";
                    }
                }
            }
        }

        // Step 2: Document lookup
        if ($step === 'ask_document') {
            $cleanInput = strtolower(trim(preg_replace('/\s+/', ' ', $this->primeAIRepository->cleanInput($userMessage))));

            // Step 1: Exact match ignoring case and extra spaces
            $templates = BarangayTemplate::all()
                ->where('constituent_type_id', $state['topics']['generate_documents']['constituent_type']['id'])
                ->filter(function ($t) use ($cleanInput) {
                    $normalized = strtolower(trim(preg_replace('/\s+/', ' ', $t->name)));
                    return $normalized === $cleanInput;
                });


            // Step 2: Fallback to partial match (space-insensitive)
            if ($templates->isEmpty()) {
                $templates = BarangayTemplate::whereRaw(
                    "LOWER(REGEXP_REPLACE(name, '\\s+', ' ')) LIKE ?",
                    ["%{$cleanInput}%"]
                )
                    ->where('constituent_type_id', $state['topics']['generate_documents']['constituent_type']['id'])
                    ->get();
            }

            if ($templates->count() === 1) {
                $document = $templates->first();
                $state['topics']['generate_documents']['document'] = $document->toArray();
                $state['topics']['generate_documents']['step'] = 'ask_constituent';

                $this->primeAIRepository->updateSessionState($sessionId, $state);

                return $this->handleDocumentTopic($userMessage, $state, $sessionId);
            } elseif ($templates->count() > 1) {
                $names = $templates->pluck('name')->implode(', ');
                return "I found multiple templates: {$names}. Please be more specific.";
            }

            return "I couldn't find a matching document. Please provide a valid document name.";

        }

        // Step 3: Constituent lookup
        if ($step === 'ask_constituent') {
            $typeId = $state['topics']['generate_documents']['constituent_type']['id'];

            // RESIDENT FLOW
            if ($typeId === 2) {
                $substep = $state['topics']['generate_documents']['substep'] ?? 'ask_owner';

                if ($substep == 'ask_owner') {
                    $state['topics']['generate_documents']['substep'] = 'filter_by_name';

                    $this->primeAIRepository->updateSessionState($sessionId, $state);

                    return "To whom is this document addressed? Please provide the full name of the resident. (First name Middle name Last name)";
                }

                if ($substep == 'filter_by_name') {
                    $search = $this->primeAIRepository->cleanInput($userMessage);

                    $constituents = Resident::whereRaw(
                        "CONCAT(first_name, ' ', COALESCE(middle_name, ''), ' ', last_name) LIKE ?",
                        ["%{$search}%"]
                    )->get();

                    if ($constituents->isEmpty()) {
                        return "I couldn't find any residents with the name **{$userMessage}**. Please provide a valid name.";
                    }

                    if ($constituents->count() === 1) {
                        $constituent = $constituents->first();
                        return $this->handleConstituentSelection($constituent, 'resident', $state, $sessionId);
                    } elseif ($constituents->count() > 1) {
                        $names = $constituents
                            ->take(10) // only take first 10
                            ->map(fn($c) => trim("{$c->first_name} " . ($c->middle_name ? "{$c->middle_name} " : '') . "{$c->last_name}"))
                            ->implode(', ');

                        if ($constituents->count() > 10) {
                            $names .= ', ...';
                        }

                        return "I found multiple residents with the name: {$names}. Please be more specific.";
                    }

                }

            }

            // ESTABLISHMENT FLOW
            if ($typeId === 3) {
                $substep = $state['topics']['generate_documents']['substep'] ?? 'ask_owner';

                if ($substep === 'ask_owner') {
                    // First time: ask for owner name
                    $state['topics']['generate_documents']['substep'] = 'filter_by_owner';
                    $this->primeAIRepository->updateSessionState($sessionId, $state);

                    return "Who is the owner of the establishment?";
                }

                if ($substep === 'filter_by_owner') {

                    $establishments = Establishment::where('owner_name', 'LIKE', "%{$this->primeAIRepository->cleanInput($userMessage)}%")->get();

                    if ($establishments->isEmpty()) {
                        $reply = "I couldn't find any establishments owned by **{$userMessage}**. Please provide a valid owner name.";
                    }

                    if ($establishments->unique('owner_name')->count() === 1) {
                        // Normalize to the actual DB name
                        $state['topics']['generate_documents']['establishment_owner'] = $establishments->first()->owner_name;
                        $state['topics']['generate_documents']['substep'] = 'filter_by_name';
                        $this->primeAIRepository->updateSessionState($sessionId, $state);

                        $establishmentsOwned = Establishment::where('owner_name', 'LIKE', "%{$state['topics']['generate_documents']['establishment_owner']}%")
                            ->get();

                        if ($establishmentsOwned->count() === 1) {
                            $constituent = $establishments->first();
                            return $this->handleConstituentSelection($constituent, 'establishment', $state, $sessionId);
                        } else {
                            $names = $establishmentsOwned->pluck('name')->implode(', ');
                            $reply = "Got it. I found the multiple establishments owned by **{$state['topics']['generate_documents']['establishment_owner']}**. Please specify the name of the establishment. Here are the establishments found: " . $names;
                        }

                    } elseif ($establishments->count() > 1) {
                        $names = $establishments->pluck('owner_name')->unique()->implode(', ');
                        $reply = "I found multiple establishment owner. Please be more specific. Here are the owner names found: {$names}";
                    }

                    // Now ask for establishment name under that owner
                    return $reply;
                }

                if ($substep === 'filter_by_name') {

                    $establishments = Establishment::
                        where('owner_name', 'LIKE', "%{$state['topics']['generate_documents']['establishment_owner']}%")
                        ->where('name', 'LIKE', "%{$this->primeAIRepository->cleanInput($userMessage)}%")
                        ->get();

                    if ($establishments->isEmpty()) {
                        $reply = "I couldn't find any establishments owned by **{$state['topics']['generate_documents']['establishment_owner']}** with the name **{$userMessage}**. Please provide a valid name.";
                    }

                    if ($establishments->count() === 1) {
                        $constituent = $establishments->first();
                        return $this->handleConstituentSelection($constituent, 'establishment', $state, $sessionId);
                    } elseif ($establishments->count() > 1) {
                        $state['topics']['generate_documents']['establishment_name'] = $establishments->first()->name;
                        $state['topics']['generate_documents']['substep'] = 'filter_by_address';
                        $this->primeAIRepository->updateSessionState($sessionId, $state);

                        $addresses = $establishments->pluck('address')->unique()->implode(', ');
                        $reply = "I found multiple establishments owned by {$state['topics']['generate_documents']['establishment_owner']} with the name: {$state['topics']['generate_documents']['establishment_name']}. Please provide address. Here are the found addresses: " . $addresses;
                    }

                    return $reply;
                }

                if ($substep == 'filter_by_address') {
                    $establishments = Establishment::
                        where('owner_name', 'LIKE', "%{$state['topics']['generate_documents']['establishment_owner']}%")
                        ->where('name', 'LIKE', "%{$state['topics']['generate_documents']['establishment_name']}%")
                        ->where('address', 'LIKE', "%{$userMessage}%")
                        ->get();

                    if ($establishments->isEmpty()) {
                        $reply = "I couldn't find any establishments owned by **{$state['topics']['generate_documents']['establishment_owner']}** with the address **{$userMessage}**. Please provide a valid address.";
                    }

                    if ($establishments->count() === 1) {
                        $constituent = $establishments->first();
                        return $this->handleConstituentSelection($constituent, 'establishment', $state, $sessionId);
                    } elseif ($establishments->count() > 1) {
                        $addresses = $establishments->pluck('address')->unique()->implode(', ');
                        $reply = "I found multiple establishments owned by {$state['topics']['generate_documents']['establishment_owner']} with the address: {$addresses}. Please be more specific.";
                    }

                    return $reply;
                }
            }

            // BUILDING FLOW
            if ($typeId === 4) {
                $substep = $state['topics']['generate_documents']['substep'] ?? 'ask_owner';

                if ($substep === 'ask_owner') {
                    $state['topics']['generate_documents']['substep'] = 'filter_by_owner';

                    $this->primeAIRepository->updateSessionState($sessionId, $state);

                    return "Who is the owner of the building?";
                }

                if ($substep === 'filter_by_owner') {
                    $ownerInput = $this->primeAIRepository->cleanInput($userMessage);

                    $state['topics']['generate_documents']['building_owner'] = $ownerInput;

                    $buildingOwners = Building::where('owner_name', 'LIKE', "%{$ownerInput}%")->get();

                    if ($buildingOwners->isEmpty()) {
                        return "I couldn't find any buildings owned by **{$ownerInput}**. Please provide a valid owner name.";
                    }

                    if ($buildingOwners->unique('owner_name')->count() === 1) {
                        // Normalize to the actual DB name
                        $state['topics']['generate_documents']['building_owner'] = $buildingOwners->first()->owner_name;

                        $buildings = Building::where('owner_name', 'LIKE', "%{$state['topics']['generate_documents']['building_owner']}%")->get();

                        if ($buildings->count() === 1) {
                            $state['topics']['generate_documents']['substep'] = 'filter_by_size';
                            $this->primeAIRepository->updateSessionState($sessionId, $state);

                            $buildingsOwned = Building::where('owner_name', 'LIKE', "%{$state['topics']['generate_documents']['building_owner']}%")
                                ->get();

                            if ($buildingsOwned->count() === 1) {
                                $constituent = $buildings->first();
                                return $this->handleConstituentSelection($constituent, 'building', $state, $sessionId);
                            } else {
                                $sizes = $buildingsOwned->pluck('size')->unique()->implode(', ');
                                $reply = "Got it. I found the multiple buildings owned by **{$state['topics']['generate_documents']['building_owner']}**. Please specify the size of the building. Here are the sizes found: " . $sizes;
                            }
                        } elseif ($buildings->count() > 1) {
                            $names = $buildings->pluck('owner_name')->implode(', ');
                            $reply = "Found multiple owners please specify. Here are the owners I found: " . $names;
                        }

                        return $reply;
                    } elseif ($buildingOwners->count() > 1) {
                        // Deduplicate names
                        $names = $buildingOwners->pluck('owner_name')->unique()->implode(', ');
                        return "I found multiple buildings owned by: {$names}. Please be more specific.";
                    }
                }


                if ($substep === 'filter_by_size') {
                    $state['topics']['generate_documents']['substep'] = 'filter_by_classification';

                    $size = $this->primeAIRepository->cleanInput($userMessage);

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
                        return "I couldn't find any buildings with size **{$size}** owned by **{$state['topics']['generate_documents']['building_owner']}**. Please provide a valid size. (e.g. 12 sqm or 12)";
                    }

                    if ($buildingSizes->count() === 1) {
                        // Normalize to the actual DB name
                        $state['topics']['generate_documents']['building_size'] = $buildingSizes->first()->size;
                        $state['topics']['generate_documents']['substep'] = 'filter_by_classification';

                        $this->primeAIRepository->updateSessionState($sessionId, $state);

                        $buildings = Building::where('owner_name', 'LIKE', "%{$state['topics']['generate_documents']['building_owner']}%")
                            ->where('size', 'LIKE', "%{$state['topics']['generate_documents']['building_size']}%")
                            ->get();

                        if ($buildings->count() === 1) {
                            $constituent = $buildings->first();
                            return $this->handleConstituentSelection($constituent, 'building', $state, $sessionId);
                        } elseif ($buildings->count() > 1) {
                            $sizes = $buildings->pluck('size')->unique()->implode(', ');
                            $reply = "I found multiple buildings with the size: {$userMessage}. Please be more specific. Here are the sizes I found: " . $sizes;
                        }

                        return "Got it. Please provide the classification of the building.";

                    } elseif ($buildingSizes->count() > 1) {
                        $names = $buildingSizes->pluck('size')->unique()->implode(', ');
                        return "I found multiple buildings with size: {$names}. Please be more specific.";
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

                    $classificationName = strtolower($this->primeAIRepository->cleanInput($userMessage));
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
                        return "I couldn't recognize the classification **{$classificationName}**. Please provide a valid one.";
                    }

                    $buildings = $buildingModel->where('owner_name', 'LIKE', "%{$owner}%")
                        ->where('size', 'LIKE', "%{$size}%")
                        ->where('classification', $classificationId)
                        ->get();

                    if ($buildings->isEmpty()) {
                        return "I couldn't find any buildings with size **{$size}** owned by **{$owner}** under classification **{$classificationName}**.";
                    }

                    if ($buildings->count() === 1) {
                        $constituent = $buildings->first();
                        return $this->handleConstituentSelection($constituent, 'building', $state, $sessionId);
                    } else {
                        $classificationIds = $buildings->pluck('classification')->unique();

                        $classificationNames = $classificationIds->map(function ($id) use ($buildingModel) {
                            return $buildingModel->classifications[$id] ?? "Unknown ({$id})";
                        })->implode(', ');

                        return "I found multiple buildings with classification: {$classificationNames}. Please be more specific.";
                    }
                }

            }
        }

        // Step 4: Collect inputs
        if ($step === 'ask_inputs') {
            $docInputs = $state['topics']['generate_documents']['document']['inputs'] ?? [];
            $parsed = $this->parseInputsFromMessage($userMessage, $docInputs);

            foreach ($state['topics']['generate_documents']['document']['inputs'] as &$input) {
                if (isset($parsed[$input['key']])) {
                    $input['value'] = $parsed[$input['key']];
                }
            }
            unset($input);

            $state['topics']['generate_documents']['document']['content'] = array_merge(
                $state['topics']['generate_documents']['document']['content'] ?? [],
                [
                    "or_no" => "",
                    "barangay_id" => "",
                    "issuance_date" => "",
                    "expiration_date" => "",
                    "res_cert_no" => "",
                    "ctc_no" => "",
                    "ctc_date" => ""
                ]
            );

            $this->primeAIRepository->updateSessionState($sessionId, $state);

            return $this->askForInputs($state, $sessionId, $userMessage);
        }


        // Step 5: Options
        if ($step === 'ask_options') {
            return $this->askOptions($state, $sessionId);
        }


        // step 6: Ask option inputs
        if ($step === 'ask_option_inputs') {
            return $this->askForOptionsInput($state, $sessionId, $userMessage);
        }


        // Step 7: Generate document
        if ($step === 'generate_document') {
            return $this->generateDocument($state, $sessionId);
        }

        // reset the state
        $state['topics']['generate_identifications'] = [
            'step' => 'start'
        ];

        $state['active_topic'] = null;

        $this->primeAIRepository->updateSessionState($sessionId, $state);

        return "⚠️ I'm not sure where we are in the document flow. Let's start again.";
    }
}
