<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'max_discount',
        'is_combinable'
    ];


    public  function calculateDiscount(float $amount): float
    {
        if ($this->type === 'percentage') {
            $discount = $amount * ($this->value / 100);
        } else {
            $discount = (float) $this->value;
        }

        if ($this->max_discount) {
            $discount = min($discount, (float) $this->max_discount);
        }


        return round($discount, 2);
    }
}
