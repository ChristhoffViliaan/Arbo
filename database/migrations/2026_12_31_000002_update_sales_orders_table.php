<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_orders', function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        // These two fields move to sales_order_items. Old values are kept in editing_histories.
        foreach (DB::table('sales_orders')->orderBy('id')->get() as $order) {
            DB::table('editing_histories')->insert([
                'action' => 'migrated',
                'actor_name' => 'System',
                'model_type' => 'App\\Models\\SalesOrder',
                'model_id' => $order->id,
                'record_label' => $order->order_number,
                'changes' => json_encode([
                    'old_product_description' => $order->product_description,
                    'old_quantity' => $order->quantity,
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::table('sales_orders', function (Blueprint $table): void {
            $table->dropColumn(['product_description', 'quantity']);
        });
    }

    public function down(): void
    {
        Schema::table('sales_orders', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('user_id');
            $table->text('product_description')->nullable();
            $table->decimal('quantity', 12, 2)->default(0);
        });
    }
};
