<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="min-h-screen bg-gray-100 text-gray-500 flex flex-col px-4">
        <div class="mb-6 mt-6 max-w-7xl mx-auto w-full flex justify-start">
            <img src="{{ asset('assets/logo.png') }}" alt="Logo">
        </div>
        <div class="flex flex-col items-center">
            @yield('content')
        </div>
        <div class="mt-10 text-sm text-gray-500 text-center">
            Copyright © {{ date('Y') }} All Rights Reserved.
        </div>
    </div>
    @stack('scripts')
</body>
</html>
