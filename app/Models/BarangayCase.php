<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use App\Observers\BarangayCaseObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;
class BarangayCase extends Model
{
    use Observer, HasTenantScope, SoftDeletes;
    protected $fillable = [
        'code',
        'barangay_profile_id',
        'case_no',
        'case_filed_date',
        'case_type',
        'case_level',
        'case_status',
        'complainant_type',
        'complainant_group_name',
        'complainant_first_name',
        'complainant_middle_name',
        'complainant_last_name',
        'complainant_address',
        'complainant_mobile_no',
        'respondent_type',
        'respondent_group_name',
        'respondent_first_name',
        'respondent_middle_name',
        'respondent_last_name',
        'respondent_address',
        'respondent_mobile_no',
        'action_taken',
        'status_of_compliance',
        'remarks',
        'initial_confrontation_date',
        'settlement_or_award_date',
        'execution_of_settlement_or_award_date',
        'nature_of_case',
        'main_point_of_agreement',
        'summary_of_proceedings',
        'amicable_settlement',
        'pangkat_chairman',
        'pangkat_secretary',
        'pangkat_member',
        'punong_barangay_name',
        'punong_barangay_position',
        'barangay_secretary_name',
        'barangay_secretary_position',
        'lupon_chairman_name',
        'lupon_chairman_position',
        'lupon_secretary_name',
        'lupon_secretary_position',
        'pangkat_chairman_name',
        'pangkat_chairman_position',
        'pangkat_secretary_name',
        'pangkat_secretary_position',
        'pangkat_member_name',
        'pangkat_member_position',
        'warrant_officer_name',
        'warrant_officer_position',
        'mediation_notice_of_hearing_scheduled_date',
        'mediation_notice_of_hearing_scheduled_time',
        'mediation_summons_scheduled_date',
        'mediation_summons_scheduled_time',
        'mediation_summons_warrant_officer',
        'mediation_subpoena_scheduled_date',
        'mediation_subpoena_scheduled_time',
        'mediation_subpoena_persons',
        'mediation_failure_to_appear_complainant_scheduled_date',
        'mediation_failure_to_appear_complainant_scheduled_time',
        'mediation_failure_to_appear_respondent_scheduled_date',
        'mediation_failure_to_appear_respondent_scheduled_time',
        'mediation_concluding_amicable_settlement_scheduled_date',
        'mediation_concluding_amicable_settlement_scheduled_time',
        'mediation_concluding_amicable_settlement_statement',
        'mediation_concluding_cba_last_hearing_date',
        'mediation_concluding_arbitration_award_statement',
        'mediation_concluding_repudiation_scheduled_date',
        'mediation_concluding_repudiation_scheduled_time',
        'mediation_concluding_repudiation_fraud_statement',
        'mediation_concluding_repudiation_violence_statement',
        'mediation_concluding_repudiation_intimidation_statement',
        'mediation_concluding_notice_of_execution_last_settlement_date',
        'mediation_concluding_notice_of_execution_obliged_party',
        'mediation_concluding_notice_of_execution_amount',
        'mediation_concluding_notice_of_execution_statement',
        'mediation_concluding_mfe_notice_of_hearing_scheduled_date',
        'mediation_concluding_mfe_notice_of_hearing_scheduled_time',
        'mediation_concluding_motion_for_execution_last_settlement_date',
        'mediation_filing_cfa_lupon_secretary_sworn_by',
        'mediation_filing_cfa_lupon_secretary_on_ground_of',
        'conciliation_notice_for_constitution_of_pangkat_scheduled_date',
        'conciliation_notice_for_constitution_of_pangkat_scheduled_time',
        'conciliation_notice_to_chosen_pangkat_chairman',
        'conciliation_notice_to_chosen_pangkat_secretary',
        'conciliation_notice_to_chosen_pangkat_member',
        'conciliation_notice_of_hearing_scheduled_date',
        'conciliation_notice_of_hearing_scheduled_time',
        'conciliation_notice_of_hearing_subpoena_scheduled_date',
        'conciliation_notice_of_hearing_subpoena_scheduled_time',
        'conciliation_notice_of_hearing_subpoena_persons',
        'conciliation_failure_to_appear_complainant_scheduled_date',
        'conciliation_failure_to_appear_complainant_scheduled_time',
        'conciliation_failure_to_appear_respondent_scheduled_date',
        'conciliation_failure_to_appear_respondent_scheduled_time',
        'conciliation_concluding_amicable_settlement_scheduled_date',
        'conciliation_concluding_amicable_settlement_scheduled_time',
        'conciliation_concluding_amicable_settlement_statement',
        'conciliation_concluding_cba_last_hearing_date',
        'conciliation_concluding_arbitration_award_statement',
        'conciliation_concluding_repudiation_scheduled_date',
        'conciliation_concluding_repudiation_scheduled_time',
        'conciliation_concluding_repudiation_fraud_statement',
        'conciliation_concluding_repudiation_violence_statement',
        'conciliation_concluding_repudiation_intimidation_statement',
        'conciliation_concluding_notice_of_execution_last_settlement_date',
        'conciliation_concluding_notice_of_execution_obliged_party',
        'conciliation_concluding_notice_of_execution_amount',
        'conciliation_concluding_notice_of_execution_statement',
        'conciliation_concluding_mfe_notice_of_hearing_scheduled_date',
        'conciliation_concluding_mfe_notice_of_hearing_scheduled_time',
        'conciliation_concluding_mfe_last_settlement_date',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public $searchFields = [
        'caseNo' => ':case_no',
        'complainantLastName' => ':complainant_last_name',
        'complainantFirstName' => ':complainant_first_name',
        'complainantGroupName' => ':complainant_group_name',
        'respondentLastName' => ':respondent_last_name',
        'respondentFirstName' => ':respondent_first_name',
        'respondentGroupName' => ':respondent_group_name',
    ];

    public $filterFields = [
        'brgyCode' => 'slug:barangay_profile_id',
        'brgyId' => ':barangay_profile_id',
        'caseLevel' => ':case_level',
        'registeredDomain' => ':registered_domain'
    ];

    public $sortFields = [
        'caseFiled' => ':case_filed_date',
        'created' => ':created_at',
    ];

    public $rangeFields = [
        'caseFiled' => ':case_filed_date',
        'created' => ':created_at',
    ];

    public $caseStatuses = [
        1 => 'PENDING',
        2 => 'ON-GOING',
        3 => 'SETTLED',
        4 => 'DISMISSED',
        5 => 'FILED TO COURT'
    ];

    public $complainantTypes = [
        1 => 'INDIVIDUAL',
        2 => 'GROUP'
    ];

    public $respondentTypes = [
        1 => 'INDIVIDUAL',
        2 => 'GROUP'
    ];

    public $registeredDomainOptions = [
        1 => 'KAPITAN.PH',
        2 => 'KABATAAN.PH'
    ];

    public function profile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function caseDocuments()
    {
        return $this->hasMany(BarangayCaseDocument::class);
    }

    public function caseProceedings()
    {
        return $this->hasMany(BarangayCaseProceeding::class);
    }

    public function caseResidents()
    {
        return $this->hasMany(ResidentCase::class);
    }

    public function attachments()
    {
        return $this->morphMany(BarangayAttachment::class, 'module');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'module');
    }

