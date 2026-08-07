<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distributor extends Model
{
    protected $fillable = [
        'top_rank',
        'name',
        'total_sales',
    ];

    protected function casts(): array
    {
        return [
            'top_rank' => 'integer',
            'total_sales' => 'decimal:2',
        ];
    }
}
