<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('perkuliahan.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 mb-2">&larr; Kembali ke Perkuliahan</a>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Jadwal Kuliah') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($courses->isEmpty())
                        <div class="p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-lg text-sm">
                            Anda belum memiliki data mata kuliah. Silakan
                            <a href="{{ route('courses.create') }}" class="font-semibold underline">tambahkan mata kuliah terlebih dahulu</a>
                            sebelum membuat jadwal.
                        </div>
                    @else
                        <form action="{{ route('schedules.store') }}" method="POST">
                            @include('schedules._form', ['submitLabel' => 'Simpan Jadwal'])
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>