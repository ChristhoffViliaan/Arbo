<?php

namespace Database\Seeders;

use App\Models\CartItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ReceiveProduct;
use App\Models\ReceiveProductItem;
use App\Models\SalesHistory;
use App\Models\SalesOrder;
use App\Models\SalesOrderItem;
use App\Models\ShoppingCart;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Optional sample data for local testing. Not called by DatabaseSeeder.
 * Run: php artisan db:seed --class=DemoDataSeeder
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        if (Product::doesntExist()) {
            $this->call(ProductSeeder::class);
        }

        // Uses the real products, so no fake ones appear on the home page.
        $product = Product::orderBy('id')->firstOrFail();
        $user = User::factory()->create();

        $receipt = ReceiveProduct::factory()->create();
        $received = ReceiveProductItem::factory()->for($receipt)->for($product)->create();
        $receipt->update(['total_amount' => $received->subtotal]);

        $order = SalesOrder::factory()->for($user)->create();
        $sold = SalesOrderItem::factory()->for($order)->for($product)->create();
        $order->update(['total_amount' => $sold->subtotal]);
        Payment::factory()->for($order)->create(['amount' => $sold->subtotal]);

        SalesHistory::factory()->for($user)->for($product)->create();

        $cart = ShoppingCart::factory()->for($user)->create();
        CartItem::factory()->for($cart, 'cart')->for($product)->create();
    }
}