    public function mediatorCaseDocuments()
    {
        return $this->caseDocuments->where('case_level', 'MEDIATOR');
    }

    public function conciliatorCaseDocuments()
    {
        return $this->caseDocuments->where('case_level', 'CONCILIATOR');
    }

    public function pangkatCaseDocuments()
    {
        return $this->caseDocuments->where('case_level', 'PANGKAT');
    }

    public function cfaCaseDocuments()
    {
        return $this->caseDocuments->where('case_level', 'CFA');
    }

    public function title()
    {
        return sprintf(
            '%s vs %s',
            $this->complainant_type == 1
            ? $this->complainantFullName()
            : $this->complainant_group_name,
            $this->respondent_type == 1
            ? $this->respondentFullName()
            : $this->respondent_group_name
        );
    }

    public function caseTitle($format = 'FN MI LN')
    {
        $title = $this->complainant_type == 1
            ? $this->complainantFullName($format)
            : $this->complainant_group_name;
        $title .= ' vs ';
        $title .= $this->respondent_type == 1
            ? $this->respondentFullName($format)
            : $this->respondent_group_name;

        return $title;
    }

    public function caseNo($format = 'PREFIX-PROV-DATE-NO')
    {
        $caseNo = $this->case_no;

        if ($format == 'PREFIX-NO'):

            $arrCaseNo = explode('-', $caseNo);

            if (count($arrCaseNo) == 4):
                $caseNo = $arrCaseNo[0] . '-' . $arrCaseNo[3];
            else:
                $caseNo = $arrCaseNo[0] . '-' . $arrCaseNo[count($arrCaseNo) - 1];
            endif;

        elseif ($format == 'PREFIX-DATE-NO'):

            $arrCaseNo = explode('-', $caseNo);

            if (count($arrCaseNo) == 4):
                $caseNo = $arrCaseNo[0] . '-' . $arrCaseNo[2] . '-' . $arrCaseNo[3];
            else:
                $caseNo = $arrCaseNo[0] . '-' . $arrCaseNo[count($arrCaseNo) - 2] . '-' . $arrCaseNo[count($arrCaseNo) - 1];
            endif;

        endif;

        return $caseNo;
    }

