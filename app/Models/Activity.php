<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Activity extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'module_type',
        'module_id',
        'description',
        'action',
        'data',
        'department_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public $actionOptions = [
        1 => 'created',
        2 => 'updated',
        3 => 'deleted'
    ];

    protected $casts = [
        'data' => 'json',
    ];

    public function auditor()
    {
        return $this->belongsTo(User::class, 'created_by')->first()
                ?->name ?? 'System';
    }

    public function toArray()
    {
        $arr = [
            'description' => $this->description,
            'action' => [
                'id' => $this->action,
                'name' => $this->actionOptions[$this->action]
            ],
            'data' => $this->data
                ? json_decode($this->data)
                : [],
            'audit_by' => $this->auditor(),
            'audit_at' => $this->created_at->toDateTimeString(),
        ];

        return $arr;
    }
}
