@extends('admin.layout')

@section('title', 'Products')
@section('heading', 'Products')

@section('content')
    <section class="space-y-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route('admin.products.index') }}" class="flex w-full max-w-xl gap-2">
                <input type="search" name="search" value="{{ $search }}" placeholder="Search products by name, description or price..."
                       class="min-w-0 flex-1 rounded-xl border border-[#d6d7ce] bg-white px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                <button class="rounded-xl bg-[#17251b] px-5 py-3 font-bold text-white hover:bg-[#263b2b]">Search</button>
                @if ($search !== '')<a href="{{ route('admin.products.index') }}" class="rounded-xl border border-[#d6d7ce] px-4 py-3 font-semibold">Clear</a>@endif
            </form>
            <a href="{{ route('admin.products.create') }}" class="shrink-0 rounded-xl bg-[#49a32d] px-5 py-3 text-center font-bold text-white hover:bg-[#3d8d26]">Add product</a>
        </div>
        @if (session('status'))<p class="rounded-xl bg-[#eaf2e6] p-4 text-sm font-semibold text-[#347a24]">{{ session('status') }}</p>@endif
        <div class="overflow-x-auto rounded-2xl border border-[#e1e1d8] bg-white shadow-sm">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-[#f7f7f2] text-xs uppercase tracking-wide text-[#777972]"><tr><th class="px-5 py-4">Image</th><th class="px-5 py-4">Name</th><th class="px-5 py-4">Description</th><th class="px-5 py-4">Unit price</th><th class="px-5 py-4">Quantity</th><th class="px-5 py-4 text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-[#eeeeea]">
                    @forelse ($products as $product)
                        <tr><td class="px-5 py-4"><img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="rounded-lg object-cover" style="width:80px;height:56px;max-width:80px;max-height:56px;"></td><td class="px-5 py-4 font-semibold">{{ $product->name }}</td><td class="max-w-md px-5 py-4 text-[#777972]">{{ $product->description }}</td><td class="px-5 py-4">Rp {{ number_format($product->unit_price, 0, ',', '.') }}</td><td class="px-5 py-4">{{ $product->quantity }}</td><td class="px-5 py-4"><div class="flex justify-end gap-2"><a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg border border-[#d6d7ce] px-3 py-2 font-semibold">Edit</a><form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-200 px-3 py-2 font-semibold text-red-700">Delete</button></form></div></td></tr>
                    @empty<tr><td colspan="6" class="px-5 py-10 text-center text-[#777972]">{{ $search !== '' ? 'No products matched your search.' : 'No products have been added yet.' }}</td></tr>@endforelse
                </tbody>
            </table>
        </div>
        <div class="pt-4">
            {{ $products->links() }}
        </div>
    </section>
@endsection
