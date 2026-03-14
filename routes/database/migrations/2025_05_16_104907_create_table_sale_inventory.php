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
        Schema::create('table_sale_inventory', function (Blueprint $table) {
            $table->id();
                 $table->string('category');  // Cufflinks, Watches, Buttons
        $table->integer('quantity');
        $table->decimal('total_price', 10, 2);
        $table->date('sale_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_sale_inventory');
    }
};
