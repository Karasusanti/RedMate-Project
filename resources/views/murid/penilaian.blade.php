@extends('layouts.app')

@section('title', 'Rekap Nilai & Feedback')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-[#EAE6DF]">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#C81E1E]">Palang Merah Remaja</p>
            <h1 class="font-display text-2xl sm:text-3xl font-medium text-[#262322] mt-1">Rekap Nilai</h1>
            <p class="text-sm text-[#6B6560] mt-1">Hasil penilaian praktik dan catatan pelatih.</p>
        </div>
        <div class="bg-white rounded-xl border border-[#EAE6DF] px-4 py-3">
            <p class="text-xs text-[#6B6560]">Rata-rata nilai</p>
            <p class="font-display text-2xl font-medium text-[#C81E1E] tabular-nums">{{ $avgScore }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#EAE6DF] p-6">
        <div tabindex="0" role="region" aria-labelledby="nilai-murid-caption" class="table-wrapper">
            <table class="w-full text-left border-collapse text-sm">
                <caption id="nilai-murid-caption" class="text-left font-display text-base font-medium text-[#262322] pb-4">Penilaian praktik</caption>
                <thead>
                    <tr class="border-b border-[#EAE6DF] text-xs text-[#6B6560]">
                        <th scope="col" class="py-3 pr-4 font-semibold">Tanggal</th>
                        <th scope="col" class="py-3 pr-4 font-semibold">Kompetensi</th>
                        <th scope="col" class="py-3 pr-4 font-semibold">Materi</th>
                        <th scope="col" class="py-3 pr-4 font-semibold text-right">Skor</th>
                        <th scope="col" class="py-3 pr-4 font-semibold">Predikat</th>
                        <th scope="col" class="py-3 font-semibold">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EAE6DF]">
                    @forelse($penilaianList as $row)
                        <tr>
                            <th scope="row" class="py-3 pr-4 font-medium text-[#262322] tabular-nums whitespace-nowrap">{{ $row->date->format('d M Y') }}</th>
                            <td class="py-3 pr-4 font-medium text-[#262322]">{{ $row->competency->competency_name }}</td>
                            <td class="py-3 pr-4 text-[#6B6560]">{{ $row->competency->material->title ?? '-' }}</td>
                            <td class="py-3 pr-4 text-right font-semibold tabular-nums {{ $row->score >= ($row->competency->standard_score ?? 75) ? 'text-emerald-700' : 'text-[#C81E1E]' }}">{{ $row->score }}</td>
                            <td class="py-3 pr-4 text-[#262322]">{{ $row->grade_predicate }}</td>
                            <td class="py-3 text-[#6B6560]">{{ $row->feedback ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-[#6B6560]">Belum ada penilaian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
