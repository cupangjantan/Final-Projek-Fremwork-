@extends('tasks.layout')

@section('title', 'Tambah Tugas')

@section('content')
<a href="{{ route('perkuliahan.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 mb-3">&larr; Kembali ke Perkuliahan</a>
<h1 class="text-2xl font-bold mb-4">Tambah Tugas</h1>

<form action="{{ route('tasks.store') }}" method="POST" class="bg-white rounded shadow p-6">
    @csrf
    @include('tasks._form')

    <div class="mt-6 flex gap-2">
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
        @if (session('conflicts'))
            <button type="submit" name="confirm_conflict" value="1" class="bg-amber-600 text-white px-4 py-2 rounded hover:bg-amber-700">Simpan tetap</button>
        @endif
        <a href="{{ route('tasks.index') }}" class="px-4 py-2 rounded border">Batal</a>
    </div>
</form>
@endsection