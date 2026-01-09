<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Label extends Model
{
    protected $fillable = [
        'path',
        'product_code',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_code');
    }
}
