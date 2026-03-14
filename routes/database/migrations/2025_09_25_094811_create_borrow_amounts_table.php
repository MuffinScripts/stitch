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
        Schema::create('borrow_amounts', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('name');
            $table->string('phone_number'); // ✅ New field
            $table->string('category');
            $table->decimal('total_amount', 10, 2);
            $table->decimal('received_amount', 10, 2)->default(0);
            $table->decimal('pending_amount', 10, 2)->storedAs('total_amount - received_amount');
            $table->enum('status', ['pending', 'clear'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrow_amounts');
    }
};
