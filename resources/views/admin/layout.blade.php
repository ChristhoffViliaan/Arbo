<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard') | Arbo</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#f5f5f0] text-[#20231f]">

    <header class="bg-[#17251b] px-8 py-5 text-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-5">
            <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold">Arbo Admin</a>

            <nav class="flex flex-wrap items-center gap-6 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="transition-colors hover:text-[#49b32c]">Dashboard</a>
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.products.index') }}" class="transition-colors hover:text-[#49b32c]">Products</a>
                    <a href="{{ route('admin.members.index') }}" class="transition-colors hover:text-[#49b32c]">Members</a>
                    <a href="{{ route('admin.company-values.index') }}" class="transition-colors hover:text-[#49b32c]">Company Values</a>
                    <a href="{{ route('admin.social-media.index') }}" class="transition-colors hover:text-[#49b32c]">Social Media</a>
                    <a href="{{ route('admin.inventory-items.index') }}" class="transition-colors hover:text-[#49b32c]">Inventory</a>
                    <a href="{{ route('admin.events.index') }}" class="transition-colors hover:text-[#49b32c]">Events</a>
                    <a href="{{ route('admin.suppliers.index') }}" class="transition-colors hover:text-[#49b32c]">Suppliers</a>
                    <a href="{{ route('admin.sales-orders.index') }}" class="transition-colors hover:text-[#49b32c]">Sales Orders</a>
                    <a href="{{ route('admin.payments.index') }}" class="transition-colors hover:text-[#49b32c]">Payments</a>
                    <a href="{{ route('admin.blogs.index') }}" class="transition-colors hover:text-[#49b32c]">Blog Posts</a>
                    <a href="{{ route('admin.gallery.index') }}" class="transition-colors hover:text-[#49b32c]">Gallery</a>
                    <a href="{{ route('admin.editing-history.index') }}" class="transition-colors hover:text-[#49b32c]">Editing History</a>
                @endif
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="transition-colors hover:text-[#49b32c]">Logout</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-8 py-10">
        <h2 class="mb-6 text-2xl font-bold">
            @yield('heading')
        </h2>

        @yield('content')
    </main>

</body>
</html>
