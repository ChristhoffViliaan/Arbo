@extends('admin.layout')

@section('title', 'Gallery')
@section('heading', 'Gallery')

@section('content')
    <section class="space-y-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route('admin.gallery.index') }}" class="flex w-full max-w-xl gap-2">
                <input type="search" name="search" value="{{ $search }}" placeholder="Search gallery images by path or alt text..." class="min-w-0 flex-1 rounded-xl border border-[#d6d7ce] bg-white px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                <button class="rounded-xl bg-[#17251b] px-5 py-3 font-bold text-white">Search</button>
                @if ($search !== '')<a href="{{ route('admin.gallery.index') }}" class="rounded-xl border border-[#d6d7ce] px-4 py-3 font-semibold">Clear</a>@endif
            </form>
            <a href="{{ route('admin.gallery.create') }}" class="shrink-0 rounded-xl bg-[#49a32d] px-5 py-3 text-center font-bold text-white">Add gallery image</a>
        </div>
        @if (session('status'))<p class="rounded-xl bg-[#eaf2e6] p-4 text-sm font-semibold text-[#347a24]">{{ session('status') }}</p>@endif
        <div class="overflow-x-auto rounded-2xl border border-[#e1e1d8] bg-white shadow-sm">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-[#f7f7f2] text-xs uppercase tracking-wide text-[#777972]"><tr><th class="px-5 py-4">Image</th><th class="px-5 py-4">Path</th><th class="px-5 py-4">Alt text</th><th class="px-5 py-4 text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-[#eeeeea]">
                    @forelse ($galleries as $gallery)
                        <tr><td class="px-5 py-4"><img src="{{ asset('images/' . ltrim($gallery->image, '/')) }}" alt="{{ $gallery->alt_text }}" class="rounded-lg object-cover" style="width:112px;height:72px;max-width:112px;max-height:72px;"></td><td class="px-5 py-4">{{ $gallery->image }}</td><td class="max-w-md px-5 py-4 text-[#777972]">{{ $gallery->alt_text }}</td><td class="px-5 py-4"><div class="flex justify-end gap-2"><a href="{{ route('admin.gallery.edit', $gallery) }}" class="rounded-lg border border-[#d6d7ce] px-3 py-2 font-semibold">Edit</a><form method="POST" action="{{ route('admin.gallery.destroy', $gallery) }}" onsubmit="return confirm('Delete this gallery image?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-200 px-3 py-2 font-semibold text-red-700">Delete</button></form></div></td></tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-[#777972]">{{ $search !== '' ? 'No gallery images matched your search.' : 'No gallery images have been added yet.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pt-4">{{ $galleries->links() }}</div>
    </section>
@endsection
