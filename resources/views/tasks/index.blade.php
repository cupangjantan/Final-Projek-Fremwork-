@extends('tasks.layout')

@section('title', 'Daftar Tugas')

@section('content')
<div class="flex items-center justify-between mb-4">
    <a href="{{ route('perkuliahan.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900">&larr; Kembali ke Perkuliahan</a>
    <a href="{{ route('tasks.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Tambah Tugas
    </a>
</div>

<form method="GET" action="{{ route('tasks.index') }}" class="bg-white rounded shadow p-4 mb-4">
    <div class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau deskripsi"
               class="rounded border border-gray-300 px-3 py-2 lg:col-span-2">

        <select name="priority" class="rounded border border-gray-300 px-3 py-2">
            <option value="">Semua prioritas</option>
            @foreach (['rendah', 'sedang', 'tinggi'] as $p)
                <option value="{{ $p }}" @selected(request('priority') === $p)>{{ ucfirst($p) }}</option>
            @endforeach
        </select>

        <select name="status" class="rounded border border-gray-300 px-3 py-2">
            <option value="">Semua status</option>
            @foreach (['belum', 'dikerjakan', 'selesai'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>

        <div class="flex gap-2">
            <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Cari</button>
            <a href="{{ route('tasks.index') }}" class="px-4 py-2 rounded border">Reset</a>
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-3 mt-3 lg:w-2/5">
        <div>
            <label class="block text-xs text-gray-500 mb-1">Deadline dari</label>
            <input type="date" name="from" value="{{ request('from') }}" class="w-full rounded border border-gray-300 px-3 py-2">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1">Deadline sampai</label>
            <input type="date" name="to" value="{{ request('to') }}" class="w-full rounded border border-gray-300 px-3 py-2">
        </div>
    </div>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="p-3">Judul</th>
                <th class="p-3">Deadline</th>
                <th class="p-3">Prioritas</th>
                <th class="p-3">Status</th>
                <th class="p-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @php
                $warna = [
                    'rendah' => 'bg-gray-200 text-gray-700',
                    'sedang' => 'bg-yellow-100 text-yellow-800',
                    'tinggi' => 'bg-red-100 text-red-700',
                ];
            @endphp

            @forelse ($tasks as $task)
                <tr class="border-t">
                    <td class="p-3">
                        <a href="{{ route('tasks.show', $task) }}" class="font-medium text-blue-700 hover:underline">
                            {{ $task->title }}
                        </a>
                    </td>
                    <td class="p-3">
                        {{ $task->deadline_at->format('d M Y, H:i') }}
                        @if ($task->isOverdue())
                            <span class="ml-1 rounded bg-red-100 text-red-700 px-2 py-0.5 text-xs">Terlambat</span>
                        @endif
                    </td>
                    <td class="p-3">
                        <span class="rounded px-2 py-0.5 text-xs {{ $warna[$task->priority] }}">{{ ucfirst($task->priority) }}</span>
                    </td>
                    <td class="p-3">{{ ucfirst($task->status) }}</td>
                    <td class="p-3 text-right whitespace-nowrap">
                        <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus tugas ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="ml-2 text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-6 text-center text-gray-500">
                        @if (request()->hasAny(['search', 'priority', 'status', 'from', 'to']))
                            Tidak ada tugas yang cocok dengan filter.
                        @else
                            Belum ada tugas.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $tasks->links() }}</div>
@endsection