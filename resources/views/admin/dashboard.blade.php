@extends('admin.layout')

@section('title', 'Admin Dashboard')
@section('heading', 'Admin Dashboard')

@section('content')
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <p class="text-[#777972]">
            Welcome, {{ auth()->user()->username }}.
            @if (auth()->user()->is_admin)
                Choose a section to manage.
            @else
                You are signed in. Website management features are available to administrators only.
            @endif
        </p>
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="rounded-lg bg-[#17251b] px-5 py-2 text-sm font-semibold text-white transition-colors hover:bg-[#49b32c]">
                Logout
            </button>
        </form>
    </div>

    @if (auth()->user()->is_admin)
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('admin.products.index') }}" class="rounded-xl bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <h3 class="text-lg font-semibold">Products</h3>
            <p class="mt-2 text-sm text-[#777972]">Add, edit, and remove products.</p>
        </a>
        <a href="{{ route('admin.members.index') }}" class="rounded-xl bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <h3 class="text-lg font-semibold">Members</h3>
            <p class="mt-2 text-sm text-[#777972]">Manage team members.</p>
        </a>
        <a href="{{ route('admin.company-values.index') }}" class="rounded-xl bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <h3 class="text-lg font-semibold">Company Values</h3>
            <p class="mt-2 text-sm text-[#777972]">Manage the company's values.</p>
        </a>
        <a href="{{ route('admin.social-media.index') }}" class="rounded-xl bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <h3 class="text-lg font-semibold">Social Media</h3>
            <p class="mt-2 text-sm text-[#777972]">Manage social media links.</p>
        </a>
        <a href="{{ route('admin.inventory-items.index') }}" class="rounded-xl bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <h3 class="text-lg font-semibold">Inventory</h3>
            <p class="mt-2 text-sm text-[#777972]">Track stock levels and storage locations.</p>
        </a>
        <a href="{{ route('admin.events.index') }}" class="rounded-xl bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <h3 class="text-lg font-semibold">Events</h3>
            <p class="mt-2 text-sm text-[#777972]">Manage discounts and event dates.</p>
        </a>
        <a href="{{ route('admin.suppliers.index') }}" class="rounded-xl bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <h3 class="text-lg font-semibold">Suppliers</h3>
            <p class="mt-2 text-sm text-[#777972]">Maintain supplier contacts and materials.</p>
        </a>
        <a href="{{ route('admin.receive-products.index') }}" class="rounded-xl bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <h3 class="text-lg font-semibold">Received Products</h3>
            <p class="mt-2 text-sm text-[#777972]">Record supplier deliveries and update product stock.</p>
        </a>
        <a href="{{ route('admin.sales-orders.index') }}" class="rounded-xl bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <h3 class="text-lg font-semibold">Sales Orders</h3>
            <p class="mt-2 text-sm text-[#777972]">Manage customer orders and their status.</p>
        </a>
        <a href="{{ route('admin.payments.index') }}" class="rounded-xl bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <h3 class="text-lg font-semibold">Payments</h3>
            <p class="mt-2 text-sm text-[#777972]">Record payments against sales orders.</p>
        </a>
        <a href="{{ route('admin.blogs.index') }}" class="rounded-xl bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <h3 class="text-lg font-semibold">Blog Posts</h3>
            <p class="mt-2 text-sm text-[#777972]">Manage content shown on the public website.</p>
        </a>
        <a href="{{ route('admin.gallery.index') }}" class="rounded-xl bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <h3 class="text-lg font-semibold">Gallery</h3>
            <p class="mt-2 text-sm text-[#777972]">Manage images shown on the public website.</p>
        </a>
        <a href="{{ route('admin.editing-history.index') }}" class="rounded-xl bg-white p-6 shadow-sm transition-shadow hover:shadow-md">
            <h3 class="text-lg font-semibold">Editing History</h3>
            <p class="mt-2 text-sm text-[#777972]">Review the read-only activity log.</p>
        </a>
    </div>
    @endif
@endsection
