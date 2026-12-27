<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('perkuliahan.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 mb-2">&larr; Kembali ke Perkuliahan</a>
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Jadwal Kuliah Mingguan') }}
            </h2>
            <a href="{{ route('schedules.create') }}"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                + Tambah Jadwal
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($schedules->isEmpty())
                        <div class="text-center py-8 text-gray-500">
                            <p class="mb-3">Belum ada jadwal kuliah yang terdaftar.</p>
                            <a href="{{ route('schedules.create') }}" class="text-indigo-600 hover:underline font-medium">
                                Tambahkan jadwal kuliah pertama Anda &rarr;
                            </a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase">Hari</th>
                                        <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase">Waktu</th>
                                        <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase">Mata Kuliah</th>
                                        <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase">Ruang</th>
                                        <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase">Semester</th>
                                        <th class="px-4 py-3 text-right font-medium text-gray-500 uppercase">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @foreach ($schedules as $schedule)
                                        <tr>
                                            <td class="px-4 py-3 font-semibold text-gray-800">
                                                {{ $schedule->day_name }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-700 whitespace-nowrap">
                                                {{ \Illuminate\Support\Str::substr($schedule->start_time, 0, 5) }} -
                                                {{ \Illuminate\Support\Str::substr($schedule->end_time, 0, 5) }}
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="flex items-center gap-2">
                                                    <span class="inline-block w-3 h-3 rounded-full shrink-0"
                                                        style="background-color: {{ $schedule->course->color ?? '#3B82F6' }}"></span>
                                                    <div>
                                                        <div class="font-medium text-gray-900">{{ $schedule->course->name }}</div>
                                                        <div class="text-xs text-gray-500">{{ $schedule->course->code }} ({{ $schedule->course->credits }} SKS)</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-gray-600">{{ $schedule->room ?: '-' }}</td>
                                            <td class="px-4 py-3 text-gray-600">{{ $schedule->semester ?: '-' }}</td>
                                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                                <a href="{{ route('schedules.edit', $schedule) }}"
                                                    class="inline-flex items-center px-3 py-1.5 bg-amber-500 text-white rounded text-xs font-medium hover:bg-amber-600">
                                                    Edit
                                                </a>
                                                <form action="{{ route('schedules.destroy', $schedule) }}" method="POST" class="inline"
                                                    onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="inline-flex items-center px-3 py-1.5 bg-red-600 text-white rounded text-xs font-medium hover:bg-red-700">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>