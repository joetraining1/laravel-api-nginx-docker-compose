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
        Schema::table('sales', function (Blueprint $table){
            $table->foreign('user_id')
                    ->references('id')
                    ->on('users');
            $table->foreign('area_id')
                    ->references('id')
                    ->on('sales_areas');
        });

        Schema::table('sales_targets', function (Blueprint $table){
            $table->foreign('sales_id')
                    ->references('id')
                    ->on('sales');
        });

        Schema::table('sales_orders', function (Blueprint $table){
            $table->foreign('sales_id')
                    ->references('id')
                    ->on('sales');
            $table->foreign('customer_id')
                    ->references('id')
                    ->on('customers');
        });
        
        Schema::table('sales_order_items', function (Blueprint $table){
            $table->foreign('order_id')
                    ->references('id')
                    ->on('sales_orders');
            $table->foreign('product_id')
                    ->references('id')
                    ->on('products');
        });

        Schema::table('users', function (Blueprint $table){
            $table->foreign('role_id')
                    ->references('id')
                    ->on('user_roles');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
