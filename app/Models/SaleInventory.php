<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleInventory extends Model
{
    //

        protected $table = 'table_sale_inventory';

     protected $fillable = [
        'category',
        'product_name', // ✅ Make sure this is here
        'quantity',
        'total_price',
        'sale_date',
        'branch_id'
    ];


}
?>