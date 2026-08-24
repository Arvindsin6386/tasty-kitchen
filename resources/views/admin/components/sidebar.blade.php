<aside class="w-64 min-h-screen bg-slate-900 text-white flex flex-col">

    {{-- Brand --}}
    <div class="h-16 px-5 flex items-center border-b border-slate-800">
        <div>
            <h1 class="text-lg font-bold tracking-wide">
                Tasty Kitchen
            </h1>

            <p class="text-xs text-slate-400">
                Admin Panel
            </p>
        </div>
    </div>


    {{-- Navigation --}}
    <nav class="flex-1 px-3 py-5">

        <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
            Main Menu
        </p>

              {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
            class="relative flex items-center gap-3 px-3 py-2.5 mb-1 rounded-lg
          bg-slate-800 text-white">

            <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-white"></span>

            <i data-lucide="layout-dashboard" class="w-5 h-5"></i>

            <span class="text-sm font-medium">
                Dashboard
            </span>

        </a>


        {{-- Categories --}}
        <a href="{{ route('categories.index') }}"
            class="flex items-center gap-3 px-3 py-2.5 mb-1 rounded-lg
           text-slate-300 hover:bg-slate-800 hover:text-white
           transition-colors">

            <i data-lucide="tags" class="w-5 h-5"></i>

            <span class="text-lg">🍽️</span>

            <span class="text-sm font-medium">
                Categories
            </span>

        </a>
        {{-- Customer Service / Support --}}
        <a href="{{ route('support.index') }}"
            class="flex items-center gap-3 px-3 py-2.5 mb-1 rounded-lg
           text-slate-300 hover:bg-slate-800 hover:text-white
           transition-colors">

            <i data-lucide="headset" class="w-5 h-5"></i>

            <span class="text-lg">🎧</span>

            <span class="text-sm font-medium">
                Customer Service / Support
            </span>

        </a>


        {{-- Foods --}}
        <a href="#"
            class="flex items-center gap-3 px-3 py-2.5 mb-1 rounded-lg
                  text-slate-300 hover:bg-slate-800 hover:text-white
                  transition-colors">
            <i data-lucide="utensils" class="w-5 h-5"></i>

            <span class="text-lg">🍔</span>

            <span class="text-sm font-medium">
                Foods / Menu
            </span>
        </a>


        {{-- Orders --}}
        <a href="#"
            class="flex items-center gap-3 px-3 py-2.5 mb-1 rounded-lg
                  text-slate-300 hover:bg-slate-800 hover:text-white
                  transition-colors">
            <i data-lucide="shopping-bag" class="w-5 h-5"></i>

            <span class="text-lg">📦</span>

            <span class="text-sm font-medium">
                Orders
            </span>
        </a>


        {{-- Customers --}}
        <a href="#"
            class="flex items-center gap-3 px-3 py-2.5 mb-1 rounded-lg
                  text-slate-300 hover:bg-slate-800 hover:text-white
                  transition-colors">
            <i data-lucide="users" class="w-5 h-5"></i>

            <span class="text-lg">👥</span>

            <span class="text-sm font-medium">
                Customers
            </span>
        </a>

    </nav>


    {{-- Bottom Menu --}}
    <div class="px-3 py-4 border-t border-slate-800">

        {{-- Settings --}}
        <a href="#"
            class="flex items-center gap-3 px-3 py-2.5 mb-1 rounded-lg
                  text-slate-300 hover:bg-slate-800 hover:text-white
                  transition-colors">
            <i data-lucide="settings" class="w-5 h-5"></i>

            <span class="text-lg">⚙️</span>

            <span class="text-sm font-medium">
                Settings
            </span>
        </a>

        {{-- Logout --}}
        <form method="POST" action="{{ route('admin.logout') }}">

            @csrf

            <button
                type="submit"
                class="flex w-full items-center gap-3 px-3 py-2.5 rounded-lg
                      text-slate-300 hover:bg-slate-800 hover:text-white
                      transition-colors">

                <i data-lucide="log-out" class="w-5 h-5"></i>

                <span class="text-sm font-medium">
                    Logout
                </span>

            </button>

        </form>

    </div>

</aside>
