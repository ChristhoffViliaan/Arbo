@extends('admin.layout')

@php($isEditing = isset($payment))

@section('title', $isEditing ? 'Edit payment' : 'Add payment')
@section('heading', $isEditing ? 'Edit payment' : 'Add payment')

@section('content')
    <section class="max-w-3xl">
        <form method="POST" action="{{ $isEditing ? route('admin.payments.update', $payment) : route('admin.payments.store') }}" class="flex flex-col gap-6 rounded-2xl border border-[#e1e1d8] bg-white p-5 shadow-sm sm:p-8">
            @csrf
            @if ($isEditing) @method('PUT') @endif
            <div class="flex flex-col gap-2">
                <label for="sales_order_id" class="text-sm font-bold">Sales order</label>
                <select id="sales_order_id" name="sales_order_id" required class="w-full rounded-xl border border-[#d6d7ce] bg-white px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    <option value="">Select a sales order</option>
                    @foreach ($salesOrders as $salesOrder)
                        <option value="{{ $salesOrder->id }}" @selected((string) old('sales_order_id', $payment->sales_order_id ?? '') === (string) $salesOrder->id)>{{ $salesOrder->order_number }} - {{ $salesOrder->customer_name }}</option>
                    @endforeach
                </select>
                @error('sales_order_id')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                @if ($salesOrders->isEmpty())<p class="text-xs text-[#777972]">Create a <a href="{{ route('admin.sales-orders.create') }}" class="text-[#347a24] underline">sales order</a> before recording a payment.</p>@endif
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="flex flex-col gap-2">
                    <label for="amount" class="text-sm font-bold">Amount</label>
                    <input id="amount" name="amount" type="number" value="{{ old('amount', $payment->amount ?? '') }}" required min="0.01" step="0.01" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('amount')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="payment_method" class="text-sm font-bold">Payment method</label>
                    <input id="payment_method" name="payment_method" type="text" value="{{ old('payment_method', $payment->payment_method ?? '') }}" required maxlength="255" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('payment_method')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="payment_date" class="text-sm font-bold">Payment date</label>
                    <input id="payment_date" name="payment_date" type="date" value="{{ old('payment_date', isset($payment) ? $payment->payment_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('payment_date')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2">
                    <label for="reference" class="text-sm font-bold">Reference <span class="font-normal text-[#777972]">(optional)</span></label>
                    <input id="reference" name="reference" type="text" value="{{ old('reference', $payment->reference ?? '') }}" maxlength="255" class="w-full rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                    @error('reference')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-2 sm:col-span-2">
                    <label for="status" class="text-sm font-bold">Status</label>
                    <select id="status" name="status" required class="w-full rounded-xl border border-[#d6d7ce] bg-white px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                        @foreach (['pending' => 'Pending verification', 'paid' => 'Confirmed paid', 'rejected' => 'Rejected'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $payment->status ?? 'pending') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="text-xs text-[#777972]">An administrator must confirm a payment manually. The status is not changed automatically.</p>
                    @error('status')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="flex flex-col gap-2">
                <label for="notes" class="text-sm font-bold">Notes <span class="font-normal text-[#777972]">(optional)</span></label>
                <textarea id="notes" name="notes" rows="4" maxlength="10000" class="w-full resize-y rounded-xl border border-[#d6d7ce] px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">{{ old('notes', $payment->notes ?? '') }}</textarea>
                @error('notes')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-wrap justify-end gap-3 border-t border-[#eeeeea] pt-5">
                <a href="{{ route('admin.payments.index') }}" class="rounded-xl border border-[#d6d7ce] px-5 py-3 font-semibold">Cancel</a>
                <button type="submit" class="rounded-xl bg-[#17251b] px-5 py-3 font-bold text-white">{{ $isEditing ? 'Save changes' : 'Create payment' }}</button>
            </div>
        </form>
    </section>
@endsection
