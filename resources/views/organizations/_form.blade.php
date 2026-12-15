@csrf
<div class="space-y-5">
    <div>
        <x-input-label for="name" value="Nama Organisasi" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
            :value="old('name', $organization->name ?? '')" required autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="position" value="Jabatan" />
        <x-text-input id="position" name="position" type="text" class="mt-1 block w-full"
            :value="old('position', $organization->position ?? '')" placeholder="Contoh: Sekretaris" />
        <x-input-error :messages="$errors->get('position')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="color" value="Warna Label" />
        <input id="color" name="color" type="color"
            value="{{ old('color', $organization->color ?? '#3b82f6') }}"
            class="mt-1 h-10 w-20 cursor-pointer rounded border border-gray-300" required>
        <x-input-error :messages="$errors->get('color')" class="mt-2" />
    </div>

    <div class="flex items-center gap-3">
        <x-primary-button>Simpan</x-primary-button>
        <a href="{{ route('organizations.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
    </div>
</div>
