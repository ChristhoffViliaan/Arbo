<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Arbo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="grid min-h-screen place-items-center bg-[#f0edeb] px-6 py-10 text-[#20231f]">
    <main class="mx-4 w-full max-w-md rounded-2xl border border-[#e2e5df] bg-white px-8 py-9 shadow-xl">
        <div class="mb-7 text-center">
            <h1 class="text-3xl font-bold tracking-tight text-[#17251b]">Create your Arbo account</h1>
            <div class="mx-auto mt-3 h-1 w-12 rounded-full bg-[#49b32c]"></div>
            <p class="mt-4 text-sm text-[#777972]">Sign up to browse products and manage your cart.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-[#17251b]">Full name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                       class="w-full rounded-lg border border-[#d9ded6] bg-[#fafbf9] px-4 py-2.5 text-sm outline-none transition focus:border-[#49b32c] focus:ring-2 focus:ring-[#49b32c]/20">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="username" class="mb-2 block text-sm font-semibold text-[#17251b]">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required autocomplete="username"
                       class="w-full rounded-lg border border-[#d9ded6] bg-[#fafbf9] px-4 py-2.5 text-sm outline-none transition focus:border-[#49b32c] focus:ring-2 focus:ring-[#49b32c]/20">
                @error('username') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="mb-2 block text-sm font-semibold text-[#17251b]">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                       class="w-full rounded-lg border border-[#d9ded6] bg-[#fafbf9] px-4 py-2.5 text-sm outline-none transition focus:border-[#49b32c] focus:ring-2 focus:ring-[#49b32c]/20">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-[#17251b]">Password</label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"
                       class="w-full rounded-lg border border-[#d9ded6] bg-[#fafbf9] px-4 py-2.5 text-sm outline-none transition focus:border-[#49b32c] focus:ring-2 focus:ring-[#49b32c]/20">
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#17251b]">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"
                       class="w-full rounded-lg border border-[#d9ded6] bg-[#fafbf9] px-4 py-2.5 text-sm outline-none transition focus:border-[#49b32c] focus:ring-2 focus:ring-[#49b32c]/20">
            </div>
            <button type="submit"
                    class="w-full rounded-lg bg-[#17251b] px-5 py-3 text-sm font-semibold text-white transition-colors duration-200 hover:bg-[#49b32c]">
                Create account
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-[#777972]">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-[#347a24] underline decoration-[#49b32c] underline-offset-4 hover:text-[#17251b]">
                Sign in
            </a>
        </p>
    </main>
</body>
</html>
