<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $primaryKey = 'code';

    protected $fillable = [
        'code',
        'name',
        'unit',
        'price'
    ];

    public function label(): HasOne
    {
        return $this->hasOne(Label::class);
    }
}
