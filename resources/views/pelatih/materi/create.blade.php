@extends('layouts.app')

@section('title', 'Tambah Materi')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <a href="{{ route('coach.materials.index') }}" class="text-sm text-[#6B6560] hover:text-[#262322] underline underline-offset-4">Kembali</a>
        <h1 class="font-display text-2xl font-medium text-[#262322] mt-2">Tambah Materi</h1>
    </div>

    <form action="{{ route('coach.materials.store') }}" method="POST" class="bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="material_code" class="block text-sm font-semibold text-[#262322] mb-1.5">Kode materi <span class="text-[#C81E1E]">*</span></label>
                <input type="text" id="material_code" name="material_code" value="{{ old('material_code') }}" required maxlength="50" placeholder="PMR-08" class="w-full min-h-11 px-3.5 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
            </div>
            <div>
                <label for="sort_order" class="block text-sm font-semibold text-[#262322] mb-1.5">Urutan tampil <span class="text-[#C81E1E]">*</span></label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $nextSortOrder) }}" min="1" required class="w-full min-h-11 px-3.5 rounded-xl border border-[#EAE6DF] text-sm text-[#262322] tabular-nums">
            </div>
        </div>

        <div>
            <label for="title" class="block text-sm font-semibold text-[#262322] mb-1.5">Judul materi <span class="text-[#C81E1E]">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required maxlength="200" class="w-full min-h-11 px-3.5 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
        </div>

        <div>
            <label for="content" class="block text-sm font-semibold text-[#262322] mb-1.5">Ringkasan materi <span class="text-[#C81E1E]">*</span></label>
            <textarea id="content" name="content" rows="6" required class="w-full p-3.5 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">{{ old('content') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('coach.materials.index') }}" class="min-h-11 inline-flex items-center px-4 rounded-xl border border-[#EAE6DF] text-sm font-semibold text-[#6B6560] hover:bg-[#FAF8F5]">Batal</a>
            <button type="submit" class="min-h-11 px-5 rounded-xl bg-[#C81E1E] hover:bg-[#B91C1C] text-white text-sm font-semibold rm-transition rm-btn">Simpan</button>
        </div>
    </form>
</div>
@endsection
