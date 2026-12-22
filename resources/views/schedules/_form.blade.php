@csrf
<x-conflict-warning />

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Pilih Mata Kuliah -->
    <div class="md:col-span-2">
        <x-input-label for="course_id" :value="__('Mata Kuliah')" />
        <select id="course_id" name="course_id"
            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            required>
            <option value="">-- Pilih Mata Kuliah --</option>
            @foreach ($courses as $course)
                <option value="{{ $course->id }}"
                    @selected(old('course_id', $schedule->course_id ?? '') == $course->id)>
                    {{ $course->code }} - {{ $course->name }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('course_id')" />
    </div>

    <!-- Hari -->
    <div>
        <x-input-label for="day_of_week" :value="__('Hari')" />
        <select id="day_of_week" name="day_of_week"
            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
            required>
            <option value="">-- Pilih Hari --</option>
            @foreach ($days as $dayNumber => $dayName)
                <option value="{{ $dayNumber }}"
                    @selected(old('day_of_week', $schedule->day_of_week ?? '') == $dayNumber)>
                    {{ $dayName }}
                </option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('day_of_week')" />
    </div>

    <!-- Semester -->
    <div>
        <x-input-label for="semester" :value="__('Semester (Opsional)')" />
        <x-text-input id="semester" name="semester" type="text" class="mt-1 block w-full"
            :value="old('semester', $schedule->semester ?? '')" placeholder="Contoh: Ganjil 2026/2027" />
        <x-input-error class="mt-2" :messages="$errors->get('semester')" />
    </div>

    <!-- Jam Mulai -->
    <div>
        <x-input-label for="start_time" :value="__('Jam Mulai')" />
        <x-text-input id="start_time" name="start_time" type="time" class="mt-1 block w-full"
            :value="old('start_time', isset($schedule->start_time) ? \Illuminate\Support\Str::substr($schedule->start_time, 0, 5) : '')"
            required />
        <x-input-error class="mt-2" :messages="$errors->get('start_time')" />
    </div>

    <!-- Jam Selesai -->
    <div>
        <x-input-label for="end_time" :value="__('Jam Selesai')" />
        <x-text-input id="end_time" name="end_time" type="time" class="mt-1 block w-full"
            :value="old('end_time', isset($schedule->end_time) ? \Illuminate\Support\Str::substr($schedule->end_time, 0, 5) : '')"
            required />
        <x-input-error class="mt-2" :messages="$errors->get('end_time')" />
    </div>

    <!-- Ruang Kelas -->
    <div class="md:col-span-2">
        <x-input-label for="room" :value="__('Ruang Kuliah (Opsional)')" />
        <x-text-input id="room" name="room" type="text" class="mt-1 block w-full"
            :value="old('room', $schedule->room ?? '')" placeholder="Contoh: Gedung J Ruang 302 / Lab RPL" />
        <x-input-error class="mt-2" :messages="$errors->get('room')" />
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <a href="{{ route('schedules.index') }}"
        class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 transition">
        Batal
    </a>
    <x-primary-button>
        {{ $submitLabel ?? 'Simpan' }}
    </x-primary-button>
    @if (session('conflicts'))
        <button type="submit" name="confirm_conflict" value="1"
            class="rounded-md bg-amber-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-amber-700">
            Simpan tetap
        </button>
    @endif
</div>