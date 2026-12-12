@extends('layouts.app')

@section('title', 'Manajemen Penilaian')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-[#EAE6DF]">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#C81E1E]">Palang Merah Remaja</p>
            <h1 class="font-display text-2xl sm:text-3xl font-medium text-[#262322] mt-1">Penilaian Kompetensi</h1>
            <p class="text-sm text-[#6B6560] mt-1">Catat nilai praktik dan umpan balik pelatih.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('coach.assessments.export.excel', request()->only(['user_id', 'competency_id'])) }}" class="min-h-10 inline-flex items-center px-3.5 rounded-xl border border-[#EAE6DF] bg-white hover:bg-[#FAF8F5] text-xs font-semibold text-[#262322] rm-transition">
                Export Excel
            </a>
            <a href="{{ route('coach.assessments.export.pdf', request()->only(['user_id', 'competency_id'])) }}" class="min-h-10 inline-flex items-center px-3.5 rounded-xl bg-[#262322] hover:bg-[#3A3533] text-white text-xs font-semibold rm-transition">
                Export PDF
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Form Input Nilai --}}
        <section aria-labelledby="input-nilai-heading" class="lg:col-span-4 bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-4 h-fit">
            <h2 id="input-nilai-heading" class="font-display text-lg font-medium text-[#262322]">Input nilai</h2>

            <form action="{{ route('coach.assessments.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="user_id" class="block text-sm font-semibold text-[#262322] mb-1">Anggota PMR <span class="text-[#C81E1E]">*</span></label>
                    <select id="user_id" name="user_id" required class="w-full min-h-11 px-3 rounded-xl border border-[#EAE6DF] text-sm text-[#262322] bg-white">
                        <option value="">-- Pilih anggota --</option>
                        @foreach($murids as $murid)
                            <option value="{{ $murid->id }}" @selected(old('user_id') == $murid->id)>
                                {{ $murid->displayName() }}{{ $murid->grade_class ? ' (' . $murid->grade_class . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="competency_id" class="block text-sm font-semibold text-[#262322] mb-1">Kompetensi <span class="text-[#C81E1E]">*</span></label>
                    <select id="competency_id" name="competency_id" required class="w-full min-h-11 px-3 rounded-xl border border-[#EAE6DF] text-sm text-[#262322] bg-white">
                        <option value="">-- Pilih kompetensi --</option>
                        @foreach($kompetensiList as $komp)
                            <option value="{{ $komp->id }}" @selected(old('competency_id') == $komp->id)>
                                {{ $komp->competency_name }} ({{ $komp->material->material_code ?? '' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="score" class="block text-sm font-semibold text-[#262322] mb-1">Skor (0–100) <span class="text-[#C81E1E]">*</span></label>
                        <input type="number" id="score" name="score" value="{{ old('score') }}" min="0" max="100" required class="w-full min-h-11 px-3 rounded-xl border border-[#EAE6DF] text-sm text-[#262322] tabular-nums">
                    </div>
                    <div>
                        <label for="date" class="block text-sm font-semibold text-[#262322] mb-1">Tanggal <span class="text-[#C81E1E]">*</span></label>
                        <input type="date" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required class="w-full min-h-11 px-3 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
                    </div>
                </div>

                <div>
                    <label for="feedback" class="block text-sm font-semibold text-[#262322] mb-1">Catatan</label>
                    <textarea id="feedback" name="feedback" rows="3" placeholder="Evaluasi singkat" class="w-full p-3 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">{{ old('feedback') }}</textarea>
                </div>

                <button type="submit" class="w-full min-h-12 rounded-xl bg-[#C81E1E] hover:bg-[#B91C1C] text-white text-sm font-semibold rm-transition rm-btn">
                    Simpan Nilai
                </button>
            </form>
        </section>

        {{-- Daftar Penilaian + Filter + Restore --}}
        <div class="lg:col-span-8 space-y-6">
            <section aria-labelledby="daftar-nilai-heading" class="bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-4">
                <search>
                    <form method="GET" action="{{ route('coach.assessments.index') }}" class="flex flex-wrap items-end gap-3 pb-4 border-b border-[#EAE6DF]">
                        <div>
                            <label for="filter-user" class="block text-xs text-[#6B6560] mb-1">Anggota</label>
                            <select id="filter-user" name="user_id" class="min-h-10 px-3 rounded-lg border border-[#EAE6DF] text-xs text-[#262322] bg-white">
                                <option value="">Semua anggota</option>
                                @foreach($murids as $murid)
                                    <option value="{{ $murid->id }}" @selected(request('user_id') == $murid->id)>{{ $murid->displayName() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="filter-komp" class="block text-xs text-[#6B6560] mb-1">Kompetensi</label>
                            <select id="filter-komp" name="competency_id" class="min-h-10 px-3 rounded-lg border border-[#EAE6DF] text-xs text-[#262322] bg-white">
                                <option value="">Semua kompetensi</option>
                                @foreach($kompetensiList as $komp)
                                    <option value="{{ $komp->id }}" @selected(request('competency_id') == $komp->id)>{{ $komp->competency_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="min-h-10 px-4 rounded-lg bg-[#262322] hover:bg-[#3A3533] text-white text-xs font-semibold">Terapkan</button>
                        @if(request()->hasAny(['user_id', 'competency_id']))
                            <a href="{{ route('coach.assessments.index') }}" class="min-h-10 inline-flex items-center px-3 rounded-lg border border-[#EAE6DF] text-xs font-semibold text-[#6B6560] hover:bg-[#FAF8F5]">Reset</a>
                        @endif
                    </form>
                </search>

                <div tabindex="0" role="region" aria-labelledby="daftar-nilai-heading" class="table-wrapper">
                    <table class="w-full text-left border-collapse text-sm">
                        <caption id="daftar-nilai-heading" class="text-left font-display text-lg font-medium text-[#262322] pb-3">Daftar nilai</caption>
                        <thead>
                            <tr class="border-b border-[#EAE6DF] text-xs text-[#6B6560]">
                                <th scope="col" class="py-3 pr-4 font-semibold">Anggota</th>
                                <th scope="col" class="py-3 pr-4 font-semibold">Kompetensi</th>
                                <th scope="col" class="py-3 pr-4 font-semibold text-right">Skor</th>
                                <th scope="col" class="py-3 pr-4 font-semibold">Predikat</th>
                                <th scope="col" class="py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAE6DF]">
                            @forelse($penilaianList as $row)
                                <tr>
                                    <th scope="row" class="py-3 pr-4 font-medium text-[#262322]">
                                        <p>{{ $row->user?->displayName() ?? '-' }}</p>
                                        <p class="text-xs font-normal text-[#6B6560] tabular-nums">{{ $row->date->format('d M Y') }}</p>
                                    </th>
                                    <td class="py-3 pr-4">
                                        <p class="text-[#262322]">{{ $row->competency->competency_name ?? '-' }}</p>
                                        @if($row->feedback)
                                            <p class="text-xs text-[#6B6560] truncate max-w-xs">{{ $row->feedback }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3 pr-4 text-right font-semibold tabular-nums text-[#262322]">{{ $row->score }}</td>
                                    <td class="py-3 pr-4 text-xs text-[#262322]">{{ $row->grade_predicate }}</td>
                                    <td class="py-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('coach.assessments.edit', $row) }}" class="px-2.5 py-1.5 rounded-lg border border-[#EAE6DF] text-xs font-semibold text-[#262322] hover:bg-[#FAF8F5]">Edit</a>
                                            <button
                                                type="button"
                                                data-confirm-delete
                                                data-action="{{ route('coach.assessments.destroy', $row) }}"
                                                data-label="nilai {{ $row->user?->displayName() }}"
                                                class="px-2.5 py-1.5 rounded-lg border border-[#C81E1E]/25 text-xs font-semibold text-[#C81E1E] hover:bg-[#C81E1E]/5"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-[#6B6560]">Belum ada penilaian.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            @if($trashedList->isNotEmpty())
                <section aria-labelledby="restore-nilai-heading" class="bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-3">
                    <h2 id="restore-nilai-heading" class="font-display text-base font-medium text-[#262322]">Nilai terhapus</h2>
                    <ul class="divide-y divide-[#EAE6DF]">
                        @foreach($trashedList as $tr)
                            <li class="py-2.5 flex items-center justify-between gap-4 text-sm">
                                <div>
                                    <p class="font-medium text-[#262322]">{{ $tr->user?->displayName() }} — {{ $tr->competency?->competency_name }}</p>
                                    <p class="text-xs text-[#6B6560] tabular-nums">Skor {{ $tr->score }} &middot; Dihapus {{ $tr->deleted_at->format('d M Y') }}</p>
                                </div>
                                <form action="{{ route('coach.assessments.restore', $tr->id) }}" method="POST">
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
