@extends('layouts.app')

@section('title', 'Edit Materi: ' . $materi->title)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div>
        <a href="{{ route('coach.materials.index') }}" class="text-sm text-slate-600 hover:text-[#1E293B] underline underline-offset-4">Kembali ke Kelola Materi</a>
        <h1 class="font-display text-2xl font-semibold text-[#1E293B] mt-2">Edit Materi: {{ $materi->title }}</h1>
    </div>

    {{-- Form Utama Materi --}}
    <form action="{{ route('coach.materials.update', $materi) }}" method="POST" class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="material_code" class="block text-sm font-medium text-[#1E293B] mb-1.5">Kode materi <span class="text-[#B71C1C]">*</span></label>
                <input type="text" id="material_code" name="material_code" value="{{ old('material_code', $materi->material_code) }}" required maxlength="50" class="w-full min-h-11 px-3.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label for="sort_order" class="block text-sm font-medium text-[#1E293B] mb-1.5">Urutan tampil <span class="text-[#B71C1C]">*</span></label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $materi->sort_order) }}" min="1" required class="w-full min-h-11 px-3.5 rounded-xl border border-slate-300 text-sm tabular-nums">
            </div>
        </div>

        <div>
            <label for="title" class="block text-sm font-medium text-[#1E293B] mb-1.5">Judul materi <span class="text-[#B71C1C]">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $materi->title) }}" required maxlength="200" class="w-full min-h-11 px-3.5 rounded-xl border border-slate-300 text-sm">
        </div>

        <div>
            <label for="content" class="block text-sm font-medium text-[#1E293B] mb-1.5">Konten materi <span class="text-[#B71C1C]">*</span></label>
            <textarea id="content" name="content" rows="5" required class="w-full p-3.5 rounded-xl border border-slate-300 text-sm">{{ old('content', $materi->content) }}</textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="min-h-11 px-5 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-sm font-medium rm-transition rm-btn">Simpan Perubahan</button>
        </div>
    </form>

    {{-- Sub-Materi (Self-referencing parent_id) --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section aria-labelledby="sub-list-heading" class="lg:col-span-7 bg-white rounded-2xl border border-slate-900/10 p-6 space-y-4">
            <h2 id="sub-list-heading" class="font-display text-lg font-semibold text-[#1E293B]">Daftar sub-bab</h2>
            @forelse($materi->children as $sub)
                <div class="p-4 rounded-xl border border-slate-900/10 space-y-2">
                    <div class="flex items-start justify-between gap-3">
                        <p class="text-sm font-semibold text-[#1E293B]">Bab {{ $sub->sort_order }}: {{ $sub->title }}</p>
                        <form action="{{ route('coach.materials.sub.destroy', $sub) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-medium text-[#B71C1C] hover:underline">Hapus</button>
                        </form>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $sub->content }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada sub-bab.</p>
            @endforelse
        </section>

        <section aria-labelledby="add-sub-heading" class="lg:col-span-5 bg-white rounded-2xl border border-slate-900/10 p-6 space-y-4">
            <h2 id="add-sub-heading" class="font-display text-lg font-semibold text-[#1E293B]">Tambah sub-bab</h2>
            <form action="{{ route('coach.materials.sub.store', $materi) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="sub-order" class="block text-sm font-medium text-[#1E293B] mb-1">Urutan bab</label>
                        <input type="number" id="sub-order" name="sort_order" value="{{ $materi->children->count() + 1 }}" min="1" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm tabular-nums">
                    </div>
                    <div>
                        <label for="sub-code" class="block text-sm font-medium text-[#1E293B] mb-1">Kode (opsional)</label>
                        <input type="text" id="sub-code" name="material_code" placeholder="{{ $materi->material_code }}.{{ $materi->children->count() + 1 }}" maxlength="50" class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>
                <div>
                    <label for="sub-title" class="block text-sm font-medium text-[#1E293B] mb-1">Judul sub-bab</label>
                    <input type="text" id="sub-title" name="title" required maxlength="200" class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label for="sub-content" class="block text-sm font-medium text-[#1E293B] mb-1">Isi pembahasan</label>
                    <textarea id="sub-content" name="content" rows="4" required class="w-full p-3 rounded-xl border border-slate-300 text-sm"></textarea>
                </div>
                <button type="submit" class="w-full min-h-11 rounded-xl bg-[#1E293B] hover:bg-slate-800 text-white text-sm font-medium rm-transition">Tambah Sub-Bab</button>
            </form>
        </section>
    </div>

    {{-- Lampiran Materi --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section aria-labelledby="att-list-heading" class="lg:col-span-7 bg-white rounded-2xl border border-slate-900/10 p-6 space-y-4">
            <h2 id="att-list-heading" class="font-display text-lg font-semibold text-[#1E293B]">Lampiran pendukung</h2>
            @forelse($materi->attachments as $lamp)
                <div class="p-3.5 rounded-xl border border-slate-900/10 flex items-center justify-between gap-3 text-sm">
                    <div class="min-w-0">
                        <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-xs font-medium text-slate-700 mr-2">{{ $lamp->fileTypeLabel() }}</span>
                        <span class="font-medium text-[#1E293B]">{{ $lamp->description ?? $lamp->file_path }}</span>
                    </div>
                    <form action="{{ route('coach.materials.attachments.destroy', $lamp) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-medium text-[#B71C1C] hover:underline shrink-0">Hapus</button>
                    </form>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada lampiran pendukung.</p>
            @endforelse
        </section>

        <section aria-labelledby="add-att-heading" class="lg:col-span-5 bg-white rounded-2xl border border-slate-900/10 p-6 space-y-4">
            <h2 id="add-att-heading" class="font-display text-lg font-semibold text-[#1E293B]">Tambah lampiran</h2>
            <form action="{{ route('coach.materials.attachments.store', $materi) }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label for="file_type" class="block text-sm font-medium text-[#1E293B] mb-1">Tipe file</label>
                    <select id="file_type" name="file_type" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                        @foreach(\App\Models\MaterialAttachment::fileTypeOptions() as $val => $lbl)
                            <option value="{{ $val }}">{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="file_path" class="block text-sm font-medium text-[#1E293B] mb-1">Tautan Google Drive / path PDF</label>
                    <input type="text" id="file_path" name="file_path" required maxlength="255" placeholder="https://drive.google.com/file/d/... atau materi/modul.pdf" class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label for="att-desc" class="block text-sm font-medium text-[#1E293B] mb-1">Keterangan</label>
                    <input type="text" id="att-desc" name="description" maxlength="255" placeholder="Deskripsi singkat lampiran" class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm">
                </div>
                <button type="submit" class="w-full min-h-11 rounded-xl bg-[#1E293B] hover:bg-slate-800 text-white text-sm font-medium rm-transition">Tambah Lampiran</button>
            </form>
        </section>
    </div>
</div>
@endsection
