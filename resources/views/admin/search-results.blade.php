@extends('admin.layouts.app')

@section('title', 'Search Results')

@section('content')

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}

    <div class="mb-6">

        <h1 class="text-2xl font-bold text-slate-800">
            Search results for "{{ $query }}"
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Showing matches from Categories and Support Tickets.
        </p>

    </div>


    {{-- =========================================================
         CATEGORIES RESULTS
    ========================================================== --}}

    <div class="mb-6 rounded-xl border border-slate-200 bg-white">

        <div class="border-b border-slate-200 px-5 py-4">

            <h2 class="text-base font-semibold text-slate-800">
                Categories ({{ $categories->count() }})
            </h2>

        </div>

        <div class="divide-y divide-slate-100">

            @forelse ($categories as $category)

                <div class="px-5 py-3 text-sm text-slate-700">
                    {{ $category->name }}
                </div>

            @empty

                <p class="px-5 py-4 text-sm text-slate-400">
                    No matching categories found.
                </p>

            @endforelse

        </div>

    </div>


    {{-- =========================================================
         SUPPORT TICKETS RESULTS
    ========================================================== --}}

    <div class="rounded-xl border border-slate-200 bg-white">

        <div class="border-b border-slate-200 px-5 py-4">

            <h2 class="text-base font-semibold text-slate-800">
                Support Tickets ({{ $tickets->count() }})
            </h2>

        </div>

        <div class="divide-y divide-slate-100">

            @forelse ($tickets as $ticket)

                
                    href="{{ route('support.index') }}"
                    class="block px-5 py-3 text-sm text-slate-700 transition hover:bg-slate-50">

                    <span class="font-medium">{{ $ticket->customer_name }}</span>
                    — {{ $ticket->subject }}

                </a>

            @empty

                <p class="px-5 py-4 text-sm text-slate-400">
                    No matching support tickets found.
                </p>

            @endforelse

        </div>

    </div>

@endsection