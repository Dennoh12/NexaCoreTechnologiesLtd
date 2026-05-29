<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'invoice_id', 'phone', 'amount', 'mpesa_receipt',
        'checkout_request_id', 'status', 'mpesa_response',
    ];

    protected function casts(): array
    {
        return [
            'amount'          => 'decimal:2',
            'mpesa_response'  => 'array',
        ];
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}
