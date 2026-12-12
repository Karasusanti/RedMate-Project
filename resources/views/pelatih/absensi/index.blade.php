@extends('layouts.app')

@section('title', 'Kelola Absensi')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-slate-900/10">
        <div>
            <p class="text-sm font-medium text-[#B71C1C]">Kehadiran Anggota</p>
            <h1 class="font-display text-2xl sm:text-3xl font-semibold text-[#1E293B] mt-1">Manajemen Absensi Kegiatan</h1>
            <p class="text-sm text-slate-600 mt-1">Buat sesi pertemuan baru, catat kehadiran murid, serta edit atau pulihkan sesi absensi</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('coach.attendances.export.excel') }}" class="min-h-10 inline-flex items-center px-3.5 rounded-xl border border-slate-900/15 bg-white hover:bg-slate-50 text-xs font-medium text-[#1E293B] rm-transition">
                Export Excel
            </a>
            <a href="{{ route('coach.attendances.export.pdf') }}" class="min-h-10 inline-flex items-center px-3.5 rounded-xl bg-[#1E293B] hover:bg-slate-800 text-white text-xs font-medium rm-transition">
                Export PDF
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Form Tambah Sesi & Input Absensi --}}
        <section aria-labelledby="buat-sesi-heading" class="lg:col-span-5 bg-white rounded-2xl border border-slate-900/10 p-6 space-y-5">
            <h2 id="buat-sesi-heading" class="font-display text-lg font-semibold text-[#1E293B]">Buat sesi absensi baru</h2>

            <form action="{{ route('coach.attendances.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label for="activity_type" class="block text-sm font-medium text-[#1E293B] mb-1">Jenis kegiatan <span class="text-[#B71C1C]">*</span></label>
                        <input type="text" id="activity_type" name="activity_type" list="activity-type-list" value="{{ old('activity_type', 'Latihan Rutin') }}" required maxlength="100" class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                        <datalist id="activity-type-list">
                            @foreach($activityTypes as $typeName => $pts)
                                <option value="{{ $typeName }}"></option>
                            @endforeach
                        </datalist>
                    </div>
                    <div>
                        <label for="activity_points" class="block text-sm font-medium text-[#1E293B] mb-1">Poin <span class="text-[#B71C1C]">*</span></label>
                        <input type="number" id="activity_points" name="activity_points" value="{{ old('activity_points', 10) }}" min="0" max="100" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm tabular-nums">
                    </div>
                </div>

                <div>
                    <label for="session_name" class="block text-sm font-medium text-[#1E293B] mb-1">Nama sesi <span class="text-[#B71C1C]">*</span></label>
                    <input type="text" id="session_name" name="session_name" value="{{ old('session_name') }}" required maxlength="150" placeholder="Latihan Rutin Balut Bidai" class="w-full min-h-11 px-3.5 rounded-xl border border-slate-300 text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="date" class="block text-sm font-medium text-[#1E293B] mb-1">Tanggal <span class="text-[#B71C1C]">*</span></label>
                        <input type="date" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label for="location" class="block text-sm font-medium text-[#1E293B] mb-1">Lokasi</label>
                        <input type="text" id="location" name="location" value="{{ old('location') }}" maxlength="150" placeholder="UKS / Lapangan" class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-900/10 space-y-2.5">
                    <p class="text-xs font-medium text-slate-600">Status kehadiran anggota ({{ $murids->count() }} murid)</p>
                    <div class="max-h-64 overflow-y-auto divide-y divide-slate-900/5 pr-1">
                        @foreach($murids as $murid)
                            <div class="py-2 flex items-center justify-between gap-2 text-sm">
                                <label for="status-{{ $murid->id }}" class="text-[#1E293B] font-medium truncate">
                                    {{ $murid->displayName() }}
                                    @if($murid->grade_class)
                                        <span class="text-xs font-normal text-slate-500">({{ $murid->grade_class }})</span>
                                    @endif
                                </label>
                                <select id="status-{{ $murid->id }}" name="statuses[{{ $murid->id }}]" class="min-h-9 px-2.5 rounded-lg border border-slate-300 text-xs bg-white">
                                    @foreach($statusOptions as $val => $lbl)
                                        <option value="{{ $val }}" @selected($val === 'present')>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="w-full min-h-12 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-sm font-medium rm-transition rm-btn">
                    Simpan Sesi &amp; Absensi
                </button>
            </form>
        </section>

        {{-- Daftar Sesi Absensi + SoftDeletes Restore --}}
        <div class="lg:col-span-7 space-y-6">
            <section aria-labelledby="daftar-sesi-heading" class="bg-white rounded-2xl border border-slate-900/10 p-6">
                <div tabindex="0" role="region" aria-labelledby="daftar-sesi-heading" class="table-wrapper">
                    <table class="w-full text-left border-collapse text-sm">
                        <caption id="daftar-sesi-heading" class="text-left font-display text-lg font-semibold text-[#1E293B] pb-4">Daftar sesi absensi</caption>
                        <thead>
                            <tr class="border-b border-slate-900/10 text-xs text-slate-500">
                                <th scope="col" class="py-3 pr-4 font-medium">Tanggal</th>
                                <th scope="col" class="py-3 pr-4 font-medium">Sesi</th>
                                <th scope="col" class="py-3 pr-4 font-medium">Rekap (H/I/S/A)</th>
                                <th scope="col" class="py-3 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-900/5">
                            @forelse($sesiList as $sesi)
                                <tr>
                                    <th scope="row" class="py-3 pr-4 font-medium text-[#1E293B] tabular-nums whitespace-nowrap">{{ $sesi->date->format('d M Y') }}</th>
                                    <td class="py-3 pr-4">
                                        <p class="font-medium text-[#1E293B]">{{ $sesi->session_name }}</p>
                                        <p class="text-xs text-slate-500">{{ $sesi->activity_type }} (+{{ $sesi->activity_points }} poin)</p>
                                    </td>
                                    <td class="py-3 pr-4 text-xs tabular-nums text-slate-700 whitespace-nowrap">
                                        {{ $sesi->present_count }} / {{ $sesi->excused_count }} / {{ $sesi->sick_count }} / {{ $sesi->absent_count }}
                                    </td>
                                    <td class="py-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('coach.attendances.edit', $sesi) }}" class="px-2.5 py-1.5 rounded-lg border border-slate-900/15 text-xs font-medium text-[#1E293B] hover:bg-slate-50">Edit</a>
                                            <button
                                                type="button"
                                                data-confirm-delete
                                                data-action="{{ route('coach.attendances.destroy', $sesi) }}"
                                                data-label="sesi {{ $sesi->session_name }}"
                                                class="px-2.5 py-1.5 rounded-lg border border-red-200 text-xs font-medium text-[#B71C1C] hover:bg-red-50"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-slate-500">Belum ada sesi absensi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            @if($trashedSesi->isNotEmpty())
                <section aria-labelledby="restore-absensi-heading" class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-3">
                    <h2 id="restore-absensi-heading" class="font-display text-base font-semibold text-[#1E293B]">Sesi absensi terhapus (Restore)</h2>
                    <ul class="divide-y divide-slate-900/5">
                        @foreach($trashedSesi as $tr)
                            <li class="py-2.5 flex items-center justify-between gap-4 text-sm">
                                <div>
                                    <p class="font-medium text-[#1E293B]">{{ $tr->session_name }}</p>
                                    <p class="text-xs text-slate-500 tabular-nums">{{ $tr->date->format('d M Y') }}</p>
                                </div>
                                <form action="{{ route('coach.attendances.restore', $tr->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="min-h-9 inline-flex items-center gap-1.5 px-3 rounded-lg border border-slate-900/15 text-xs font-medium text-[#1E293B] hover:bg-slate-50">
                                        <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                                        <span>Pulihkan</span>
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    </div>
</div>
@endsection
