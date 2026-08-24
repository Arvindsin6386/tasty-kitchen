<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login — Tasty Kitchen</title>

    {{-- Tailwind CSS (matches the rest of the admin panel) --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Lucide icons (matches the rest of the admin panel) --}}
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

</head>

<body class="flex min-h-screen items-center justify-center bg-slate-100 px-4">

    <div class="w-full max-w-md">

        {{-- =========================================================
             BRAND HEADER
        ========================================================== --}}

        <div class="mb-8 text-center">

            <div
                class="mx-auto mb-4 flex h-14 w-14 items-center
                       justify-center rounded-xl bg-slate-800">

                <i data-lucide="chef-hat" class="h-7 w-7 text-white"></i>

            </div>

            <h1 class="text-2xl font-bold text-slate-800">
                Tasty Kitchen
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Admin Panel
            </p>

        </div>


        {{-- =========================================================
             LOGIN CARD
        ========================================================== --}}

        <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm">

            <h2 class="mb-1 text-xl font-semibold text-slate-800">
                Sign in
            </h2>

            <p class="mb-6 text-sm text-slate-500">
                Enter your admin credentials to access the dashboard.
            </p>


            {{-- Flash success message (e.g. after logout or password reset) --}}

            @if (session('success'))

                <div
                    class="mb-5 rounded-lg border border-green-200
                           bg-green-50 px-4 py-3 text-sm text-green-700">

                    {{ session('success') }}

                </div>

            @endif


            {{-- Validation / authentication errors --}}

            @if ($errors->any())

                <div
                    class="mb-5 rounded-lg border border-red-200
                           bg-red-50 px-4 py-3 text-sm text-red-700">

                    {{ $errors->first() }}

                </div>

            @endif


            <form
                method="POST"
                action="{{ route('admin.login.submit') }}"
                class="space-y-4">

                @csrf


                {{-- Email --}}

                <div>

                    <label
                        for="email"
                        class="mb-1.5 block text-sm font-medium text-slate-700">

                        Email address

                    </label>

                    <div class="relative">

                        <i
                            data-lucide="mail"
                            class="absolute left-3 top-1/2 h-4 w-4
                                   -translate-y-1/2 text-slate-400">
                        </i>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="admin@tastykitchen.com"
                            required
                            autofocus
                            class="w-full rounded-lg border border-slate-200
                                   py-2.5 pl-10 pr-3 text-sm text-slate-700
                                   placeholder:text-slate-400
                                   focus:border-slate-400
                                   focus:outline-none
                                   focus:ring-2 focus:ring-slate-100">

                    </div>

                </div>


                {{-- Password --}}

                <div>

                    <div class="mb-1.5 flex items-center justify-between">

                        <label
                            for="password"
                            class="block text-sm font-medium text-slate-700">

                            Password

                        </label>

                        <a
                            href="{{ route('admin.password.request') }}"
                            class="text-xs font-medium text-slate-500
                                   hover:text-slate-700 hover:underline">

                            Forgot password?

                        </a>

                    </div>

                    <div class="relative">

                        <i
                            data-lucide="lock"
                            class="absolute left-3 top-1/2 h-4 w-4
                                   -translate-y-1/2 text-slate-400">
                        </i>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="••••••••"
                            required
                            class="w-full rounded-lg border border-slate-200
                                   py-2.5 pl-10 pr-3 text-sm text-slate-700
                                   placeholder:text-slate-400
                                   focus:border-slate-400
                                   focus:outline-none
                                   focus:ring-2 focus:ring-slate-100">

                    </div>

                </div>


                {{-- Remember me --}}

                <label class="flex cursor-pointer items-center gap-2">

                    <input
                        type="checkbox"
                        name="remember"
                        class="h-4 w-4 rounded border-slate-300
                               text-slate-800
                               focus:ring-slate-400">

                    <span class="text-sm text-slate-600">
                        Keep me signed in
                    </span>

                </label>


                {{-- Submit --}}

                <button
                    type="submit"
                    class="w-full rounded-lg bg-slate-800 py-2.5
                           text-sm font-medium text-white
                           transition hover:bg-slate-900">

                    Sign in

                </button>

            </form>

        </div>


        <p class="mt-6 text-center text-xs text-slate-400">
            © {{ date('Y') }} Tasty Kitchen. Admin access only.
        </p>

    </div>


    <script>

        document.addEventListener('DOMContentLoaded', function () {

            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

        });

    </script>

</body>

</html>
