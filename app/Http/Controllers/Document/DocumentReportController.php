<?php

namespace App\Http\Controllers\Document;

use App\FileStorage;
use App\Http\Controllers\Controller;
use App\Http\Resources\Document\DocumentReportResource;
use App\Models\DocumentReport;
use Illuminate\Http\Request;

class DocumentReportController extends Controller
{
    //
    use FileStorage;

    public function index()
    {
        $report = DocumentReport::paginate(10);

        return DocumentReportResource::collection($report);
    }

    public function destroy($tenant, $id)
    {
        $report = DocumentReport::find($id);

        if (!$report) {
            return response()->json([
                'message' => 'Document Report not found.'
            ], 404);
        }
        $this->deleteFileAndPhoto($report->link);
        $report->delete();

        return response()->json([
            'message' => 'Document Report deleted successfully.'
        ]);
    }
}
