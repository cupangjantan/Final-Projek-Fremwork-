<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'KampusKu') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }</style>
    </head>
    <body class="text-gray-900 antialiased bg-[#f5f5f7]">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-10">
            <a href="/" class="flex items-center gap-2 text-2xl font-bold tracking-tight">
                <span class="inline-block w-7 h-7 rounded-lg bg-gray-900"></span> KampusKu
            </a>

            <div class="w-full sm:max-w-md mt-8 px-8 py-8 bg-white border border-gray-200 shadow-sm rounded-3xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
