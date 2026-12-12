@extends('layouts.app')

@section('title', 'Kelola Absensi')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-[#EAE6DF]">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#C81E1E]">Palang Merah Remaja</p>
            <h1 class="font-display text-2xl sm:text-3xl font-medium text-[#262322] mt-1">Absensi Kegiatan</h1>
            <p class="text-sm text-[#6B6560] mt-1">Catat dan kelola kehadiran kegiatan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('coach.attendances.export.excel') }}" class="min-h-10 inline-flex items-center px-3.5 rounded-xl border border-[#EAE6DF] bg-white hover:bg-[#FAF8F5] text-xs font-semibold text-[#262322] rm-transition">
                Export Excel
            </a>
            <a href="{{ route('coach.attendances.export.pdf') }}" class="min-h-10 inline-flex items-center px-3.5 rounded-xl bg-[#262322] hover:bg-[#3A3533] text-white text-xs font-semibold rm-transition">
                Export PDF
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Form Tambah Sesi & Input Absensi --}}
        <section aria-labelledby="buat-sesi-heading" class="lg:col-span-5 bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-5">
            <h2 id="buat-sesi-heading" class="font-display text-lg font-medium text-[#262322]">Buat sesi absensi</h2>

            <form action="{{ route('coach.attendances.store') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label for="activity_type" class="block text-sm font-semibold text-[#262322] mb-1">Jenis kegiatan <span class="text-[#C81E1E]">*</span></label>
                        <input type="text" id="activity_type" name="activity_type" list="activity-type-list" value="{{ old('activity_type', 'Latihan Rutin') }}" required maxlength="100" class="w-full min-h-11 px-3 rounded-xl border border-[#EAE6DF] text-sm text-[#262322] bg-white">
                        <datalist id="activity-type-list">
                            @foreach($activityTypes as $typeName => $pts)
                                <option value="{{ $typeName }}"></option>
                            @endforeach
                        </datalist>
                    </div>
                    <div>
                        <label for="activity_points" class="block text-sm font-semibold text-[#262322] mb-1">Poin <span class="text-[#C81E1E]">*</span></label>
                        <input type="number" id="activity_points" name="activity_points" value="{{ old('activity_points', 10) }}" min="0" max="100" required class="w-full min-h-11 px-3 rounded-xl border border-[#EAE6DF] text-sm text-[#262322] tabular-nums">
                    </div>
                </div>

                <div>
                    <label for="session_name" class="block text-sm font-semibold text-[#262322] mb-1">Nama sesi <span class="text-[#C81E1E]">*</span></label>
                    <input type="text" id="session_name" name="session_name" value="{{ old('session_name') }}" required maxlength="150" placeholder="Latihan Rutin Balut Bidai" class="w-full min-h-11 px-3.5 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="date" class="block text-sm font-semibold text-[#262322] mb-1">Tanggal <span class="text-[#C81E1E]">*</span></label>
                        <input type="date" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required class="w-full min-h-11 px-3 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
                    </div>
                    <div>
                        <label for="location" class="block text-sm font-semibold text-[#262322] mb-1">Lokasi</label>
                        <input type="text" id="location" name="location" value="{{ old('location') }}" maxlength="150" placeholder="UKS / Lapangan" class="w-full min-h-11 px-3 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
                    </div>
                </div>

                <div class="pt-3 border-t border-[#EAE6DF] space-y-2.5">
                    <p class="text-xs font-semibold text-[#6B6560]">Kehadiran ({{ $murids->count() }} anggota)</p>
                    <div class="max-h-64 overflow-y-auto divide-y divide-[#EAE6DF] pr-1">
                        @foreach($murids as $murid)
                            <div class="py-2 flex items-center justify-between gap-2 text-sm">
                                <label for="status-{{ $murid->id }}" class="text-[#262322] font-medium truncate">
                                    {{ $murid->displayName() }}
                                    @if($murid->grade_class)
                                        <span class="text-xs font-normal text-[#6B6560]">({{ $murid->grade_class }})</span>
                                    @endif
                                </label>
                                <select id="status-{{ $murid->id }}" name="statuses[{{ $murid->id }}]" class="min-h-9 px-2.5 rounded-lg border border-[#EAE6DF] text-xs text-[#262322] bg-white">
                                    @foreach($statusOptions as $val => $lbl)
                                        <option value="{{ $val }}" @selected($val === 'present')>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="w-full min-h-12 rounded-xl bg-[#C81E1E] hover:bg-[#B91C1C] text-white text-sm font-semibold rm-transition rm-btn">
                    Simpan Absensi
                </button>
            </form>
        </section>

        {{-- Daftar Sesi Absensi + SoftDeletes Restore --}}
        <div class="lg:col-span-7 space-y-6">
            <section aria-labelledby="daftar-sesi-heading" class="bg-white rounded-2xl border border-[#EAE6DF] p-6">
                <div tabindex="0" role="region" aria-labelledby="daftar-sesi-heading" class="table-wrapper">
                    <table class="w-full text-left border-collapse text-sm">
                        <caption id="daftar-sesi-heading" class="text-left font-display text-lg font-medium text-[#262322] pb-4">Daftar sesi</caption>
                        <thead>
                            <tr class="border-b border-[#EAE6DF] text-xs text-[#6B6560]">
                                <th scope="col" class="py-3 pr-4 font-semibold">Tanggal</th>
                                <th scope="col" class="py-3 pr-4 font-semibold">Sesi</th>
                                <th scope="col" class="py-3 pr-4 font-semibold">Rekap (H/I/S/A)</th>
                                <th scope="col" class="py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAE6DF]">
                            @forelse($sesiList as $sesi)
                                <tr>
                                    <th scope="row" class="py-3 pr-4 font-medium text-[#262322] tabular-nums whitespace-nowrap">{{ $sesi->date->format('d M Y') }}</th>
                                    <td class="py-3 pr-4">
                                        <p class="font-medium text-[#262322]">{{ $sesi->session_name }}</p>
                                        <p class="text-xs text-[#6B6560]">{{ $sesi->activity_type }} (+{{ $sesi->activity_points }} poin)</p>
                                    </td>
                                    <td class="py-3 pr-4 text-xs tabular-nums text-[#262322] whitespace-nowrap">
                                        {{ $sesi->present_count }} / {{ $sesi->excused_count }} / {{ $sesi->sick_count }} / {{ $sesi->absent_count }}
                                    </td>
                                    <td class="py-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('coach.attendances.edit', $sesi) }}" class="px-2.5 py-1.5 rounded-lg border border-[#EAE6DF] text-xs font-semibold text-[#262322] hover:bg-[#FAF8F5]">Edit</a>
                                            <button
                                                type="button"
                                                data-confirm-delete
                                                data-action="{{ route('coach.attendances.destroy', $sesi) }}"
                                                data-label="sesi {{ $sesi->session_name }}"
                                                class="px-2.5 py-1.5 rounded-lg border border-[#C81E1E]/25 text-xs font-semibold text-[#C81E1E] hover:bg-[#C81E1E]/5"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-8 text-center text-[#6B6560]">Belum ada sesi absensi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            @if($trashedSesi->isNotEmpty())
                <section aria-labelledby="restore-absensi-heading" class="bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-3">
                    <h2 id="restore-absensi-heading" class="font-display text-base font-medium text-[#262322]">Sesi terhapus</h2>
                    <ul class="divide-y divide-[#EAE6DF]">
                        @foreach($trashedSesi as $tr)
                            <li class="py-2.5 flex items-center justify-between gap-4 text-sm">
                                <div>
                                    <p class="font-medium text-[#262322]">{{ $tr->session_name }}</p>
                                    <p class="text-xs text-[#6B6560] tabular-nums">{{ $tr->date->format('d M Y') }}</p>
                                </div>
                                <form action="{{ route('coach.attendances.restore', $tr->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="min-h-9 inline-flex items-center gap-1.5 px-3 rounded-lg border border-[#EAE6DF] text-xs font-semibold text-[#262322] hover:bg-[#FAF8F5]">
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
