<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'category',
        'category_type', // ✅ Add this
        'amount',
        'branch_id'
    ];}
