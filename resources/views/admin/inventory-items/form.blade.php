@extends('admin.layout')

@php($isEditing = isset($inventoryItem))

@section('title', $isEditing ? 'Edit inventory item' : 'Add inventory item')
@section('heading', $isEditing ? 'Edit inventory item' : 'Add inventory item')

@section('content')
    <section class="max-w-3xl">
        <form method="POST" action="{{ $isEditing ? route('admin.inventory-items.update', $inventoryItem) : route('admin.inventory-items.store') }}" class="flex flex-col gap-6 rounded-2xl border border-[#e1e1d8] bg-white p-5 shadow-sm sm:p-8">
            @csrf
            @if ($isEditing) @method('PUT') @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="flex flex-col gap-2">
                    <label for="name" class="text-sm font-bold">Item name</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $inventoryItem->name ?? '') }}" required maxlength="255" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('name')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="category" class="text-sm font-bold">Category</label>
                    <input id="category" name="category" type="text" value="{{ old('category', $inventoryItem->category ?? '') }}" required maxlength="255" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('category')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="quantity" class="text-sm font-bold">Quantity</label>
                    <input id="quantity" name="quantity" type="number" value="{{ old('quantity', $inventoryItem->quantity ?? '0') }}" required min="0" step="0.01" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('quantity')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="unit" class="text-sm font-bold">Unit</label>
                    <input id="unit" name="unit" type="text" value="{{ old('unit', $inventoryItem->unit ?? '') }}" required maxlength="30" placeholder="e.g. kg, pcs, m³" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('unit')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="minimum_stock" class="text-sm font-bold">Minimum stock</label>
                    <input id="minimum_stock" name="minimum_stock" type="number" value="{{ old('minimum_stock', $inventoryItem->minimum_stock ?? '0') }}" required min="0" step="0.01" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('minimum_stock')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="location" class="text-sm font-bold">Location <span class="font-normal text-[#777972]">(optional)</span></label>
                    <input id="location" name="location" type="text" value="{{ old('location', $inventoryItem->location ?? '') }}" maxlength="255" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('location')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="flex flex-col gap-2">
                <label for="notes" class="text-sm font-bold">Notes <span class="font-normal text-[#777972]">(optional)</span></label>
                <textarea id="notes" name="notes" rows="4" maxlength="10000" class="w-full resize-y rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">{{ old('notes', $inventoryItem->notes ?? '') }}</textarea>
                @error('notes')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-wrap justify-end gap-3 border-t border-[#eeeeea] pt-5">
                <a href="{{ route('admin.inventory-items.index') }}" class="rounded-xl border border-[#d6d7ce] px-5 py-3 font-semibold">Cancel</a>
                <button type="submit" class="rounded-xl bg-[#17251b] px-5 py-3 font-bold text-white">{{ $isEditing ? 'Save changes' : 'Create inventory item' }}</button>
            </div>
        </form>
    </section>
@endsection
