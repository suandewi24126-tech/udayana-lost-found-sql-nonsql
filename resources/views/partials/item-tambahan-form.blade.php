{{-- Atribut per kategori (MongoDB) dan koordinat lokasi (GeoJSON). Dipakai di form lapor. --}}
@php
    $skemaAtribut = config('item_attributes', []);
@endphp

<div class="rounded-xl border border-blue-100 bg-white p-5 shadow-sm space-y-5">
    <div>
        <h2 class="text-xl font-bold text-primary-dark">Atribut Barang</h2>
        <p class="mt-1 text-xs text-gray-500">Isian menyesuaikan kategori. Kosongkan yang tidak relevan.</p>
    </div>

    @foreach ($skemaAtribut as $namaKategori => $kolom)
        <div x-show="kategoriNama === {{ \Illuminate\Support\Js::from($namaKategori) }}" class="grid gap-4 md:grid-cols-2">
            @foreach ($kolom as $kunci => $label)
                <div>
                    <label for="atribut-{{ \Illuminate\Support\Str::slug($namaKategori) }}-{{ $kunci }}"
                        class="text-sm font-bold text-primary-dark">
                        {{ $label }}
                    </label>
                    {{-- Input yang disabled tidak ikut terkirim, jadi atribut kategori lain tidak tersimpan --}}
                    <input id="atribut-{{ \Illuminate\Support\Str::slug($namaKategori) }}-{{ $kunci }}"
                        name="atribut[{{ $kunci }}]" type="text" value="{{ old('atribut.'.$kunci) }}"
                        :disabled="kategoriNama !== {{ \Illuminate\Support\Js::from($namaKategori) }}"
                        class="mt-2 w-full border-gray-300 bg-white text-sm text-primary-dark focus:border-primary focus:ring-primary">
                </div>
            @endforeach
        </div>
    @endforeach

    <div class="space-y-3 border-t border-gray-100 pt-4">
        <p class="text-sm font-bold text-primary-dark">Atribut Tambahan (opsional)</p>
        <p class="text-xs text-gray-500">Tambahkan ciri khusus lain, misalnya nomor seri atau stiker tertentu.</p>

        <template x-for="(baris, index) in atributTambahan" :key="index">
            <div class="flex flex-col gap-2 sm:flex-row">
                <input type="text" :name="`atribut_tambahan[${index}][nama]`" x-model="baris.nama"
                    placeholder="Nama, mis. stiker"
                    class="w-full border-gray-300 bg-white text-sm text-primary-dark focus:border-primary focus:ring-primary">
                <input type="text" :name="`atribut_tambahan[${index}][nilai]`" x-model="baris.nilai"
                    placeholder="Nilai, mis. kucing biru"
                    class="w-full border-gray-300 bg-white text-sm text-primary-dark focus:border-primary focus:ring-primary">
                <button type="button" @click="atributTambahan.splice(index, 1)"
                    class="shrink-0 rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">
                    Hapus
                </button>
            </div>
        </template>

        <button type="button" @click="atributTambahan.push({ nama: '', nilai: '' })"
            class="rounded-lg border border-primary px-4 py-2 text-sm font-semibold text-primary transition hover:bg-soft-blue">
            + Tambah atribut
        </button>
    </div>
</div>

<div class="rounded-xl border border-blue-100 bg-white p-5 shadow-sm">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-base font-bold text-primary-dark">Koordinat Lokasi (opsional)</h2>
            <p class="mt-1 text-xs text-gray-500">Dipakai untuk mencari barang di sekitar lokasi ini.</p>
        </div>
        <button type="button" @click="ambilLokasi()"
            class="inline-flex items-center justify-center rounded-lg border border-primary px-4 py-2 text-sm font-semibold text-primary transition hover:bg-soft-blue">
            Gunakan lokasi saya
        </button>
    </div>

    <div class="mt-4 grid gap-4 md:grid-cols-2">
        <div>
            <label for="latitude" class="text-sm font-bold text-primary-dark">Latitude</label>
            <input id="latitude" name="latitude" type="text" x-model="latitude" placeholder="-8.650000"
                class="mt-2 w-full border-gray-300 bg-white text-sm text-primary-dark focus:border-primary focus:ring-primary @error('latitude') border-red-400 @enderror">
            @error('latitude')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="longitude" class="text-sm font-bold text-primary-dark">Longitude</label>
            <input id="longitude" name="longitude" type="text" x-model="longitude" placeholder="115.220000"
                class="mt-2 w-full border-gray-300 bg-white text-sm text-primary-dark focus:border-primary focus:ring-primary @error('longitude') border-red-400 @enderror">
            @error('longitude')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>
