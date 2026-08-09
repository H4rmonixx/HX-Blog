<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="font-sans antialiased">
    
    <div class="min-h-screen">

        <!-- Page Navigation -->
        <x-header></x-header>

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>

    </div>

    <!-- Page Footer -->
    <x-footer></x-footer>

</body>
</html>
