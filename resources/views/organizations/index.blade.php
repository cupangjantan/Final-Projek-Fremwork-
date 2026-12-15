<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Organisasi Saya</h2>
            <a href="{{ route('organizations.create') }}"
               class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                + Tambah
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl space-y-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="rounded-md bg-green-100 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>
            @endif

            <form method="GET" class="flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari organisasi..."
                       class="w-full rounded-md border-gray-300 text-sm shadow-sm">
                <button class="rounded-md bg-gray-800 px-4 text-sm text-white">Cari</button>
            </form>

            <div class="overflow-x-auto rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Warna</th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Jabatan</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($organizations as $org)
                            <tr>
                                <td class="px-4 py-3">
                                    <span class="inline-block h-5 w-5 rounded-full border"
                                          style="background-color: {{ $org->color }}"></span>
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $org->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $org->position ?? '-' }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('organizations.edit', $org) }}"
                                       class="text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('organizations.destroy', $org) }}"
                                          class="ml-3 inline"
                                          onsubmit="return confirm('Hapus organisasi ini beserta seluruh agendanya?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada organisasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $organizations->links() }}
        </div>
    </div>
</x-app-layout>
