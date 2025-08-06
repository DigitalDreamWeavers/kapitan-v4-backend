<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barangay extends Model
{
    // protected $connection = 'pulitikadb';
    protected $connection = 'pulitikaph';

    public $searchFields = [
        'name' => ':name',
    ];

    public $filterFields = [
        'cityCode' => ':city_code',
    ];

    public $sortFields = [
        'name' => ':name',
        'created' => ':created_at',
    ];

    public function city()
    {
        return $this->belongsTo(City::class, 'city_code', 'city_code');
    }

    public function province()
    {
        return $this->belongsTo(Province::class, 'prov_code', 'prov_code');
    }

    public function barangayProfile()
    {
        return $this->hasOne(BarangayProfile::class, 'barangay_id', 'id');
    }

    public function toArray()
    {
        $arr = [
            'name' => strtoupper($this->name),
            'city_code' => $this->city_code,
            'prov_code' => $this->prov_code,
            'reg_code' => $this->reg_code,
            'psgc_code' => $this->psgc_code,
        ];

        if (request()->has('with-province')) {
            $arr['province'] = $this->province;
        }

        if (request()->has('with-city')) {
            $arr['city'] = $this->city;
        }

        return $arr;
    }

    public function toArrayMyBarangayRelated()
    {
        $arr = [
            'id' => $this->id,
            'name' => strtoupper($this->name),
            'city_code' => $this->city_code,
            'prov_code' => $this->prov_code,
            'reg_code' => $this->reg_code,
            'psgc_code' => $this->psgc_code,
        ];

        return $arr;
    }
}
