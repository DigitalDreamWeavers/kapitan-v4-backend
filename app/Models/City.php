<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{

    // protected $connection = 'pulitikadb';
    protected $connection = 'pulitikaph';

    protected $fillable = [
        'psgc_code',
        'name',
        'reg_code',
        'prov_code',
        'city_code',
    ];

    public $searchFields = [
        'name' => ':name',
    ];

    public $filterFields = [
        'provCode' => ':prov_code',
    ];

    public $sortFields = [
        'name' => ':name',
        'created' => ':created_at',
    ];

    public function province()
    {
        return $this->belongsTo(Province::class, 'prov_code', 'prov_code');
    }

    public function barangays()
    {
        return $this->hasMany(Barangay::class, 'city_code', 'city_code');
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

        if (request()->has('with-barangays')) {
            $arr['barangays'] = $this->barangays;
        }

        return $arr;
    }
}
