@extends('layouts.app')

@section('title', 'Kelola Materi')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-slate-900/10">
        <div>
            <p class="text-sm font-medium text-[#B71C1C]">Kurikulum PMR</p>
            <h1 class="font-display text-2xl sm:text-3xl font-semibold text-[#1E293B] mt-1">Kelola Materi Kepalangmerahan</h1>
            <p class="text-sm text-slate-600 mt-1">Perbarui konten 7 materi baku, tambah sub-bab (parent_id), atau pulihkan materi yang terhapus</p>
        </div>
        <a href="{{ route('coach.materials.create') }}" class="min-h-11 inline-flex items-center gap-2 px-4 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-sm font-medium rm-transition rm-btn">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Tambah Materi</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-900/10 p-6">
        <div tabindex="0" role="region" aria-labelledby="kelola-materi-caption" class="table-wrapper">
            <table class="w-full text-left border-collapse text-sm">
                <caption id="kelola-materi-caption" class="text-left font-display text-base font-semibold text-[#1E293B] pb-4">Daftar materi aktif</caption>
                <thead>
                    <tr class="border-b border-slate-900/10 text-xs text-slate-500">
                        <th scope="col" class="py-3 pr-4 font-medium">Urutan</th>
                        <th scope="col" class="py-3 pr-4 font-medium">Kode</th>
                        <th scope="col" class="py-3 pr-4 font-medium">Judul materi (title)</th>
                        <th scope="col" class="py-3 pr-4 font-medium text-right">Sub-bab</th>
                        <th scope="col" class="py-3 pr-4 font-medium text-right">Lampiran</th>
                        <th scope="col" class="py-3 text-right font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-900/5">
                    @forelse($materis as $materi)
                        <tr>
                            <td class="py-3 pr-4 tabular-nums text-slate-600">{{ $materi->sort_order }}</td>
                            <th scope="row" class="py-3 pr-4 font-medium text-[#B71C1C] tabular-nums whitespace-nowrap">{{ $materi->material_code }}</th>
                            <td class="py-3 pr-4 font-medium text-[#1E293B]">{{ $materi->title }}</td>
                            <td class="py-3 pr-4 text-right tabular-nums text-slate-600">{{ $materi->children_count }}</td>
                            <td class="py-3 pr-4 text-right tabular-nums text-slate-600">{{ $materi->attachments_count }}</td>
                            <td class="py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('materials.show', $materi) }}" class="px-2.5 py-1.5 rounded-lg border border-slate-900/15 text-xs font-medium text-slate-700 hover:bg-slate-50">Pratinjau</a>
                                    <a href="{{ route('coach.materials.edit', $materi) }}" class="px-2.5 py-1.5 rounded-lg border border-slate-900/15 text-xs font-medium text-[#1E293B] hover:bg-slate-50">Edit</a>
                                    <button
                                        type="button"
                                        data-confirm-delete
                                        data-action="{{ route('coach.materials.destroy', $materi) }}"
                                        data-label="materi {{ $materi->title }}"
                                        class="px-2.5 py-1.5 rounded-lg border border-red-200 text-xs font-medium text-[#B71C1C] hover:bg-red-50"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500">Belum ada materi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($trashedMateris->isNotEmpty())
        <section aria-labelledby="restore-materi-heading" class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-4">
            <h2 id="restore-materi-heading" class="font-display text-base font-semibold text-[#1E293B]">Arsip terhapus (SoftDeletes)</h2>
            <ul class="divide-y divide-slate-900/5">
                @foreach($trashedMateris as $trashed)
                    <li class="py-3 flex items-center justify-between gap-4 text-sm">
                        <div>
                            <p class="font-medium text-[#1E293B]">{{ $trashed->material_code }} — {{ $trashed->title }}</p>
                            <p class="text-xs text-slate-500">Dihapus pada {{ $trashed->deleted_at->format('d M Y H:i') }}</p>
                        </div>
                        <form action="{{ route('coach.materials.restore', $trashed->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="min-h-10 inline-flex items-center gap-1.5 px-3 rounded-lg border border-slate-900/15 text-xs font-medium text-[#1E293B] hover:bg-slate-50">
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
@endsection
