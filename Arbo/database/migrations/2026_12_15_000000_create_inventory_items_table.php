<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_items', function (Blueprint $table) { 
            $table->id(); 
            $table->string('name'); $table->string('category'); 
            $table->decimal('quantity', 12, 2)->default(0); 
            $table->string('unit', 30); 
            $table->decimal('minimum_stock', 12, 2)->default(0); 
            $table->string('location')->nullable(); 
            $table->text('notes')->nullable(); 
            $table->timestamps(); });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};
