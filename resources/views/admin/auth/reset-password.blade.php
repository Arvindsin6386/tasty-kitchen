<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Password — Tasty Kitchen Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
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

                <i data-lucide="shield-check" class="h-7 w-7 text-white"></i>

            </div>

            <h1 class="text-2xl font-bold text-slate-800">
                Tasty Kitchen
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Admin Panel
            </p>

        </div>


        {{-- =========================================================
             RESET PASSWORD CARD
        ========================================================== --}}

        <div class="rounded-xl border border-slate-200 bg-white p-8 shadow-sm">

            <h2 class="mb-1 text-xl font-semibold text-slate-800">
                Set a new password
            </h2>

            <p class="mb-6 text-sm text-slate-500">
                Choose a strong password for your admin account.
            </p>


            {{-- Validation errors --}}

            @if ($errors->any())

                <div
                    class="mb-5 rounded-lg border border-red-200
                           bg-red-50 px-4 py-3 text-sm text-red-700">

                    {{ $errors->first() }}

                </div>

            @endif


            <form
                method="POST"
                action="{{ route('admin.password.update') }}"
                class="space-y-4">

                @csrf

                {{-- Hidden fields required by Laravel's Password broker --}}

                <input type="hidden" name="token" value="{{ $token }}">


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
                            value="{{ old('email', $email) }}"
                            required
                            autofocus
                            class="w-full rounded-lg border border-slate-200
                                   py-2.5 pl-10 pr-3 text-sm text-slate-700
                                   focus:border-slate-400
                                   focus:outline-none
                                   focus:ring-2 focus:ring-slate-100">

                    </div>

                </div>


                {{-- New Password --}}

                <div>

                    <label
                        for="password"
                        class="mb-1.5 block text-sm font-medium text-slate-700">

                        New password

                    </label>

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
                            placeholder="At least 8 characters"
                            required
                            class="w-full rounded-lg border border-slate-200
                                   py-2.5 pl-10 pr-3 text-sm text-slate-700
                                   placeholder:text-slate-400
                                   focus:border-slate-400
                                   focus:outline-none
                                   focus:ring-2 focus:ring-slate-100">

                    </div>

                </div>


                {{-- Confirm Password --}}

                <div>

                    <label
                        for="password_confirmation"
                        class="mb-1.5 block text-sm font-medium text-slate-700">

                        Confirm new password

                    </label>

                    <div class="relative">

                        <i
                            data-lucide="lock"
                            class="absolute left-3 top-1/2 h-4 w-4
                                   -translate-y-1/2 text-slate-400">
                        </i>

                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Re-enter your new password"
                            required
                            class="w-full rounded-lg border border-slate-200
                                   py-2.5 pl-10 pr-3 text-sm text-slate-700
                                   placeholder:text-slate-400
                                   focus:border-slate-400
                                   focus:outline-none
                                   focus:ring-2 focus:ring-slate-100">

                    </div>

                </div>


                {{-- Submit --}}

                <button
                    type="submit"
                    class="w-full rounded-lg bg-slate-800 py-2.5
                           text-sm font-medium text-white
                           transition hover:bg-slate-900">

                    Reset password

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
