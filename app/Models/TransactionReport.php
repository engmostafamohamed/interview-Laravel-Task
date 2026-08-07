<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransactionReport extends Model
{
    protected $fillable = [
        'invoice',
        'purchaser',
        'distributor',
        'referred_distributors',
        'order_date',
        'order_total',
        'percentage',
        'commission',
    ];

    protected function casts(): array
    {
        return [
            'referred_distributors' => 'integer',
            'order_date' => 'date',
            'order_total' => 'decimal:2',
            'commission' => 'decimal:2',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }
}
