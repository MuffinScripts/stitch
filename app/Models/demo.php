<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class demo extends Model
{
        protected $table = 'table_demo';

    protected $fillable =  [

        'FirstName',
        'LastName',
        'qty',
        'price',
        'text'

    ];

}
