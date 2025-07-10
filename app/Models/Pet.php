<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    protected $fillable = [
        'resident_id',
        'name',
        'photo',
        'type',
        'gender',
        'breed',
        'date_of_birth',
    ];

    public $genders = [
        1 => "MALE",
        2 => "FEMALE"
    ];

    public $types = [
        1 => "DOG",
        2 => "CAT",
        3 => "BIRD",
        4 => "FISH",
        5 => "OTHER"
    ];
    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function age()
    {
        return $this->date_of_birth ? now()->diffInYears(Carbon::parse($this->date_of_birth)) : null;

    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'resident_id' => $this->resident_id,
            'name' => $this->name,
            'photo' => $this->photo ? getDOAsset($this->photo) : null,
            'sex' => $this->gender ? $this->genders[$this->gender] : 'N/A',
            'type' => $this->gender ? $this->types[$this->type] : 'N/A',
            'date_of_birth' => $this->date_of_birth ? $this->date_of_birth : null,
            'created_at' => $this->created_at ? $this->created_at : null,
            'updated_at' => $this->updated_at ? $this->updated_at : null,
        ];
    }
}