    public function complainantFullName($format = 'LN, FN MI')
    {
        $fullName = '';

        switch ($format):

            case 'LN, F. M.':

                $fullName = strtoupper($this->complainant_last_name) . ', ';
                $fullName .= strtoupper($this->complainant_first_name[0]) . '.';
                $fullName .= $this->complainant_middle_name
                    ? ' ' . strtoupper($this->complainant_middle_name[0]) . '.'
                    : '';

                break;

            case 'FN MI LN':

                $fullName = strtoupper($this->complainant_first_name) . ' ';
                $fullName .= $this->complainant_middle_name
                    ? strtoupper($this->complainant_middle_name[0]) . '. '
                    : '';
                $fullName .= strtoupper($this->complainant_last_name);

                break;

            case 'FN MN LN':

                $fullName = strtoupper($this->complainant_first_name) . ' ';
                $fullName .= $this->complainant_middle_name
                    ? strtoupper($this->complainant_middle_name) . ' '
                    : '';
                $fullName .= strtoupper($this->complainant_last_name);

                break;

            case 'LN, FN MN':

                $fullName = strtoupper($this->complainant_last_name) . ', ';
                $fullName .= strtoupper($this->complainant_first_name);
                $fullName .= $this->complainant_middle_name
                    ? ' ' . strtoupper($this->complainant_middle_name)
                    : '';

                break;

            case 'LN, FN MI':

                $fullName = strtoupper($this->complainant_last_name) . ', ';
                $fullName .= strtoupper($this->complainant_first_name);
                $fullName .= $this->complainant_middle_name
                    ? ' ' . strtoupper($this->complainant_middle_name[0]) . '.'
                    : '';

                break;

            default:

                $fullName = strtoupper($this->complainant_last_name) . ', ';
                $fullName .= strtoupper($this->complainant_first_name);
                $fullName .= $this->complainant_middle_name
                    ? ' ' . strtoupper($this->complainant_middle_name)
                    : '';
                break;

        endswitch;

        return $fullName;
    }

