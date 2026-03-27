<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'image'

    ];


    public function isInStock(int $qty = 1): bool
    {
        return $this->stock >= $qty;
    }


    public function getEffectivePrice(): float
    {
        $price = (float)$this->price;
        $dayOfWeek = now()->dayOfWeek;
        if ($dayOfWeek === 0 || $dayOfWeek === 6) {
            $price *= 1.10; // 10% off on weekends
        }


        return round($price, 2);
    }
}
