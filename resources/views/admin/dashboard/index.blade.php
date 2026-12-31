@extends('dashboard.layout')

@section('title', 'Dashboard')
@section('heading', 'Your Dashboard')

@section('content')
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <p class="text-[#777972]">Welcome, {{ auth()->user()->username }}. Browse the Arbo collection and manage your cart.</p>
        @if (session('status'))
            <p class="rounded-xl bg-[#eaf2e6] px-4 py-3 text-sm font-semibold text-[#347a24]">{{ session('status') }}</p>
        @endif
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section id="products" class="mb-12">
        <div class="mb-5 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold">Available products</h2>
                <p class="mt-1 text-sm text-[#777972]">Choose a product to add it to your cart.</p>
            </div>
            <form method="GET" action="{{ route('dashboard') }}" class="flex w-full max-w-xl gap-2">
                <input type="search" name="search" value="{{ $search }}" placeholder="Search products..."
                       class="min-w-0 flex-1 rounded-xl border border-[#d6d7ce] bg-white px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                <button class="rounded-xl bg-[#17251b] px-5 py-3 font-bold text-white hover:bg-[#263b2b]">Search</button>
                @if ($search !== '')
                    <a href="{{ route('dashboard') }}" class="rounded-xl border border-[#d6d7ce] bg-white px-4 py-3 font-semibold">Clear</a>
                @endif
            </form>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($products as $product)
                <article class="overflow-hidden rounded-2xl border border-[#e1e1d8] bg-white shadow-sm">
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="h-48 w-full object-cover" loading="lazy">
                    <div class="space-y-3 p-5">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="text-lg font-semibold">{{ $product->name }}</h3>
                            @if (! $product->tracksInventory())
                                <span class="shrink-0 rounded-full bg-[#f2eee6] px-3 py-1 text-xs font-semibold text-[#77674a]">Availability by request</span>
                            @elseif ($product->quantity > 0)
                                <span class="shrink-0 rounded-full bg-[#eaf2e6] px-3 py-1 text-xs font-semibold text-[#347a24]">In stock</span>
                            @else
                                <span class="shrink-0 rounded-full bg-[#f2eee6] px-3 py-1 text-xs font-semibold text-[#77674a]">Out of stock</span>
                            @endif
                        </div>
                        <p class="min-h-12 text-sm text-[#777972]">{{ $product->description }}</p>
                        <p class="text-sm font-semibold">
                            @if ($product->show_price)
                                Rp {{ number_format($product->unit_price, 0, ',', '.') }}
                            @else
                                Contact us for pricing
                            @endif
                        </p>
                        @if (! $product->tracksInventory() || $product->quantity > 0)
                            <form method="POST" action="{{ route('dashboard.cart.store') }}" class="flex items-center gap-3 border-t border-[#eeeeea] pt-4">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <label class="sr-only" for="product-quantity-{{ $product->id }}">Quantity for {{ $product->name }}</label>
                                <input id="product-quantity-{{ $product->id }}" type="number" name="quantity" value="1" min="1"
                                       @if ($product->tracksInventory()) max="{{ $product->quantity }}" @endif
                                       class="w-20 rounded-lg border border-[#d6d7ce] px-3 py-2 outline-none focus:border-[#49a32d]">
                                <button class="flex-1 rounded-lg bg-[#49a32d] px-4 py-2 font-semibold text-white transition-colors hover:bg-[#3d8d26]">
                                    Add to cart
                                </button>
                            </form>
                        @else
                            <button type="button" disabled class="w-full rounded-lg bg-[#e6e7e1] px-4 py-2 font-semibold text-[#777972]">Currently unavailable</button>
                        @endif
                    </div>
                </article>
            @empty
                <p class="rounded-xl bg-white p-6 text-[#777972] sm:col-span-2 lg:col-span-3">
                    {{ $search !== '' ? 'No products matched your search.' : 'No products are available yet.' }}
                </p>
            @endforelse
        </div>
        <div class="pt-6">{{ $products->links() }}</div>
    </section>

    <section id="cart" class="rounded-2xl border border-[#e1e1d8] bg-white p-5 shadow-sm sm:p-7">
        <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold">My cart</h2>
                <p class="mt-1 text-sm text-[#777972]">{{ $cartItems->sum('quantity') }} item(s)</p>
            </div>
            @if ($pricedSubtotal > 0)
                <p class="text-sm font-semibold text-[#777972]">Shown-price subtotal: Rp {{ number_format($pricedSubtotal, 0, ',', '.') }}</p>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-[#f7f7f2] text-xs uppercase tracking-wide text-[#777972]">
                    <tr>
                        <th class="rounded-l-lg px-4 py-3">Product</th>
                        <th class="px-4 py-3">Unit price</th>
                        <th class="px-4 py-3">Quantity</th>
                        <th class="rounded-r-lg px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#eeeeea]">
                    @forelse ($cartItems as $item)
                        <tr>
                            <td class="px-4 py-4 font-semibold">{{ $item->product->name }}</td>
                            <td class="px-4 py-4 text-[#777972]">
                                @if ($item->product->show_price)
                                    Rp {{ number_format($item->product->unit_price, 0, ',', '.') }}
                                @else
                                    Contact us
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <form id="update-cart-item-{{ $item->id }}" method="POST" action="{{ route('dashboard.cart.update', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <label class="sr-only" for="cart-quantity-{{ $item->id }}">Quantity for {{ $item->product->name }}</label>
                                    <input id="cart-quantity-{{ $item->id }}" type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->quantity }}"
                                           class="w-24 rounded-lg border border-[#d6d7ce] px-3 py-2 outline-none focus:border-[#49a32d]">
                                </form>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex justify-end gap-2">
                                    <button type="submit" form="update-cart-item-{{ $item->id }}" class="rounded-lg border border-[#d6d7ce] px-3 py-2 font-semibold">Update</button>
                                    <form method="POST" action="{{ route('dashboard.cart.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-lg border border-red-200 px-3 py-2 font-semibold text-red-700">Remove</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-10 text-center text-[#777972]">Your cart is empty. Add a product to get started.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($cartItems->isNotEmpty())
            <div class="mt-5 flex flex-wrap items-center justify-between gap-4 border-t border-[#eeeeea] pt-5">
                <p class="text-sm text-[#777972]">Review your items with our team on WhatsApp to complete checkout.</p>
                <a href="{{ route('dashboard.cart.checkout') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#49b32c] px-5 py-3 font-semibold text-white transition-colors hover:bg-[#3d8d26]">
                    Checkout on WhatsApp <span aria-hidden="true">↗</span>
                </a>
            </div>
        @endif
    </section>
@endsection
