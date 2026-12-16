@extends('admin.layout')

@section('title', 'Sales orders')
@section('heading', 'Sales orders')

@section('content')
    <section class="space-y-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route('admin.sales-orders.index') }}" class="flex w-full max-w-xl gap-2">
                <input type="search" name="search" value="{{ $search }}" placeholder="Search orders by number, customer or status..." class="min-w-0 flex-1 rounded-xl border border-[#d6d7ce] bg-white px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                <button class="rounded-xl bg-[#17251b] px-5 py-3 font-bold text-white">Search</button>
                @if ($search !== '')<a href="{{ route('admin.sales-orders.index') }}" class="rounded-xl border border-[#d6d7ce] px-4 py-3 font-semibold">Clear</a>@endif
            </form>
            <a href="{{ route('admin.sales-orders.create') }}" class="shrink-0 rounded-xl bg-[#49a32d] px-5 py-3 text-center font-bold text-white">Add sales order</a>
        </div>
        @if (session('status'))<p class="rounded-xl bg-[#eaf2e6] p-4 text-sm font-semibold text-[#347a24]">{{ session('status') }}</p>@endif
        <div class="overflow-x-auto rounded-2xl border border-[#e1e1d8] bg-white shadow-sm">
            <table class="w-full min-w-[1050px] text-left text-sm">
                <thead class="bg-[#f7f7f2] text-xs uppercase tracking-wide text-[#777972]"><tr><th class="px-5 py-4">Order</th><th class="px-5 py-4">Customer</th><th class="px-5 py-4">Product</th><th class="px-5 py-4">Quantity</th><th class="px-5 py-4">Total</th><th class="px-5 py-4">Date</th><th class="px-5 py-4">Status</th><th class="px-5 py-4 text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-[#eeeeea]">
                    @forelse ($salesOrders as $salesOrder)
                        <tr><td class="px-5 py-4 font-semibold">{{ $salesOrder->order_number }}<p class="mt-1 text-xs font-normal text-[#777972]">{{ $salesOrder->payments_count }} payments</p></td><td class="px-5 py-4">{{ $salesOrder->customer_name }}<p class="mt-1 text-xs text-[#777972]">{{ $salesOrder->customer_email }}</p></td><td class="max-w-sm px-5 py-4 text-[#777972]">{{ $salesOrder->product_description }}</td><td class="px-5 py-4">{{ $salesOrder->quantity }}</td><td class="px-5 py-4">{{ number_format((float) $salesOrder->total_amount, 2) }}</td><td class="px-5 py-4">{{ $salesOrder->order_date->format('M j, Y') }}</td><td class="px-5 py-4">{{ $salesOrder->status }}</td><td class="px-5 py-4"><div class="flex justify-end gap-2"><a href="{{ route('admin.sales-orders.edit', $salesOrder) }}" class="rounded-lg border border-[#d6d7ce] px-3 py-2 font-semibold">Edit</a><form method="POST" action="{{ route('admin.sales-orders.destroy', $salesOrder) }}" onsubmit="return confirm('Delete this sales order? Payments will also be deleted.')">@csrf @method('DELETE')<button class="rounded-lg border border-red-200 px-3 py-2 font-semibold text-red-700">Delete</button></form></div></td></tr>
                    @empty
                        <tr><td colspan="8" class="px-5 py-10 text-center text-[#777972]">{{ $search !== '' ? 'No sales orders matched your search.' : 'No sales orders have been added yet.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pt-4">{{ $salesOrders->links() }}</div>
    </section>
@endsection
