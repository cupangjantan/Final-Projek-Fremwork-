<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Dashboard') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid lg:grid-cols-3 gap-6">

            <section class="lg:col-span-2 bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-1">Jadwal 7 hari ke depan</h3>
                @if ($conflictCount)
                    <p class="mb-3 text-sm text-red-700">⚠ {{ $conflictCount }} kegiatan bentrok dengan kegiatan lain.</p>
                @endif

                @foreach ($days as $date => $items)
                    @php $d = \Carbon\Carbon::parse($date)->locale('id'); @endphp
                    <div class="border-t py-3">
                        <div class="text-sm font-medium text-gray-600">{{ $d->translatedFormat('l, d F Y') }}</div>
                        @forelse ($items as $item)
                            <div class="mt-1 flex items-center gap-2 rounded px-3 py-2 text-sm
                                {{ $item['conflicts_with'] ? 'bg-red-50 border border-red-300' : 'bg-gray-50' }}">
                                <span class="font-mono">{{ $item['start'] }}–{{ $item['end'] }}</span>
                                <span class="rounded px-2 text-xs {{ $item['type'] === 'kuliah' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">{{ ucfirst($item['type']) }}</span>
                                <span class="font-medium">{{ $item['title'] }}</span>
                                @if ($item['place']) <span class="text-gray-500">· {{ $item['place'] }}</span> @endif
                                @if ($item['conflicts_with'])
                                    <span class="ml-auto text-xs text-red-700">Bentrok: {{ implode(', ', $item['conflicts_with']) }}</span>
                                @endif
                            </div>
                        @empty
                            <p class="mt-1 text-sm text-gray-400">Tidak ada kegiatan.</p>
                        @endforelse
                    </div>
                @endforeach
            </section>

            <div class="space-y-6">
                <section class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-3">Tugas mendekati deadline</h3>
                    @forelse ($dueTasks as $task)
                        <a href="{{ route('tasks.show', $task) }}" class="block border-t py-2 text-sm hover:bg-gray-50">
                            <span class="font-medium">{{ $task->title }}</span>
                            <span class="block text-gray-500">
                                {{ $task->deadline_at->format('d M, H:i') }}
                                @if ($task->isOverdue()) <span class="text-red-700">· Terlambat</span> @endif
                            </span>
                        </a>
                    @empty
                        <p class="text-sm text-gray-400">Tidak ada tugas dalam 7 hari ke depan.</p>
                    @endforelse
                </section>

                <section class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold mb-3">Pengingat</h3>
                    @forelse ($reminders as $r)
                        <div class="border-t py-2 text-sm">
                            <span class="rounded bg-yellow-100 text-yellow-800 px-2 text-xs">{{ $r->level }}</span>
                            {{ $r->task->title }}
                        </div>
                    @empty
                        <p class="text-sm text-gray-400">Belum ada pengingat.</p>
                    @endforelse
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
