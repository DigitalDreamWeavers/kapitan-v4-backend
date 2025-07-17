<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResidentRelative extends Model
{
    public $searchFields = [];

    protected $fillable = [
        'resident_id',
        'related_resident_id',
        'relationship',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public $filterFields = [
        'residentCode' => 'slug:resident_id'
    ];

    public $sortFields = [
        'orderNo' => ':order_no'
    ];

    public $relationships = [
        'GRANDFATHER' => [
            1 => 'GRANDSON',
            2 => 'GRANDDAUGHTER'
        ],
        'GRANDMOTHER' => [
            1 => 'GRANDSON',
            2 => 'GRANDDAUGHTER'
        ],
        'FATHER' => [
            1 => 'SON',
            2 => 'DAUGHTER'
        ],
        'MOTHER' => [
            1 => 'SON',
            2 => 'DAUGHTER'
        ],
        'UNCLE' => [
            1 => 'NEPHEW',
            2 => 'NIECE'
        ],
        'AUNT' => [
            1 => 'NEPHEW',
            2 => 'NIECE'
        ],
        'HUSBAND' => [
            1 => 'WIFE',
            2 => 'WIFE'
        ],
        'WIFE' => [
            1 => 'HUSBAND',
            2 => 'HUSBAND'
        ],
        'SON' => [
            1 => 'FATHER',
            2 => 'MOTHER'
        ],
        'DAUGHTER' => [
            1 => 'FATHER',
            2 => 'MOTHER'
        ],
        'SIBLING' => [
            1 => 'SIBLING',
            2 => 'SIBLING'
        ],
        'GRANDSON' => [
            1 => 'GRANDFATHER',
            2 => 'GRANDMOTHER'
        ],
        'GRANDDAUGHTER' => [
            1 => 'GRANDFATHER',
            2 => 'GRANDMOTHER'
        ],
        'NEPHEW' => [
            1 => 'UNCLE',
            2 => 'AUNT'
        ],
        'NIECE' => [
            1 => 'UNCLE',
            2 => 'AUNT'
        ],
        'COUSIN' => [
            1 => 'COUSIN',
            2 => 'COUSIN'
        ],
        'LIVE-IN PARTNER' => [
            1 => 'LIVE-IN PARTNER',
            2 => 'LIVE-IN PARTNER'
        ],
        'STEPFATHER' => [
            1 => 'STEPSON',
            2 => 'STEPDAUGHTER'
        ],
        'STEPMOTHER' => [
            1 => 'STEPSON',
            2 => 'STEPDAUGHTER'
        ],
        'STEPSON' => [
            1 => 'STEPFATHER',
            2 => 'STEPMOTHER'
        ],
        'STEPDAUGHTER' => [
            1 => 'STEPFATHER',
            2 => 'STEPMOTHER'
        ],
    ];

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function relative()
    {
        return $this->belongsTo(Resident::class, 'related_resident_id');
    }

    public function toArray()
    {
        return [
            'resident' => $this->resident ? $this->resident->toArray() : null,
            'relative' => $this->relative ? $this->relative->toArray() : null,
            'relationship' => $this->relationship,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'deleted_by' => $this->deleted_by,
        ];
    }
}
