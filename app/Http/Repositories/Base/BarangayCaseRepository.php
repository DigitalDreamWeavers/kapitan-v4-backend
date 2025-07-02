<?php

namespace App\Http\Repositories\Base;

use Carbon\Carbon;
use App\Models\BarangayCase;
use Illuminate\Support\Facades\Auth;

class BarangayCaseRepository
{
    public function store($request)
    {
        $newBarangayCase = BarangayCase::create([
            'barangay_profile_id' => tenant('id'),
            'code' => self::generateCode($request['case_filed_date']),
            'case_no' => self::generateCaseNo($request['case_filed_date']),
            'case_filed_date' => $request['case_filed_date'],
            'case_type' => strtoupper($request['case_type']),
            'case_level' => strtoupper($request['case_level']),
            'nature_of_case' => strtoupper($request['nature_of_case']),
            'case_status' => 1,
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

            'punong_barangay_name' => $request['punong_barangay_name']
                ? $request['punong_barangay_name']
                : 'HON.',
            'punong_barangay_position' => $request['punong_barangay_position']
                ? $request['punong_barangay_position']
                : 'PUNONG BARANGAY',
            'barangay_secretary_name' => $request['barangay_secretary_name']
                ? $request['barangay_secretary_name']
                : 'MR./MS.',
            'barangay_secretary_position' => $request['barangay_secretary_position']
                ? $request['barangay_secretary_position']
                : 'BARANGAY SECRETARY',
            'lupon_chairman_name' => $request['lupon_chairman_name']
                ? $request['lupon_chairman_name']
                : 'HON.',
            'lupon_chairman_position' => $request['lupon_chairman_position']
                ? $request['lupon_chairman_position']
                : 'LUPON CHAIRMAN',
            'lupon_secretary_name' => $request['lupon_secretary_name']
                ? $request['lupon_secretary_name']
                : 'MR./MS.',
            'lupon_secretary_position' => $request['lupon_secretary_position']
                ? $request['lupon_secretary_position']
                : 'LUPON SECRETARY',
            'pangkat_chairman_name' => $request['pangkat_chairman_name']
                ? $request['pangkat_chairman_name']
                : 'MR./MS.',
            'pangkat_chairman_position' => $request['pangkat_chairman_position']
                ? $request['pangkat_chairman_position']
                : 'PANGKAT CHAIRMAN',
            'pangkat_secretary_name' => $request['pangkat_secretary_name']
                ? $request['pangkat_secretary_name']
                : 'MR./MS.',
            'pangkat_secretary_position' => $request['pangkat_secretary_position']
                ? $request['pangkat_secretary_position']
                : 'PANGKAT SECRETARY',
            'pangkat_member_name' => $request['pangkat_member_name']
                ? $request['pangkat_member_name']
                : 'MR./MS.',
            'pangkat_member_position' => $request['pangkat_member_position']
                ? $request['pangkat_member_position']
                : 'PANGKAT MEMBER',
            'warrant_officer_name' => $request['warrant_officer_name']
                ? $request['warrant_officer_name']
                : 'MR./MS.',
            'warrant_officer_position' => $request['warrant_officer_position']
                ? $request['warrant_officer_position']
                : 'WARRANT OFFICER',

            'action_taken' => null,
            'status_of_compliance' => null,
            'remarks' => null,
            'initial_confrontation_date' => null,
            'settlement_or_award_date' => null,
            'execution_of_settlement_or_award_date' => null,
            // 'nature_of_case' => null,
            'main_point_of_agreement' => null,
            'summary_of_proceedings' => null,
            'amicable_settlement' => null,
            'created_by' => Auth::id() ?: 1
        ]);

        return response()->json([
            'message' => 'Barangay case created successfully.',
            'case' => $newBarangayCase
        ], 201);
    }

