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
