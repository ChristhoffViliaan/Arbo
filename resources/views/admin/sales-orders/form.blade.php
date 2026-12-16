@extends('admin.layout')

@php($isEditing = isset($salesOrder))

@section('title', $isEditing ? 'Edit sales order' : 'Add sales order')
@section('heading', $isEditing ? 'Edit sales order' : 'Add sales order')

@section('content')
    <section class="max-w-3xl">
        <form method="POST" action="{{ $isEditing ? route('admin.sales-orders.update', $salesOrder) : route('admin.sales-orders.store') }}" class="flex flex-col gap-6 rounded-2xl border border-[#e1e1d8] bg-white p-5 shadow-sm sm:p-8">
            @csrf
            @if ($isEditing) @method('PUT') @endif
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="flex flex-col gap-2">
                    <label for="order_number" class="text-sm font-bold">Order number</label>
                    <input id="order_number" name="order_number" type="text" value="{{ old('order_number', $salesOrder->order_number ?? '') }}" required maxlength="255" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('order_number')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="order_date" class="text-sm font-bold">Order date</label>
                    <input id="order_date" name="order_date" type="date" value="{{ old('order_date', isset($salesOrder) ? $salesOrder->order_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('order_date')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="customer_name" class="text-sm font-bold">Customer name</label>
                    <input id="customer_name" name="customer_name" type="text" value="{{ old('customer_name', $salesOrder->customer_name ?? '') }}" required maxlength="255" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('customer_name')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="customer_email" class="text-sm font-bold">Customer email <span class="font-normal text-[#777972]">(optional)</span></label>
                    <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email', $salesOrder->customer_email ?? '') }}" maxlength="255" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('customer_email')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="quantity" class="text-sm font-bold">Quantity</label>
                    <input id="quantity" name="quantity" type="number" value="{{ old('quantity', $salesOrder->quantity ?? '') }}" required min="0.01" step="0.01" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('quantity')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="total_amount" class="text-sm font-bold">Total amount</label>
                    <input id="total_amount" name="total_amount" type="number" value="{{ old('total_amount', $salesOrder->total_amount ?? '') }}" required min="0" step="0.01" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('total_amount')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2 sm:col-span-2">
                    <label for="status" class="text-sm font-bold">Status</label>
                    <input id="status" name="status" type="text" value="{{ old('status', $salesOrder->status ?? 'pending') }}" required maxlength="50" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('status')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="flex flex-col gap-2">
                <label for="product_description" class="text-sm font-bold">Product description</label>
                <textarea id="product_description" name="product_description" rows="4" maxlength="10000" required class="w-full resize-y rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">{{ old('product_description', $salesOrder->product_description ?? '') }}</textarea>
                @error('product_description')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-wrap justify-end gap-3 border-t border-[#eeeeea] pt-5">
                <a href="{{ route('admin.sales-orders.index') }}" class="rounded-xl border border-[#d6d7ce] px-5 py-3 font-semibold">Cancel</a>
                <button type="submit" class="rounded-xl bg-[#17251b] px-5 py-3 font-bold text-white">{{ $isEditing ? 'Save changes' : 'Create sales order' }}</button>
            </div>
        </form>
    </section>
@endsection
