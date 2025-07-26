<?php

namespace App\Http\Repositories\Base;

use App\Models\BarangayCaseTemplate;

class BarangayCaseTemplateRepository
{
    public function store($request)
    {
        $newTemplate = BarangayCaseTemplate::create([
            'barangay_profile_id' => tenant()->id,
            'code' => $this->generateCode(),
            'case_level' => $request['case_level'],
            'name' => strtoupper($request['name']),
            'description' => $request['description'],
            'view' => $request['view'],
            'options' => $request['options'],
            'content' => $request['content'],
            'inputs' => $request['inputs'],
            'tables' => $request['tables'],
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'message' => 'Barangay case template created successfully.',
            'template' => $newTemplate
        ]);
    }

    public function update(BarangayCaseTemplate $template, $request)
    {
        $template->update([
            'case_level' => $request['case_level'],
            'name' => strtoupper($request['name']),
            'description' => $request['description'],
            'view' => $request['view'],
            'options' => $request['options'],
            'content' => $request['content'],
            'inputs' => $request['inputs'],
            'tables' => $request['tables'],
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'message' => 'Barangay case template updated successfully.',
            'template' => $template
        ]);
    }

    private function generateCode()
    {
        $psgcCode = tenant()->barangay->psgc_code;

        $count = BarangayCaseTemplate::where('barangay_profile_id', tenant()->id)
            ->withTrashed()
            ->count();

        return 'BRGY' . $psgcCode . '-CSTMP' . leadingZeros($count + 1);
    }

    public function show($id)
    {
        $template = BarangayCaseTemplate::find($id);

        if (!$template) {
            return response()->json([
                'message' => 'Barangay case template not found.'
            ], 404);
        }

        return response()->json(
            [
                'id' => $template->id,
                'code' => $template->code,
                'case_level' => $template->case_level,
                'name' => $template->name,
                'description' => $template->description,
                'created_at' => $template->created_at->toDateTimeString(),
                'updated_at' => $template->updated_at ? $template->updated_at->toDateTimeString() : $template->created_at->toDateTimeString(),
                'view' => parseData($template->view),
                'options' => parseData($template->options),
                'content' => parseData($template->content),
                'inputs' => parseData($template->inputs),
                'tables' => parseData($template->tables),
            ]
        );
    }
}
