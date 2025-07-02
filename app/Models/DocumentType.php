<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Observers\DocumentTypeObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;
class DocumentType extends Model
{
    use Observer, SoftDeletes;

    protected $fillable = [
        'code',
        'constituent_type_id',
        'name',
        'description',
        'enabled',
        'view',
        'options',
        'content',
        'inputs',
        'tables',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public $searchFields = [];

    public $filterFields = [];

    public $sortFields = [
        'name' => ':name',
        'created' => ':created_at',
    ];

    public $constituentTypes = [
        1 => 'FREE TEMPLATE',
        2 => 'RESIDENT',
        3 => 'ESTABLISHMENT',
        4 => 'LOT/BUILDING'
    ];

    protected $casts = [
        'view' => 'json',
        'options' => 'json',
        'content' => 'json',
        'inputs' => 'array',
        'tables' => 'array',
    ];

    public function barangayDocuments()
    {
        return $this->hasMany(BarangayDocument::class, 'document_type_id');
    }

    public function activities()
    {
        return $this->morphMany(Activity::class, 'module');
    }

    // public function toArray()
    // {
    //     $arr = [
    //         'code' => $this->code,
    //         'constituent_type' => [
    //             'id' => $this->constituent_type_id,
    //             'name' => $this->constituentTypes[$this->constituent_type_id]
    //         ],
    //         'name' => $this->name,
    //         'description' => $this->description,
    //         'enabled' => $this->enabled,
    //         'created_at' => $this->created_at->toDateTimeString(),
    //         'updated_at' => $this->updated_at
    //             ? $this->updated_at->toDateTimeString()
    //             : $this->created_at->toDateTimeString()
    //     ];

    //     if (request()->has('my-barangay-options')):
    //         $arr['view'] = $this->view
    //             ? json_decode($this->view)
    //             : null;
    //         $arr['options'] = $this->options
    //             ? json_decode($this->options)
    //             : null;
    //         $arr['content'] = $this->content
    //             ? json_decode($this->content)
    //             : null;
    //         $arr['inputs'] = $this->inputs
    //             ? json_decode($this->inputs)
    //             : [];
    //         $arr['tables'] = $this->tables
    //             ? json_decode($this->tables)
    //             : [];
    //     endif;

    //     if (request()->has('admin-template-options')):
    //         $arr['view'] = $this->view
    //             ? json_decode($this->view)
    //             : null;
    //         $arr['options'] = $this->options
    //             ? json_decode($this->options)
    //             : null;
    //         $arr['content'] = $this->content
    //             ? json_decode($this->content)
    //             : null;
    //         $arr['inputs'] = $this->inputs
    //             ? json_decode($this->inputs)
    //             : [];
    //         $arr['tables'] = $this->tables
    //             ? json_decode($this->tables)
    //             : [];
    //     endif;

    //     return $arr;
    // }

    // public function toArrayView()
    // {
    //     return [
    //         'code' => $this->code,
    //         'constituent_type' => [
    //             'id' => $this->constituent_type_id,
    //             'name' => $this->constituentTypes[$this->constituent_type_id]
    //         ],
    //         'name' => $this->name,
    //         'description' => $this->description,
    //         'enabled' => $this->enabled,
    //         'view' => $this->view
    //             ? json_decode($this->view)
    //             : null,
    //         'options' => $this->options
    //             ? json_decode($this->options)
    //             : null,
    //         'content' => $this->content
    //             ? json_decode($this->content)
    //             : null,
    //         'inputs' => $this->inputs
    //             ? json_decode($this->inputs)
    //             : [],
    //         'tables' => $this->tables
    //             ? json_decode($this->tables)
    //             : [],
    //         'created_at' => $this->created_at->toDateTimeString(),
    //         'updated_at' => $this->updated_at
    //             ? $this->updated_at->toDateTimeString()
    //             : $this->created_at->toDateTimeString()
    //     ];
    // }

    // public function toArrayEdit()
    // {
    //     return [
    //         'constituent_type_id' => $this->constituent_type_id,
    //         'name' => $this->name,
    //         'description' => $this->description,
    //         'view' => $this->view
    //             ? json_decode($this->view)
    //             : null,
    //         'options' => $this->options
    //             ? json_decode($this->options)
    //             : null,
    //         'content' => $this->content
    //             ? json_decode($this->content)
    //             : null,
    //         'inputs' => $this->inputs
    //             ? json_decode($this->inputs)
    //             : [],
    //         'tables' => $this->tables
    //             ? json_decode($this->tables)
    //             : [],
    //     ];
    // }

    // public function toArrayMyBarangayRelated()
    // {
    //     return [
    //         'code' => $this->code,
    //         'constituent_type' => [
    //             'id' => $this->constituent_type_id,
    //             'name' => $this->constituentTypes[$this->constituent_type_id]
    //         ],
    //         'name' => $this->name,
    //         'description' => $this->description,
    //         'created_at' => $this->created_at->toDateTimeString(),
    //         'updated_at' => $this->updated_at
    //             ? $this->updated_at->toDateTimeString()
    //             : $this->created_at->toDateTimeString()
    //     ];
    // }
}
