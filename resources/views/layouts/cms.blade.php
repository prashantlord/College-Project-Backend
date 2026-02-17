<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - CMS</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/cms.js'])
</head>
<body class="font-sans antialiased bg-secondary">
<div class="min-h-screen">
    <!-- Top Header -->
    <x-cms.header/>

    <div class="flex">
        <!-- Sidebar -->
        <x-cms.sidebar/>

        <!-- Main Content -->
        <main class="flex-1 p-4 md:p-6 lg:p-8 md:ml-64 mt-14">
            <!-- Page Content -->
            @yield('content')
        </main>
    </div>
</div>

<!-- Mobile Overlay -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 hidden md:hidden"></div>
</body>
</html>
