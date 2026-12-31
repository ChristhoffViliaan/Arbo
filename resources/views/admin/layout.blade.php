<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | Arbo</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#f5f5f0] text-[#20231f]">
    <header class="bg-[#17251b] px-6 py-5 text-white sm:px-8">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-5">
            <a href="{{ route('dashboard') }}" class="text-xl font-bold">Arbo</a>
            <nav class="flex flex-wrap items-center gap-6 text-sm">
                <a href="{{ route('dashboard') }}" class="transition-colors hover:text-[#49b32c]">Dashboard</a>
                <a href="{{ route('dashboard') }}#products" class="transition-colors hover:text-[#49b32c]">Products</a>
                <a href="#cart" class="transition-colors hover:text-[#49b32c]">My cart</a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="transition-colors hover:text-[#49b32c]">Logout</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-5 py-8 sm:px-8 sm:py-10">
        <h1 class="mb-6 text-2xl font-bold">@yield('heading')</h1>
        @yield('content')
    </main>
</body>
</html>
