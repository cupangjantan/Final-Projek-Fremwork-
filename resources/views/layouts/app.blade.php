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
    <body class="antialiased bg-[#f5f5f7] text-gray-900">
        <div class="min-h-screen">
            @include('layouts.navigation')

            @isset($header)
                <header>
                    <div class="max-w-7xl mx-auto pt-10 pb-2 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="pb-16">
                {{ $slot }}
            </main>
        </div>
        <script>
            // Cegah tombol Back browser mendarat kembali di halaman form (/create atau /edit).
            (function () {
                const isFormPage = /\/(create|edit)\/?$/.test(location.pathname);
                if (!isFormPage) return;

                window.addEventListener('pageshow', (e) => {
                    const nav = performance.getEntriesByType('navigation')[0];
                    if (e.persisted || (nav && nav.type === 'back_forward')) {
                        history.back();
                    }
                });

                document.addEventListener('click', (e) => {
                    const a = e.target.closest('a[href]');
                    if (!a || e.defaultPrevented || e.button !== 0 || a.target || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                    const url = new URL(a.href, location.origin);
                    if (url.origin === location.origin) {
                        e.preventDefault();
                        location.replace(url.href);
                    }
                });
            })();
        </script>
    </body>
</html>
