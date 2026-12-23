<x-app-layout>
    @php
        $typeLabels = [
            'semua'  => 'Semua',
            'kuliah' => 'Kuliah',
            'tugas'  => 'Tugas',
            'agenda' => 'Agenda',
        ];
        $rangeLabel = $weekStart->isSameMonth($weekEnd)
            ? $weekStart->locale('id')->translatedFormat('d').'–'.$weekEnd->locale('id')->translatedFormat('d F Y')
            : $weekStart->locale('id')->translatedFormat('d M').'–'.$weekEnd->locale('id')->translatedFormat('d M Y');
        $query = fn (array $override) => array_filter([
            'week' => $override['week'] ?? $weekStart->toDateString(),
            'type' => ($override['type'] ?? $type) === 'semua' ? null : ($override['type'] ?? $type),
        ]);
    @endphp

    <x-slot name="header">
        <div class="flex items-end justify-between gap-4 flex-wrap">
            <div>
                <p class="text-sm text-gray-500">Kalender Mingguan</p>
                <h1 class="text-3xl sm:text-4xl font-medium tracking-tight leading-none mt-1">{{ $rangeLabel }}</h1>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <a href="{{ route('calendar.index', $query(['week' => $prevWeek])) }}"
                   class="rounded-full bg-white border border-gray-200 px-4 py-2 text-sm font-medium hover:bg-gray-50 transition">
                    &larr; Minggu lalu
                </a>
                <a href="{{ route('calendar.index', $query(['week' => $thisWeek])) }}"
                   class="rounded-full bg-gray-900 text-white px-4 py-2 text-sm font-medium hover:bg-gray-700 transition">
                    Minggu ini
                </a>
                <a href="{{ route('calendar.index', $query(['week' => $nextWeek])) }}"
                   class="rounded-full bg-white border border-gray-200 px-4 py-2 text-sm font-medium hover:bg-gray-50 transition">
                    Minggu depan &rarr;
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <div class="flex items-center justify-between gap-3 flex-wrap">
                <div class="flex items-center gap-2 flex-wrap">
                    @foreach ($typeLabels as $key => $label)
                        <a href="{{ route('calendar.index', $query(['type' => $key])) }}"
                           class="rounded-full px-4 py-1.5 text-sm font-medium transition {{ $type === $key ? 'bg-gray-900 text-white' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <div class="flex items-center gap-4 text-xs text-gray-600 flex-wrap">
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>Kuliah</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-600"></span>Tugas</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>Agenda</span>
                    @if ($conflictCount)
                        <span class="rounded-full bg-red-50 border border-red-200 text-red-700 font-semibold px-3 py-1">
                            {{ $conflictCount }} kegiatan bentrok
                        </span>
                    @else
                        <span class="rounded-full bg-green-50 border border-green-200 text-green-700 font-semibold px-3 py-1">
                            Tidak ada bentrok
                        </span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-7 gap-3">
                @foreach ($days as $date => $items)
                    @php $d = \Carbon\CarbonImmutable::parse($date)->locale('id'); @endphp
                    <section class="bg-white rounded-3xl p-4 border {{ $d->isToday() ? 'border-gray-900' : 'border-gray-200' }} min-h-[200px] flex flex-col">
                        <header class="pb-3 mb-3 border-b border-gray-100 flex items-baseline justify-between">
                            <div>
                                <div class="text-xs uppercase tracking-wide {{ $d->isToday() ? 'text-gray-900 font-semibold' : 'text-gray-500' }}">
                                    {{ $d->translatedFormat('D') }}
                                </div>
                                <div class="text-xl font-semibold tracking-tight">{{ $d->format('d') }}</div>
                            </div>
                            @if ($d->isToday())
                                <span class="text-[11px] font-medium bg-gray-900 text-white rounded-full px-2 py-0.5">Hari ini</span>
                            @endif
                        </header>

                        <div class="space-y-2 flex-1">
                            @forelse ($items as $item)
                                @php
                                    $hasConflict = ! empty($item['conflicts_with']);
                                    $style = $hasConflict
                                        ? 'bg-red-50 border-red-300 text-red-900'
                                        : match ($item['type']) {
                                            'kuliah' => 'bg-blue-50 border-blue-200 text-blue-900',
                                            'tugas'  => 'bg-amber-50 border-amber-200 text-amber-900',
                                            default  => 'bg-emerald-50 border-emerald-200 text-emerald-900',
                                        };
                                    $href = match ($item['type']) {
                                        'kuliah' => route('schedules.edit', $item['id']),
                                        'tugas'  => route('tasks.show', $item['id']),
                                        default  => route('events.edit', $item['id']),
                                    };
                                @endphp
                                <a href="{{ $href }}" class="block rounded-2xl border p-2.5 text-xs hover:opacity-90 transition {{ $style }}">
                                    <div class="font-mono text-[11px] opacity-80">{{ $item['start'] }}–{{ $item['end'] }}</div>
                                    <div class="font-semibold mt-0.5 leading-snug">{{ $item['title'] }}</div>
                                    <div class="opacity-75 mt-0.5">{{ ucfirst($item['type']) }}@if ($item['place']) · {{ $item['place'] }}@endif</div>
                                    @if ($hasConflict)
                                        <div class="mt-1 font-semibold text-red-700">Bentrok: {{ implode(', ', $item['conflicts_with']) }}</div>
                                    @endif
                                </a>
                            @empty
                                <p class="text-xs text-gray-400">Tidak ada kegiatan.</p>
                            @endforelse
                        </div>
                    </section>
                @endforeach
            </div>

            @if ($totalItems === 0 && $type !== 'semua')
                <div class="bg-white border border-gray-200 rounded-2xl p-6 text-center text-sm text-gray-600">
                    Tidak ada kegiatan jenis <strong>{{ $typeLabels[$type] }}</strong> pada minggu ini.
                    <a href="{{ route('calendar.index', ['week' => $weekStart->toDateString()]) }}" class="ml-2 text-indigo-600 font-medium hover:underline">
                        Reset filter
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
