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
        'nature_of_case',
        'narrative_of_case',
        'punong_barangay_name',
        'barangay_secretary_name',
        'lupon_chairman_name',
        'lupon_secretary_name',
        'pangkat_member_name',
        'warrant_officer_name',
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

    public function residentCases()
    {
        return $this->morphMany(ResidentCase::class, 'barangay_case');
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
            'case_title' => $this->caseTitle(),
            'complainant_type' => $this->complainant_type,
            'complainant' => $this->complainant_type == 1 ? $this->complainantFullName('LN, F. M') : $this->complainant_group_name,
            'complainant_address' => $this->complainant_address,
            'complainant_mobile_no' => $this->complainant_mobile_no,
            'respondent_type' => $this->respondent_type,
            'respondent' => $this->respondent_type == 1 ? $this->respondentFullName('LN, F. M') : $this->respondent_group_name,
            'respondent_address' => $this->respondent_address,
            'respondent_mobile_no' => $this->respondent_mobile_no,
            'case_no' => $this->caseNo('PREFIX-DATE-NO'),
            'case_filed_date' => $this->case_filed_date,
            'case_type' => $this->case_type,
            'case_level' => $this->case_level,
            'nature_of_case' => $this->nature_of_case,
            'case_status' => $this->case_status,
            'narrative_of_case' => $this->narrative_of_case,
            'punong_barangay_name' => $this->punong_barangay_name,
            'barangay_secretary_name' => $this->barangay_secretary_name,
            'lupon_chairman_name' => $this->lupon_chairman_name,
            'lupon_secretary_name' => $this->lupon_secretary_name,
            'pangkat_member_name' => $this->pangkat_member_name,
            'warrant_officer_name' => $this->warrant_officer_name,
        ];

        return $arr;
    }
}
