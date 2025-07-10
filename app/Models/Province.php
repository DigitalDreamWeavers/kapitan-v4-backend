<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    // protected $connection = 'pulitikadb';
    protected $connection = 'pulitikaph';

    protected $fillable = [
        'psgc_code',
        'name',
        'reg_code',
        'prov_code',
    ];

    public $searchFields = [
        'name' => ':name',
    ];

    public $filterFields = [];

    public $sortFields = [
        'name' => ':name',
    ];

    public function cities()
    {
        return $this->hasMany(City::class, 'prov_code', 'prov_code');
    }

    public function barangays()
    {
        return $this->hasManyThrough(Barangay::class, City::class, 'prov_code', 'city_code', 'prov_code', 'city_code');
    }

    public function toArray()
    {
        $arr = [
            'name' => strtoupper($this->name),
            'prov_code' => $this->prov_code,
            'reg_code' => $this->reg_code,
            'psgc_code' => $this->psgc_code,
        ];

        if (request()->has('with-cities')) {
            $arr['cities'] = $this->cities;
        }

        if (request()->has('with-barangays')) {
            $arr['barangays'] = $this->barangays;
        }

        return $arr;
    }
}
