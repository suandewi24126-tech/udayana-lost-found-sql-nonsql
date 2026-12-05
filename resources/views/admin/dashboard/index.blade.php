@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

{{-- Card Statistik --}}
<div class="grid grid-cols-4 gap-6">

    @include('components.stat-card', [
        'title' => 'Barang Hilang',
        'value' => $totalLostItems,
        'description' => '+12 minggu ini',
        'icon' => 'images/icons/hilang.svg'
    ])

    @include('components.stat-card', [
        'title' => 'Barang Ditemukan',
        'value' => $totalFoundItems,
        'description' => '+5 minggu ini',
        'icon' => 'images/icons/ketemu.svg'
    ])

    @include('components.stat-card', [
        'title' => 'Klaim Berhasil',
        'value' => $totalClaims,
        'description' => '+8 minggu ini',
        'icon' => 'images/icons/klaim.svg'
    ])

    @include('components.stat-card', [
        'title' => 'Total User',
        'value' => $totalUsers,
        'description' => 'Pengguna Terdaftar',
        'icon' => 'images/icons/user.svg'
    ])

</div>

{{-- Content bawah --}}
<div class="grid grid-cols-3 gap-6 mt-8">

    <div class="col-span-2 space-y-6">

        @include('components.report-lost-table')

        @include('components.report-found-table')

    </div>

    <div>

        @include('components.pending-claim')

    </div>

</div>

{{-- Ringkasan per kategori: hasil agregasi $group di MongoDB --}}
<div class="mt-8 rounded-2xl bg-white p-6 shadow-card">
    <h2 class="text-lg font-bold text-primary-dark">Ringkasan per Kategori</h2>
    <p class="text-xs text-gray-500">Sumber: agregasi MongoDB (koleksi lost_items dan found_items)</p>

    <div class="mt-4 overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="text-xs uppercase text-gray-500">
                <tr>
                    <th class="py-2">Kategori</th>
                    <th class="py-2">Hilang</th>
                    <th class="py-2">Ditemukan</th>
                    <th class="py-2">Dikembalikan</th>
                    <th class="py-2">% Kembali</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($ringkasanKategori as $r)
                    <tr>
                        <td class="py-2 font-semibold text-primary-dark">{{ $r['kategori'] ?: '-' }}</td>
                        <td class="py-2">{{ $r['hilang'] }}</td>
                        <td class="py-2">{{ $r['ditemukan'] }}</td>
                        <td class="py-2">{{ $r['dikembalikan'] }}</td>
                        <td class="py-2">{{ $r['ditemukan'] > 0 ? round($r['dikembalikan'] / $r['ditemukan'] * 100) : 0 }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-4 text-center text-gray-500">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection