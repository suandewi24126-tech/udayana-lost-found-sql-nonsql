{{-- Barang temuan di sekitar lokasi kehilangan (hasil query $near di MongoDB) --}}
@if (isset($laporanDekat) && $laporanDekat->isNotEmpty())
    <div class="rounded-2xl border border-emerald-100 bg-emerald-50/50 p-5">
        <h2 class="text-sm font-bold uppercase tracking-widest text-emerald-800">
            Temuan di sekitar lokasi ({{ number_format(config('lost_found.radius_pencarian_meter')) }} m)
        </h2>
        <div class="mt-3 space-y-2">
            @foreach ($laporanDekat as $temuan)
                <a href="{{ route('found-items.show', $temuan) }}" class="block rounded-lg bg-white px-4 py-3 text-sm shadow-sm transition hover:shadow">
                    <span class="font-semibold text-primary-dark">{{ $temuan->item_name }}</span>
                    <span class="block text-xs text-gray-500">{{ $temuan->location }}</span>
                </a>
            @endforeach
        </div>
    </div>
@endif
