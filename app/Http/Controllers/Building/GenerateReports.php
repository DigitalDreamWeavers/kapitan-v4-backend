<?php

namespace App\Http\Controllers\Building;

use App\Exports\Building\BuildingReportExport;
use App\FileStorage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\DocumentReport;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class GenerateReports extends Controller
{
    use FileStorage;

    public function __invoke(Request $request)
    {
        $filters = $request->only([
            'date_from',
            'date_to',
            'purok',
            'street',
            'classification'
        ]);

        $columns = $request->input('columns', [
            'Date Registered',
            'Owner Name',
            'Classification',
            'Size',
            'Purok',
            'Street',
        ]);

        // Generate Excel file to temp path
        $dateFrom = $filters['date_from'] ?? now()->format('Y-m-d');
        $dateTo = $filters['date_to'] ?? now()->format('Y-m-d');
        $random = Str::random(6);

        $tempFileName = "bcmp-app-buildings-report-{$dateFrom}-{$dateTo}-{$random}.xlsx";
        $tempPath = storage_path('app/private/temp/' . $tempFileName);

        if (!file_exists(dirname($tempPath))) {
            mkdir(dirname($tempPath), 0755, true);
        }

        Excel::store(
            new BuildingReportExport($filters, $columns),
            'temp/' . $tempFileName,
            'local'
        );

        if (!file_exists($tempPath)) {
            Log::error('Failed to generate the Excel file at path', ['path' => $tempPath]);
            return response()->json(['message' => 'Failed to generate the Excel file.'], 500);
        }

        // Save to DigitalOcean Spaces
        $barangayId = tenant('barangay_id');
        $filePath = 'buildings/reports/excel/' . now()->format('Y/m/d') . '/' . $tempFileName;
        $storedPath = $this->saveFile($barangayId, $filePath, $tempPath, false);

        if (!$storedPath) {
            Log::error("Failed to upload file to Spaces", ['file' => $filePath]);
            return response()->json(['message' => 'Failed to upload file to Spaces.'], 500);
        }

        // Delete local temp file
        unlink($tempPath);

        // Generate download URL
        Storage::disk('spaces')->temporaryUrl($storedPath, now()->addMinutes(5));

        DocumentReport::create([
            'category' => 'Constituent',
            'code' => $random,
            'actor' => auth()->user()?->role?->name,
            'link' => $storedPath,
            'barangay_profile_id' => tenant('id'),
        ]);
        return response()->json([
            'message' => 'Excel report generated successfully.',
            'download_url' => getDOAsset($storedPath),
        ]);
    }
}
