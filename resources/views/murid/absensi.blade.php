@extends('layouts.app')

@section('title', 'Rekap Absensi Saya')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="pb-6 border-b border-[#EAE6DF]">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#C81E1E]">Palang Merah Remaja</p>
        <h1 class="font-display text-2xl sm:text-3xl font-medium text-[#262322] mt-1">Rekap Absensi</h1>
        <p class="text-sm text-[#6B6560] mt-1">Riwayat kehadiran latihan rutin dan kegiatan UKS.</p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-[#EAE6DF] p-4">
            <p class="text-xs text-[#6B6560]">Hadir</p>
            <p class="font-display text-2xl font-medium text-emerald-700 tabular-nums mt-1">{{ $summary['present'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#EAE6DF] p-4">
            <p class="text-xs text-[#6B6560]">Izin</p>
            <p class="font-display text-2xl font-medium text-amber-700 tabular-nums mt-1">{{ $summary['excused'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#EAE6DF] p-4">
            <p class="text-xs text-[#6B6560]">Sakit</p>
            <p class="font-display text-2xl font-medium text-sky-700 tabular-nums mt-1">{{ $summary['sick'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#EAE6DF] p-4">
            <p class="text-xs text-[#6B6560]">Alfa</p>
            <p class="font-display text-2xl font-medium text-[#C81E1E] tabular-nums mt-1">{{ $summary['absent'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#EAE6DF] p-4 col-span-2 sm:col-span-1">
            <p class="text-xs text-[#6B6560]">Poin keaktifan</p>
            <p class="font-display text-2xl font-medium text-[#262322] tabular-nums mt-1">{{ $summary['points'] }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#EAE6DF] p-6">
        <div tabindex="0" role="region" aria-labelledby="absensi-murid-caption" class="table-wrapper">
            <table class="w-full text-left border-collapse text-sm">
                <caption id="absensi-murid-caption" class="text-left font-display text-base font-medium text-[#262322] pb-4">Riwayat absensi</caption>
                <thead>
                    <tr class="border-b border-[#EAE6DF] text-xs text-[#6B6560]">
                        <th scope="col" class="py-3 pr-4 font-semibold">Tanggal</th>
                        <th scope="col" class="py-3 pr-4 font-semibold">Sesi</th>
                        <th scope="col" class="py-3 pr-4 font-semibold">Kegiatan</th>
                        <th scope="col" class="py-3 pr-4 font-semibold">Status</th>
                        <th scope="col" class="py-3 font-semibold">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAE6DF]">
                    @forelse($riwayat as $row)
                        @php
                            $badgeClass = match($row->status) {
                                'present' => 'bg-emerald-50 text-emerald-800',
                                'excused' => 'bg-amber-50 text-amber-800',
                                'sick' => 'bg-sky-50 text-sky-800',
                                default => 'bg-[#C81E1E]/10 text-[#C81E1E]',
                            };
                        @endphp
                        <tr>
                            <th scope="row" class="py-3 pr-4 font-medium text-[#262322] tabular-nums whitespace-nowrap">{{ $row->session->date->format('d M Y') }}</th>
                            <td class="py-3 pr-4 text-[#262322]">{{ $row->session->session_name }}</td>
                            <td class="py-3 pr-4 text-[#6B6560]">{{ $row->session->activity_type ?? '-' }}</td>
                            <td class="py-3 pr-4">
                                <span class="inline-block px-2.5 py-1 rounded-md text-xs font-semibold {{ $badgeClass }}">{{ $row->statusLabel() }}</span>
                            </td>
                            <td class="py-3 text-[#6B6560]">{{ $row->notes ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-[#6B6560]">Belum ada riwayat absensi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
