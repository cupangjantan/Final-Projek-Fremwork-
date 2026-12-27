<x-app-layout>
    @php
        $query = fn (array $override) => array_filter([
            'day'    => array_key_exists('day', $override) ? $override['day'] : $selectedDay,
            'status' => array_key_exists('status', $override) ? $override['status'] : $selectedStatus,
            'q'      => ($override['q'] ?? $search) ?: null,
        ], fn ($v) => $v !== null && $v !== '');
        $prioClass = [
            'tinggi' => 'text-red-700 bg-red-50 border-red-200',
            'sedang' => 'text-amber-800 bg-amber-50 border-amber-200',
            'rendah' => 'text-gray-600 bg-gray-100 border-gray-200',
        ];
    @endphp

    <x-slot name="header">
        <div class="space-y-4">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-sm text-gray-500">{{ $courses->count() }} mata kuliah · {{ $totalCredits }} SKS</p>
                    <h1 class="text-4xl sm:text-5xl font-medium tracking-tight leading-none mt-1">Perkuliahan</h1>
                </div>
                <a href="{{ route('courses.create') }}"
                   class="rounded-full bg-gray-900 text-white px-4 py-2 text-sm font-medium hover:bg-gray-700 transition">
                    + Mata Kuliah
                </a>
            </div>

            <div class="rounded-2xl bg-white border border-gray-200 p-3 flex items-center gap-2 overflow-x-auto whitespace-nowrap">
                <span class="text-xs font-medium text-gray-500 px-1 shrink-0">Mata Kuliah:</span>
                @forelse ($courses as $course)
                    <a href="{{ route('courses.edit', $course) }}"
                       class="inline-flex items-center gap-1.5 rounded-full bg-[#f5f5f7] px-3 py-1 text-xs hover:bg-gray-200 transition shrink-0">
                        <span class="w-2 h-2 rounded-full" style="background-color: {{ $course->color }}"></span>
                        <span class="font-semibold text-gray-900">{{ $course->code }}</span>
                        <span class="text-gray-600">{{ $course->name }}</span>
                        <span class="text-gray-400">· {{ $course->credits }} SKS</span>
                    </a>
                @empty
                    <span class="text-xs text-gray-400">Belum ada mata kuliah.</span>
                @endforelse
                <a href="{{ route('courses.index') }}" class="ml-auto shrink-0 text-xs font-medium text-indigo-600 hover:underline px-2">
                    Kelola semua &rarr;
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            {{-- Kiri (2/3): Jadwal Perkuliahan --}}
            <section class="lg:col-span-2 bg-white border border-gray-200 rounded-3xl p-6 space-y-4 min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-semibold tracking-tight">Jadwal Perkuliahan</h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            {{ $scheduleCount }} jadwal · {{ $totalCredits }} SKS
                            @if ($conflictCount)
                                · <span class="text-red-600 font-semibold">{{ $conflictCount }} bentrok</span>
                            @endif
                        </p>
                    </div>
                    <a href="{{ route('schedules.create') }}"
                       class="rounded-full bg-gray-900 text-white px-4 py-2 text-xs font-medium hover:bg-gray-700 transition">
                        + Tambah Jadwal
                    </a>
                </div>

                <div class="flex items-center gap-1.5 overflow-x-auto whitespace-nowrap pb-1">
                    <a href="{{ route('perkuliahan.index', $query(['day' => null])) }}"
                       class="px-3 py-1 rounded-full text-xs font-medium transition {{ $selectedDay === null ? 'bg-gray-900 text-white' : 'bg-[#f5f5f7] text-gray-600 hover:text-gray-900' }}">
                        Semua
                    </a>
                    @foreach ($days as $num => $name)
                        <a href="{{ route('perkuliahan.index', $query(['day' => $num])) }}"
                           class="px-3 py-1 rounded-full text-xs font-medium transition {{ $selectedDay === $num ? 'bg-gray-900 text-white' : 'bg-[#f5f5f7] text-gray-600 hover:text-gray-900' }}">
                            {{ \Illuminate\Support\Str::substr($name, 0, 3) }}
                        </a>
                    @endforeach
                </div>

                <div class="space-y-5">
                    @forelse ($groupedSchedules as $dayNum => $items)
                        <div class="space-y-2">
                            <h3 class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $days[$dayNum] ?? '-' }}</h3>
                            @foreach ($items as $schedule)
                                @php $conflicts = $scheduleConflicts[$schedule->id] ?? []; @endphp
                                <div class="rounded-2xl p-3.5 flex flex-wrap items-center justify-between gap-3 border {{ $conflicts ? 'bg-red-50 border-red-300' : 'bg-[#f5f5f7] border-transparent' }}">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="w-1.5 h-10 rounded-full shrink-0"
                                              style="background-color: {{ $conflicts ? '#DC2626' : ($schedule->course->color ?? '#3B82F6') }}"></span>
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="font-mono text-xs text-gray-600">{{ substr($schedule->start_time, 0, 5) }}–{{ substr($schedule->end_time, 0, 5) }}</span>
                                                <span class="text-sm font-semibold text-gray-900">{{ $schedule->course->name }}</span>
                                                <span class="text-xs text-gray-500">{{ $schedule->course->code }} · {{ $schedule->course->credits }} SKS</span>
                                            </div>
                                            <div class="text-xs text-gray-500 mt-0.5">
                                                {{ $schedule->room ?: '-' }}@if ($schedule->course->lecturer) · {{ $schedule->course->lecturer }}@endif
                                                @if ($conflicts)
                                                    <span class="ml-2 font-semibold text-red-700">Bentrok: {{ implode(', ', $conflicts) }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 text-xs shrink-0">
                                        <a href="{{ route('schedules.edit', $schedule) }}"
                                           class="px-3 py-1 rounded-full bg-white border border-gray-200 font-medium hover:bg-gray-50">
                                            Edit
                                        </a>
                                        <form action="{{ route('schedules.destroy', $schedule) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 rounded-full bg-white border border-gray-200 font-medium text-red-600 hover:bg-red-50">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @empty
                        <div class="text-center py-10 text-sm text-gray-400">
                            <p>{{ $selectedDay ? 'Belum ada jadwal pada hari '.$days[$selectedDay].'.' : 'Belum ada jadwal kuliah yang terdaftar.' }}</p>
                            <a href="{{ $courses->isEmpty() ? route('courses.create') : route('schedules.create') }}"
                               class="mt-2 inline-block text-indigo-600 font-medium hover:underline">
                                {{ $courses->isEmpty() ? 'Tambahkan mata kuliah terlebih dahulu →' : '+ Tambah jadwal pertama →' }}
                            </a>
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- Kanan (1/3): Tugas Kuliah --}}
            <aside class="lg:col-span-1 bg-white border border-gray-200 rounded-3xl p-5 space-y-4 min-w-0">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h2 class="text-xl font-semibold tracking-tight">Tugas Kuliah</h2>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $taskStats['active'] }} tugas aktif</p>
                    </div>
                    <a href="{{ route('tasks.create') }}"
                       class="rounded-full bg-gray-900 text-white px-3.5 py-1.5 text-xs font-medium shrink-0 hover:bg-gray-700 transition">
                        + Tugas
                    </a>
                </div>

                <div class="space-y-1.5">
                    <div class="h-1.5 w-full rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full bg-emerald-600 rounded-full" style="width: {{ $taskStats['percent'] }}%"></div>
                    </div>
                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <span>{{ $taskStats['done'] }} dari {{ $taskStats['total'] }} selesai ({{ $taskStats['percent'] }}%)</span>
                        @if ($taskStats['overdue'])
                            <span class="font-medium text-red-600">{{ $taskStats['overdue'] }} terlambat</span>
                        @endif
                    </div>
                </div>

                <form method="GET" action="{{ route('perkuliahan.index') }}" class="space-y-2">
                    @if ($selectedDay)
                        <input type="hidden" name="day" value="{{ $selectedDay }}">
                    @endif
                    @if ($selectedStatus)
                        <input type="hidden" name="status" value="{{ $selectedStatus }}">
                    @endif
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari tugas..."
                           class="w-full rounded-xl bg-[#f5f5f7] border border-gray-200 px-3 py-1.5 text-xs focus:border-gray-400 focus:ring-0">
                </form>

                <div class="flex items-center gap-1.5 overflow-x-auto whitespace-nowrap">
                    @foreach ([null => 'Semua', 'belum' => 'Belum', 'dikerjakan' => 'Proses', 'selesai' => 'Selesai'] as $key => $label)
                        <a href="{{ route('perkuliahan.index', $query(['status' => $key])) }}"
                           class="px-2.5 py-1 rounded-full text-xs font-medium transition {{ $selectedStatus === $key ? 'bg-gray-900 text-white' : 'bg-[#f5f5f7] text-gray-600 hover:text-gray-900' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <div class="space-y-2.5">
                    @forelse ($tasks as $task)
                        @php $isDone = $task->status === 'selesai'; @endphp
                        <div class="rounded-2xl bg-[#f5f5f7] p-3 flex items-start gap-2.5">
                            <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="shrink-0 mt-0.5">
                                @csrf
                                @method('PATCH')
                                <button type="submit" aria-label="Tandai {{ $isDone ? 'belum selesai' : 'selesai' }}"
                                        class="w-4 h-4 rounded-md border flex items-center justify-center text-xs transition {{ $isDone ? 'bg-emerald-600 border-emerald-600 text-white' : 'bg-white border-gray-300 hover:border-gray-500' }}">
                                    @if ($isDone) &check; @endif
                                </button>
                            </form>
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('tasks.show', $task) }}"
                                   class="block text-xs font-semibold leading-snug hover:underline {{ $isDone ? 'line-through text-gray-400' : 'text-gray-900' }}">
                                    {{ $task->title }}
                                </a>
                                <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 mt-1 text-xs text-gray-500">
                                    @if ($task->course)
                                        <span class="inline-flex items-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $task->course->color }}"></span>
                                            {{ $task->course->code }}
                                        </span>
                                        <span>·</span>
                                    @endif
                                    <span>{{ $task->deadline_at->format('d M, H:i') }}</span>
                                </div>
                                <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                    <span class="rounded-full border px-2 py-0.5 text-xs font-medium {{ $prioClass[$task->priority] ?? $prioClass['rendah'] }}">
                                        {{ $task->priority }}
                                    </span>
                                    @if ($task->isOverdue())
                                        <span class="rounded-full border border-red-300 bg-red-50 text-red-700 px-2 py-0.5 text-xs font-semibold">
                                            Terlambat
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 py-6 text-center">
                            {{ $selectedStatus || $search ? 'Tidak ada tugas yang cocok.' : 'Belum ada tugas kuliah.' }}
                        </p>
                    @endforelse
                </div>

                <a href="{{ route('tasks.index') }}"
                   class="block w-full text-center rounded-xl border border-gray-200 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50 transition">
                    Lihat semua tugas &rarr;
                </a>
            </aside>
        </div>
    </div>
</x-app-layout>
