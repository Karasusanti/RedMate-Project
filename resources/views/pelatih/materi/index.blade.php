@extends('layouts.app')

@section('title', 'Kelola Materi')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-[#EAE6DF]">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#C81E1E]">Palang Merah Remaja</p>
            <h1 class="font-display text-2xl sm:text-3xl font-medium text-[#262322] mt-1">Kelola Materi</h1>
            <p class="text-sm text-[#6B6560] mt-1">Atur materi pokok, sub-bab, dan lampiran berkas.</p>
        </div>
        <a href="{{ route('coach.materials.create') }}" class="min-h-11 inline-flex items-center gap-2 px-4 rounded-xl bg-[#C81E1E] hover:bg-[#B91C1C] text-white text-sm font-semibold rm-transition rm-btn">
            <x-icon name="plus" class="w-4 h-4" />
            <span>Tambah Materi</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-[#EAE6DF] p-6">
        <div tabindex="0" role="region" aria-labelledby="kelola-materi-caption" class="table-wrapper">
            <table class="w-full text-left border-collapse text-sm">
                <caption id="kelola-materi-caption" class="text-left font-display text-base font-medium text-[#262322] pb-4">Daftar materi</caption>
                <thead>
                    <tr class="border-b border-[#EAE6DF] text-xs text-[#6B6560]">
                        <th scope="col" class="py-3 pr-4 font-semibold">Urutan</th>
                        <th scope="col" class="py-3 pr-4 font-semibold">Kode</th>
                        <th scope="col" class="py-3 pr-4 font-semibold">Judul</th>
                        <th scope="col" class="py-3 pr-4 font-semibold text-right">Sub-bab</th>
                        <th scope="col" class="py-3 pr-4 font-semibold text-right">Lampiran</th>
                        <th scope="col" class="py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAE6DF]">
                    @forelse($materis as $materi)
                        <tr>
                            <td class="py-3 pr-4 tabular-nums text-[#6B6560]">{{ $materi->sort_order }}</td>
                            <th scope="row" class="py-3 pr-4 font-semibold text-[#C81E1E] tabular-nums whitespace-nowrap">{{ $materi->material_code }}</th>
                            <td class="py-3 pr-4 font-medium text-[#262322]">{{ $materi->title }}</td>
                            <td class="py-3 pr-4 text-right tabular-nums text-[#6B6560]">{{ $materi->children_count }}</td>
                            <td class="py-3 pr-4 text-right tabular-nums text-[#6B6560]">{{ $materi->attachments_count }}</td>
                            <td class="py-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('materials.show', $materi) }}" class="px-2.5 py-1.5 rounded-lg border border-[#EAE6DF] text-xs font-semibold text-[#6B6560] hover:bg-[#FAF8F5]">Lihat</a>
                                    <a href="{{ route('coach.materials.edit', $materi) }}" class="px-2.5 py-1.5 rounded-lg border border-[#EAE6DF] text-xs font-semibold text-[#262322] hover:bg-[#FAF8F5]">Edit</a>
                                    <button
                                        type="button"
                                        data-confirm-delete
                                        data-action="{{ route('coach.materials.destroy', $materi) }}"
                                        data-label="materi {{ $materi->title }}"
                                        class="px-2.5 py-1.5 rounded-lg border border-[#C81E1E]/25 text-xs font-semibold text-[#C81E1E] hover:bg-[#C81E1E]/5"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-[#6B6560]">Belum ada materi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($trashedMateris->isNotEmpty())
        <section aria-labelledby="restore-materi-heading" class="bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-4">
            <h2 id="restore-materi-heading" class="font-display text-base font-medium text-[#262322]">Arsip terhapus</h2>
            <ul class="divide-y divide-[#EAE6DF]">
                @foreach($trashedMateris as $trashed)
                    <li class="py-3 flex items-center justify-between gap-4 text-sm">
                        <div>
                            <p class="font-medium text-[#262322]">{{ $trashed->material_code }} — {{ $trashed->title }}</p>
                            <p class="text-xs text-[#6B6560]">Dihapus pada {{ $trashed->deleted_at->format('d M Y H:i') }}</p>
                        </div>
                        <form action="{{ route('coach.materials.restore', $trashed->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="min-h-10 inline-flex items-center gap-1.5 px-3 rounded-lg border border-[#EAE6DF] text-xs font-semibold text-[#262322] hover:bg-[#FAF8F5]">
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
