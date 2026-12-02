<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('company_values', 'icon_image')) {
            Schema::table('company_values', function (Blueprint $table): void {
                $table->string('icon_image')->nullable()->after('icon');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('company_values', 'icon_image')) {
            Schema::table('company_values', function (Blueprint $table): void {
                $table->dropColumn('icon_image');
            });
        }
    }
};
