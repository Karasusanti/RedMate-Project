@extends('layouts.app')

@section('title', 'Edit Penilaian')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <a href="{{ route('coach.assessments.index') }}" class="text-sm text-slate-600 hover:text-[#1E293B] underline underline-offset-4">Kembali ke Manajemen Penilaian</a>
        <h1 class="font-display text-2xl font-semibold text-[#1E293B] mt-2">Edit Nilai Kompetensi</h1>
    </div>

    <form action="{{ route('coach.assessments.update', $penilaian) }}" method="POST" class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="user_id" class="block text-sm font-medium text-[#1E293B] mb-1">Murid <span class="text-[#B71C1C]">*</span></label>
            <select id="user_id" name="user_id" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                @foreach($murids as $murid)
                    <option value="{{ $murid->id }}" @selected(old('user_id', $penilaian->user_id) == $murid->id)>{{ $murid->displayName() }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="competency_id" class="block text-sm font-medium text-[#1E293B] mb-1">Kompetensi <span class="text-[#B71C1C]">*</span></label>
            <select id="competency_id" name="competency_id" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                @foreach($kompetensiList as $komp)
                    <option value="{{ $komp->id }}" @selected(old('competency_id', $penilaian->competency_id) == $komp->id)>{{ $komp->competency_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="score" class="block text-sm font-medium text-[#1E293B] mb-1">Skor (0–100) <span class="text-[#B71C1C]">*</span></label>
                <input type="number" id="score" name="score" value="{{ old('score', $penilaian->score) }}" min="0" max="100" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm tabular-nums">
            </div>
            <div>
                <label for="date" class="block text-sm font-medium text-[#1E293B] mb-1">Tanggal <span class="text-[#B71C1C]">*</span></label>
                <input type="date" id="date" name="date" value="{{ old('date', $penilaian->date->format('Y-m-d')) }}" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm">
            </div>
        </div>

        <div>
            <label for="feedback" class="block text-sm font-medium text-[#1E293B] mb-1">Feedback pelatih</label>
            <textarea id="feedback" name="feedback" rows="4" class="w-full p-3 rounded-xl border border-slate-300 text-sm">{{ old('feedback', $penilaian->feedback) }}</textarea>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('coach.assessments.index') }}" class="min-h-11 inline-flex items-center px-4 rounded-xl border border-slate-900/15 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="min-h-11 px-5 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-sm font-medium rm-transition rm-btn">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
