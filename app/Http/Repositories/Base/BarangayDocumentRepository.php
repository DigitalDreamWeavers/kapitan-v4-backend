<?php

namespace App\Http\Repositories\Base;
use Carbon\Carbon;
use App\FileStorage;

use App\PrimeXDrive;
use App\Models\Building;
use App\Models\Resident;
use App\Models\Establishment;
use App\Models\BarangayDocument;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Auth;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Label\Font\OpenSans;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Label\LabelAlignment;

class BarangayDocumentRepository
{
    use PrimeXDrive, FileStorage;
    private $pdfRepository;

    public function __construct()
    {
        $this->pdfRepository = new PdfRepository();
    }
    public function store($request)
    {
        if ($request['constituent_type_id'] == 1) {
            return response()->json([
                'message' => 'Invalid constituent type for Barangay Document.'
            ], 400);
        } else if ($request['constituent_type_id'] == 2) {
            $constituent = Resident::find($request['constituent_id']);
        } else if ($request['constituent_type_id'] == 3) {
            $constituent = Establishment::find($request['constituent_id']);
        } else if ($request['constituent_type_id'] == 4) {
            $constituent = Building::find($request['constituent_id']);
        }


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
            'left_signature' => $request['left_signature'],
            'right_signature' => $request['right_signature'],
            'created_by' => Auth::id()
        ]);

        // if ($request->hasFile('left_signature')) {
        //     $this->uploadPDriveFile([
        //         'folder' => 'documents-signatures',
        //         'path' => $newDocument->left_signature,
        //         'name' => $newDocument->code . '-left-signature-' . Carbon::now()->format('Y-m-d_H-i-s'),
        //         'size' => getFileSizeInMB($request, 'left_signature'),
        //         'current_path' => null,
        //         'mime_type' => $request->file('left_signature')->getClientMimeType(),
        //     ]);
        // }

        // if ($request->hasFile('right_signature')) {
        //     $this->uploadPDriveFile([
        //         'folder' => 'documents-signatures',
        //         'path' => $newDocument->right_signature,
        //         'name' => $newDocument->code . '-right-signature-' . Carbon::now()->format('Y-m-d_H-i-s'),
        //         'size' => getFileSizeInMB($request, 'right_signature'),
        //         'current_path' => null,
        //         'mime_type' => $request->file('right_signature')->getClientMimeType(),
        //     ]);
        // }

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


        $url = config('app.doc_verification_url') . '/document/verify/' . $document->code;

        $qr = new Builder(
            writer: new PngWriter(),
            writerOptions: [],
            validateResult: false,
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
            logoResizeToWidth: 50,
            logoPunchoutBackground: true,
            labelFont: new OpenSans(20),
            labelAlignment: LabelAlignment::Center,
        );


        $qrBase64 = base64_encode($qr->build()->getString());

        $content = parseData($document->content);
        $bodyHtml = $content['body'];

        // Count explicit <br> tags
        $brCount = substr_count(strtolower($bodyHtml), '<br');

        // Count block-level tags that force new lines
        $blockTags = ['<p', '<h1', '<h2', '<h3', '<h4', '<h5', '<h6'];
        foreach ($blockTags as $tag) {
            $brCount += substr_count(strtolower($bodyHtml), $tag);
        }

        // Adjust zoom based on total breaks/blocks
        $zoom = $brCount > 17 ? 0.7 : 0.85;

        $pdf = \PDF::loadView(
            "documents.{$file}.index",
            [
                'document' => $document,
                'qrBase64' => $qrBase64
            ]
        )
            ->setPaper('A4')
            ->setOption('zoom', $zoom)
            ->setOption('margin-bottom', '0mm')
            ->setOption('margin-top', '0mm')
            ->setOption('margin-right', '0mm')
            ->setOption('margin-left', '0mm')
            ->setOption('background', true);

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
            'path' => getDOAsset($savedPath),
        ], 200);
    }


    public function generateCode($template)
    {
        $psgcCode = tenant()->barangay->psgc_code;

        $count = BarangayDocument::where('barangay_profile_id', tenant()->id)
            ->where('template_type', get_class($template))
            ->where('template_id', $template->id)
            ->withTrashed()
            ->count();

        return substr($template->name, 0, 3) . '-' . $psgcCode . '-' . leadingZeros($count + 1);
    }
}
