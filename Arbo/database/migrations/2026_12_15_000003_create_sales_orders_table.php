<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_orders', function (Blueprint $table) { 
            $table->id(); 
            $table->string('order_number')->unique(); 
            $table->string('customer_name'); 
            $table->string('customer_email')->nullable(); 
            $table->text('product_description'); 
            $table->decimal('quantity', 12, 2); 
            $table->decimal('total_amount', 14, 2); 
            $table->date('order_date'); 
            $table->string('status')->default('pending'); 
            $table->timestamps(); });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_orders');
    }
};
