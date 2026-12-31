<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        $cartItems = $request->user()
            ->shoppingCart()
            ->with('items.product')
            ->first()
            ?->items ?? collect();

        $pricedSubtotal = $cartItems->sum(
            fn ($item): int => $item->product->show_price
                ? $item->product->unit_price * $item->quantity
                : 0
        );

        return view('admin.dashboard.index', compact('products', 'search', 'cartItems', 'pricedSubtotal'));
    }
}
