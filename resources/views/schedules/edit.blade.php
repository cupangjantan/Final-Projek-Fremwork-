<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('perkuliahan.index') }}" class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900 mb-2">&larr; Kembali ke Perkuliahan</a>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Jadwal Kuliah') }}: {{ $schedule->course->name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('schedules.update', $schedule) }}" method="POST">
                        @method('PUT')
                        @include('schedules._form', ['submitLabel' => 'Perbarui Jadwal'])
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>