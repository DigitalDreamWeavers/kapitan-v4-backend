<?php

namespace App\Http\Repositories\Base;

use App\Models\BarangayIdentification;
use Carbon\Carbon;
use App\FileStorage;
use App\PrimeXDrive;
use App\Models\Resident;
use App\Models\BarangayIdentificationTemplate;

class BarangayIdentificationTemplateRepository
{
    use FileStorage, PrimeXDrive;
    public function store($request)
    {
        $newTemplate = tenant()->identificationTemplates()->create([
            'barangay_profile_id' => tenant('id'),
            'constituent_type_id' => $request['constituent_type_id'],
            'code' => self::generateCode(tenant()),
            'name' => strtoupper($request['name']),
            'description' => $request['description'],
            'view' => $request['view'],
            'options' => $request['options'],
            'approvals' => [
                'name' => $request['approvals']['name'] ?? '',
                'position' => $request['approvals']['position'] ?? '',
                'signature' => $this->saveFileAndPhoto(
                    'template/approvals/signature',
                    $request,
                    'approvals.signature'
                ),
            ],
        ]);

        if ($request->hasFile('approvals.signature')) {
            $this->uploadPDriveFile([
                'folder' => 'templates-approvals-signatures',
                'path' => $newTemplate->approvals['signature'],
                'name' => $newTemplate->approvals['name'] . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                'size' => getFileSizeInMB($request, 'approvals.signature'),
                'current_path' => null,
                'mime_type' => 'image/png',
            ]);
        }

        return response()->json([
            'message' => 'Barangay identification template created successfully.',
            'template' => $newTemplate
        ]);
    }

    public function update(BarangayIdentificationTemplate $template, $request)
    {
        $currentApprovalSignature = $template->approvals['signature'] ?? null;

        $template->update([
            'constituent_type_id' => $request['constituent_type_id'],
            'name' => strtoupper($request['name']),
            'description' => $request['description'],
            'view' => $request['view'],
            'options' => $request['options'],
            'approvals' => [
                'name' => $request['approvals']['name'] ?? '',
                'position' => $request['approvals']['position'] ?? '',
                'signature' => $this->updateFileAndPhoto(
                    $request,
                    $template->approvals['signature'],
                    'template/approvals/signature',
                    'approvals.signature'
                ),
            ],
        ]);

        if ($request->hasFile('approvals.signature')) {
            $this->uploadPDriveFile([
                'folder' => 'templates-approvals-signatures',
                'path' => $template->approvals['signature'],
                'name' => $template->approvals['name'] . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                'size' => getFileSizeInMB($request, 'approvals.signature'),
                'current_path' => $currentApprovalSignature,
                'mime_type' => 'image/png',
            ]);
        }

        return response()->json([
            'message' => 'Barangay identification template updated successfully.',
            'template' => $template
        ]);
    }

    public function generateCode($profile)
    {
        $psgcCode = $profile->barangay->psgc_code;

        $count = BarangayIdentificationTemplate::where('barangay_profile_id', $profile->id)
            ->withTrashed()
            ->count();

        return 'BRGY' . $psgcCode . '-ID' . leadingZeros($count + 1);
    }

    public function download($id, $residentId)
    {
        $template = BarangayIdentificationTemplate::find($id);

        if (!$template) {
            return response()->json(['message' => 'Template not found'], 404);
        }

        $resident = Resident::find($residentId);

        if (!$resident) {
            return response()->json(['message' => 'Resident not found'], 404);
        }
    }

    public function edit($id)
    {
        $template = BarangayIdentificationTemplate::find($id);

        if (!$template) {
            return response()->json(['message' => 'Template not found'], 404);
        }

        return response()->json([
            'id' => $template->id,
            'constituent_type_id' => $template->constituent_type_id,
            'name' => $template->name,
            'description' => $template->description,
            'view' => $template->view,
            'options' => $template->options,
            'approvals' => [
                'name' => $template->approvals['name'] ?? '',
                'position' => $template->approvals['position'] ?? '',
                'signature' => $template->approvals['signature'] ? getDOAsset($template->approvals['signature']) : null,
            ],
        ]);
    }

    public function preview($id)
    {
        $template = BarangayIdentificationTemplate::find($id);

        if (!$template) {
            return response()->json(['message' => 'Template not found'], 404);
        }

        $identification = BarangayIdentification::where('template_id', $template->id)->first();

        if (!$identification) {
            return response()->json(['message' => 'No generated sample cant preview.'], 404);
        }

        $resident = Resident::first();

        return response()->json([
            'id' => $template->id,
            'name' => $template->name,
            'description' => $template->description,
            'html' => view('identifications.' . $template->view['index'] . '.index', compact('identification', 'resident'))->render(),
        ]);
    }
}
