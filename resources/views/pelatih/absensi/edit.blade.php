@extends('layouts.app')

@section('title', 'Edit Absensi: ' . $sesi->session_name)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <a href="{{ route('coach.attendances.index') }}" class="text-sm text-[#6B6560] hover:text-[#262322] underline underline-offset-4">Kembali</a>
        <h1 class="font-display text-2xl font-medium text-[#262322] mt-2">Edit Sesi Absensi</h1>
    </div>

    <form action="{{ route('coach.attendances.update', $sesi) }}" method="POST" class="bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="activity_type" class="block text-sm font-semibold text-[#262322] mb-1">Jenis kegiatan <span class="text-[#C81E1E]">*</span></label>
                <input type="text" id="activity_type" name="activity_type" list="edit-activity-types" value="{{ old('activity_type', $sesi->activity_type) }}" required maxlength="100" class="w-full min-h-11 px-3 rounded-xl border border-[#EAE6DF] text-sm text-[#262322] bg-white">
                <datalist id="edit-activity-types">
                    @foreach($activityTypes as $typeName => $pts)
                        <option value="{{ $typeName }}"></option>
                    @endforeach
                </datalist>
            </div>
            <div>
                <label for="activity_points" class="block text-sm font-semibold text-[#262322] mb-1">Poin <span class="text-[#C81E1E]">*</span></label>
                <input type="number" id="activity_points" name="activity_points" value="{{ old('activity_points', $sesi->activity_points) }}" min="0" max="100" required class="w-full min-h-11 px-3 rounded-xl border border-[#EAE6DF] text-sm text-[#262322] tabular-nums">
            </div>
            <div>
                <label for="session_name" class="block text-sm font-semibold text-[#262322] mb-1">Nama sesi <span class="text-[#C81E1E]">*</span></label>
                <input type="text" id="session_name" name="session_name" value="{{ old('session_name', $sesi->session_name) }}" required maxlength="150" class="w-full min-h-11 px-3.5 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="date" class="block text-sm font-semibold text-[#262322] mb-1">Tanggal <span class="text-[#C81E1E]">*</span></label>
                    <input type="date" id="date" name="date" value="{{ old('date', $sesi->date->format('Y-m-d')) }}" required class="w-full min-h-11 px-3 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
                </div>
                <div>
                    <label for="location" class="block text-sm font-semibold text-[#262322] mb-1">Lokasi</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $sesi->location) }}" maxlength="150" class="w-full min-h-11 px-3.5 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
                </div>
            </div>
        </div>

        <div class="table-wrapper pt-2" tabindex="0" role="region" aria-labelledby="absensi-detail-caption">
            <table class="w-full text-left border-collapse text-sm">
                <caption id="absensi-detail-caption" class="text-left font-display text-base font-medium text-[#262322] pb-3">Kehadiran anggota</caption>
                <thead>
                    <tr class="border-b border-[#EAE6DF] text-xs text-[#6B6560]">
                        <th scope="col" class="py-2.5 pr-4 font-semibold">Nama</th>
                        <th scope="col" class="py-2.5 pr-4 font-semibold">Status</th>
                        <th scope="col" class="py-2.5 font-semibold">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAE6DF]">
                    @foreach($murids as $murid)
                        @php $rec = $absensiMap->get($murid->id); @endphp
                        <tr>
                            <th scope="row" class="py-2.5 pr-4 font-medium text-[#262322]">
                                {{ $murid->displayName() }}
                                @if($murid->grade_class)
                                    <span class="text-xs font-normal text-[#6B6560]">({{ $murid->grade_class }})</span>
                                @endif
                            </th>
                            <td class="py-2.5 pr-4">
                                <label for="edit-status-{{ $murid->id }}" class="visually-hidden">Status {{ $murid->displayName() }}</label>
                                <select id="edit-status-{{ $murid->id }}" name="statuses[{{ $murid->id }}]" class="min-h-10 px-3 rounded-lg border border-[#EAE6DF] text-sm text-[#262322] bg-white">
                                    @foreach($statusOptions as $val => $lbl)
                                        <option value="{{ $val }}" @selected(($rec?->status ?? 'present') === $val)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="py-2.5">
                                <label for="notes-{{ $murid->id }}" class="visually-hidden">Catatan {{ $murid->displayName() }}</label>
                                <input type="text" id="notes-{{ $murid->id }}" name="notes[{{ $murid->id }}]" value="{{ $rec?->notes }}" placeholder="Opsional" class="w-full min-h-10 px-3 rounded-lg border border-[#EAE6DF] text-sm text-[#262322]">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('coach.attendances.index') }}" class="min-h-11 inline-flex items-center px-4 rounded-xl border border-[#EAE6DF] text-sm font-semibold text-[#6B6560] hover:bg-[#FAF8F5]">Batal</a>
            <button type="submit" class="min-h-11 px-5 rounded-xl bg-[#C81E1E] hover:bg-[#B91C1C] text-white text-sm font-semibold rm-transition rm-btn">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
