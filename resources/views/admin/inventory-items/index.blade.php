@extends('admin.layout')

@section('title', 'Inventory')
@section('heading', 'Inventory')

@section('content')
    <section class="space-y-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route('admin.inventory-items.index') }}" class="flex w-full max-w-xl gap-2">
                <input type="search" name="search" value="{{ $search }}" placeholder="Search inventory by name, category or location..."
                       class="min-w-0 flex-1 rounded-xl border border-[#d6d7ce] bg-white px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                <button class="rounded-xl bg-[#17251b] px-5 py-3 font-bold text-white">Search</button>
                @if ($search !== '')<a href="{{ route('admin.inventory-items.index') }}" class="rounded-xl border border-[#d6d7ce] px-4 py-3 font-semibold">Clear</a>@endif
            </form>
            <a href="{{ route('admin.inventory-items.create') }}" class="shrink-0 rounded-xl bg-[#49a32d] px-5 py-3 text-center font-bold text-white">Add inventory item</a>
        </div>
        @if (session('status'))<p class="rounded-xl bg-[#eaf2e6] p-4 text-sm font-semibold text-[#347a24]">{{ session('status') }}</p>@endif
        <div class="overflow-x-auto rounded-2xl border border-[#e1e1d8] bg-white shadow-sm">
            <table class="w-full min-w-[950px] text-left text-sm">
                <thead class="bg-[#f7f7f2] text-xs uppercase tracking-wide text-[#777972]"><tr><th class="px-5 py-4">Item</th><th class="px-5 py-4">Category</th><th class="px-5 py-4">Quantity</th><th class="px-5 py-4">Minimum stock</th><th class="px-5 py-4">Location</th><th class="px-5 py-4 text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-[#eeeeea]">
                    @forelse ($inventoryItems as $inventoryItem)
                        <tr>
                            <td class="px-5 py-4"><p class="font-semibold">{{ $inventoryItem->name }}</p><p class="mt-1 text-xs text-[#777972]">{{ $inventoryItem->notes }}</p></td>
                            <td class="px-5 py-4">{{ $inventoryItem->category }}</td>
                            <td class="px-5 py-4">{{ $inventoryItem->quantity }} {{ $inventoryItem->unit }}</td>
                            <td class="px-5 py-4">{{ $inventoryItem->minimum_stock }} {{ $inventoryItem->unit }}</td>
                            <td class="px-5 py-4">{{ $inventoryItem->location ?: 'Not set' }}</td>
                            <td class="px-5 py-4"><div class="flex justify-end gap-2"><a href="{{ route('admin.inventory-items.edit', $inventoryItem) }}" class="rounded-lg border border-[#d6d7ce] px-3 py-2 font-semibold">Edit</a><form method="POST" action="{{ route('admin.inventory-items.destroy', $inventoryItem) }}" onsubmit="return confirm('Delete this inventory item?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-200 px-3 py-2 font-semibold text-red-700">Delete</button></form></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-[#777972]">{{ $search !== '' ? 'No inventory items matched your search.' : 'No inventory items have been added yet.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pt-4">{{ $inventoryItems->links() }}</div>
    </section>
@endsection
