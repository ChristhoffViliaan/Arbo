<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\ShoppingCart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartItemController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($request, $data): void {
            $cart = $request->user()->shoppingCart()->firstOrCreate([]);
            $cart = ShoppingCart::query()->lockForUpdate()->findOrFail($cart->id);
            $product = Product::query()->lockForUpdate()->findOrFail($data['product_id']);
            $item = $cart->items()->where('product_id', $product->id)->first();
            $quantity = ($item?->quantity ?? 0) + $data['quantity'];

            $this->ensureStock($product, $quantity);

            if ($item === null) {
                $cart->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                ]);
            } else {
                $item->update(['quantity' => $quantity]);
            }
        });

        return redirect()->route('dashboard')->with('status', 'Product added to your cart.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($request, $cartItem, $data): void {
            $cart = $request->user()->shoppingCart()->firstOrFail();
            $item = $cart->items()->whereKey($cartItem->id)->firstOrFail();
            $product = Product::query()->lockForUpdate()->findOrFail($item->product_id);

            $this->ensureStock($product, $data['quantity']);

            $item->update(['quantity' => $data['quantity']]);
        });

        return redirect()->route('dashboard')->with('status', 'Cart quantity updated.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        $cart = $request->user()->shoppingCart()->firstOrFail();
        $cart->items()->whereKey($cartItem->id)->firstOrFail()->delete();

        return redirect()->route('dashboard')->with('status', 'Product removed from your cart.');
    }

    public function checkout(Request $request): RedirectResponse
    {
        $cartItems = $request->user()
            ->shoppingCart()
            ->with('items.product')
            ->first()
            ?->items ?? collect();

        if ($cartItems->isEmpty()) {
            return redirect()->route('dashboard')->with('status', 'Your cart is empty.');
        }

        foreach ($cartItems as $item) {
            if ($item->product->tracksInventory() && $item->quantity > $item->product->quantity) {
                return redirect()->route('dashboard')->with(
                    'status',
                    "The available stock for {$item->product->name} has changed. Please update your cart."
                );
            }
        }

        $lines = $cartItems->map(
            fn (CartItem $item): string => '- '.$item->product->name.' x '.$item->quantity
        )->implode("\n");

        $customerName = $request->user()->name ?: $request->user()->username;
        $message = "Hello Arbo, I would like to order:\n{$lines}\n\nName: {$customerName}";
        $number = preg_replace('/\D+/', '', (string) config('arbo.whatsapp_number', '6285940790005'));

        if ($number === '') {
            return redirect()->route('dashboard')->with('status', 'The WhatsApp order contact has not been configured.');
        }

        return redirect()->away('https://wa.me/'.$number.'?text='.rawurlencode($message));
    }

    private function ensureStock(Product $product, int $quantity): void
    {
        if ($product->tracksInventory() && $quantity > $product->quantity) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$product->quantity} units of {$product->name} are currently available.",
            ]);
        }
    }
}
