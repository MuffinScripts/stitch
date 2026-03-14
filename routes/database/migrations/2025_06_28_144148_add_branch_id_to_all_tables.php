<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('table__inventory', function (Blueprint $table) {
            $table->unsignedBigInteger('branch_id')->nullable()->after('id');
        });
    
        Schema::table('table_sale_inventory', function (Blueprint $table) {
            $table->unsignedBigInteger('branch_id')->nullable()->after('id');
        });
    
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('branch_id')->nullable()->after('id');
        });
    
        Schema::table('expenses', function (Blueprint $table) {
            $table->unsignedBigInteger('branch_id')->nullable()->after('id');
        });
    }
    
    public function down()
    {
        Schema::table('table__inventory', function (Blueprint $table) {
            $table->dropColumn('branch_id');
        });
    
        Schema::table('table_sale_inventory', function (Blueprint $table) {
            $table->dropColumn('branch_id');
        });
    
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('branch_id');
        });
    
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn('branch_id');
        });
    }
};
