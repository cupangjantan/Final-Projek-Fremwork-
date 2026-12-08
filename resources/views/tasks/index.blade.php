@extends('tasks.layout')

@section('title', 'Daftar Tugas')

@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">Daftar Tugas</h1>
    <a href="{{ route('tasks.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Tambah Tugas
    </a>
</div>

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
                        @php
                            $warna = ['rendah' => 'bg-gray-200 text-gray-700', 'sedang' => 'bg-yellow-100 text-yellow-800', 'tinggi' => 'bg-red-100 text-red-700'];
                        @endphp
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
                    <td colspan="5" class="p-6 text-center text-gray-500">Belum ada tugas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $tasks->links() }}</div>
@endsection