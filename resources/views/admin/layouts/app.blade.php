<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Panel') - Tasty Kitchen</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-900">

    <div class="min-h-screen flex">

        {{-- Sidebar --}}
        @include('admin.components.sidebar')

        <div class="flex-1 flex flex-col min-w-0">

            {{-- Navbar --}}
            @include('admin.components.navbar')

            {{-- Page Content --}}
            <main class="flex-1 p-6">
                @yield('content')
            </main>

        </div>

    </div>

</body>
</html>
