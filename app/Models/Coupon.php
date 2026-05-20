<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'type',
        'value',
        'min_order_amount',
        'expiry_date',
        'status'
    ];

    public function isValid($amount)
    {
        if (!$this->status) return false;
        if ($this->expiry_date && $this->expiry_date < now()->toDateString()) return false;
        if ($amount < $this->min_order_amount) return false;
        return true;
    }

    public function calculateDiscount($amount)
    {
        if ($this->type == 'percent') {
            return ($this->value / 100) * $amount;
        }
        return min($this->value, $amount);
    }
}
