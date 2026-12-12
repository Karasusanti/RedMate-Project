@extends('layouts.app')

@section('title', 'Edit Absensi: ' . $sesi->session_name)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <a href="{{ route('coach.attendances.index') }}" class="text-sm text-slate-600 hover:text-[#1E293B] underline underline-offset-4">Kembali ke Manajemen Absensi</a>
        <h1 class="font-display text-2xl font-semibold text-[#1E293B] mt-2">Edit Sesi &amp; Status Kehadiran</h1>
    </div>

    <form action="{{ route('coach.attendances.update', $sesi) }}" method="POST" class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="activity_type" class="block text-sm font-medium text-[#1E293B] mb-1">Jenis kegiatan <span class="text-[#B71C1C]">*</span></label>
                <input type="text" id="activity_type" name="activity_type" list="edit-activity-types" value="{{ old('activity_type', $sesi->activity_type) }}" required maxlength="100" class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                <datalist id="edit-activity-types">
                    @foreach($activityTypes as $typeName => $pts)
                        <option value="{{ $typeName }}"></option>
                    @endforeach
                </datalist>
            </div>
            <div>
                <label for="activity_points" class="block text-sm font-medium text-[#1E293B] mb-1">Poin keaktifan <span class="text-[#B71C1C]">*</span></label>
                <input type="number" id="activity_points" name="activity_points" value="{{ old('activity_points', $sesi->activity_points) }}" min="0" max="100" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm tabular-nums">
            </div>
            <div>
                <label for="session_name" class="block text-sm font-medium text-[#1E293B] mb-1">Nama sesi <span class="text-[#B71C1C]">*</span></label>
                <input type="text" id="session_name" name="session_name" value="{{ old('session_name', $sesi->session_name) }}" required maxlength="150" class="w-full min-h-11 px-3.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="date" class="block text-sm font-medium text-[#1E293B] mb-1">Tanggal <span class="text-[#B71C1C]">*</span></label>
                    <input type="date" id="date" name="date" value="{{ old('date', $sesi->date->format('Y-m-d')) }}" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label for="location" class="block text-sm font-medium text-[#1E293B] mb-1">Lokasi</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $sesi->location) }}" maxlength="150" class="w-full min-h-11 px-3.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
        </div>

        <div class="table-wrapper pt-2" tabindex="0" role="region" aria-labelledby="absensi-detail-caption">
            <table class="w-full text-left border-collapse text-sm">
                <caption id="absensi-detail-caption" class="text-left font-display text-base font-semibold text-[#1E293B] pb-3">Kehadiran per anggota</caption>
                <thead>
                    <tr class="border-b border-slate-900/10 text-xs text-slate-500">
                        <th scope="col" class="py-2.5 pr-4 font-medium">Nama murid</th>
                        <th scope="col" class="py-2.5 pr-4 font-medium">Status</th>
                        <th scope="col" class="py-2.5 font-medium">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-900/5">
                    @foreach($murids as $murid)
                        @php $rec = $absensiMap->get($murid->id); @endphp
                        <tr>
                            <th scope="row" class="py-2.5 pr-4 font-medium text-[#1E293B]">
                                {{ $murid->displayName() }}
                                @if($murid->grade_class)
                                    <span class="text-xs font-normal text-slate-500">({{ $murid->grade_class }})</span>
                                @endif
                            </th>
                            <td class="py-2.5 pr-4">
                                <label for="edit-status-{{ $murid->id }}" class="visually-hidden">Status {{ $murid->displayName() }}</label>
                                <select id="edit-status-{{ $murid->id }}" name="statuses[{{ $murid->id }}]" class="min-h-10 px-3 rounded-lg border border-slate-300 text-sm bg-white">
                                    @foreach($statusOptions as $val => $lbl)
                                        <option value="{{ $val }}" @selected(($rec?->status ?? 'present') === $val)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="py-2.5">
                                <label for="notes-{{ $murid->id }}" class="visually-hidden">Catatan {{ $murid->displayName() }}</label>
                                <input type="text" id="notes-{{ $murid->id }}" name="notes[{{ $murid->id }}]" value="{{ $rec?->notes }}" placeholder="Catatan opsional" class="w-full min-h-10 px-3 rounded-lg border border-slate-300 text-sm">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('coach.attendances.index') }}" class="min-h-11 inline-flex items-center px-4 rounded-xl border border-slate-900/15 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="min-h-11 px-5 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-sm font-medium rm-transition rm-btn">Simpan Perubahan Absensi</button>
        </div>
    </form>
</div>
@endsection
