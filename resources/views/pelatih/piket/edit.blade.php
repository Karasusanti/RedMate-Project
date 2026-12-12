@extends('layouts.app')

@section('title', 'Edit Jadwal Piket')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <a href="{{ route('coach.duty_schedules.index') }}" class="text-sm text-slate-600 hover:text-[#1E293B] underline underline-offset-4">Kembali ke Manajemen Jadwal Piket</a>
        <h1 class="font-display text-2xl font-semibold text-[#1E293B] mt-2">Edit Jadwal Piket</h1>
    </div>

    <form action="{{ route('coach.duty_schedules.update', $dutySchedule) }}" method="POST" class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="user_id" class="block text-sm font-medium text-[#1E293B] mb-1">Anggota PMR <span class="text-[#B71C1C]">*</span></label>
            <select id="user_id" name="user_id" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                @foreach($murids as $murid)
                    <option value="{{ $murid->id }}" @selected(old('user_id', $dutySchedule->user_id) == $murid->id)>
                        {{ $murid->displayName() }}{{ $murid->grade_class ? ' (' . $murid->grade_class . ')' : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="duty_type" class="block text-sm font-medium text-[#1E293B] mb-1">Jenis piket <span class="text-[#B71C1C]">*</span></label>
                <select id="duty_type" name="duty_type" required data-duty-type-toggle class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                    @foreach($dutyTypes as $val => $lbl)
                        <option value="{{ $val }}" @selected(old('duty_type', $dutySchedule->duty_type) === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="duty_date" class="block text-sm font-medium text-[#1E293B] mb-1">Tanggal <span class="text-[#B71C1C]">*</span></label>
                <input type="date" id="duty_date" name="duty_date" value="{{ old('duty_date', $dutySchedule->duty_date->format('Y-m-d')) }}" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm">
            </div>
        </div>

        @php $hideDutyTimes = old('duty_type', $dutySchedule->duty_type) === 'ceremony'; @endphp
        <div data-duty-time-fields class="grid grid-cols-1 sm:grid-cols-2 gap-4 {{ $hideDutyTimes ? 'hidden' : '' }}">
            <div>
                <label for="start_time" class="block text-sm font-medium text-[#1E293B] mb-1">Jam mulai</label>
                <input type="time" id="start_time" name="start_time" value="{{ old('start_time', $dutySchedule->start_time ? substr($dutySchedule->start_time, 0, 5) : '') }}" @disabled($hideDutyTimes) class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm tabular-nums">
            </div>
            <div>
                <label for="end_time" class="block text-sm font-medium text-[#1E293B] mb-1">Jam selesai</label>
                <input type="time" id="end_time" name="end_time" value="{{ old('end_time', $dutySchedule->end_time ? substr($dutySchedule->end_time, 0, 5) : '') }}" @disabled($hideDutyTimes) class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm tabular-nums">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="post_assignment" class="block text-sm font-medium text-[#1E293B] mb-1">Pos tugas</label>
                <input type="text" id="post_assignment" name="post_assignment" value="{{ old('post_assignment', $dutySchedule->post_assignment) }}" maxlength="100" class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label for="status" class="block text-sm font-medium text-[#1E293B] mb-1">Status <span class="text-[#B71C1C]">*</span></label>
                <select id="status" name="status" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                    @foreach($statusOptions as $val => $lbl)
                        <option value="{{ $val }}" @selected(old('status', $dutySchedule->status) === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="notes" class="block text-sm font-medium text-[#1E293B] mb-1">Catatan tugas</label>
            <textarea id="notes" name="notes" rows="3" class="w-full p-3 rounded-xl border border-slate-300 text-sm">{{ old('notes', $dutySchedule->notes) }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('coach.duty_schedules.index') }}" class="min-h-11 inline-flex items-center px-4 rounded-xl border border-slate-900/15 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="min-h-11 px-5 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-sm font-medium rm-transition rm-btn">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
