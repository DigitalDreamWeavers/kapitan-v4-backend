<?php

namespace App\Http\Repositories\Base;

use App\Models\BarangayCaseDocument;
use App\PrimeXDrive;

class BarangayCaseDocumentRepository
{
    use PrimeXDrive;
    private $pdfRepository;

    public function __construct()
    {
        $this->pdfRepository = new PdfRepository();
    }
    public function store($request)
    {
        $newCaseDocument = BarangayCaseDocument::create([
            'barangay_profile_id' => tenant()->id,
            'code' => $this->generateCode(),
            'name' => strtoupper($request['name']),
            'barangay_case_id' => $request['barangay_case_id'],
            'case_level' => $request['case_level'],
            'view' => $request['view'],
            'options' => $request['options'],
            'content' => $request['content'],
            'inputs' => $request['inputs'],
            'tables' => $request['tables'],
            'committees' => $request['committees'],
            'created_by' => auth()->id(),
        ]);

        return response()->json([
            'message' => 'Barangay case document created successfully.',
            'document' => $newCaseDocument
        ]);
    }

    private function generateCode()
    {
        $psgcCode = tenant()->barangay->psgc_code;

        $count = BarangayCaseDocument::where('barangay_profile_id', tenant()->id)
            ->withTrashed()
            ->count();

        return 'CSD-' . $psgcCode . '-' . leadingZeros($count + 1);
    }

    public function download($id)
    {
        $caseDocument = tenant()->caseDocuments()->find($id);

        if (!$caseDocument) {
            return response()->json([
                'message' => 'Barangay case document not found.'
            ], 404);
        }

        $case = $caseDocument->case;

        if (!$case) {
            return response()->json([
                'message' => 'Barangay case not found.'
            ], 404);
        }

        $view = parseData($caseDocument->view);

        $file = $view['index'] ?? 'default';

        $now = now()->format('Y-m-d');

        $filename = $this->pdfRepository->fileName(
            $now,
            $now,
            'bcmp-case-' . $case->case_no . '-' . strtolower($case->case_level) . '-' . strtolower($case->case_type),
            '.pdf'
        );

        $pdf = \PDF::loadView(
            "cases.{$file}.index",
            [
                'case' => $case,
                'caseDocument' => $caseDocument
            ]
        )
            ->setOption('margin-bottom', '0mm')
            ->setOption('margin-top', '0mm')
            ->setOption('margin-right', '0mm')
            ->setOption('margin-left', '0mm');

        $pdfOutput = $pdf->output();

        // ✅ Get size in MB
        $sizeInMB = round(strlen($pdfOutput) / 1048576, 2); // 1 MB = 1024 * 1024 = 1048576 bytes

        $savedPath = $this->pdfRepository->export(
            $pdfOutput,
            $filename,
            'pdf/cases/'
        );

        $this->uploadPDriveFile([
            'folder' => 'pdf-case-documents',
            'path' => $savedPath,
            'name' => $filename,
            'size' => $sizeInMB,
            'current_path' => null,
            'mime_type' => 'application/pdf',
        ]);

        return response([
            'path' => getDOAsset($savedPath),
        ], 200);
    }
}
