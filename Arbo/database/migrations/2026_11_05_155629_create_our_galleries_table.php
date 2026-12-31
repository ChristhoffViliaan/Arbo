<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('our_galleries', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('alt_text');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('our_galleries');
    }
};
