<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | Arbo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="grid min-h-screen place-items-center bg-[#f0edeb] px-6 py-10 text-[#20231f]">

    <main class="mx-4 w-full max-w-sm rounded-2xl border border-[#e2e5df] bg-white px-8 py-9 shadow-xl">
        <div class="mb-7 text-center">
            <h1 class="text-3xl font-bold tracking-tight text-[#17251b]">
                Arbo
            </h1>
            <div class="mx-auto mt-3 h-1 w-12 rounded-full bg-[#49b32c]"></div>
            <p class="mt-4 text-sm text-[#777972]">
                Sign in to your account
            </p>
        </div>
        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif
        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label for="username" class="mb-2 block text-sm font-semibold text-[#17251b]">
                    Username
                </label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    value="{{ old('username') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full rounded-lg border border-[#d9ded6] bg-[#fafbf9] px-4 py-2.5 text-sm outline-none transition focus:border-[#49b32c] focus:ring-2 focus:ring-[#49b32c]/20"
                >
                @error('username') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-[#17251b]">
                    Password
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-[#d9ded6] bg-[#fafbf9] px-4 py-2.5 text-sm outline-none transition focus:border-[#49b32c] focus:ring-2 focus:ring-[#49b32c]/20"
                >
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="flex justify-center pt-2">
                <button
                    type="submit"
                    class="rounded-lg bg-[#17251b] px-10 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#49b32c]"
                >
                    Sign in
                </button>
            </div>
        </form>
        <p class="mt-6 text-center text-sm text-[#777972]">
            Don’t have an account?
            <a href="{{ route('register') }}" class="font-semibold text-[#347a24] underline decoration-[#49b32c] underline-offset-4 hover:text-[#17251b]">
                Create an account
            </a>
        </p>
    </main>
</body>
</html>