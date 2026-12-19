<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Edit Agenda</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-xl rounded-lg bg-white p-6 shadow sm:px-8">
            <form method="POST" action="{{ route('events.update', $event) }}">
                @method('PUT')
                @include('events._form')
            </form>
        </div>
    </div>
</x-app-layout>