    public function update($request, BarangayCase $case)
    {
        $isDateChanged = Carbon::parse($request['case_filed_date'])->ne(Carbon::parse($case->case_filed_date));

        $case->update([
            'code' => $isDateChanged ? self::generateCode($request['case_filed_date']) : $case->code,
            'case_no' => $isDateChanged ? self::generateCaseNo($request['case_filed_date']) : $case->case_no,
            'case_filed_date' => $request['case_filed_date'],
            'case_type' => strtoupper($request['case_type']),
            'case_level' => strtoupper($request['case_level']),
            'nature_of_case' => strtoupper($request['nature_of_case']),
            'case_status' => 1,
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

            'punong_barangay_name' => $request['punong_barangay_name']
                ? $request['punong_barangay_name']
                : 'HON.',
            'punong_barangay_position' => $request['punong_barangay_position']
                ? $request['punong_barangay_position']
                : 'PUNONG BARANGAY',
            'barangay_secretary_name' => $request['barangay_secretary_name']
                ? $request['barangay_secretary_name']
                : 'MR./MS.',
            'barangay_secretary_position' => $request['barangay_secretary_position']
                ? $request['barangay_secretary_position']
                : 'BARANGAY SECRETARY',
            'lupon_chairman_name' => $request['lupon_chairman_name']
                ? $request['lupon_chairman_name']
                : 'HON.',
            'lupon_chairman_position' => $request['lupon_chairman_position']
                ? $request['lupon_chairman_position']
                : 'LUPON CHAIRMAN',
            'lupon_secretary_name' => $request['lupon_secretary_name']
                ? $request['lupon_secretary_name']
                : 'MR./MS.',
            'lupon_secretary_position' => $request['lupon_secretary_position']
                ? $request['lupon_secretary_position']
                : 'LUPON SECRETARY',
            'pangkat_chairman_name' => $request['pangkat_chairman_name']
                ? $request['pangkat_chairman_name']
                : 'MR./MS.',
            'pangkat_chairman_position' => $request['pangkat_chairman_position']
                ? $request['pangkat_chairman_position']
                : 'PANGKAT CHAIRMAN',
            'pangkat_secretary_name' => $request['pangkat_secretary_name']
                ? $request['pangkat_secretary_name']
                : 'MR./MS.',
            'pangkat_secretary_position' => $request['pangkat_secretary_position']
                ? $request['pangkat_secretary_position']
                : 'PANGKAT SECRETARY',
            'pangkat_member_name' => $request['pangkat_member_name']
                ? $request['pangkat_member_name']
                : 'MR./MS.',
            'pangkat_member_position' => $request['pangkat_member_position']
                ? $request['pangkat_member_position']
                : 'PANGKAT MEMBER',
            'warrant_officer_name' => $request['warrant_officer_name']
                ? $request['warrant_officer_name']
                : 'MR./MS.',
            'warrant_officer_position' => $request['warrant_officer_position']
                ? $request['warrant_officer_position']
                : 'WARRANT OFFICER',

            'action_taken' => null,
            'status_of_compliance' => null,
            'remarks' => null,
            'initial_confrontation_date' => null,
            'settlement_or_award_date' => null,
            'execution_of_settlement_or_award_date' => null,
            // 'nature_of_case' => null,
            'main_point_of_agreement' => null,
            'summary_of_proceedings' => null,
            'amicable_settlement' => null,
            'updated_by' => Auth::id() ?: 1
        ]);

        return response()->json([
            'message' => 'Barangay case update successfully.',
            'case' => $case
        ], 201);
    }

    public function generateCode($date)
    {
        $latestCase = tenant()->luponCases()->withTrashed()
            ->where('case_filed_date', $date)
            ->orderBy('case_no', 'desc')
            ->first();

        $psgcCode = tenant()->barangay->psgc_code;

        $code = 'CASE-' . $psgcCode . '-';
        $code .= customDateFormat($date) . '-';

        $nextNumber = 1;

        if ($latestCase) {
            $arrCaseNo = explode('-', $latestCase->code);
            $nextNumber = isset($arrCaseNo[3]) ? ((int) $arrCaseNo[3] + 1) : 1;
        }

        $code .= leadingZeros($nextNumber, $strType = 's', $padChar = 0, $padLength = 3);

        return $code;
    }

    public function generateCaseNo($date)
    {
        $caseSetting = tenant()->caseSetting;
        $casePrefix = $caseSetting ? $caseSetting->case_prefix : 'CASE';

        $psgcCode = tenant()->barangay->psgc_code;

        $code = $casePrefix . '-' . $psgcCode . '-';
        $code .= customDateFormat($date) . '-';
        $code .= self::formCaseNo($date);

        return $code;
    }

    public function formCaseNo($date)
    {

        $latestCase = tenant()->luponCases()->withTrashed()->where('case_filed_date', $date)->orderBy('case_no', 'desc')->first();

        if (!$latestCase) {
            return leadingZeros(1, $strType = 's', $padChar = 0, $padLength = 3);
        }

        $arrCaseNo = explode('-', $latestCase->case_no);

        return leadingZeros($arrCaseNo[3] + 1, $strType = 's', $padChar = 0, $padLength = 3);
    }
}
