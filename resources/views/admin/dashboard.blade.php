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
    <div class="grid gap-5 sm:grid-cols-2">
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
    </div>
    @endif
@endsection
