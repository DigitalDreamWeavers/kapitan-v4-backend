<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Observers\InvoiceAttachmentObserver as Observer;
use Illuminate\Database\Eloquent\SoftDeletes;
class InvoiceAttachment extends Model
{
    use Observer, SoftDeletes;
    public $searchFields = [
        'name' => ':name'
    ];

	public $filterFields = [
        'invoiceCode' => 'slug:invoice_id',
        'attachmentType' => ':attachment_type'
    ];

	public $sortFields = [
        'created' => ':created_at'
    ];

    public $attachmentTypeOptions = [
        1 => 'OTHER ATTACHMENT',
        2 => 'RECEIPT/PAYMENT ATTACHMENT'
    ];

    public function invoice()
	{
		return $this->belongsTo(Invoice::class);
    }
    
    public function toArray()
	{
		$arr = [
            'attachment_type' => [
                'id' => $this->attachment_type,
                'name' => $this->attachmentTypeOptions[$this->attachment_type]
            ],
            'name' => $this->name,
            'description' => $this->description,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
		];

		$decoded_path = json_decode($this->path);

		$arr['path']['thumbnail'] = env('CDN_URL') . '/storage/' . $decoded_path->thumbnail;
		$arr['path']['compress'] = env('CDN_URL') . '/storage/' . $decoded_path->compress;

        if(request()->has('admin-invoice-attachments-related')):
            $arr['id'] = $this->id;
        endif;

        if(request()->has('my-barangay-attachments-related')):
            $arr['id'] = $this->id;
        endif;

		return $arr;
	}

    public function toArrayAdminInvoiceAttachmentsRelated()
    {
        $decoded_path = json_decode($this->path);
        
        return [
            'attachment_type' => [
                'id' => $this->attachment_type,
                'name' => $this->attachmentTypeOptions[$this->attachment_type]
            ],
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'path' => [
                'thumbnail' => env('CDN_URL') . '/storage/' . $decoded_path->thumbnail,
                'compress' => env('CDN_URL') . '/storage/' . $decoded_path->compress,
            ],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at
                ? $this->updated_at->toDateTimeString()
                : $this->created_at->toDateTimeString()
        ];
    }
}
