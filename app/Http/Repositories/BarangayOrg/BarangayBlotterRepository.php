<?php

namespace App\Http\Repositories\BarangayOrg;

use App\Models\BarangayBlotter;
use App\Services\TxtBoxSmsService;

class BarangayBlotterRepository
{
    private $txtBoxSmsService;

    public function __construct()
    {
        $this->txtBoxSmsService = new TxtBoxSmsService();
    }

    public function store($request)
    {
        $newBlotter = BarangayBlotter::create([
            'barangay_profile_id' => tenant('id'),
            'blotter_no' => self::generateBlotterNo($request['blotter_date']),
            'code' => self::generateCode($request['blotter_date']),
            'blotter_status' => 1,
            'blotter_date' => $request['blotter_date'],
            'complainant_type' => $request['complainant_type'],
            'complainant_group_name' => $request['complainant_type'] == 2
                ? strtoupper($request['complainant_group_name'])
                : null,
            'complainant_first_name' => $request['complainant_type'] == 1
                ? strtoupper($request['complainant_first_name'])
                : null,
            'complainant_middle_name' => $request['complainant_middle_name']
                ? strtoupper($request['complainant_middle_name'])
                : null,
            'complainant_last_name' => $request['complainant_type'] == 1
                ? strtoupper($request['complainant_last_name'])
                : null,
            'complainant_address' => $request['complainant_address']
                ? strtoupper($request['complainant_address'])
                : null,
            'complainant_mobile_no' => $request['complainant_mobile_no']
                ? $request['complainant_mobile_no']
                : null,
            'respondent_type' => $request['respondent_type'],
            'respondent_group_name' => $request['respondent_type'] == 2
                ? strtoupper($request['respondent_group_name'])
                : null,
            'respondent_first_name' => $request['respondent_first_name']
                ? strtoupper($request['respondent_first_name'])
                : null,
            'respondent_middle_name' => $request['respondent_middle_name']
                ? strtoupper($request['respondent_middle_name'])
                : null,
            'respondent_last_name' => $request['respondent_last_name']
                ? strtoupper($request['respondent_last_name'])
                : null,
            'respondent_address' => $request['respondent_address']
                ? strtoupper($request['respondent_address'])
                : null,
            'respondent_mobile_no' => $request['respondent_mobile_no']
                ? $request['respondent_mobile_no']
                : null,

            'incident_type' => $request['incident_type'],
            'incident_place' => strtoupper($request['incident_place']),
            'incident_date' => $request['incident_date'],
            'incident_time' => $request['incident_time'],
            'incident_narrative' => strtoupper($request['incident_narrative']),
            'is_approved' => false,
            'approved_at' => null,
            'mode' => $request['mode'] ?? 2,
            'created_by' => auth()->user()->id ?? 1,
        ]);

        $this->txtBoxSmsService->send(
            $newBlotter->complainant_mobile_no,
            'Your blotter report has been sent successfully. We will notify you once it is processed.',
            'primex',
            'barangay'
        );

        return response()->json([
            'message' => 'Barangay blotter report requested successfully',
            'blotter' => $newBlotter
        ]);
    }

    public function generateCode($date)
    {
        $latestBlotter = tenant()->blotterCases()->withTrashed()
            ->where('blotter_date', $date)
            ->orderBy('blotter_no', 'desc')
            ->first();

        $psgcCode = tenant()->barangay->psgc_code;

        $code = 'BLO-' . $psgcCode . '-';
        $code .= customDateFormat($date) . '-';

        $nextNumber = 1;

        if ($latestBlotter) {
            $arrBlotterCode = explode('-', $latestBlotter->code);
            $nextNumber = isset($arrBlotterCode[3]) ? ((int) $arrBlotterCode[3] + 1) : 1;
        }

        $code .= leadingZeros($nextNumber, $strType = 's', $padChar = 0, $padLength = 3);

        return $code;
    }

    public function generateBlotterNo($date)
    {
        $code = 'BLO-';
        $code .= customDateFormat($date) . '-';
        $code .= self::formBlotterNo($date);

        return $code;
    }

    public function formBlotterNo($date)
    {

        $latestBlotter = tenant()->blotterCases()->withTrashed()->where('blotter_date', $date)->orderBy('blotter_no', 'desc')->first();

        if (!$latestBlotter) {
            return leadingZeros(1, $strType = 's', $padChar = 0, $padLength = 3);
        }

        $arrBlotterNo = explode('-', $latestBlotter->blotter_no);

        return leadingZeros($arrBlotterNo[2] + 1, $strType = 's', $padChar = 0, $padLength = 3);
    }
}
