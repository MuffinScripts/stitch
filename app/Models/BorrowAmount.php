<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class BorrowAmount extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'name',
        'phone_number', // ✅
        'category',
        'total_amount',
        'received_amount',
        'status',
        'branch_id',   // ✅
    ];

    protected $appends = ['pending_amount'];

    public function getPendingAmountAttribute()
    {
        return $this->total_amount - $this->received_amount;
    }
}
