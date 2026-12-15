<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Agenda Organisasi</h2>
            <a href="{{ route('events.create') }}"
               class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                + Tambah
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="rounded-md bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
            @endif

            <form method="GET" class="grid gap-2 sm:grid-cols-5">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kegiatan..."
                       class="rounded-md border-gray-300 text-sm shadow-sm sm:col-span-2">
                <select name="organization_id" class="rounded-md border-gray-300 text-sm shadow-sm">
                    <option value="">Semua organisasi</option>
                    @foreach ($organizations as $org)
                        <option value="{{ $org->id }}" @selected(request('organization_id') == $org->id)>{{ $org->name }}</option>
                    @endforeach
                </select>
                <input type="date" name="from" value="{{ request('from') }}" class="rounded-md border-gray-300 text-sm shadow-sm">
                <input type="date" name="to" value="{{ request('to') }}" class="rounded-md border-gray-300 text-sm shadow-sm">
                <button class="rounded-md bg-gray-800 px-4 py-2 text-sm text-white sm:col-span-5 sm:w-32">Filter</button>
            </form>

            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Waktu</th>
                            <th class="px-4 py-3">Kegiatan</th>
                            <th class="px-4 py-3">Organisasi</th>
                            <th class="px-4 py-3">Lokasi</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($events as $event)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3">{{ $event->event_date->format('d M Y') }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $event->start_hour }} - {{ $event->end_hour }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $event->title }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center gap-2">
                                        <span class="inline-block h-3 w-3 rounded-full"
                                              style="background-color: {{ $event->organization->color }}"></span>
                                        {{ $event->organization->name }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $event->location ?? '-' }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    <a href="{{ route('events.edit', $event) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('events.destroy', $event) }}" class="ml-3 inline"
                                          onsubmit="return confirm('Hapus agenda ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada agenda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $events->links() }}
        </div>
    </div>
</x-app-layout>
