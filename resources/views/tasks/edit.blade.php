@extends('tasks.layout')

@section('title', 'Edit Tugas')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Tugas</h1>

<form action="{{ route('tasks.update', $task) }}" method="POST" class="bg-white rounded shadow p-6">
    @csrf
    @method('PUT')
    @include('tasks._form', ['task' => $task])

    <div class="mt-6 flex gap-2">
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Perbarui</button>
        <a href="{{ route('tasks.index') }}" class="px-4 py-2 rounded border">Batal</a>
    </div>
</form>
@endsection