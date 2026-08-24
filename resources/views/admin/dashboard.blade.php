@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

    {{-- =====================================================
        FLASH INFO MESSAGE
        Shown when redirected here (e.g. from Search with
        no matching results).
    ====================================================== --}}
    @if (session('info'))

        <div class="mb-5 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-700">
            {{ session('info') }}
        </div>

    @endif


    {{-- =====================================================
        FLASH SUCCESS MESSAGE
        Shown after actions like login.
    ====================================================== --}}
    @if (session('success'))

        <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>

    @endif


    {{-- =====================================================
        WELCOME SECTION
    ====================================================== --}}
    <div class="mb-6">

        <h1 class="text-2xl font-bold text-slate-800">
            Welcome back, {{ auth()->user()->name ?? 'Admin' }} 👋
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Here's what's happening with your kitchen today.
        </p>

    </div>



    {{-- =====================================================
        STATISTICS CARDS
    ====================================================== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">


        {{-- Total Orders --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Total Orders
                    </p>

                    <h3 class="mt-2 text-2xl font-bold text-slate-800">
                        128
                    </h3>

                    <p class="mt-2 text-xs text-green-600">
                        +12.5% from last month
                    </p>

                </div>

                <div class="w-11 h-11 rounded-lg bg-slate-100
                            flex items-center justify-center">

                    <i data-lucide="shopping-bag"
                       class="w-5 h-5 text-slate-700">
                    </i>

                </div>

            </div>

        </div>



        {{-- Revenue --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Total Revenue
                    </p>

                    <h3 class="mt-2 text-2xl font-bold text-slate-800">
                        ₹24,580
                    </h3>

                    <p class="mt-2 text-xs text-green-600">
                        +8.2% from last month
                    </p>

                </div>

                <div class="w-11 h-11 rounded-lg bg-slate-100
                            flex items-center justify-center">

                    <i data-lucide="indian-rupee"
                       class="w-5 h-5 text-slate-700">
                    </i>

                </div>

            </div>

        </div>



        {{-- Customers --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Customers
                    </p>

                    <h3 class="mt-2 text-2xl font-bold text-slate-800">
                        1,240
                    </h3>

                    <p class="mt-2 text-xs text-green-600">
                        +5.4% from last month
                    </p>

                </div>

                <div class="w-11 h-11 rounded-lg bg-slate-100
                            flex items-center justify-center">

                    <i data-lucide="users"
                       class="w-5 h-5 text-slate-700">
                    </i>

                </div>

            </div>

        </div>



        {{-- Foods --}}
        <div class="bg-white rounded-xl border border-slate-200 p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm text-slate-500">
                        Total Foods
                    </p>

                    <h3 class="mt-2 text-2xl font-bold text-slate-800">
                        86
                    </h3>

                    <p class="mt-2 text-xs text-green-600">
                        +4 new this month
                    </p>

                </div>

                <div class="w-11 h-11 rounded-lg bg-slate-100
                            flex items-center justify-center">

                    <i data-lucide="utensils"
                       class="w-5 h-5 text-slate-700">
                    </i>

                </div>

            </div>

        </div>

    </div>



    {{-- =====================================================
        ORDER STATUS OVERVIEW
    ====================================================== --}}
    <div class="mt-6">

        <div class="mb-4">

            <h2 class="text-base font-semibold text-slate-800">
                Order Status Overview
            </h2>

            <p class="mt-1 text-xs text-slate-500">
                Current status of your orders
            </p>

        </div>


        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">


            {{-- Pending --}}
            <div class="bg-white rounded-xl border border-slate-200 p-5">

                <div class="flex items-center gap-4">

                    <div class="w-11 h-11 rounded-lg bg-yellow-50
                                flex items-center justify-center">

                        <i data-lucide="clock-3"
                           class="w-5 h-5 text-yellow-600">
                        </i>

                    </div>

                    <div>

                        <p class="text-sm text-slate-500">
                            Pending
                        </p>

                        <h3 class="mt-1 text-2xl font-bold text-slate-800">
                            12
                        </h3>

                    </div>

                </div>

            </div>



            {{-- Processing --}}
            <div class="bg-white rounded-xl border border-slate-200 p-5">

                <div class="flex items-center gap-4">

                    <div class="w-11 h-11 rounded-lg bg-blue-50
                                flex items-center justify-center">

                        <i data-lucide="loader-circle"
                           class="w-5 h-5 text-blue-600">
                        </i>

                    </div>

                    <div>

                        <p class="text-sm text-slate-500">
                            Processing
                        </p>

                        <h3 class="mt-1 text-2xl font-bold text-slate-800">
                            8
                        </h3>

                    </div>

                </div>

            </div>



            {{-- Completed --}}
            <div class="bg-white rounded-xl border border-slate-200 p-5">

                <div class="flex items-center gap-4">

                    <div class="w-11 h-11 rounded-lg bg-green-50
                                flex items-center justify-center">

                        <i data-lucide="circle-check"
                           class="w-5 h-5 text-green-600">
                        </i>

                    </div>

                    <div>

                        <p class="text-sm text-slate-500">
                            Completed
                        </p>

                        <h3 class="mt-1 text-2xl font-bold text-slate-800">
                            96
                        </h3>

                    </div>

                </div>

            </div>



            {{-- Cancelled --}}
            <div class="bg-white rounded-xl border border-slate-200 p-5">

                <div class="flex items-center gap-4">

                    <div class="w-11 h-11 rounded-lg bg-red-50
                                flex items-center justify-center">

                        <i data-lucide="circle-x"
                           class="w-5 h-5 text-red-600">
                        </i>

                    </div>

                    <div>

                        <p class="text-sm text-slate-500">
                            Cancelled
                        </p>

                        <h3 class="mt-1 text-2xl font-bold text-slate-800">
                            5
                        </h3>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =====================================================
        TEMPORARY DUMMY ORDERS
    ====================================================== --}}
    @php

        $orders = [

            [
                'id' => '#TK-1001',
                'customer' => 'Rahul Sharma',
                'items' => 3,
                'amount' => 680,
                'status' => 'Completed',
            ],

            [
                'id' => '#TK-1002',
                'customer' => 'Priya Singh',
                'items' => 2,
                'amount' => 450,
                'status' => 'Pending',
            ],

            [
                'id' => '#TK-1003',
                'customer' => 'Amit Kumar',
                'items' => 4,
                'amount' => 920,
                'status' => 'Processing',
            ],

            [
                'id' => '#TK-1004',
                'customer' => 'Neha Verma',
                'items' => 1,
                'amount' => 280,
                'status' => 'Cancelled',
            ],

        ];

    @endphp



    {{-- =====================================================
        RECENT ORDERS
    ====================================================== --}}
    <div class="mt-6 bg-white rounded-xl border border-slate-200">

        {{-- Header --}}
        <div class="flex items-center justify-between
                    px-5 py-4 border-b border-slate-200">

            <div>

                <h2 class="text-base font-semibold text-slate-800">
                    Recent Orders
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Latest orders from your customers
                </p>

            </div>

            <a href="#"
               class="text-sm font-medium
                      text-slate-700
                      hover:text-slate-900">

                View All

            </a>

        </div>



        {{-- Orders Table --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead>

                    <tr class="text-left text-xs
                               text-slate-500
                               border-b border-slate-200">

                        <th class="px-5 py-3 font-medium">
                            Order ID
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Customer
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Items
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Amount
                        </th>

                        <th class="px-5 py-3 font-medium">
                            Status
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @foreach ($orders as $order)

                        <tr class="hover:bg-slate-50 transition">

                            {{-- Order ID --}}
                            <td class="px-5 py-4
                                       font-medium
                                       text-slate-800">

                                {{ $order['id'] }}

                            </td>


                            {{-- Customer --}}
                            <td class="px-5 py-4 text-slate-600">

                                {{ $order['customer'] }}

                            </td>


                            {{-- Items --}}
                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <span class="text-slate-600">

                                        {{ $order['items'] }} items

                                    </span>

                                    <a href="#"
                                       class="text-xs font-medium
                                              text-slate-700
                                              hover:text-slate-900
                                              hover:underline">

                                        View

                                    </a>

                                </div>

                            </td>


                            {{-- Amount --}}
                            <td class="px-5 py-4
                                       font-medium
                                       text-slate-800">

                                ₹{{ number_format($order['amount']) }}

                            </td>


                            {{-- Status --}}
                            <td class="px-5 py-4">

                                @if ($order['status'] === 'Completed')

                                    <span class="inline-flex items-center
                                                 px-2.5 py-1
                                                 rounded-full
                                                 text-xs font-medium
                                                 bg-green-50
                                                 text-green-700">

                                        Completed

                                    </span>

                                @elseif ($order['status'] === 'Pending')

                                    <span class="inline-flex items-center
                                                 px-2.5 py-1
                                                 rounded-full
                                                 text-xs font-medium
                                                 bg-yellow-50
                                                 text-yellow-700">

                                        Pending

                                    </span>

                                @elseif ($order['status'] === 'Processing')

                                    <span class="inline-flex items-center
                                                 px-2.5 py-1
                                                 rounded-full
                                                 text-xs font-medium
                                                 bg-blue-50
                                                 text-blue-700">

                                        Processing

                                    </span>

                                @elseif ($order['status'] === 'Cancelled')

                                    <span class="inline-flex items-center
                                                 px-2.5 py-1
                                                 rounded-full
                                                 text-xs font-medium
                                                 bg-red-50
                                                 text-red-700">

                                        Cancelled

                                    </span>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>



    {{-- =====================================================
        REVIEWS & CUSTOMER FEEDBACK
    ====================================================== --}}
    @php

        $reviews = [

            [
                'customer' => 'Rahul Sharma',
                'food' => 'Paneer Pizza',
                'rating' => 5,
                'feedback' => 'Food bahut tasty tha aur quality bhi achhi thi.',
                'time' => '2 hours ago',
            ],

            [
                'customer' => 'Priya Singh',
                'food' => 'Chicken Biryani',
                'rating' => 4,
                'feedback' => 'Taste achha tha aur delivery bhi time par hui.',
                'time' => '5 hours ago',
            ],

            [
                'customer' => 'Amit Kumar',
                'food' => 'Veg Burger',
                'rating' => 3,
                'feedback' => 'Food good tha, lekin delivery thodi late hui.',
                'time' => 'Yesterday',
            ],

        ];

    @endphp



    <div class="mt-6 grid grid-cols-1 xl:grid-cols-3 gap-5">


        {{-- Reviews Summary --}}
        <div class="bg-white rounded-xl
                    border border-slate-200 p-5">

            <div class="flex items-start justify-between">

                <div>

                    <h2 class="text-base font-semibold
                               text-slate-800">

                        Reviews & Customer Feedback

                    </h2>

                    <p class="mt-1 text-xs text-slate-500">

                        See what your customers are saying.

                    </p>

                </div>

                <div class="w-10 h-10 rounded-lg
                            bg-yellow-50
                            flex items-center justify-center">

                    <i data-lucide="star"
                       class="w-5 h-5 text-yellow-500">
                    </i>

                </div>

            </div>


            {{-- Rating --}}
            <div class="mt-6 flex items-center gap-4">

                <div>

                    <p class="text-3xl font-bold text-slate-800">
                        4.6
                    </p>

                    <div class="flex items-center gap-1 mt-1">

                        <i data-lucide="star"
                           class="w-4 h-4 fill-yellow-400 text-yellow-400">
                        </i>

                        <i data-lucide="star"
                           class="w-4 h-4 fill-yellow-400 text-yellow-400">
                        </i>

                        <i data-lucide="star"
                           class="w-4 h-4 fill-yellow-400 text-yellow-400">
                        </i>

                        <i data-lucide="star"
                           class="w-4 h-4 fill-yellow-400 text-yellow-400">
                        </i>

                        <i data-lucide="star"
                           class="w-4 h-4 fill-yellow-400 text-yellow-400">
                        </i>

                    </div>

                </div>


                <div class="border-l border-slate-200 pl-4">

                    <p class="text-sm font-medium text-slate-700">
                        128 Reviews
                    </p>

                    <p class="mt-1 text-xs text-slate-500">
                        Overall customer rating
                    </p>

                </div>

            </div>


            {{-- Rating Breakdown --}}
            <div class="mt-6 space-y-3">

                <div class="flex items-center gap-3 text-xs">

                    <span class="w-8 text-slate-500">
                        5 ★
                    </span>

                    <div class="flex-1 h-2 rounded-full bg-slate-100">
                        <div class="h-2 rounded-full bg-yellow-400"
                             style="width: 78%;">
                        </div>
                    </div>

                    <span class="w-8 text-right text-slate-500">
                        78%
                    </span>

                </div>


                <div class="flex items-center gap-3 text-xs">

                    <span class="w-8 text-slate-500">
                        4 ★
                    </span>

                    <div class="flex-1 h-2 rounded-full bg-slate-100">
                        <div class="h-2 rounded-full bg-yellow-400"
                             style="width: 15%;">
                        </div>
                    </div>

                    <span class="w-8 text-right text-slate-500">
                        15%
                    </span>

                </div>


                <div class="flex items-center gap-3 text-xs">

                    <span class="w-8 text-slate-500">
                        3 ★
                    </span>

                    <div class="flex-1 h-2 rounded-full bg-slate-100">
                        <div class="h-2 rounded-full bg-yellow-400"
                             style="width: 5%;">
                        </div>
                    </div>

                    <span class="w-8 text-right text-slate-500">
                        5%
                    </span>

                </div>


                <div class="flex items-center gap-3 text-xs">

                    <span class="w-8 text-slate-500">
                        2 ★
                    </span>

                    <div class="flex-1 h-2 rounded-full bg-slate-100">
                        <div class="h-2 rounded-full bg-yellow-400"
                             style="width: 1%;">
                        </div>
                    </div>

                    <span class="w-8 text-right text-slate-500">
                        1%
                    </span>

                </div>


                <div class="flex items-center gap-3 text-xs">

                    <span class="w-8 text-slate-500">
                        1 ★
                    </span>

                    <div class="flex-1 h-2 rounded-full bg-slate-100">
                        <div class="h-2 rounded-full bg-yellow-400"
                             style="width: 1%;">
                        </div>
                    </div>

                    <span class="w-8 text-right text-slate-500">
                        1%
                    </span>

                </div>

            </div>

        </div>



        {{-- Latest Reviews --}}
        <div class="xl:col-span-2
                    bg-white rounded-xl
                    border border-slate-200">

            <div class="flex items-center justify-between
                        px-5 py-4
                        border-b border-slate-200">

                <div>

                    <h2 class="text-base font-semibold text-slate-800">
                        Latest Reviews
                    </h2>

                    <p class="mt-1 text-xs text-slate-500">
                        Recent customer feedback
                    </p>

                </div>


                <a href="#"
                   class="text-sm font-medium
                          text-slate-700
                          hover:text-slate-900">

                    View All

                </a>

            </div>


            <div class="divide-y divide-slate-100">

                @foreach ($reviews as $review)

                    <div class="px-5 py-4">

                        <div class="flex items-start justify-between gap-4">

                            <div class="flex items-start gap-3">

                                <div class="w-9 h-9 rounded-full
                                            bg-slate-100
                                            flex items-center justify-center
                                            shrink-0">

                                    <i data-lucide="user"
                                       class="w-4 h-4 text-slate-500">
                                    </i>

                                </div>


                                <div>

                                    <p class="text-sm font-medium
                                              text-slate-800">

                                        {{ $review['customer'] }}

                                    </p>

                                    <p class="mt-0.5 text-xs text-slate-400">

                                        {{ $review['food'] }}

                                    </p>

                                </div>

                            </div>


                            <div class="flex items-center gap-1">

                                @for ($i = 1; $i <= 5; $i++)

                                    <i data-lucide="star"
                                       class="w-3.5 h-3.5
                                       {{ $i <= $review['rating']
                                           ? 'fill-yellow-400 text-yellow-400'
                                           : 'text-slate-300' }}">
                                    </i>

                                @endfor

                            </div>

                        </div>


                        <p class="mt-3 text-sm text-slate-600">

                            "{{ $review['feedback'] }}"

                        </p>


                        <p class="mt-2 text-xs text-slate-400">

                            {{ $review['time'] }}

                        </p>

                    </div>

                @endforeach

            </div>

        </div>

    </div>



    {{-- =====================================================
        CUSTOMER SERVICE / SUPPORT
    ====================================================== --}}
    @php

        $supportRequests = [

            [
                'customer' => 'Rahul Sharma',
                'issue' => 'Order delivery is late',
                'status' => 'Pending',
                'time' => '20 min ago',
            ],

            [
                'customer' => 'Aman Verma',
                'issue' => 'Wrong food item received',
                'status' => 'Open',
                'time' => '1 hour ago',
            ],

            [
                'customer' => 'Priya Singh',
                'issue' => 'Refund request',
                'status' => 'Resolved',
                'time' => 'Yesterday',
            ],

        ];

    @endphp



    <div class="mt-6 bg-white rounded-xl
                border border-slate-200">


        {{-- Header --}}
        <div class="flex items-center justify-between
                    px-5 py-4
                    border-b border-slate-200">

            <div>

                <h2 class="text-base font-semibold text-slate-800">
                    Customer Service / Support
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Keep track of customer issues and support requests.
                </p>

            </div>


            <div class="w-10 h-10 rounded-lg
                        bg-slate-100
                        flex items-center justify-center">

                <i data-lucide="headset"
                   class="w-5 h-5 text-slate-700">
                </i>

            </div>

        </div>



        {{-- Support Summary --}}
        <div class="grid grid-cols-1 sm:grid-cols-3
                    gap-4 p-5">


            {{-- Open --}}
            <div class="rounded-lg
                        border border-slate-200
                        p-4">

                <div class="flex items-center gap-3">

                    <div class="w-9 h-9 rounded-lg
                                bg-blue-50
                                flex items-center justify-center">

                        <i data-lucide="message-circle"
                           class="w-4 h-4 text-blue-600">
                        </i>

                    </div>

                    <div>

                        <p class="text-xs text-slate-500">
                            Open Requests
                        </p>

                        <p class="mt-1 text-xl font-bold
                                  text-slate-800">
                            8
                        </p>

                    </div>

                </div>

            </div>



            {{-- Pending --}}
            <div class="rounded-lg
                        border border-slate-200
                        p-4">

                <div class="flex items-center gap-3">

                    <div class="w-9 h-9 rounded-lg
                                bg-yellow-50
                                flex items-center justify-center">

                        <i data-lucide="clock-3"
                           class="w-4 h-4 text-yellow-600">
                        </i>

                    </div>

                    <div>

                        <p class="text-xs text-slate-500">
                            Pending
                        </p>

                        <p class="mt-1 text-xl font-bold
                                  text-slate-800">
                            5
                        </p>

                    </div>

                </div>

            </div>



            {{-- Resolved --}}
            <div class="rounded-lg
                        border border-slate-200
                        p-4">

                <div class="flex items-center gap-3">

                    <div class="w-9 h-9 rounded-lg
                                bg-green-50
                                flex items-center justify-center">

                        <i data-lucide="circle-check"
                           class="w-4 h-4 text-green-600">
                        </i>

                    </div>

                    <div>

                        <p class="text-xs text-slate-500">
                            Resolved
                        </p>

                        <p class="mt-1 text-xl font-bold
                                  text-slate-800">
                            24
                        </p>

                    </div>

                </div>

            </div>

        </div>



        {{-- Recent Support Requests --}}
        <div class="border-t border-slate-200">

            <div class="flex items-center justify-between
                        px-5 py-4">

                <div>

                    <h3 class="text-sm font-semibold
                               text-slate-800">

                        Recent Support Requests

                    </h3>

                    <p class="mt-1 text-xs text-slate-500">

                        Latest customer issues

                    </p>

                </div>


                <a href="#"
                   class="text-sm font-medium
                          text-slate-700
                          hover:text-slate-900">

                    View All

                </a>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead>

                        <tr class="text-left text-xs
                                   text-slate-500
                                   border-t border-b
                                   border-slate-200">

                            <th class="px-5 py-3 font-medium">
                                Customer
                            </th>

                            <th class="px-5 py-3 font-medium">
                                Issue
                            </th>

                            <th class="px-5 py-3 font-medium">
                                Status
                            </th>

                            <th class="px-5 py-3 font-medium">
                                Time
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @foreach ($supportRequests as $request)

                            <tr class="hover:bg-slate-50 transition">


                                {{-- Customer --}}
                                <td class="px-5 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="w-8 h-8 rounded-full
                                                    bg-slate-100
                                                    flex items-center justify-center">

                                            <i data-lucide="user"
                                               class="w-4 h-4 text-slate-500">
                                            </i>

                                        </div>

                                        <span class="font-medium
                                                     text-slate-700">

                                            {{ $request['customer'] }}

                                        </span>

                                    </div>

                                </td>


                                {{-- Issue --}}
                                <td class="px-5 py-4 text-slate-600">

                                    {{ $request['issue'] }}

                                </td>


                                {{-- Status --}}
                                <td class="px-5 py-4">

                                    @if ($request['status'] === 'Open')

                                        <span class="inline-flex
                                                     items-center
                                                     px-2.5 py-1
                                                     rounded-full
                                                     text-xs font-medium
                                                     bg-blue-50
                                                     text-blue-700">

                                            Open

                                        </span>

                                    @elseif ($request['status'] === 'Pending')

                                        <span class="inline-flex
                                                     items-center
                                                     px-2.5 py-1
                                                     rounded-full
                                                     text-xs font-medium
                                                     bg-yellow-50
                                                     text-yellow-700">

                                            Pending

                                        </span>

                                    @elseif ($request['status'] === 'Resolved')

                                        <span class="inline-flex
                                                     items-center
                                                     px-2.5 py-1
                                                     rounded-full
                                                     text-xs font-medium
                                                     bg-green-50
                                                     text-green-700">

                                            Resolved

                                        </span>

                                    @endif

                                </td>


                                {{-- Time --}}
                                <td class="px-5 py-4 text-slate-400">

                                    {{ $request['time'] }}

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@endsection