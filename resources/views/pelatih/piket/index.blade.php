@extends('layouts.app')

@section('title', 'Kelola Jadwal Piket')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="pb-6 border-b border-slate-900/10">
        <p class="text-sm font-medium text-[#B71C1C]">Penugasan Siaga PMR</p>
        <h1 class="font-display text-2xl sm:text-3xl font-semibold text-[#1E293B] mt-1">Manajemen Jadwal Piket UKS &amp; Upacara</h1>
        <p class="text-sm text-slate-600 mt-1">Atur jadwal piket anggota di ruang UKS dan lapangan upacara, tentukan pos tugas, serta pantau status kehadiran piket</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Form Tambah Jadwal Piket --}}
        <section aria-labelledby="buat-piket-heading" class="lg:col-span-4 bg-white rounded-2xl border border-slate-900/10 p-6 space-y-4 h-fit">
            <h2 id="buat-piket-heading" class="font-display text-lg font-semibold text-[#1E293B]">Tambah jadwal piket</h2>

            <form action="{{ route('coach.duty_schedules.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="user_id" class="block text-sm font-medium text-[#1E293B] mb-1">Anggota PMR <span class="text-[#B71C1C]">*</span></label>
                    <select id="user_id" name="user_id" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                        <option value="">-- Pilih anggota --</option>
                        @foreach($murids as $murid)
                            <option value="{{ $murid->id }}" @selected(old('user_id') == $murid->id)>
                                {{ $murid->displayName() }}{{ $murid->grade_class ? ' (' . $murid->grade_class . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="duty_type" class="block text-sm font-medium text-[#1E293B] mb-1">Jenis piket <span class="text-[#B71C1C]">*</span></label>
                        <select id="duty_type" name="duty_type" required data-duty-type-toggle class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                            @foreach($dutyTypes as $val => $lbl)
                                <option value="{{ $val }}" @selected(old('duty_type', 'infirmary') === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="duty_date" class="block text-sm font-medium text-[#1E293B] mb-1">Tanggal <span class="text-[#B71C1C]">*</span></label>
                        <input type="date" id="duty_date" name="duty_date" value="{{ old('duty_date', date('Y-m-d')) }}" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>

                @php $hideDutyTimes = old('duty_type', 'infirmary') === 'ceremony'; @endphp
                <div data-duty-time-fields class="grid grid-cols-2 gap-3 {{ $hideDutyTimes ? 'hidden' : '' }}">
                    <div>
                        <label for="start_time" class="block text-sm font-medium text-[#1E293B] mb-1">Jam mulai</label>
                        <input type="time" id="start_time" name="start_time" value="{{ old('start_time', '07:00') }}" @disabled($hideDutyTimes) class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm tabular-nums">
                    </div>
                    <div>
                        <label for="end_time" class="block text-sm font-medium text-[#1E293B] mb-1">Jam selesai</label>
                        <input type="time" id="end_time" name="end_time" value="{{ old('end_time', '08:30') }}" @disabled($hideDutyTimes) class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm tabular-nums">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="post_assignment" class="block text-sm font-medium text-[#1E293B] mb-1">Pos tugas</label>
                        <input type="text" id="post_assignment" name="post_assignment" value="{{ old('post_assignment') }}" maxlength="100" placeholder="Ruang UKS / Lapangan" class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label for="status" class="block text-sm font-medium text-[#1E293B] mb-1">Status <span class="text-[#B71C1C]">*</span></label>
                        <select id="status" name="status" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                            @foreach($statusOptions as $val => $lbl)
                                <option value="{{ $val }}" @selected(old('status', 'scheduled') === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-[#1E293B] mb-1">Catatan tugas</label>
                    <textarea id="notes" name="notes" rows="2" placeholder="Instruksi perlengkapan atau pengganti piket" class="w-full p-3 rounded-xl border border-slate-300 text-sm">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="w-full min-h-12 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-sm font-medium rm-transition rm-btn">
                    Simpan Jadwal Piket
                </button>
            </form>
        </section>

        {{-- Daftar Jadwal Piket --}}
        <div class="lg:col-span-8">
            <section aria-labelledby="daftar-piket-heading" class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-4">
                <search>
                    <form method="GET" action="{{ route('coach.duty_schedules.index') }}" class="flex flex-wrap items-end gap-3 pb-4 border-b border-slate-900/10">
                        <div>
                            <label for="filter-type" class="block text-xs text-slate-500 mb-1">Jenis piket</label>
                            <select id="filter-type" name="duty_type" class="min-h-10 px-3 rounded-lg border border-slate-300 text-xs bg-white">
                                <option value="">Semua jenis</option>
                                @foreach($dutyTypes as $val => $lbl)
                                    <option value="{{ $val }}" @selected(request('duty_type') === $val)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="filter-status" class="block text-xs text-slate-500 mb-1">Status</label>
                            <select id="filter-status" name="status" class="min-h-10 px-3 rounded-lg border border-slate-300 text-xs bg-white">
                                <option value="">Semua status</option>
                                @foreach($statusOptions as $val => $lbl)
                                    <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="min-h-10 px-4 rounded-lg bg-[#1E293B] text-white text-xs font-medium">Terapkan</button>
                        @if(request()->hasAny(['duty_type', 'status']))
                            <a href="{{ route('coach.duty_schedules.index') }}" class="min-h-10 inline-flex items-center px-3 rounded-lg border border-slate-300 text-xs text-slate-700">Reset</a>
                        @endif
                    </form>
                </search>

                <div tabindex="0" role="region" aria-labelledby="daftar-piket-heading" class="table-wrapper">
                    <table class="w-full text-left border-collapse text-sm">
                        <caption id="daftar-piket-heading" class="text-left font-display text-lg font-semibold text-[#1E293B] pb-3">Daftar jadwal piket</caption>
                        <thead>
                            <tr class="border-b border-slate-900/10 text-xs text-slate-500">
                                <th scope="col" class="py-3 pr-4 font-medium">Tanggal &amp; Jam</th>
                                <th scope="col" class="py-3 pr-4 font-medium">Anggota</th>
                                <th scope="col" class="py-3 pr-4 font-medium">Jenis &amp; Pos</th>
                                <th scope="col" class="py-3 pr-4 font-medium">Status</th>
                                <th scope="col" class="py-3 text-right font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-900/5">
                            @forelse($schedules as $row)
                                @php
                                    $statusBadge = match($row->status) {
                                        'present' => 'bg-emerald-50 text-emerald-800',
                                        'scheduled' => 'bg-amber-50 text-amber-800',
                                        'excused' => 'bg-sky-50 text-sky-800',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <tr>
                                    <th scope="row" class="py-3 pr-4 font-medium text-[#1E293B] tabular-nums whitespace-nowrap">
                                        <p>{{ $row->duty_date->format('d M Y') }}</p>
                                        <p class="text-xs font-normal text-slate-500">{{ $row->timeRangeLabel() ?? '-' }}</p>
                                    </th>
                                    <td class="py-3 pr-4">
                                        <p class="font-medium text-[#1E293B]">{{ $row->user?->displayName() ?? '-' }}</p>
                                        @if($row->user?->grade_class)
                                            <p class="text-xs text-slate-500">{{ $row->user->grade_class }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3 pr-4">
                                        <p class="text-[#1E293B]">{{ $row->dutyTypeLabel() }}</p>
                                        <p class="text-xs text-slate-500">{{ $row->post_assignment ?? '-' }}</p>
                                    </td>
                                    <td class="py-3 pr-4">
                                        <span class="inline-block px-2 py-0.5 rounded text-xs font-medium {{ $statusBadge }}">{{ $row->statusLabel() }}</span>
                                    </td>
                                    <td class="py-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('coach.duty_schedules.edit', $row) }}" class="px-2.5 py-1.5 rounded-lg border border-slate-900/15 text-xs font-medium text-[#1E293B] hover:bg-slate-50">Edit</a>
                                            <button
                                                type="button"
                                                data-confirm-delete
                                                data-action="{{ route('coach.duty_schedules.destroy', $row) }}"
                                                data-label="jadwal piket {{ $row->user?->displayName() }} ({{ $row->duty_date->format('d M Y') }})"
                                                class="px-2.5 py-1.5 rounded-lg border border-red-200 text-xs font-medium text-[#B71C1C] hover:bg-red-50"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-500">Belum ada jadwal piket.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
