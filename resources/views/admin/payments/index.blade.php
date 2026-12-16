@extends('admin.layout')

@section('title', 'Payments')
@section('heading', 'Payments')

@section('content')
    <section class="space-y-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route('admin.payments.index') }}" class="flex w-full max-w-xl gap-2">
                <input type="search" name="search" value="{{ $search }}" placeholder="Search payments by order, reference or status..." class="min-w-0 flex-1 rounded-xl border border-[#d6d7ce] bg-white px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                <button class="rounded-xl bg-[#17251b] px-5 py-3 font-bold text-white">Search</button>
                @if ($search !== '')<a href="{{ route('admin.payments.index') }}" class="rounded-xl border border-[#d6d7ce] px-4 py-3 font-semibold">Clear</a>@endif
            </form>
            <a href="{{ route('admin.payments.create') }}" class="shrink-0 rounded-xl bg-[#49a32d] px-5 py-3 text-center font-bold text-white">Add payment</a>
        </div>
        @if (session('status'))<p class="rounded-xl bg-[#eaf2e6] p-4 text-sm font-semibold text-[#347a24]">{{ session('status') }}</p>@endif
        <div class="overflow-x-auto rounded-2xl border border-[#e1e1d8] bg-white shadow-sm">
            <table class="w-full min-w-[950px] text-left text-sm">
                <thead class="bg-[#f7f7f2] text-xs uppercase tracking-wide text-[#777972]"><tr><th class="px-5 py-4">Sales order</th><th class="px-5 py-4">Amount</th><th class="px-5 py-4">Method</th><th class="px-5 py-4">Date</th><th class="px-5 py-4">Reference</th><th class="px-5 py-4">Status</th><th class="px-5 py-4 text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-[#eeeeea]">
                    @forelse ($payments as $payment)
                        <tr><td class="px-5 py-4"><p class="font-semibold">{{ $payment->salesOrder?->order_number ?? 'Order unavailable' }}</p><p class="mt-1 text-xs text-[#777972]">{{ $payment->salesOrder?->customer_name }}</p></td><td class="px-5 py-4">{{ number_format((float) $payment->amount, 2) }}</td><td class="px-5 py-4">{{ $payment->payment_method }}</td><td class="px-5 py-4">{{ $payment->payment_date->format('M j, Y') }}</td><td class="px-5 py-4">{{ $payment->reference ?: '-' }}</td><td class="px-5 py-4">{{ $payment->status }}</td><td class="px-5 py-4"><div class="flex justify-end gap-2"><a href="{{ route('admin.payments.edit', $payment) }}" class="rounded-lg border border-[#d6d7ce] px-3 py-2 font-semibold">Edit</a><form method="POST" action="{{ route('admin.payments.destroy', $payment) }}" onsubmit="return confirm('Delete this payment?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-200 px-3 py-2 font-semibold text-red-700">Delete</button></form></div></td></tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-[#777972]">{{ $search !== '' ? 'No payments matched your search.' : 'No payments have been added yet.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pt-4">{{ $payments->links() }}</div>
    </section>
@endsection
