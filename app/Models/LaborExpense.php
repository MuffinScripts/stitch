<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaborExpense extends Model
{
    use HasFactory;

    protected $fillable = [
        'labor_id',
        'expense_date',
        'amount',
        'note',
    ];

    public function labor()
    {
        return $this->belongsTo(Labor::class);
    }
}
