{{-- Menampilkan atribut dinamis dan koordinat dari dokumen MongoDB --}}
@php
    $daftarAtribut = $item->atribut ?? [];
    $koordinat     = $item->lokasi['coordinates'] ?? null;
@endphp

@if (! empty($daftarAtribut) || $koordinat)
    <div class="rounded-2xl border border-blue-100 bg-soft-blue/20 p-5">
        <h2 class="flex items-center gap-2 text-sm font-bold uppercase tracking-widest text-primary">
            Atribut Barang
        </h2>

        @if (! empty($daftarAtribut))
            <dl class="mt-3 grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
                @foreach ($daftarAtribut as $kunci => $nilai)
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-gray-500">{{ ucfirst(str_replace('_', ' ', $kunci)) }}</dt>
                        <dd class="font-medium text-primary-dark">{{ $nilai }}</dd>
                    </div>
                @endforeach
            </dl>
        @endif

        @if (is_array($koordinat) && count($koordinat) === 2)
            <p class="mt-4 text-xs text-gray-500">
                Koordinat: {{ $koordinat[1] }}, {{ $koordinat[0] }}
            </p>
        @endif
    </div>
@endif
