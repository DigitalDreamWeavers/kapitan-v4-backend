<?php

namespace App\Http\Repositories\PrimeAI;

use App\Models\Resident;
use App\Models\BarangayPersonnel;
use Illuminate\Support\Facades\Auth;
use App\Models\BarangayIdentificationTemplate;
use App\Http\Repositories\PrimeAI\PrimeAIRepository;
use App\Http\Repositories\Base\BarangayIdentificationRepository;

class BarangayIdentificationAIRepository
{
    private $primeAIRepository;
    private $barangayIdentificationRepository;

    public function __construct()
    {
        $this->primeAIRepository = new PrimeAIRepository();
        $this->barangayIdentificationRepository = new BarangayIdentificationRepository();
    }

    public function generateIdentification($state, $sessionId)
    {
        $template = tenant()->identificationTemplates()->find($state['topics']['generate_identifications']['document']['id']);

        if ($state['topics']['generate_identifications']['constituent_type']['id'] == 1) {
            $constituent = Resident::findOrFail($state['topics']['generate_identifications']['constituent']['id']);
            $constituent_type_id = 1;
        } elseif ($state['topics']['generate_identifications']['constituent_type']['id'] == 2) {
            $constituent = BarangayPersonnel::findOrFail($state['topics']['generate_identifications']['constituent']['id']);
            $constituent_type_id = 2;
        }

        $newIdentification = tenant()->identifications()->create([
            'code' => $this->barangayIdentificationRepository->generateCode(tenant(), $template),
            'barangay_profile_id' => tenant('id'),
            'constituent_type_id' => $constituent_type_id,
            'constituent_type' => get_class($constituent),
            'constituent_id' => $constituent->id,
            'template_type' => get_class($template),
            'template_id' => $template->id,
            'view' => $template->view,
            'options' => $template->options,
            'content' => [
                'title' => 'BARANGAY IDENTIFICATION',
                'salutation' => null,
                'body' => null
            ],
            'approvals' => $template->approvals,
            'left_signature' => $template->left_signature,
            'right_signature' => $template->right_signature,
            'created_by' => Auth::id() ?: 1
        ]);

        $pdfFile = $this->barangayIdentificationRepository->download([
            'identification_id' => $newIdentification->id
        ]);

        $pdfData = json_decode($pdfFile->content(), true);

        // reset the state
        $state['topics']['generate_identifications'] = [
            'step' => 'start'
        ];

        $state['active_topic'] = null;

        $this->primeAIRepository->updateSessionState($sessionId, $state);

        return response()->json([
            'reply' => "✅ Identification card generated: " . (
                isset($pdfData['path']) && $pdfData['path']
                ? "<a href=\"{$pdfData['path']}\" target=\"_blank\" class=\"text-blue-600 underline\">Click here</a>"
                : 'No path found'
            )
        ]);
    }

    protected function formatConstituentName($c, string $type): string
    {
        switch ($type) {
            case 'resident':
                return "{$c->first_name} {$c->last_name}";

            case 'personnel':
                return "{$c->name}";

            default:
                return (string) $c->id;
        }
    }

    protected function handleConstituentSelection($constituent, $type, &$state, $sessionId)
    {
        $name = $this->formatConstituentName($constituent, $type);

        $state['topics']['generate_identifications']['constituent'] = [
            'id' => $constituent->id,
            'name' => $name
        ];
        $state['topics']['generate_identifications']['inputs'] = [];
        $state['topics']['generate_identifications']['step'] = 'generate_identification';
        unset($state['topics']['generate_identifications']['substep']);

        $this->primeAIRepository->updateSessionState($sessionId, $state);

        return $this->generateIdentification($state, $sessionId);

    }
    public function handleIdentificationTopic(string $userMessage, array $state, string $sessionId)
    {
        $step = $state['topics']['generate_identifications']['step'];

        // Step 0: Greeting / Start
        if ($step === 'start') {
            $state['topics']['generate_identifications']['step'] = 'ask_constituent_type';
            $this->primeAIRepository->updateSessionState($sessionId, $state);

            return response()->json([
                'reply' => "👋 Hello! who will be the constituent for the identification? (e.g., Resident, Personnel)"
            ]);
        }

        if ($step === 'ask_constituent_type') {
            $constituentTypes = [
                1 => ['resident', 'residents'],
                2 => ['personnel', 'personnels']
            ];

            foreach ($constituentTypes as $id => $names) {
                foreach ($names as $name) {
                    if (stripos($userMessage, $name) !== false) {
                        $state['topics']['generate_identifications']['constituent_type'] = [
                            'id' => $id,
                            'name' => ucfirst($name)
                        ];
                        $state['topics']['generate_identifications']['step'] = 'ask_template';
                        $this->primeAIRepository->updateSessionState($sessionId, $state);

                        $templates = BarangayIdentificationTemplate::where('constituent_type_id', $id)->get();

                        if ($templates->isEmpty()) {
                            return response()->json([
                                'reply' => "I couldn't find any identification templates for {$state['topics']['generate_identifications']['constituent_type']['name']}. Please check with your admin."
                            ]);
                        }

                        $names = $templates->pluck('name')->implode(', ');

                        return response()->json([
                            'reply' => "Great! What identification template do you want to generate for this {$state['topics']['generate_identifications']['constituent_type']['name']}? Here are the available documents: {$names}."
                        ]);
                    }
                }
            }
        }

        if ($step === 'ask_template') {
            $cleanInput = strtolower(trim(preg_replace('/\s+/', ' ', $this->primeAIRepository->cleanInput($userMessage))));

            // Step 1: Exact match ignoring case and extra spaces
            $templates = BarangayIdentificationTemplate::all()
                ->where('constituent_type_id', $state['topics']['generate_identifications']['constituent_type']['id'])
                ->filter(function ($t) use ($cleanInput) {
                    $normalized = strtolower(trim(preg_replace('/\s+/', ' ', $t->name)));
                    return $normalized === $cleanInput;
                });


            // Step 2: Fallback to partial match (space-insensitive)
            if ($templates->isEmpty()) {
                $templates = BarangayIdentificationTemplate::whereRaw(
                    "LOWER(REGEXP_REPLACE(name, '\\s+', ' ')) LIKE ?",
                    ["%{$cleanInput}%"]
                )
                    ->where('constituent_type_id', $state['topics']['generate_identifications']['constituent_type']['id'])
                    ->get();
            }

            if ($templates->count() === 1) {
                $document = $templates->first();
                $state['topics']['generate_identifications']['document'] = $document->toArray();
                $state['topics']['generate_identifications']['step'] = 'ask_constituent';

                $this->primeAIRepository->updateSessionState($sessionId, $state);

                return $this->handleIdentificationTopic($userMessage, $state, $sessionId);
            } elseif ($templates->count() > 1) {
                $names = $templates->pluck('name')->implode(', ');
                return response()->json([
                    'reply' => "I found multiple templates: {$names}. Please be more specific."
                ]);
            }

            return response()->json([
                'reply' => "I couldn't find a matching template. Please provide a valid identification template name."
            ]);
        }

        if ($step === 'ask_constituent') {
            $typeId = $state['topics']['generate_identifications']['constituent_type']['id'];

            $substep = $state['topics']['generate_identifications']['substep'] ?? 'ask_owner';

            if ($substep == 'ask_owner') {
                $state['topics']['generate_identifications']['substep'] = 'filter_by_name';

                $this->primeAIRepository->updateSessionState($sessionId, $state);

                return response()->json([
                    'reply' => "To whom is this identification addressed? " .
                        ($typeId == 1
                            ? "Please provide the full name of the resident. (First name Middle name Last name)"
                            : "Please provide the full name of the personnel"
                        )
                ]);

            }

            if ($substep == 'filter_by_name') {
                $search = $this->primeAIRepository->cleanInput($userMessage);

                if ($typeId == 1) {
                    $constituents = Resident::whereRaw(
                        "CONCAT(first_name, ' ', COALESCE(middle_name, ''), ' ', last_name) LIKE ?",
                        ["%{$search}%"]
                    )->get();
                } elseif ($typeId == 2) {
                    $constituents = BarangayPersonnel::whereRaw(
                        "LOWER(name) LIKE ?",
                        ["%{$search}%"]
                    )->get();
                }

                if ($constituents->isEmpty()) {
                    return response()->json([
                        'reply' => "I couldn't find any " . ($typeId == 1 ? "residents" : "personnels") . " with the name **{$userMessage}**. Please provide a valid name."
                    ]);
                }

                if ($constituents->count() === 1) {
                    $constituent = $constituents->first();
                    return $this->handleConstituentSelection($constituent, $typeId == 1 ? 'resident' : 'personnel', $state, $sessionId);
                } elseif ($constituents->count() > 1) {
                    $names = $constituents
                        ->take(10) // only take first 10
                        ->map(fn($c) => trim(
                            $typeId == 1
                            ? "{$c->first_name} " . ($c->middle_name ? "{$c->middle_name} " : '') . "{$c->last_name}"
                            : "{$c->name}"
                        ))
                        ->implode(', ');

                    if ($constituents->count() > 10) {
                        $names .= ', ...';
                    }

                    return response()->json([
                        'reply' => "I found multiple residents with the name: {$names}. Please be more specific."
                    ]);
                }

            }
        }

        if ($step === 'generate_identification') {
            return $this->generateIdentification($state, $sessionId);
        }

        // reset the state
        $state['topics']['generate_identifications'] = [
            'step' => 'start'
        ];

        $state['active_topic'] = null;

        $this->primeAIRepository->updateSessionState($sessionId, $state);

        return response()->json([
            'reply' => "⚠️ I'm not sure where we are in the identification flow. Let's start again."
        ]);
    }
}
