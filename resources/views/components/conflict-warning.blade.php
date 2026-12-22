@if (session('conflicts'))
    <div class="mb-4 rounded-md border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900">
        <p class="font-semibold">Jadwal ini bentrok dengan:</p>
        <ul class="mt-1 list-disc pl-5">
            @foreach (session('conflicts') as $conflict)
                <li>{{ $conflict }}</li>
            @endforeach
        </ul>
        <p class="mt-2">Ubah waktu lalu simpan, atau klik <strong>Simpan tetap</strong> untuk melanjutkan.</p>
    </div>
@endif
