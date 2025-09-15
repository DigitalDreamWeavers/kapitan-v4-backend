<?php

namespace App\Http\Controllers;

use App\Models\DocumentReport;

class GeneratedReports extends Controller
{
    public function index()
    {

        $reports = DocumentReport::paginate(10);

        return response()->json($reports);
    }
}
