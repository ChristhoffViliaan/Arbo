@extends('admin.layout')

@php($isEditing = isset($blog))

@section('title', $isEditing ? 'Edit blog post' : 'Add blog post')
@section('heading', $isEditing ? 'Edit blog post' : 'Add blog post')

@section('content')
    <section class="max-w-3xl">
        <form method="POST" action="{{ $isEditing ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}" class="flex flex-col gap-6 rounded-2xl border border-[#e1e1d8] bg-white p-5 shadow-sm sm:p-8">
            @csrf
            @if ($isEditing) @method('PUT') @endif
            <div class="flex flex-col gap-2">
                <label for="title" class="text-sm font-bold">Title</label>
                <input id="title" name="title" type="text" value="{{ old('title', $blog->title ?? '') }}" required maxlength="255" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                @error('title')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-2">
                <label for="subtext" class="text-sm font-bold">Subtext</label>
                <input id="subtext" name="subtext" type="text" value="{{ old('subtext', $blog->subtext ?? '') }}" required maxlength="255" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                @error('subtext')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-2">
                <label for="description" class="text-sm font-bold">Description</label>
                <textarea id="description" name="description" rows="5" maxlength="10000" required class="w-full resize-y rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">{{ old('description', $blog->description ?? '') }}</textarea>
                @error('description')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-col gap-3">
                <label for="image" class="text-sm font-bold">Image path</label>
                @if ($isEditing)<img src="{{ asset('images/' . ltrim($blog->image, '/')) }}" alt="{{ $blog->title }}" class="rounded-lg object-cover" style="width:192px;height:128px;max-width:100%;max-height:128px;">@endif
                <input id="image" name="image" type="text" value="{{ old('image', $blog->image ?? '') }}" required maxlength="255" placeholder="ourblog/1.png" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                <p class="text-xs text-[#777972]">Enter a path relative to the public images folder, for example ourblog/1.png.</p>
                @error('image')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-wrap justify-end gap-3 border-t border-[#eeeeea] pt-5">
                <a href="{{ route('admin.blogs.index') }}" class="rounded-xl border border-[#d6d7ce] px-5 py-3 font-semibold">Cancel</a>
                <button type="submit" class="rounded-xl bg-[#17251b] px-5 py-3 font-bold text-white">{{ $isEditing ? 'Save changes' : 'Create blog post' }}</button>
            </div>
        </form>
    </section>
@endsection
