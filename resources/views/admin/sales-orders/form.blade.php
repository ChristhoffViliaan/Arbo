@extends('admin.layout')

@php
    $isEditing = isset($salesOrder);
    $hasPayments = $isEditing && $salesOrder->payments->isNotEmpty();
    $initialItems = old('items');

    if (! is_array($initialItems)) {
        $initialItems = $isEditing
            ? $salesOrder->items->map(fn ($item) => [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
            ])->all()
            : [];
    }

    if ($initialItems === [] && ! $hasPayments) {
        $initialItems = [['product_id' => '', 'quantity' => 1, 'unit_price' => 0]];
    }
@endphp

@section('title', $isEditing ? 'Edit sales order' : 'Add sales order')
@section('heading', $isEditing ? 'Edit sales order' : 'Add sales order')

@section('content')
    <script src="{{ asset('js/sales-order-items.js') }}" defer></script>
    <section class="max-w-5xl space-y-5">
        @if ($hasPayments)
            <p class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">This order has payment records. Its product lines and total are locked so the recorded payment amount is not silently changed.</p>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ $isEditing ? route('admin.sales-orders.update', $salesOrder) : route('admin.sales-orders.store') }}" class="flex flex-col gap-6 rounded-2xl border border-[#e1e1d8] bg-white p-5 shadow-sm sm:p-8">
            @csrf
            @if ($isEditing) @method('PUT') @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="flex flex-col gap-2">
                    <label for="order_number" class="text-sm font-bold">Order number</label>
                    <input id="order_number" name="order_number" type="text" value="{{ old('order_number', $salesOrder->order_number ?? '') }}" required maxlength="255" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d]">
                    @error('order_number')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="order_date" class="text-sm font-bold">Order date</label>
                    <input id="order_date" name="order_date" type="date" value="{{ old('order_date', isset($salesOrder) ? $salesOrder->order_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d]">
                    @error('order_date')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="customer_name" class="text-sm font-bold">Customer name</label>
                    <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name', $salesOrder->customer_name ?? '') }}" required maxlength="255" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d]">
                    @error('customer_name')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="customer_email" class="text-sm font-bold">Customer email <span class="font-normal text-[#777972]">(optional)</span></label>
                    <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email', $salesOrder->customer_email ?? '') }}" maxlength="255" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d]">
                    @error('customer_email')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2 sm:col-span-2">
                    <label for="status" class="text-sm font-bold">Status</label>
                    <input id="status" name="status" type="text" value="{{ old('status', $salesOrder->status ?? 'pending') }}" required maxlength="50" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d]">
                    @error('status')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div><h3 class="text-lg font-bold">Order items</h3><p class="text-sm text-[#777972]">The total is calculated from the product quantities and unit prices below.</p></div>
                    @unless ($hasPayments)
                        <button type="button" data-add-order-item class="rounded-lg bg-[#eaf2e6] px-4 py-2 text-sm font-bold text-[#347a24]">Add product</button>
                    @endunless
                </div>

                @if ($hasPayments && $initialItems === [])
                    <p class="rounded-lg bg-[#f7f7f2] p-4 text-sm text-[#777972]">This older order has no saved product lines. Its recorded payment is retained; add no new lines to avoid changing the paid amount.</p>
                @endif
                <div data-sales-order-items class="space-y-3">
                    @foreach ($initialItems as $index => $item)
                        <div class="grid gap-3 rounded-xl border border-[#e1e1d8] p-4 sm:grid-cols-[minmax(0,2fr)_minmax(100px,1fr)_minmax(130px,1fr)_auto]" data-order-item-row>
                            <div class="flex flex-col gap-2">
                                <label class="text-xs font-bold" for="order-product-{{ $index }}">Product</label>
                                <select id="order-product-{{ $index }}" name="items[{{ $index }}][product_id]" required data-order-product @disabled($hasPayments) class="w-full rounded-lg border border-[#d6d7ce] bg-white px-3 py-2">
                                    <option value="">Select a product</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" data-unit-price="{{ $product->unit_price }}" @selected((string) ($item['product_id'] ?? '') === (string) $product->id)>{{ $product->name }}</option>
                                    @endforeach
                                </select>
                                @if ($hasPayments)<input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $item['product_id'] }}">@endif
                                @error("items.{$index}.product_id")<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-xs font-bold" for="order-quantity-{{ $index }}">Quantity</label>
                                <input id="order-quantity-{{ $index }}" name="items[{{ $index }}][quantity]" type="number" min="1" max="4294967295" value="{{ $item['quantity'] ?? 1 }}" required @readonly($hasPayments) class="w-full rounded-lg border border-[#d6d7ce] px-3 py-2">
                                @error("items.{$index}.quantity")<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="text-xs font-bold" for="order-price-{{ $index }}">Unit price (Rp)</label>
                                <input id="order-price-{{ $index }}" name="items[{{ $index }}][unit_price]" type="number" min="0" step="1" value="{{ $item['unit_price'] ?? 0 }}" required @readonly($hasPayments) class="w-full rounded-lg border border-[#d6d7ce] px-3 py-2">
                                @error("items.{$index}.unit_price")<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div class="flex items-end">
                                @unless ($hasPayments)<button type="button" data-remove-order-item class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-700">Remove</button>@endunless
                            </div>
                        </div>
                    @endforeach
                </div>
                @error('items')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            @unless ($hasPayments)
                <template data-order-item-template>
                    <div class="grid gap-3 rounded-xl border border-[#e1e1d8] p-4 sm:grid-cols-[minmax(0,2fr)_minmax(100px,1fr)_minmax(130px,1fr)_auto]" data-order-item-row>
                        <div class="flex flex-col gap-2">
                            <label class="text-xs font-bold" for="order-product-__INDEX__">Product</label>
                            <select id="order-product-__INDEX__" name="items[__INDEX__][product_id]" required data-order-product class="w-full rounded-lg border border-[#d6d7ce] bg-white px-3 py-2">
                                <option value="">Select a product</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" data-unit-price="{{ $product->unit_price }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex flex-col gap-2"><label class="text-xs font-bold" for="order-quantity-__INDEX__">Quantity</label><input id="order-quantity-__INDEX__" name="items[__INDEX__][quantity]" type="number" min="1" max="4294967295" value="1" required class="w-full rounded-lg border border-[#d6d7ce] px-3 py-2"></div>
                        <div class="flex flex-col gap-2"><label class="text-xs font-bold" for="order-price-__INDEX__">Unit price (Rp)</label><input id="order-price-__INDEX__" name="items[__INDEX__][unit_price]" type="number" min="0" step="1" value="0" required class="w-full rounded-lg border border-[#d6d7ce] px-3 py-2"></div>
                        <div class="flex items-end"><button type="button" data-remove-order-item class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-700">Remove</button></div>
                    </div>
                </template>
            @endunless

            <div class="flex flex-wrap justify-end gap-3 border-t border-[#eeeeea] pt-5">
                <a href="{{ route('admin.sales-orders.index') }}" class="rounded-xl border border-[#d6d7ce] px-5 py-3 font-semibold">Cancel</a>
                <button type="submit" class="rounded-xl bg-[#17251b] px-5 py-3 font-bold text-white">{{ $isEditing ? 'Save changes' : 'Create sales order' }}</button>
            </div>
        </form>
    </section>
@endsection
