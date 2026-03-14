<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory; // ✅ Correct

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    //
    protected $table = 'table__inventory';
    protected $fillable = [
        'category',
            'product_id', // <-- add this
            'product_name',
        'quantity',
        'total_price',
        'entry_date',
        'branch_id' // ✅ make sure this is included
    ];
}
?>