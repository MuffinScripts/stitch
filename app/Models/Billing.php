<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Billing extends Model
{
 
protected $fillable = [
    'date', 'name', 'category', 'total_amount', 'received_amount', 'pending_amount', 'status', 'branch_id'
];





    // Auto set pending and status before saving
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($billing) {
            $billing->pending_amount = $billing->total_amount - $billing->received_amount;
            $billing->status = $billing->pending_amount > 0 ? 'pending' : 'clear';
        });
    }}
