<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'client_id', 'project_id', 'invoice_number', 'items',
        'subtotal', 'tax_rate', 'total', 'status',
        'issue_date', 'due_date', 'notes', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'items'      => 'array',
            'issue_date' => 'date',
            'due_date'   => 'date',
            'paid_at'    => 'datetime',
            'subtotal'   => 'decimal:2',
            'tax_rate'   => 'decimal:2',
            'total'      => 'decimal:2',
        ];
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'unpaid'    => '<span class="px-2 py-1 text-xs font-semibold bg-yellow-100 text-yellow-800 rounded-full">Unpaid</span>',
            'paid'      => '<span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">Paid</span>',
            'overdue'   => '<span class="px-2 py-1 text-xs font-semibold bg-red-100 text-red-800 rounded-full">Overdue</span>',
            'cancelled' => '<span class="px-2 py-1 text-xs font-semibold bg-gray-100 text-gray-800 rounded-full">Cancelled</span>',
            default     => '<span class="px-2 py-1 text-xs font-semibold bg-gray-100 text-gray-800 rounded-full">Unknown</span>',
        };
    }

    public static function generateNumber(): string
    {
        $last = static::latest()->first();
        $nextId = $last ? ($last->id + 1) : 1;
        return 'INV-' . date('Y') . '-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
    }
}
