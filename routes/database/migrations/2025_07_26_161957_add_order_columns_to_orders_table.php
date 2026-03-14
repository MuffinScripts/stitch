<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->string('serial_number')->nullable();
            $table->date('date')->nullable();
            $table->decimal('quantity', 8, 2)->nullable();
            $table->decimal('shirt_length', 8, 2)->nullable();
            $table->decimal('sleeves', 8, 2)->nullable();
            $table->decimal('shoulder', 8, 2)->nullable();
            $table->decimal('kolar_measurement', 8, 2)->nullable();
            $table->decimal('sherwani', 8, 2)->nullable();
            $table->decimal('chest', 8, 2)->nullable();
            $table->decimal('upar_lossing', 8, 2)->nullable();
            $table->decimal('lower_lossing', 8, 2)->nullable();
            $table->decimal('shalwar_length', 8, 2)->nullable();
            $table->decimal('bottom', 8, 2)->nullable();
            $table->decimal('pocket_pajama_length', 8, 2)->nullable();
            $table->decimal('normal_pajama_length', 8, 2)->nullable();

            // Stitching
            $table->string('front_pocket')->nullable();
            $table->string('side_pockets')->nullable();
            $table->string('trouser_zip')->nullable();
            $table->string('trouserside_pockets')->nullable();
            $table->string('single_caff')->nullable();
            $table->string('double_caff')->nullable();
            $table->string('kolar_style')->nullable();
            $table->string('full_sherwani')->nullable();
            $table->string('front_pati_length')->nullable();
            $table->string('front_pati_button')->nullable();
            $table->string('button_choice')->nullable();
            $table->string('round_sleeves')->nullable();
            $table->string('chak_pati_button')->nullable();
            $table->string('single_stitch')->nullable();
            $table->string('hidden_stitch')->nullable();
            $table->string('full_hidden_stitch')->nullable();
            $table->string('shining_stitch')->nullable();
            $table->string('double_stitch')->nullable();
            $table->string('bottom_embroidery')->nullable();
            $table->string('free_tex_stitching')->nullable();

            // Cutting
            $table->string('round_daman')->nullable();
            $table->string('square_daman')->nullable();
            $table->string('caff_sleeves')->nullable();
            $table->string('shalwar_lossing')->nullable();
            $table->string('pocket_pajama')->nullable();
            $table->string('normal_pajama')->nullable();
            $table->string('shoulder_down')->nullable();
            $table->string('arm_hole')->nullable();
            $table->string('sleeves_lossing')->nullable();
            $table->string('asan_length')->nullable();
            $table->string('free_tex_cutting')->nullable();

            // Payment
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->decimal('received_amount', 10, 2)->nullable();
            $table->decimal('balance_amount', 10, 2)->nullable();
            $table->decimal('makhrooz_amount', 10, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'customer_name', 'customer_phone', 'serial_number', 'date', 'quantity',
                'shirt_length', 'sleeves', 'shoulder', 'kolar_measurement', 'sherwani',
                'chest', 'upar_lossing', 'lower_lossing', 'shalwar_length', 'bottom',
                'pocket_pajama_length', 'normal_pajama_length',
                'front_pocket', 'side_pockets', 'trouser_zip', 'trouserside_pockets',
                'single_caff', 'double_caff', 'kolar_style', 'full_sherwani',
                'front_pati_length', 'front_pati_button', 'button_choice',
                'round_sleeves', 'chak_pati_button', 'single_stitch', 'hidden_stitch',
                'full_hidden_stitch', 'shining_stitch', 'double_stitch', 'bottom_embroidery',
                'free_tex_stitching', 'round_daman', 'square_daman', 'caff_sleeves',
                'shalwar_lossing', 'pocket_pajama', 'normal_pajama', 'shoulder_down',
                'arm_hole', 'sleeves_lossing', 'asan_length', 'free_tex_cutting',
                'total_amount', 'received_amount', 'balance_amount', 'makhrooz_amount'
            ]);     
        
        });
    }
};
