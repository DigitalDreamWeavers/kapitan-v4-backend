<?php

namespace App\Http\Repositories\Base;

use Carbon\Carbon;
use App\FileStorage;
use App\PrimeXDrive;
use App\Models\DocumentType;
use App\Models\BarangayDocument;
use App\Models\BarangayTemplate;
use Illuminate\Support\Facades\Auth;

class BarangayDocumentTemplateRepository
{
    use PrimeXDrive, FileStorage;
    public function store($request)
    {
        $newTemplate = tenant()->templates()->create([
            'code' => self::generateCode(),
            'constituent_type_id' => $request['constituent_type_id'],
            'name' => strtoupper($request['name']),
            'description' => $request['description'],
            'view' => $request['view'],
            'options' => $request['options'],
            'content' => $request['content'],
            'inputs' => $request['inputs'],
            'tables' => $request['tables'],
            'approvals' => $request['approvals'],
            'left_signature' => $this->saveFileAndPhoto(
                'document/signature/left',
                $request,
                'left_signature'
            ),
            'right_signature' => $this->saveFileAndPhoto(
                'document/signature/right',
                $request,
                'right_signature'
            ),
            'created_by' => Auth::id()
        ]);

        if ($request->hasFile('left_signature')) {
            $this->uploadPDriveFile([
                'folder' => 'documents-signatures',
                'path' => $newTemplate->left_signature,
                'name' => $newTemplate->code . '-left-signature-' . Carbon::now()->format('Y-m-d_H-i-s'),
                'size' => getFileSizeInMB($request, 'left_signature'),
                'current_path' => null,
                'mime_type' => $request->file('left_signature')->getClientMimeType(),
            ]);
        }

        if ($request->hasFile('right_signature')) {
            $this->uploadPDriveFile([
                'folder' => 'documents-signatures',
                'path' => $newTemplate->right_signature,
                'name' => $newTemplate->code . '-right-signature-' . Carbon::now()->format('Y-m-d_H-i-s'),
                'size' => getFileSizeInMB($request, 'right_signature'),
                'current_path' => null,
                'mime_type' => $request->file('right_signature')->getClientMimeType(),
            ]);
        }
        return response()->json([
            'message' => 'Barangay document template created successfully.',
            'template' => $newTemplate
        ]);
    }

    public function update(BarangayTemplate $template, $request)
    {
        $currentRightSignature = $template->right_signature;
        $currentLeftSignature = $template->left_signature;
        $template->update([
            'constituent_type_id' => $request['constituent_type_id'],
            'name' => strtoupper($request['name']),
            'description' => $request['description'],
            'view' => $request['view'],
            'options' => $request['options'],
            'content' => $request['content'],
            'inputs' => $request['inputs'],
            'tables' => $request['tables'],
            'approvals' => $request['approvals'],
            'left_signature' => $request->hasFile('left_signature') ? $this->updateFileAndPhoto(
                $request,
                $template->left_signature,
                'document/signature/left',
                'left_signature'
            ) : null,
            'right_signature' => $request->hasFile('right_signature') ? $this->updateFileAndPhoto(
                $request,
                $template->right_signature,
                'document/signature/right',
                'right_signature'
            ) : null,
            'updated_by' => Auth::id()
        ]);

        if ($request->hasFile('left_signature')) {
            $this->uploadPDriveFile([
                'folder' => 'documents-signatures',
                'path' => $template->left_signature,
                'name' => $template->code . '-left-signature-' . Carbon::now()->format('Y-m-d_H-i-s'),
                'size' => getFileSizeInMB($request, 'left_signature'),
                'current_path' => $currentLeftSignature,
                'mime_type' => $request->file('left_signature')->getClientMimeType(),
            ]);
        }

        if ($request->hasFile('right_signature')) {
            $this->uploadPDriveFile([
                'folder' => 'documents-signatures',
                'path' => $template->right_signature,
                'name' => $template->code . '-right-signature-' . Carbon::now()->format('Y-m-d_H-i-s'),
                'size' => getFileSizeInMB($request, 'right_signature'),
                'current_path' => $currentRightSignature,
                'mime_type' => $request->file('right_signature')->getClientMimeType(),
            ]);
        }

        return response()->json([
            'message' => 'Barangay document template updated successfully.',
            'template' => $template
        ]);
    }

    public function generateCode()
    {
        $psgcCode = tenant()->barangay->psgc_code;

        $count = BarangayTemplate::where('barangay_profile_id', tenant()->id)
            ->withTrashed()
            ->count();

        return 'BRGY' . $psgcCode . '-TMP' . leadingZeros($count + 1);
    }

    public function show($id)
    {
        $template = BarangayTemplate::find($id);

        if (!$template) {
            return response()->json([
                'message' => 'Barangay template not found.'
            ], 404);
        }

        return response()->json([
            'id' => $template->id,
            'code' => $template->code,
            'constituent_type_id' => $template->constituent_type_id,
            'name' => $template->name,
            'description' => $template->description,
            'created_at' => $template->created_at->toDateTimeString(),
            'updated_at' => $template->updated_at ? $template->updated_at->toDateTimeString() : $template->created_at->toDateTimeString(),
            'view' => $this->parseData($template->view),
            'options' => $this->parseData($template->options),
            'content' => $this->parseData($template->content),
            'inputs' => $this->parseData($template->inputs),
            'tables' => $this->parseData($template->tables),
            'approvals' => $this->parseData($template->approvals),
            'left_signature' => $template->left_signature ? getDOAsset($template->left_signature) : null,
            'right_signature' => $template->right_signature ? getDOAsset($template->right_signature) : null,
        ]);
    }

    private function parseData($data)
    {
        $toParsed = $data;

        // If it's a string, try to decode JSON
        if (is_string($toParsed)) {
            $decoded = json_decode($toParsed, true);
            $toParsed = is_array($decoded) ? $decoded : [];
        }

        return $toParsed;
    }
}
