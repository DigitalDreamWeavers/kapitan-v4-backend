<?php

namespace App\Http\Repositories\Base;

use App\Models\BarangayCaseTemplate;

class BarangayCaseTemplateRepository
{
    public function store($request)
    {
        $newTemplate = BarangayCaseTemplate::create([
            'code' => $this->generateCode(),
            'case_level' => $request['case_level'],
            'name' => strtoupper($request['name']),
            'description' => $request['description'],
            'view' => $request['view'],
            'options' => $request['options'],
            'content' => $request['content'],
            'inputs' => $request['inputs'],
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
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'message' => 'Barangay case template updated successfully.',
            'template' => $template
        ]);
    }

    private function generateCode()
    {
        $psgcCode = tenant()->barangay_id->psgc_code;

        $count = BarangayCaseTemplate::where('barangay_profile_id', tenant()->id)
            ->withTrashed()
            ->count();

        return 'BRGY' . $psgcCode . '-CSTMP' . leadingZeros($count + 1);
    }
}
