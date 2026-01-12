<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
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
    /**
     * @return HasOne<Label,Product>
     */
    public function label(): HasOne
    {
        return $this->hasOne(Label::class);
    }

    protected function price(): Attribute
    {
        return Attribute::make(
            get: fn($value) => number_format($value / 100, 2, ',', '.')
        );
    }
}
