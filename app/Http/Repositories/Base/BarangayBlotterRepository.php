<?php

namespace App\Http\Repositories\Base;

use App\Models\Scopes\TenantScope;
use Carbon\Carbon;
use App\Models\BarangayBlotter;

class BarangayBlotterRepository
{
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
            'is_approved' => true,
            'approved_at' => Carbon::now(),
            'mode' => $request['mode'] ?? 1,
            'created_by' => auth()->user()->id,
        ]);

        return response()->json([
            'message' => 'Barangay blotter created successfully',
            'blotter' => $newBlotter
        ]);
    }

    public function update(BarangayBlotter $blotter, $request)
    {
        $isDateChanged = Carbon::parse($request['blotter_date'])->ne(Carbon::parse($blotter->blotter_date));

        $blotter->update([
            'blotter_no' => $isDateChanged ? self::generateBlotterNo($request['blotter_date']) : $blotter->blotter_no,
            'code' => $isDateChanged ? self::generateCode($request['blotter_date']) : $blotter->code,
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
            'updated_by' => auth()->user()->id,
        ]);

        return response()->json([
            'message' => 'Barangay blotter updated successfully',
            'blotter' => $blotter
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

    public function basicInfo($id)
    {
        $blotter = BarangayBlotter::withoutGlobalScope(TenantScope::class)->find($id);

        if (!$blotter) {
            return response()->json(['message' => 'Barangay blotter notfound'], 404);
        }

        return response()->json([
            'id' => $blotter->id,
            'blotter_no' => $blotter->blotter_no,
            'title' => $blotter->title(),
            'filed_date' => $blotter->blotter_date,
            'incident_type' => $blotter->incident_type,
            'barangay' => tenant()->barangay->name,
            'city' => tenant()->barangay->city->name,
            'province' => tenant()->province->name,
        ]);
    }

    public function blotterDetails($id)
    {
        $blotter = BarangayBlotter::withoutGlobalScope(TenantScope::class)->find($id);

        if (!$blotter) {
            return response()->json(['message' => 'Barangay blotter notfound'], 404);
        }

        return response()->json([
            'id' => $blotter->id,
            'blotter_no' => $blotter->blotter_no,
            'filed_date' => $blotter->blotter_date,
            'complainant' => $blotter->complainant_type == 1 ? $blotter->complainantFullName() : $blotter->complainant_group_name,
            'respondent' => $blotter->respondent_type == 1 ? $blotter->respondentFullName() : $blotter->respondent_group_name,
            'remarks' => $blotter->remarks ? $blotter->remarks : 'No remarks yet',

            'incident_narrative' => $blotter->incident_narrative,
            'incident_resolution' => $blotter->incident_resolution,

            //incident report
            'incident_type' => $blotter->incident_type,
            'place_of_incident' => $blotter->incident_place,
            'date_of_incident' => $blotter->incident_date,
            'time_of_incident' => $blotter->incident_time,
        ]);
    }

    public function edit($id)
    {
        $blotter = BarangayBlotter::find($id);

        if (!$blotter) {
            return response()->json(['message' => 'Barangay blotter notfound'], 404);
        }

        return response()->json([
            'blotter_date' => $blotter->blotter_date,

            'complainant_type' => $blotter->complainant_type,
            'complainant_group_name' => $blotter->complainant_group_name,
            'complainant_first_name' => $blotter->complainant_first_name,
            'complainant_middle_name' => $blotter->complainant_middle_name,
            'complainant_last_name' => $blotter->complainant_last_name,
            'complainant_address' => $blotter->complainant_address,
            'complainant_mobile_no' => $blotter->complainant_mobile_no,

            'respondent_type' => $blotter->respondent_type,
            'respondent_group_name' => $blotter->respondent_group_name,
            'respondent_first_name' => $blotter->respondent_first_name,
            'respondent_middle_name' => $blotter->respondent_middle_name,
            'respondent_last_name' => $blotter->respondent_last_name,
            'respondent_address' => $blotter->respondent_address,
            'respondent_mobile_no' => $blotter->respondent_mobile_no,

            'incident_type' => $blotter->incident_type,
            'incident_place' => $blotter->incident_place,
            'incident_date' => $blotter->incident_date,
            'incident_time' => $blotter->incident_time,

            'incident_narrative' => $blotter->incident_narrative,
        ]);
    }

    public function complainantContactDetails($id)
    {
        $blotter = BarangayBlotter::find($id);

        if (!$blotter) {
            return response()->json(['message' => 'Barangay blotter notfound'], 404);
        }

        return response()->json([
            'id' => $blotter->id,
            'name' => $blotter->complainant_type === 1 ? $blotter->complainantFullName() : $blotter->complainant_group_name,
            'contact_no' => $blotter->complainant_mobile_no,
        ]);
    }

    public function respondentContactDetails($id)
    {
        $blotter = BarangayBlotter::find($id);

        if (!$blotter) {
            return response()->json(['message' => 'Barangay blotter notfound'], 404);
        }

        return response()->json([
            'id' => $blotter->id,
            'name' => $blotter->respondent_type ? $blotter->respondentFullName() : $blotter->respondent_group_name,
            'contact_no' => $blotter->respondent_mobile_no,
        ]);
    }
}
