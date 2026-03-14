<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_name',
        'customer_phone',
        'serial_number',
        'date',
        'quantity',
        'shirt_length',
        'sleeves',
        'round_sleeves_cutting',
        'shoulder',
        'kolar_measurement',
        
        'sherwani_number',
        'chest',
        'upar_lossing',
        'lower_lossing',
        'shalwar_length',
        'bottom',
        'pocket_pajama_length',
        'normal_pajama_length',
        'total_amount',
        'received_amount',
        'balance_amount',
        'makhrooz_amount',
        'front_pocket',
        'side_pockets',
        'trouser_zip',
        'trouserside_pockets',
        'single_caff',
        'double_caff',
        'kolar_style',
        'sherwani_text',


        'full_sherwani',
        'front_pati_length',
        'front_pati_button',
        'button_choice',
        'round_sleeves',
        'chak_pati_button',
        'single_stitch',
        'hidden_stitch',
        'full_hidden_stitch',
        'shining_stitch',
        'double_stitch',
        'bottom_embroidery',
        'free_tex_stitching',
        'round_daman',
        'square_daman',
        'caff_sleeves',
        'shalwar_lossing',
        'pocket_pajama',
        'normal_pajama',
        'shoulder_down',
        'arm_hole',
        'sleeves_lossing',
        'asan_length',
        'free_tex_cutting',
        'branch_id',
        'discount'

    
    
    ];

}
