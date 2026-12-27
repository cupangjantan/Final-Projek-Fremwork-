<x-app-layout>
    <x-slot name="header">
        <p class="text-sm text-gray-500">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
        <h1 class="text-4xl sm:text-5xl font-medium tracking-tight leading-none mt-1">
            Halo, {{ Str::before(Auth::user()->name, ' ') }}.
            <span class="block text-gray-400">Ini minggumu.</span>
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white border border-gray-200 rounded-3xl p-5">
                    <p class="text-xs text-gray-500">Kegiatan hari ini</p>
                    <p class="text-3xl font-semibold tracking-tight mt-1">{{ $todayCount }}</p>
                </div>
                <div class="bg-white border border-gray-200 rounded-3xl p-5">
                    <p class="text-xs text-gray-500">Deadline &le; 7 hari</p>
                    <p class="text-3xl font-semibold tracking-tight mt-1">{{ $dueTasks->count() }}</p>
                    @if ($taskStats['overdue'])
                        <p class="text-xs text-red-600 font-medium mt-1">{{ $taskStats['overdue'] }} terlambat</p>
                    @endif
                </div>
                <div class="bg-white border border-gray-200 rounded-3xl p-5">
                    <p class="text-xs text-gray-500">Jadwal bentrok</p>
                    <p class="text-3xl font-semibold tracking-tight mt-1 {{ $conflictCount ? 'text-red-600' : 'text-emerald-600' }}">{{ $conflictCount }}</p>
                </div>
                <div class="bg-white border border-gray-200 rounded-3xl p-5">
                    <p class="text-xs text-gray-500">Tugas selesai</p>
                    <p class="text-3xl font-semibold tracking-tight mt-1">{{ $taskStats['percent'] }}%</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $taskStats['selesai'] }} dari {{ $taskStats['total'] }} tugas</p>
                </div>
            </div>

            <div class="grid lg:grid-cols-3 gap-6">

            <section class="lg:col-span-2 bg-white border border-gray-200 rounded-3xl p-6 sm:p-8">
                <div class="flex items-center justify-between gap-3 flex-wrap">
                    <h2 class="text-xl font-semibold tracking-tight">Jadwal 7 hari ke depan</h2>
                    <div class="flex items-center gap-3">
                        @if ($conflictCount)
                            <span class="rounded-full bg-red-50 border border-red-200 text-red-700 text-xs font-semibold px-3 py-1">
                                {{ $conflictCount }} kegiatan bentrok
                            </span>
                        @else
                            <span class="rounded-full bg-green-50 border border-green-200 text-green-700 text-xs font-semibold px-3 py-1">
                                Tidak ada bentrok
                            </span>
                        @endif
                        <a href="{{ route('calendar.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Kalender &rarr;</a>
                    </div>
                </div>

                @foreach ($days as $date => $items)
                    @php $d = \Carbon\Carbon::parse($date)->locale('id'); @endphp
                    <div class="mt-6">
                        <div class="text-sm font-medium {{ $d->isToday() ? 'text-gray-900' : 'text-gray-500' }}">
                            {{ $d->isToday() ? 'Hari ini · ' : '' }}{{ $d->translatedFormat('l, d F') }}
                        </div>

                        @forelse ($items as $item)
                            <div class="mt-2 flex items-center gap-3 flex-wrap rounded-2xl px-4 py-3 text-sm
                                {{ $item['conflicts_with'] ? 'bg-red-50 border border-red-300' : 'bg-[#f5f5f7]' }}">
                                <span class="font-mono text-gray-600">{{ $item['start'] }}–{{ $item['end'] }}</span>
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ match ($item['type']) { 'kuliah' => 'bg-blue-100 text-blue-800', 'tugas' => 'bg-amber-100 text-amber-800', default => 'bg-emerald-100 text-emerald-800' } }}">
                                    {{ ucfirst($item['type']) }}
                                </span>
                                <span class="font-semibold">{{ $item['title'] }}</span>
                                @if ($item['place']) <span class="text-gray-500">· {{ $item['place'] }}</span> @endif
                                @if ($item['conflicts_with'])
                                    <span class="ml-auto text-xs font-semibold text-red-700">Bentrok: {{ implode(', ', $item['conflicts_with']) }}</span>
                                @endif
                            </div>
                        @empty
                            <p class="mt-1 text-sm text-gray-400">Tidak ada kegiatan.</p>
                        @endforelse
                    </div>
                @endforeach
            </section>

            <div class="space-y-6">
                <section class="bg-white border border-gray-200 rounded-3xl p-6 sm:p-8">
                    <h2 class="text-xl font-semibold tracking-tight mb-4">Tugas mendekati deadline</h2>
                    @forelse ($dueTasks as $task)
                        <a href="{{ route('tasks.show', $task) }}" class="block rounded-2xl px-4 py-3 -mx-4 hover:bg-[#f5f5f7] transition">
                            <span class="font-medium">{{ $task->title }}</span>
                            <span class="block text-sm text-gray-500">
                                {{ $task->deadline_at->format('d M, H:i') }}
                                @if ($task->isOverdue()) <span class="text-red-600 font-medium">· Terlambat</span> @endif
                            </span>
                        </a>
                    @empty
                        <p class="text-sm text-gray-400">Tidak ada tugas dalam 7 hari ke depan.</p>
                    @endforelse
                    <a href="{{ route('tasks.create') }}" class="mt-4 inline-flex items-center bg-gray-900 text-white text-sm font-medium rounded-full px-5 py-2.5 hover:bg-gray-700 transition">+ Tambah tugas</a>
                </section>

                <section class="bg-white border border-gray-200 rounded-3xl p-6 sm:p-8">
                    <h2 class="text-xl font-semibold tracking-tight mb-4">Statistik tugas</h2>
                    <div class="flex items-baseline justify-between text-sm">
                        <span class="text-gray-600">{{ $taskStats['selesai'] }} / {{ $taskStats['total'] }} selesai</span>
                        <span class="font-semibold">{{ $taskStats['percent'] }}%</span>
                    </div>
                    <div class="h-2 rounded-full bg-gray-100 overflow-hidden mt-2">
                        <div class="h-full bg-emerald-600 rounded-full" style="width: {{ $taskStats['percent'] }}%"></div>
                    </div>
                    <dl class="grid grid-cols-2 gap-3 mt-4 text-sm">
                        <div class="rounded-2xl bg-[#f5f5f7] px-3 py-2"><dt class="text-xs text-gray-500">Belum</dt><dd class="font-semibold">{{ $taskStats['belum'] }}</dd></div>
                        <div class="rounded-2xl bg-[#f5f5f7] px-3 py-2"><dt class="text-xs text-gray-500">Dikerjakan</dt><dd class="font-semibold">{{ $taskStats['dikerjakan'] }}</dd></div>
                        <div class="rounded-2xl bg-[#f5f5f7] px-3 py-2"><dt class="text-xs text-gray-500">Selesai</dt><dd class="font-semibold text-emerald-700">{{ $taskStats['selesai'] }}</dd></div>
                        <div class="rounded-2xl bg-[#f5f5f7] px-3 py-2"><dt class="text-xs text-gray-500">Terlambat</dt><dd class="font-semibold {{ $taskStats['overdue'] ? 'text-red-600' : '' }}">{{ $taskStats['overdue'] }}</dd></div>
                    </dl>
                </section>

                <section class="bg-white border border-gray-200 rounded-3xl p-6 sm:p-8">
                    <h2 class="text-xl font-semibold tracking-tight mb-4">Pengingat</h2>
                    @forelse ($reminders as $r)
                        <div class="flex items-center justify-between gap-2 py-2 text-sm">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="rounded-full bg-amber-100 text-amber-800 px-2.5 py-0.5 text-xs font-semibold shrink-0">{{ $r->level }}</span>
                                <a href="{{ route('tasks.show', $r->task) }}" class="truncate hover:underline">{{ $r->task->title }}</a>
                            </div>
                            <form method="POST" action="{{ route('reminders.read', $r) }}" class="shrink-0">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-xs text-gray-500 hover:text-gray-900 font-medium">Dibaca</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400">Belum ada pengingat.</p>
                    @endforelse
                </section>
            </div>
            </div>
        </div>
    </div>
</x-app-layout>
