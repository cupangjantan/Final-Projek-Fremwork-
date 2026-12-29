@php
    $task = $task ?? null;
    $input = 'w-full rounded border border-gray-300 px-3 py-2';
@endphp

<x-conflict-warning />
<div class="space-y-4">
    <div>
        <label class="block font-medium mb-1">Judul</label>
        <input type="text" name="title" value="{{ old('title', $task?->title) }}" class="{{ $input }}">
        @error('title') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-medium mb-1">Deskripsi</label>
        <textarea name="description" rows="3" class="{{ $input }}">{{ old('description', $task?->description) }}</textarea>
        @error('description') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="block font-medium mb-1">Deadline</label>
            <input type="datetime-local" name="deadline_at"
                   value="{{ old('deadline_at', $task?->deadline_at?->format('Y-m-d\TH:i')) }}" class="{{ $input }}">
            @error('deadline_at') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-medium mb-1">Estimasi pengerjaan (menit)</label>
            <input type="number" name="est_minutes" min="1" max="10080" value="{{ old('est_minutes', $task?->est_minutes) }}" class="{{ $input }}">
            @error('est_minutes') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-medium mb-1">Prioritas</label>
            <select name="priority" class="{{ $input }}">
                @foreach (['rendah', 'sedang', 'tinggi'] as $p)
                    <option value="{{ $p }}" @selected(old('priority', $task?->priority ?? 'sedang') === $p)>{{ ucfirst($p) }}</option>
                @endforeach
            </select>
            @error('priority') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-medium mb-1">Status</label>
            <select name="status" class="{{ $input }}">
                @foreach (['belum', 'dikerjakan', 'selesai'] as $s)
                    <option value="{{ $s }}" @selected(old('status', $task?->status ?? 'belum') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            @error('status') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="block font-medium mb-1">Mata Kuliah (opsional)</label>
        <select name="course_id" class="{{ $input }}">
            <option value="">-- Tidak terkait mata kuliah --</option>
            @foreach ($courses ?? [] as $course)
                <option value="{{ $course->id }}" @selected((string) old('course_id', $task?->course_id) === (string) $course->id)>
                    {{ $course->code }} - {{ $course->name }}
                </option>
            @endforeach
        </select>
        @error('course_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
    </div>
</div>