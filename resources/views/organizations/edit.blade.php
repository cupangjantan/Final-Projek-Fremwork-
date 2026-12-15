<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Edit Organisasi</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-xl rounded-lg bg-white p-6 shadow sm:px-8">
            <form method="POST" action="{{ route('organizations.update', $organization) }}">
                @method('PUT')
                @include('organizations._form')
            </form>
        </div>
    </div>
</x-app-layout>
