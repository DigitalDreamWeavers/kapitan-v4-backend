<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangayPosition extends Model
{
    protected $fillable = [
        'name',
        'description',
        'enabled',
        'created_by',
        'updated_by',
        'deleted_by',
    ];
    protected $casts = [
        'enabled' => 'boolean',
    ];

    public $searchFields = [];

    public $filterFields = [
        'id' => ':id',
    ];

    public $sortFields = [];

    public $rangeFields = [];

    public function toArray()
    {
        $arr = [
            'name' => $this->name,
            'description' => $this->description
        ];

        if (
            request()->has('admin-barangay-options') ||
            request()->has('admin-barangays-related') ||
            request()->has('my-barangay-options') ||
            request()->has('my-barangay-related')
        ):
            $arr['id'] = $this->id;
        endif;

        return $arr;
    }

}
