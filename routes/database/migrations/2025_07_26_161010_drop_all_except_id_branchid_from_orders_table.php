<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {




            $columnsToDrop = [
                'created_at',
                'updated_at',
                'aik_samny_size',
                'chakor_daman_size',
                'do_side_size',
                'gol_daman_size',
                'collar_detailed_size',
                'single_silai_size',
                'half_sherwani_size',
                'ghum_silai_size',
                'full_sherwani_size',
                'chamak_silai_size',
                'gol_bazo_bukram_size',
                'shalwar_zip_size',
                'kaf_size',
                'paincha_karahi_size',
                'double_kaf_size',
                'simple_pajama_size',
                'chak_pati_button_size',
                'pocket_pajama_size',
                'shirt_length',
                'sleeves',
                'shoulder',
                'kolar_measurement',
                'chest',
                'upar_lossing',
                'lower_lossing',
                'shalwar_length',
                'bottom',
                'pocket_pajama_length',
                'normal_pajama_length',
                'front_pocket',
                'side_pockets',
                'trouser_zip',
                'trouserside_pockets',
                'single_caff',
                'double_caff',
                'kolar_style'
            ];


            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    $table->dropColumn($column);
                }
            }
    
    


        });
    }

    public function down(): void
    {
        // Recreate dropped columns here if necessary
    }
};
