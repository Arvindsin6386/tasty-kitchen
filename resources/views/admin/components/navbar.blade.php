<header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6">

    {{-- Page Title --}}
    <div>
        <h2 class="text-lg font-semibold text-slate-800">
            @yield('title', 'Admin Panel')
        </h2>

        <p class="text-xs text-slate-500">
            Manage your Tasty Kitchen
        </p>
    </div>


    {{-- Right Section --}}
    <div class="flex items-center gap-4">

        {{-- =========================================================
             SEARCH
             Submits to admin.search — searches Categories and
             Support Tickets and shows a combined results page.
        ========================================================== --}}

        <form
            action="{{ route('admin.search') }}"
            method="GET"
            class="hidden md:flex items-center w-64 h-9
                    bg-slate-50 border border-slate-200
                    rounded-lg px-3">

            <i data-lucide="search"
               class="w-4 h-4 text-slate-400">
            </i>

            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Search categories, tickets..."
                class="w-full bg-transparent border-0 outline-none
                       px-2 text-sm text-slate-700
                       placeholder:text-slate-400"
            >

        </form>


        {{-- =========================================================
             NOTIFICATIONS
             $notifications and $unreadNotificationsCount are
             injected on every page by HeaderComposer.
        ========================================================== --}}

        <div class="relative">

            <button
                type="button"
                onclick="document.getElementById('notifDropdown').classList.toggle('hidden')"
                class="relative p-2 rounded-lg
                       text-slate-500
                       hover:bg-slate-100
                       hover:text-slate-700
                       transition">

                <i data-lucide="bell" class="w-5 h-5"></i>

                @if ($unreadNotificationsCount > 0)

                    <span
                        class="absolute top-1.5 right-1.5
                               w-2 h-2 rounded-full bg-red-500
                               border-2 border-white">
                    </span>

                @endif

            </button>


            {{-- Notification Dropdown --}}
            <div
                id="notifDropdown"
                class="hidden absolute right-0 mt-2 w-80
                       rounded-xl border border-slate-200
                       bg-white shadow-lg z-50">

                <div class="border-b border-slate-100 px-4 py-3">
                    <p class="text-sm font-semibold text-slate-800">
                        Notifications
                    </p>
                </div>

                <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">

                    @forelse ($notifications as $ticket)

                        <a
                            href="{{ route('support.index') }}"
                            class="block px-4 py-3 hover:bg-slate-50">

                            <p class="text-sm font-medium text-slate-700">
                                New ticket: {{ $ticket->subject }}
                            </p>

                            <p class="mt-0.5 text-xs text-slate-400">
                                {{ $ticket->customer_name }} · {{ $ticket->created_at->diffForHumans() }}
                            </p>

                        </a>

                    @empty

                        <p class="px-4 py-6 text-center text-sm text-slate-400">
                            No new notifications.
                        </p>

                    @endforelse

                </div>

            </div>

        </div>


        {{-- Divider --}}
        <div class="h-8 w-px bg-slate-200"></div>


        {{-- =========================================================
             ADMIN PROFILE
             Dynamic name/email pulled from the logged-in admin,
             with a Logout option in the dropdown.
        ========================================================== --}}

        <div class="relative">

            <button
                type="button"
                onclick="document.getElementById('profileDropdown').classList.toggle('hidden')"
                class="flex items-center gap-3
                       rounded-lg px-2 py-1.5
                       hover:bg-slate-50 transition">

                <div class="w-9 h-9 rounded-full
                            bg-slate-800 text-white
                            flex items-center justify-center
                            font-semibold text-sm">

                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}

                </div>

                <div class="hidden sm:block text-left">

                    <p class="text-sm font-semibold text-slate-800">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </p>

                    <p class="text-xs text-slate-500">
                        Administrator
                    </p>

                </div>

                <i data-lucide="chevron-down"
                   class="hidden sm:block w-4 h-4 text-slate-400">
                </i>

            </button>


            {{-- Profile Dropdown --}}
            <div
                id="profileDropdown"
                class="hidden absolute right-0 mt-2 w-56
                       rounded-xl border border-slate-200
                       bg-white shadow-lg z-50">

                <div class="border-b border-slate-100 px-4 py-3">

                    <p class="text-sm font-medium text-slate-800">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </p>

                    <p class="mt-0.5 text-xs text-slate-500">
                        {{ auth()->user()->email ?? '' }}
                    </p>

                </div>

                <form method="POST" action="{{ route('admin.logout') }}">

                    @csrf

                    <button
                        type="submit"
                        class="flex w-full items-center gap-2
                               px-4 py-3 text-sm text-slate-600
                               hover:bg-slate-50 hover:text-red-600
                               transition">

                        <i data-lucide="log-out" class="w-4 h-4"></i>

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </div>

</header>


<script>

    // Closes any open dropdown (notifications, profile) when the
    // user clicks anywhere outside of it.
    document.addEventListener('click', function (event) {

        document.querySelectorAll('[id$="Dropdown"]').forEach(function (dropdown) {

            const trigger = dropdown.previousElementSibling;

            const clickedInsideDropdown = dropdown.contains(event.target);
            const clickedTrigger = trigger?.contains(event.target);

            if (!clickedInsideDropdown && !clickedTrigger) {
                dropdown.classList.add('hidden');
            }

        });

    });

</script>