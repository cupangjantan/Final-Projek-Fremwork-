@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Kode Mata Kuliah -->
    <div>
        <x-input-label for="code" :value="__('Kode Mata Kuliah')" />
        <x-text-input id="code" name="code" type="text" class="mt-1 block w-full"
            :value="old('code', $course->code ?? '')" placeholder="Contoh: TIF101" required autofocus />
        <x-input-error class="mt-2" :messages="$errors->get('code')" />
    </div>

    <!-- Jumlah SKS -->
    <div>
        <x-input-label for="credits" :value="__('Jumlah SKS')" />
        <x-text-input id="credits" name="credits" type="number" min="1" max="10" class="mt-1 block w-full"
            :value="old('credits', $course->credits ?? 3)" required />
        <x-input-error class="mt-2" :messages="$errors->get('credits')" />
    </div>

    <!-- Nama Mata Kuliah -->
    <div class="md:col-span-2">
        <x-input-label for="name" :value="__('Nama Mata Kuliah')" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
            :value="old('name', $course->name ?? '')" placeholder="Contoh: Pemrograman Web Lanjut" required />
        <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>

    <!-- Dosen Pengampu -->
    <div>
        <x-input-label for="lecturer" :value="__('Dosen Pengampu (Opsional)')" />
        <x-text-input id="lecturer" name="lecturer" type="text" class="mt-1 block w-full"
            :value="old('lecturer', $course->lecturer ?? '')" placeholder="Contoh: Dr. Budi Santoso, M.Kom." />
        <x-input-error class="mt-2" :messages="$errors->get('lecturer')" />
    </div>

    <!-- Warna Label -->
    <div>
        <x-input-label for="color" :value="__('Warna Label')" />
        <div class="mt-1 flex items-center gap-3">
            <input id="color" name="color" type="color"
                value="{{ old('color', $course->color ?? '#3B82F6') }}"
                class="h-10 w-16 rounded border border-gray-300 cursor-pointer p-1 bg-white" required />
            <span class="text-sm text-gray-500">Pilih warna penanda untuk jadwal & tugas</span>
        </div>
        <x-input-error class="mt-2" :messages="$errors->get('color')" />
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <a href="{{ route('courses.index') }}"
        class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 transition">
        Batal
    </a>
    <x-primary-button>
        {{ $submitLabel ?? 'Simpan' }}
    </x-primary-button>
</div>