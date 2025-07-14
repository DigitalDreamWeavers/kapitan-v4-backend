<?php

namespace App\Http\Repositories\Base;

use App\Models\BarangayDocument;
use App\Models\BarangayTemplate;
use App\Models\DocumentType;
use Illuminate\Support\Facades\Auth;

class BarangayDocumentTemplateRepository
{
    public function store($request)
    {
        $newTemplate = tenant()->templates()->create([
            'code' => self::generateCode(),
            'constituent_type_id' => $request['constituent_type_id'],
            'name' => strtoupper($request['name']),
            'description' => $request['description'],
            'view' => $request['view']
                ? json_encode($request['view'])
                : null,
            'options' => $request['options']
                ? json_encode($request['options'])
                : null,
            'content' => $request['content']
                ? json_encode($request['content'])
                : null,
            'inputs' => $request['inputs']
                ? json_encode($request['inputs'])
                : null,
            'tables' => $request['tables']
                ? json_encode($request['tables'])
                : null,
            'approvals' => $request['approvals']
                ? json_encode($request['approvals'])
                : null,
            'created_by' => Auth::id()
        ]);
        return response()->json([
            'message' => 'Barangay document template created successfully.',
            'template' => $newTemplate
        ]);
    }

    public function update(BarangayTemplate $template, $request)
    {
        $template->update([
            'constituent_type_id' => $request['constituent_type_id'],
            'name' => strtoupper($request['name']),
            'description' => $request['description'],
            'view' => $request['view']
                ? json_encode($request['view'])
                : null,
            'options' => $request['options']
                ? json_encode($request['options'])
                : null,
            'content' => $request['content']
                ? json_encode($request['content'])
                : null,
            'inputs' => $request['inputs']
                ? json_encode($request['inputs'])
                : null,
            'tables' => $request['tables']
                ? json_encode($request['tables'])
                : null,
            'approvals' => $request['approvals']
                ? json_encode($request['approvals'])
                : null,
            'updated_by' => Auth::id()
        ]);

        return response()->json([
            'message' => 'Barangay document template updated successfully.',
            'template' => $template
        ]);
    }

    public function generateCode()
    {
        $psgcCode = tenant()->barangay->psgc_code;

        $count = BarangayTemplate::where('barangay_profile_id', tenant()->id)->count();

        return 'BRGY' . $psgcCode . '-TMP' . leadingZeros($count + 1);
    }

    public function docTypes()
    {
        $docTypes = DocumentType::all();

        return response()->json(
            $docTypes->map(function ($docType) {
                return [
                    'id' => $docType->id,
                    'code' => $docType->code,
                    'constituent_type' => [
                        'id' => $docType->constituent_type_id,
                        'name' => $docType->constituentTypes[$docType->constituent_type_id]
                    ],
                    'name' => $docType->name,
                    'description' => $docType->description,
                    'created_at' => $docType->created_at->toDateTimeString(),
                    'updated_at' => $docType->updated_at ? $docType->updated_at->toDateTimeString() : $docType->created_at->toDateTimeString(),
                    'view' => $docType->view,
                    'options' => $docType->options,
                    'content' => $docType->content,
                    'inputs' => $docType->inputs,
                    'tables' => $docType->tables,
                    'approvals' => $docType->approvals,
                    'left_signature' => $docType->left_signature,
                    'right_signature' => $docType->right_signature,
                ];
            })
        );
    }

    public function officials()
    {
        $officials = tenant()->officials;

        return response()->json(
            $officials->map(function ($official) {
                return [
                    'id' => $official->id,
                    'name' => trim(($official->prefix ?? '') . ' ' . $official->name),
                    'position' => $official->position->name,
                    'order_no' => $official->order_no,
                ];
            })
        );
    }

    public function accounts()
    {
        $accounts = tenant()->profiles;

        return response()->json($accounts->map(function ($account) {
            return [
                'id' => $account->id,
                'name' => $account->fullName(),
                'role' => $account->user->role->name,
            ];
        }));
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
            'view' => $template->view ? json_decode($template->view, true) : null,
            'options' => $template->options ? json_decode($template->options, true) : null,
            'content' => $template->content ? json_decode($template->content, true) : null,
            'inputs' => $template->inputs ? json_decode($template->inputs, true) : null,
            'tables' => $template->tables ? json_decode($template->tables, true) : null,
            'approvals' => $template->approvals ? json_decode($template->approvals, true) : null,
            'left_signature' => $template->left_signature,
            'right_signature' => $template->right_signature,
        ]);
    }
}
