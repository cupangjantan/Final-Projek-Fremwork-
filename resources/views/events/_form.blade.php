@csrf
<x-conflict-warning />
<div class="space-y-5">
    <div>
        <x-input-label for="title" value="Nama Kegiatan" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
            :value="old('title', $event->title ?? '')" required autofocus />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="organization_id" value="Organisasi" />
        <select id="organization_id" name="organization_id" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
            <option value="">-- Pilih organisasi --</option>
            @foreach ($organizations as $org)
                <option value="{{ $org->id }}"
                    @selected(old('organization_id', $event->organization_id ?? '') == $org->id)>
                    {{ $org->name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('organization_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="event_date" value="Tanggal" />
        <x-text-input id="event_date" name="event_date" type="date" class="mt-1 block w-full"
            :value="old('event_date', isset($event) ? $event->event_date->format('Y-m-d') : '')" required />
        <x-input-error :messages="$errors->get('event_date')" class="mt-2" />
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <x-input-label for="start_time" value="Jam Mulai" />
            <x-text-input id="start_time" name="start_time" type="time" class="mt-1 block w-full"
                :value="old('start_time', $event->start_hour ?? '')" required />
            <x-input-error :messages="$errors->get('start_time')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="end_time" value="Jam Selesai" />
            <x-text-input id="end_time" name="end_time" type="time" class="mt-1 block w-full"
                :value="old('end_time', $event->end_hour ?? '')" required />
            <x-input-error :messages="$errors->get('end_time')" class="mt-2" />
        </div>
    </div>

    <div>
        <x-input-label for="location" value="Lokasi" />
        <x-text-input id="location" name="location" type="text" class="mt-1 block w-full"
            :value="old('location', $event->location ?? '')" />
        <x-input-error :messages="$errors->get('location')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="notes" value="Catatan" />
        <textarea id="notes" name="notes" rows="3"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('notes', $event->notes ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
    </div>

    <div class="flex items-center gap-3">
        <x-primary-button>Simpan</x-primary-button>
        @if (session('conflicts'))
            <button type="submit" name="confirm_conflict" value="1"
                class="rounded-md bg-amber-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white hover:bg-amber-700">
                Simpan tetap
            </button>
        @endif
        <a href="{{ route('events.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
    </div>
</div>