    public function respondentFullName($format = 'LN, FN MI')
    {
        $fullName = '';

        switch ($format):

            case 'LN, F. M.':

                $fullName = strtoupper($this->respondent_last_name) . ', ';
                $fullName .= strtoupper($this->respondent_first_name[0]) . '.';
                $fullName .= $this->respondent_middle_name
                    ? ' ' . strtoupper($this->respondent_middle_name[0]) . '.'
                    : '';

                break;

            case 'FN MI LN':

                $fullName = strtoupper($this->respondent_first_name) . ' ';
                $fullName .= $this->respondent_middle_name
                    ? strtoupper($this->respondent_middle_name[0]) . '. '
                    : '';
                $fullName .= strtoupper($this->respondent_last_name);

                break;

            case 'FN MN LN':

                $fullName = strtoupper($this->respondent_first_name) . ' ';
                $fullName .= $this->respondent_middle_name
                    ? strtoupper($this->respondent_middle_name) . ' '
                    : '';
                $fullName .= strtoupper($this->respondent_last_name);

                break;

            case 'LN, FN MN':

                $fullName = strtoupper($this->respondent_last_name) . ', ';
                $fullName .= strtoupper($this->respondent_first_name);
                $fullName .= $this->respondent_middle_name
                    ? ' ' . strtoupper($this->respondent_middle_name)
                    : '';

                break;

            case 'LN, FN MI':

                $fullName = strtoupper($this->respondent_last_name) . ', ';
                $fullName .= strtoupper($this->respondent_first_name);
                $fullName .= $this->respondent_middle_name
                    ? ' ' . strtoupper($this->respondent_middle_name[0]) . '.'
                    : '';

                break;

            default:

                $fullName = strtoupper($this->respondent_last_name) . ', ';
                $fullName .= strtoupper($this->respondent_first_name);
                $fullName .= $this->respondent_middle_name
                    ? ' ' . strtoupper($this->respondent_middle_name)
                    : '';

                break;

        endswitch;

        return $fullName;
    }

    public function toArray()
    {
        $arr = [
            'id' => $this->id,
            'code' => $this->code,
            'complainant_type' => $this->complainant_type,
            'complainant_full_name' => $this->complainantFullName(),
            'complainant_first_name' => $this->complainant_first_name,
            'complainant_middle_name' => $this->complainant_middle_name,
            'complainant_last_name' => $this->complainant_last_name,
            'complainant_group_name' => $this->complainant_group_name,
            'complainant_address' => $this->complainant_address,
            'complainant_mobile_no' => $this->complainant_mobile_no,
            'respondent_type' => $this->respondent_type,
            'respondent_full_name' => $this->respondentFullName(),
            'respondent_first_name' => $this->respondent_first_name,
            'respondent_middle_name' => $this->respondent_middle_name,
            'respondent_last_name' => $this->respondent_last_name,
            'respondent_group_name' => $this->respondent_group_name,
            'respondent_address' => $this->respondent_address,
            'respondent_mobile_no' => $this->respondent_mobile_no,
            'case_no' => $this->caseNo('PREFIX-DATE-NO'),
            'case_filed_date' => $this->case_filed_date,
            'case_type' => $this->case_type,
            'case_level' => $this->case_level,
            'nature_of_case' => $this->nature_of_case,
            'case_status' => $this->case_status,
            'action_taken' => $this->action_taken,
            'status_of_compliance' => $this->status_of_compliance,
            'remarks' => $this->remarks,
            'initial_confrontation_date' => $this->initial_confrontation_date,
            'settlement_or_award_date' => $this->settlement_or_award_date,
            'execution_of_settlement_or_award_date' => $this->execution_of_settlement_or_award_date,
            'main_point_of_agreement' => $this->main_point_of_agreement,
            'summary_of_proceedings' => $this->summary_of_proceedings,
            'amicable_settlement' => $this->amicable_settlement,
            'punong_barangay_name' => $this->punong_barangay_name,
            'punong_barangay_position' => $this->punong_barangay_position,
            'barangay_secretary_name' => $this->barangay_secretary_name,
            'barangay_secretary_position' => $this->barangay_secretary_position,
            'lupon_chairman_name' => $this->lupon_chairman_name,
            'lupon_chairman_position' => $this->lupon_chairman_position,
            'lupon_secretary_name' => $this->lupon_secretary_name,
            'lupon_secretary_position' => $this->lupon_secretary_position,
            'pangkat_chairman_name' => $this->pangkat_chairman_name,
            'pangkat_chairman_position' => $this->pangkat_chairman_position,
            'pangkat_secretary_name' => $this->pangkat_secretary_name,
            'pangkat_secretary_position' => $this->pangkat_secretary_position,
            'pangkat_member_name' => $this->pangkat_member_name,
            'pangkat_member_position' => $this->pangkat_member_position,
            'warrant_officer_name' => $this->warrant_officer_name,
            'warrant_officer_position' => $this->warrant_officer_position,
        ];

        return $arr;
    }
}
