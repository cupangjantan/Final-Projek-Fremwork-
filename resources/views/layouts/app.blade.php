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

        @php
            $toastMessage = session('success') ?? match (session('status')) {
                'profile-updated' => 'Profil berhasil diperbarui.',
                'password-updated' => 'Kata sandi berhasil diperbarui.',
                default => null,
            };
        @endphp

        @if ($toastMessage)
            <div id="app-toast" role="status" aria-live="polite"
                 class="fixed top-20 right-4 z-50 w-[min(22rem,calc(100vw-2rem))] overflow-hidden rounded-2xl bg-white border border-gray-200 shadow-lg transition-all duration-300">
                <div class="flex items-start gap-3 px-4 py-3">
                    <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">&check;</span>
                    <p class="flex-1 text-sm font-medium text-gray-900">{{ $toastMessage }}</p>
                    <button type="button" onclick="window.__hideToast()" aria-label="Tutup" class="text-gray-400 hover:text-gray-700 text-lg leading-none">&times;</button>
                </div>
                <div class="h-1 bg-gray-100">
                    <div id="app-toast-bar" class="h-full bg-emerald-600 w-full" style="transition: width 3s linear"></div>
                </div>
            </div>
        @endif

        <div id="confirm-modal" role="dialog" aria-modal="true" aria-labelledby="confirm-modal-title"
             class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-[2px] p-4">
            <div class="w-full max-w-sm rounded-3xl bg-white border border-gray-200 shadow-xl p-6 space-y-4">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-red-50 border border-red-200 text-red-600 font-bold">!</span>
                    <div>
                        <h3 id="confirm-modal-title" class="text-base font-semibold text-gray-900">Konfirmasi Hapus</h3>
                        <p id="confirm-modal-msg" class="mt-1 text-sm text-gray-600"></p>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" id="confirm-modal-cancel"
                            class="rounded-full border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button type="button" id="confirm-modal-ok"
                            class="rounded-full bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 transition">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>

        <script>
            (function () {
                // Toast sukses otomatis hilang setelah 3 detik.
                const toast = document.getElementById('app-toast');
                const bar = document.getElementById('app-toast-bar');
                window.__hideToast = () => {
                    if (!toast) return;
                    toast.classList.add('opacity-0', 'translate-x-4');
                    setTimeout(() => toast.remove(), 300);
                };
                if (toast && bar) {
                    requestAnimationFrame(() => requestAnimationFrame(() => { bar.style.width = '0%'; }));
                    setTimeout(window.__hideToast, 3000);
                }

                // Modal konfirmasi pengganti confirm() bawaan browser.
                const modal = document.getElementById('confirm-modal');
                const msgEl = document.getElementById('confirm-modal-msg');
                const cancelBtn = document.getElementById('confirm-modal-cancel');
                const okBtn = document.getElementById('confirm-modal-ok');
                let pendingForm = null;

                const closeModal = () => {
                    modal.classList.add('hidden');
                    pendingForm = null;
                };

                document.addEventListener('submit', (e) => {
                    const form = e.target;
                    const message = form.dataset?.confirm;
                    if (!message || form.dataset.confirmed === '1') return;
                    e.preventDefault();
                    pendingForm = form;
                    msgEl.textContent = message;
                    modal.classList.remove('hidden');
                    cancelBtn.focus();
                });

                okBtn.addEventListener('click', () => {
                    if (!pendingForm) return;
                    const form = pendingForm;
                    form.dataset.confirmed = '1';
                    closeModal();
                    form.submit();
                });

                cancelBtn.addEventListener('click', closeModal);
                modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
                });
            })();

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
