<?php

namespace App\Models;

use App\HasTenantScope;
use Illuminate\Database\Eloquent\Model;
use App\Observers\BarangayBlotterObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;
class BarangayBlotter extends Model
{
    use Observer, HasTenantScope, SoftDeletes;

    protected $fillable = [
        'code',
        'barangay_profile_id',
        'blotter_no',
        'blotter_date',
        'blotter_status',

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

        'incident_type',
        'incident_place',
        'incident_date',
        'incident_time',
        'incident_narrative',
        'incident_resolution',

        'remarks',
        'is_approved',
        'approved_at',
        'mode',

        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
    ];

    public $searchFields = [
        'blotterNo' => ':blotter_no',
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
        'registeredDomain' => ':registered_domain',
    ];

    public $sortFields = [
        'blotterDate' => ':blotter_date',
        'created' => ':created_at',
    ];

    public $rangeFields = [
        'blotterDate' => ':blotter_date',
        'created' => ':created_at',
    ];

    public $blotterStatuses = [
        1 => 'PENDING',
        2 => 'ON-GOING',
        3 => 'SETTLED',
        4 => 'DISMISSED',
        5 => 'FILED TO CASE'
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

    public $modes = [
        0 => 'N/A',
        1 => 'ONSITE',
        2 => 'ONLINE',
    ];

    public function profile()
    {
        return $this->belongsTo(BarangayProfile::class, 'barangay_profile_id');
    }

    public function attachments()
    {
        return $this->morphMany(BarangayAttachment::class, 'module');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'module');
    }

    public function blotterTitle($format = 'FN MI LN')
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

    public function residentCases()
    {
        return $this->morphMany(ResidentCase::class, 'barangay_case');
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
            'blotter_title' => $this->blotterTitle('LN, F. M'),
            'complainant' => $this->complainant_type == 1
                ? $this->complainantFullName('LN, FN M.')
                : $this->complainant_group_name,
            'respondent' => $this->respondent_type == 1
                ? $this->respondentFullName('LN, FN M.')
                : $this->respondent_group_name,
            'blotter_no' => $this->blotter_no,
            'blotter_date' => $this->blotter_date,
            'incident_type' => $this->incident_type,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];

        return $arr;
    }
}
