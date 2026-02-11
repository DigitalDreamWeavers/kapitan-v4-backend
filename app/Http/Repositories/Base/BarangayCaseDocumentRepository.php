<?php

namespace App\Http\Repositories\Base;

use App\Models\BarangayCaseDocument;
use App\Models\BarangayCaseTemplate;

class BarangayCaseDocumentRepository
{
    protected $pdfRepository;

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
            ->count();

        $count = $count + 1;

        return $psgcCode . '-CSTMP' . str_pad($count, 5, '0', STR_PAD_LEFT);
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

        // Map case levels to view folder names
        $viewMapping = [
            'mediation proceeding' => 'default',
            'conciliation proceeding' => 'default',
            'arbitration proceeding' => 'default',
            'cba' => 'default',
            'report' => 'default',
            'default' => 'default',
        ];
        
        $caseLevel = strtolower($case->case_level);
        $file = $viewMapping[$caseLevel] ?? 'default';

        $now = now()->format('Y-m-d');
        
        // Check if this is a special template that needs custom filename
        $docName = $caseDocument->name ?? '';
        $isNatureOfCases = stripos($docName, 'nature of cases') !== false || 
                           stripos($docName, 'actions taken') !== false;
        
        if ($isNatureOfCases) {
            $filenameBase = 'NATURE-OF-CASES-AND-ACTIONS-TAKEN';
        } else {
            $filenameBase = 'bcmp-case-' . $case->case_no . '-' . strtolower($case->case_level) . '-' . strtolower($case->case_type);
        }

        $filename = $this->pdfRepository->fileName(
            $now,
            $now,
            $filenameBase,
            '.pdf'
        );

        // Strict template detection using template id first, then signals.
        $docName = strtoupper(trim((string) ($caseDocument->name ?? '')));
        $viewDataRaw = $caseDocument->view ? parseData($caseDocument->view) : [];
        $selectedTemplateId = (int) ($viewDataRaw['selected_template_id'] ?? 0);
        $selectedTemplateName = '';
        if ($selectedTemplateId > 0) {
            $selectedTemplate = BarangayCaseTemplate::query()->find($selectedTemplateId);
            $selectedTemplateName = strtoupper(trim((string) ($selectedTemplate->name ?? '')));
        }
        $viewIndex = strtoupper((string) ($viewDataRaw['index'] ?? ''));
        $viewContent = strtoupper((string) ($viewDataRaw['content'] ?? ''));
        $viewHeader = strtoupper((string) ($viewDataRaw['header'] ?? ''));
        $signals = implode(' ', [$selectedTemplateName, $docName, $viewIndex, $viewContent, $viewHeader]);

        $templateType = 'default';
        if (strpos($signals, 'NATURE OF CASES') !== false || strpos($signals, 'ACTIONS TAKEN') !== false) {
            $templateType = 'nature_of_cases';
        } elseif (strpos($signals, 'BLOTTER') !== false) {
            $templateType = 'blotter_sheet';
        } elseif (strpos($signals, 'LUPON ATTENDANCE') !== false) {
            $templateType = 'lupon_attendance';
        } elseif (strpos($signals, 'MONTHLY TRANSMITTAL') !== false || strpos($signals, 'TRANSMITTAL REPORT') !== false) {
            $templateType = 'monthly_transmittal_reports';
        } elseif (strpos($signals, 'NOTICE OF HEARING') !== false && strpos($signals, 'MEDIATION') !== false) {
            $templateType = 'notice_hearing_mediation';
        } elseif (
            strpos($signals, 'CONCILIATION') !== false ||
            strpos($signals, 'CONCILLIATION') !== false ||
            strpos($signals, 'CERTIFICATE OF APPEARANCE') !== false
        ) {
            $templateType = 'conciliation';
        } elseif (strpos($signals, 'MEDIATION') !== false) {
            $templateType = 'mediation';
        } else {
            $caseLevelUpper = strtoupper((string) ($case->case_level ?? ''));
            if ($caseLevelUpper === 'CONCILIATION') {
                $templateType = 'conciliation';
            } elseif ($caseLevelUpper === 'MEDIATION') {
                $templateType = 'mediation';
            }
        }
        
        // Check if this is Barangay Tambo
        $brgyName = tenant()->barangay->name ?? '';
        $isTambo = stripos($brgyName, 'tambo') !== false || stripos($brgyName, 'tmb') !== false;
        
        // Determine which template to use - pass to index.blade.php
        $forcedTemplateView = null;
        if ($isTambo) {
            switch ($templateType) {
                case 'nature_of_cases':
                    $forcedTemplateView = 'cases.default.tambo_nature_of_cases';
                    break;
                case 'blotter_sheet':
                    $forcedTemplateView = 'cases.default.tambo_blotter_sheet';
                    break;
                case 'lupon_attendance':
                    $forcedTemplateView = 'cases.default.tambo_lupon_attendance';
                    break;
                case 'monthly_transmittal_reports':
                    $forcedTemplateView = 'cases.default.tambo_monthly_transmittal_reports';
                    break;
                case 'conciliation':
                    $forcedTemplateView = 'cases.default.tambo_conciliation_attendance';
                    break;
                case 'notice_hearing_mediation':
                    $forcedTemplateView = 'cases.default.tambo_notice_of_hearing_mediation';
                    break;
                case 'mediation':
                    $forcedTemplateView = 'cases.default.tambo_mediation_proceeding';
                    break;
            }
        }

        \Log::info('Case document template selection', [
            'document_id' => $caseDocument->id,
            'document_name' => $caseDocument->name,
            'selected_template_id' => $selectedTemplateId,
            'selected_template_name' => $selectedTemplateName,
            'case_level' => $case->case_level,
            'template_type' => $templateType,
            'forced_template_view' => $forcedTemplateView,
        ]);
        
        // Prepare view data - pass ALL needed variables
        $viewData = [
            'case' => $case,
            'caseDocument' => $caseDocument,
            'barangay' => $case->profile,
            'content' => $caseDocument->content ? parseData($caseDocument->content) : null,
            'inputs' => $caseDocument->inputs ? parseData($caseDocument->inputs) : [],
            'options' => $caseDocument->options ? parseData($caseDocument->options) : null,
            'tables' => $caseDocument->tables ? parseData($caseDocument->tables) : [],
            'committees' => $caseDocument->committees ? parseData($caseDocument->committees) : null,
            '_templateType' => $templateType,
            '_forcedTemplateView' => $forcedTemplateView, // Pass forced template to index.blade.php
        ];
        
        // For Nature of Cases report, fetch all cases for the barangay
        if ($templateType === 'nature_of_cases') {
            $barangayCases = tenant()->luponCases()
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
            $viewData['barangayCases'] = $barangayCases;
            $viewData['barangay'] = tenant()->barangay;
        }
        
        $pdf = \PDF::loadView(
            "cases.{$file}.index",
            $viewData
        )
            ->setOption('margin-bottom', '0mm')
            ->setOption('margin-top', '0mm')
            ->setOption('margin-right', '0mm')
            ->setOption('margin-left', '0mm');
        
        // Set landscape orientation for Nature of Cases report
        if ($templateType === 'nature_of_cases') {
            $pdf->setOption('orientation', 'Landscape');
            $pdf->setOption('page-size', 'A4');
        }

        $pdfOutput = $pdf->output();

        $sizeInMB = round(strlen($pdfOutput) / 1048576, 2);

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

    private function uploadPDriveFile($data)
    {
        // Implementation for file upload
    }
}















