<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->unsignedBigInteger('unit_price')->default(0)->after('image');
            $table->unsignedInteger('quantity')->default(0)->after('unit_price');
            $table->boolean('show_price')->default(false)->after('quantity');
        });

        // Convert the old text price. The original text is kept in editing_histories.
        foreach (DB::table('products')->orderBy('id')->get() as $product) {
            // Accepts forms such as "15000", "15.000", "Rp 15.000,00" and "IDR 15,000".
            $isNumber = preg_match(
                '/^\s*(?:Rp\.?|IDR)?\s*(\d{1,3}(?:([.,])\d{3})(?:\2\d{3})*|\d+)(?:,00|,-)?\s*$/i',
                $product->price,
                $match
            );

            if ($isNumber) {
                DB::table('products')->where('id', $product->id)->update([
                    'unit_price' => (int) str_replace(['.', ','], '', $match[1]),
                ]);
            }

            DB::table('editing_histories')->insert([
                'action' => 'migrated',
                'actor_name' => 'System',
                'model_type' => 'App\\Models\\Product',
                'model_id' => $product->id,
                'record_label' => $product->name,
                'changes' => json_encode(['old_price' => $product->price]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn('price');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->string('price')->default('0');
        });

        DB::table('products')->update(['price' => DB::raw('unit_price')]);

        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn(['unit_price', 'quantity', 'show_price']);
        });
    }
};
