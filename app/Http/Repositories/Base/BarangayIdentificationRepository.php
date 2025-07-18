<?php

namespace App\Http\Repositories\Base;

use Carbon\Carbon;
use App\PrimeXDrive;
use App\Models\Building;
use App\Models\Resident;
use App\Models\Establishment;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Auth;
use Endroid\QrCode\Encoding\Encoding;
use App\Models\BarangayIdentification;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Label\Font\OpenSans;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Label\LabelAlignment;
use App\Models\BarangayIdentificationTemplate;

class BarangayIdentificationRepository
{
    use PrimeXDrive;
    private $pdfRepository;

    public function __construct()
    {
        $this->pdfRepository = new PdfRepository();
    }
    public function store($request)
    {
        $template = BarangayIdentificationTemplate::find($request['template_id']);

        if (!$template) {
            return response()->json(['message' => 'Template not found'], 404);
        }

        if ($request->constituent_type === 'resident') {
            $constituent = Resident::findOrFail($request['constituent_id']);
            $constituent_type_id = 1;
        } elseif ($request->constituent_type === 'establishment') {
            $constituent = Establishment::findOrFail($request['constituent_id']);
            $constituent_type_id = 2;
        } elseif ($request->constituent_type === 'buildings') {
            $constituent = Building::findOrFail($request['constituent_id']);
            $constituent_type_id = 3;
        } else {
            return response()->json([
                'message' => 'Invalid constituent provided.',
            ], 422);
        }

        $newIdentification = tenant()->identifications()->create([
            'code' => self::generateCode(tenant(), $template),
            'barangay_profile_id' => tenant('id'),
            'constituent_type_id' => $constituent_type_id,
            'constituent_type' => get_class($constituent),
            'constituent_id' => $request['constituent_id'],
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

        return response()->json([
            'message' => 'Barangay identification created successfully.',
            'identification' => $newIdentification
        ]);
    }

    public function download($request)
    {
        $identification = BarangayIdentification::find($request['identification_id']);

        if (!$identification) {
            return response()->json(['message' => 'Identification not found'], 404);
        }

        $view = $identification->view
            ? $identification->view
            : null;
        if (is_string($view)) {
            $decoded = json_decode($view);
            $view = json_last_error() === JSON_ERROR_NONE ? $decoded : null;
        }

        // Extract index value
        $file = null;

        if (is_array($view) && isset($view['index'])) {
            $file = $view['index'];
        } elseif (is_object($view) && isset($view->index)) {
            $file = $view->index;
        }

        $file = $file ?: 'default';

        $now = now()->format('Y-m-d');

        $filename = $this->pdfRepository->fileName(
            $now,
            $now,
            'kapitan-ph-' . $identification->code,
            '.pdf'
        );

        $url = config('app.doc_verification_url') . '/document/verify/' . $identification->code;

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
            labelText: 'This is the label',
            labelFont: new OpenSans(20),
            labelAlignment: LabelAlignment::Center,
        );


        $qrBase64 = base64_encode($qr->build()->getString());

        $pdf = \PDF::loadView(
            "identifications.{$file}.index",
            [
                'identification' => $identification,
                'qrBase64' => $qrBase64
            ]
        )
            ->setOption('margin-bottom', '0mm')
            ->setOption('margin-top', '0mm')
            ->setOption('margin-right', '0mm')
            ->setOption('margin-left', '0mm');

        $pdfOutput = $pdf->output();

        // ✅ Get size in MB
        $sizeInMB = round(strlen($pdfOutput) / 1048576, 2);

        $savedPath = $this->pdfRepository->export(
            $pdf->output(),
            $filename,
            'pdf/identifications/'
        );

        $this->uploadPDriveFile([
            'folder' => 'templates-approvals-signatures',
            'path' => 'pdf-documents',
            'name' => $filename,
            'size' => $sizeInMB,
            'current_path' => null,
            'mime_type' => 'application/pdf',
        ]);
        return response(
            [
                'path' => getDOAsset($savedPath)
            ],
            200
        );
    }

    public function generateCode($barangay, $template)
    {
        $psgcCode = $barangay->barangay->psgc_code;

        $count = BarangayIdentification::where('barangay_profile_id', tenant()->id)
            ->where('template_type', get_class($template))
            ->where('template_id', $template->id)
            ->count();

        return 'ID-' . $psgcCode . '-' . leadingZeros($count + 1);
    }
}
