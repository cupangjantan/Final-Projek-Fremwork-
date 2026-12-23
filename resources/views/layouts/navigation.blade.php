@php
    $menu = [
        ['dashboard', 'dashboard', 'Dashboard'],
        ['calendar.index', 'calendar.*', 'Kalender'],
        ['courses.index', 'courses.*', 'Mata Kuliah'],
        ['schedules.index', 'schedules.*', 'Jadwal Kuliah'],
        ['tasks.index', 'tasks.*', 'Tugas'],
        ['organizations.index', 'organizations.*', 'Organisasi'],
        ['events.index', 'events.*', 'Agenda'],
    ];
@endphp

<nav x-data="{ open: false }" class="sticky top-4 z-30 px-4">
    <div class="max-w-7xl mx-auto bg-white/80 backdrop-blur border border-gray-200 rounded-full pl-5 pr-3 py-2.5 flex items-center justify-between gap-4">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold text-lg tracking-tight shrink-0">
            <span class="inline-block w-6 h-6 rounded-lg bg-gray-900"></span> KampusKu
        </a>

        <div class="hidden lg:flex items-center gap-1">
            @foreach ($menu as [$route, $pattern, $label])
                <x-nav-link :href="route($route)" :active="request()->routeIs($pattern)">{{ $label }}</x-nav-link>
            @endforeach
        </div>

        <div class="hidden lg:flex items-center">
            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="inline-flex items-center gap-2 bg-gray-900 text-white text-sm font-medium rounded-full px-4 py-2 hover:bg-gray-700 transition">
                        {{ Auth::user()->name }}
                        <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>
        </div>

        <button @click="open = ! open" class="lg:hidden p-2 rounded-full text-gray-600 hover:bg-gray-100" aria-label="Menu">
            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden max-w-7xl mx-auto mt-2 bg-white border border-gray-200 rounded-3xl p-3">
        @foreach ($menu as [$route, $pattern, $label])
            <x-responsive-nav-link :href="route($route)" :active="request()->routeIs($pattern)">{{ $label }}</x-responsive-nav-link>
        @endforeach

        <div class="mt-2 pt-2 border-t border-gray-100">
            <div class="px-4 py-2">
                <div class="font-medium text-gray-800">{{ Auth::user()->name }}</div>
                <div class="text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>
            <x-responsive-nav-link :href="route('profile.edit')">{{ __('Profile') }}</x-responsive-nav-link>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                    {{ __('Log Out') }}
                </x-responsive-nav-link>
            </form>
        </div>
    </div>
</nav>
