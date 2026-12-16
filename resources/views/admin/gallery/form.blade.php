@extends('admin.layout')

@php($isEditing = isset($gallery))

@section('title', $isEditing ? 'Edit gallery image' : 'Add gallery image')
@section('heading', $isEditing ? 'Edit gallery image' : 'Add gallery image')

@section('content')
    <section class="max-w-3xl">
        <form method="POST" action="{{ $isEditing ? route('admin.gallery.update', $gallery) : route('admin.gallery.store') }}" class="flex flex-col gap-6 rounded-2xl border border-[#e1e1d8] bg-white p-5 shadow-sm sm:p-8">
            @csrf
            @if ($isEditing) @method('PUT') @endif
            <div class="flex flex-col gap-3">
                <label for="image" class="text-sm font-bold">Image path</label>
                @if ($isEditing)<img src="{{ asset('images/' . ltrim($gallery->image, '/')) }}" alt="{{ $gallery->alt_text }}" class="rounded-lg object-cover" style="width:224px;height:144px;max-width:100%;max-height:144px;">@endif
                <input id="image" name="image" type="text" value="{{ old('image', $gallery->image ?? '') }}" required maxlength="255" placeholder="ourgallery/1.png" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                <p class="text-xs text-[#777972]">Enter a path relative to the public images folder, for example ourgallery/1.png.</p>
                @error('image')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-2">
                <label for="alt_text" class="text-sm font-bold">Alt text</label>
                <input id="alt_text" name="alt_text" type="text" value="{{ old('alt_text', $gallery->alt_text ?? '') }}" required maxlength="255" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                @error('alt_text')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-wrap justify-end gap-3 border-t border-[#eeeeea] pt-5">
                <a href="{{ route('admin.gallery.index') }}" class="rounded-xl border border-[#d6d7ce] px-5 py-3 font-semibold">Cancel</a>
                <button type="submit" class="rounded-xl bg-[#17251b] px-5 py-3 font-bold text-white">{{ $isEditing ? 'Save changes' : 'Create gallery image' }}</button>
            </div>
        </form>
    </section>
@endsection
