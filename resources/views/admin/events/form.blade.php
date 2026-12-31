@extends('admin.layout')

@php($isEditing = isset($event))

@section('title', $isEditing ? 'Edit event' : 'Add event')
@section('heading', $isEditing ? 'Edit event' : 'Add event')

@section('content')
    <section class="max-w-3xl">
        <form method="POST" action="{{ $isEditing ? route('admin.events.update', $event) : route('admin.events.store') }}" class="flex flex-col gap-6 rounded-2xl border border-[#e1e1d8] bg-white p-5 shadow-sm sm:p-8">
            @csrf
            @if ($isEditing) @method('PUT') @endif
            <div class="flex flex-col gap-2">
                <label for="title" class="text-sm font-bold">Title</label>
                <input id="title" name="title" type="text" value="{{ old('title', $event->title ?? '') }}" required maxlength="255" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                @error('title')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-2">
                <label for="description" class="text-sm font-bold">Description <span class="font-normal text-[#777972]">(optional)</span></label>
                <textarea id="description" name="description" rows="4" maxlength="10000" class="w-full resize-y rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">{{ old('description', $event->description ?? '') }}</textarea>
                @error('description')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="flex flex-col gap-2">
                    <label for="discount_percentage" class="text-sm font-bold">Discount percentage</label>
                    <input id="discount_percentage" name="discount_percentage" type="number" value="{{ old('discount_percentage', $event->discount_percentage ?? '') }}" required min="0" max="100" step="0.01" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('discount_percentage')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="status" class="text-sm font-bold">Status</label>
                    <input id="status" name="status" type="text" value="{{ old('status', $event->status ?? 'draft') }}" required maxlength="50" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('status')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="starts_at" class="text-sm font-bold">Starts at</label>
                    <input id="starts_at" name="starts_at" type="date" value="{{ old('starts_at', isset($event) ? $event->starts_at->format('Y-m-d') : '') }}" required class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('starts_at')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="ends_at" class="text-sm font-bold">Ends at</label>
                    <input id="ends_at" name="ends_at" type="date" value="{{ old('ends_at', isset($event) ? $event->ends_at->format('Y-m-d') : '') }}" required class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('ends_at')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="flex flex-col gap-2">
                <label for="product_ids" class="text-sm font-bold">Products included in this event</label>
                <select id="product_ids" name="product_ids[]" multiple size="6" class="w-full rounded-xl border border-[#d6d7ce] bg-white px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected(in_array((string) $product->id, array_map('strval', old('product_ids', isset($event) ? $event->products->modelKeys() : [])), true))>{{ $product->name }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-[#777972]">Hold Ctrl (Windows) or Command (Mac) to select multiple products. A product can belong to more than one event.</p>
                @error('product_ids')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                @error('product_ids.*')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-wrap justify-end gap-3 border-t border-[#eeeeea] pt-5">
                <a href="{{ route('admin.events.index') }}" class="rounded-xl border border-[#d6d7ce] px-5 py-3 font-semibold">Cancel</a>
                <button type="submit" class="rounded-xl bg-[#17251b] px-5 py-3 font-bold text-white">{{ $isEditing ? 'Save changes' : 'Create event' }}</button>
            </div>
        </form>
    </section>
@endsection
