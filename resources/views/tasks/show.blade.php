@extends('tasks.layout')

@section('title', $task->title)

@section('content')
<a href="{{ route('perkuliahan.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 mb-3">&larr; Kembali ke Perkuliahan</a>
<div class="bg-white rounded shadow p-6">
    <div class="flex items-start justify-between">
        <h1 class="text-2xl font-bold">{{ $task->title }}</h1>
        @if ($task->isOverdue())
            <span class="rounded bg-red-100 text-red-700 px-2 py-0.5 text-sm">Terlambat</span>
        @endif
    </div>

    <p class="mt-3 text-gray-600">{{ $task->description ?: 'Tidak ada deskripsi.' }}</p>

    <dl class="mt-4 grid sm:grid-cols-2 gap-3 text-sm">
        <div><dt class="font-medium">Deadline</dt><dd>{{ $task->deadline_at->format('d M Y, H:i') }}</dd></div>
        <div><dt class="font-medium">Estimasi</dt><dd>{{ $task->est_minutes ? $task->est_minutes.' menit' : '-' }}</dd></div>
        <div><dt class="font-medium">Prioritas</dt><dd>{{ ucfirst($task->priority) }}</dd></div>
        <div><dt class="font-medium">Status</dt><dd>{{ ucfirst($task->status) }}</dd></div>
        <div><dt class="font-medium">Selesai pada</dt><dd>{{ $task->completed_at?->format('d M Y, H:i') ?? '-' }}</dd></div>
    </dl>

    <div class="mt-6 flex gap-2">
        <a href="{{ route('tasks.edit', $task) }}" class="bg-blue-600 text-white px-4 py-2 rounded">Edit</a>
        <a href="{{ route('tasks.index') }}" class="px-4 py-2 rounded border">Kembali</a>
    </div>
</div>
@endsection