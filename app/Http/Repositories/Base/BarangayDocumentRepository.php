<?php

namespace App\Http\Repositories\Base;

use App\Models\Building;
use App\Models\Resident;
use App\Models\Establishment;
use App\Models\BarangayDocument;
use App\PrimeXDrive;
use Illuminate\Support\Facades\Auth;

class BarangayDocumentRepository
{
    use PrimeXDrive;
    private $pdfRepository;

    public function __construct()
    {
        $this->pdfRepository = new PdfRepository();
    }
    public function store($request)
    {
        $constituent = Resident::find($request['constituent_id']);

        $template = tenant()->templates()->find($request['template_id']);

        $newDocument = tenant()->documents()->create([
            'code' => self::generateCode($template),
            'constituent_type_id' => $request['constituent_type_id'],
            'constituent_type' => get_class($constituent),
            'constituent_id' => $constituent->id,
            'template_type' => get_class($template),
            'template_id' => $template->id,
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
            'left_signature' => !$request['left_signature_for_upload']
                ? $template->left_signature
                : null,
            'right_signature' => !$request['right_signature_for_upload']
                ? $template->right_signature
                : null,
            'created_by' => Auth::id()
        ]);

        return response()->json([
            'message' => 'Barangay document created successfully.',
            'document' => $newDocument
        ]);
    }

    public function download($id)
    {
        $document = tenant()->documents()->find($id);

        if (!$document) {
            return response()->json(['message' => 'Document not found.'], 404);
        }

        $view = json_decode($document->view);

        $file = property_exists($view, 'index') ? $view->index : 'default';

        $now = now()->format('Y-m-d');

        $filename = $this->pdfRepository->fileName(
            $now,
            $now,
            'bcmp-' . $document->code,
            '.pdf'
        );

        $pdf = \PDF::loadView(
            "documents.{$file}.index",
            [
                'document' => $document,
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
            'pdf/documents/'
        );

        $this->uploadPDriveFile([
            'folder' => 'pdf-documents',
            'path' => $savedPath,
            'name' => $filename,
            'size' => $sizeInMB,
            'current_path' => null,
            'mime_type' => 'application/pdf',
        ]);

        return response([
            'path' => $savedPath,
        ], 200);
    }


    public function generateCode($template)
    {
        $psgcCode = tenant()->barangay->psgc_code;

        $count = BarangayDocument::where('barangay_profile_id', tenant()->id)
            ->where('template_type', get_class($template))
            ->where('template_id', $template->id)
            ->count();

        return substr($template->name, 0, 3) . '-' . $psgcCode . '-' . leadingZeros($count + 1);
    }
}
