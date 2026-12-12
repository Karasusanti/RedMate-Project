@extends('layouts.app')

@section('title', 'Dashboard Murid')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    {{-- Header konteks halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-slate-900/10">
        <div>
            <p class="text-sm font-medium text-[#B71C1C]">Anggota PMR Wira</p>
            <h1 class="font-display text-2xl sm:text-3xl font-semibold text-[#1E293B] mt-1">{{ $user->displayName() }}</h1>
            <p class="text-sm text-slate-600 mt-1">
                {{ $user->grade_class ?: 'Anggota PMR SMK Wikrama Bogor' }}
            </p>
        </div>

        <form action="{{ route('student.quizzes.join') }}" method="POST" class="flex items-stretch gap-2">
            @csrf
            <label for="quick-token" class="visually-hidden">Kode token ujian</label>
            <input
                type="text"
                id="quick-token"
                name="token_code"
                placeholder="Token ujian (misal: PMR2026)"
                autocorrect="off"
                autocapitalize="characters"
                spellcheck="false"
                required
                class="min-h-11 px-3.5 rounded-xl border border-slate-300 bg-white text-sm text-[#1E293B] uppercase w-52"
            >
            <button type="submit" class="min-h-11 px-4 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-sm font-medium rm-transition rm-btn rm-heartbeat">
                Ikuti Quiz
            </button>
        </form>
    </div>

    {{-- Stat Cards --}}
    <section aria-label="Ringkasan capaian">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-900/10 p-5">
                <p class="text-xs text-slate-500">Progres baca materi</p>
                <p class="font-display text-2xl font-semibold text-[#1E293B] tabular-nums mt-2">{{ $selesaiSubMateri }}/{{ $totalSubMateri }}</p>
                <p class="text-xs text-slate-500 mt-1">Sub-bab selesai</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-900/10 p-5">
                <p class="text-xs text-slate-500">Kehadiran latihan</p>
                <p class="font-display text-2xl font-semibold text-emerald-700 tabular-nums mt-2">{{ $absensiCounts['present'] }}</p>
                <p class="text-xs text-slate-500 mt-1 tabular-nums">Izin {{ $absensiCounts['excused'] }} &middot; Sakit {{ $absensiCounts['sick'] }} &middot; Alfa {{ $absensiCounts['absent'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-900/10 p-5">
                <p class="text-xs text-slate-500">Rata-rata praktik</p>
                <p class="font-display text-2xl font-semibold text-[#1E293B] tabular-nums mt-2">{{ $avgScore }}</p>
                <p class="text-xs text-slate-500 mt-1 tabular-nums">Dari {{ $penilaianList->count() }} penilaian</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-900/10 p-5">
                <p class="text-xs text-slate-500">Riwayat Quiz</p>
                <p class="font-display text-2xl font-semibold text-[#B71C1C] tabular-nums mt-2">{{ $recentAttempts->count() }}</p>
                <p class="text-xs text-slate-500 mt-1">Sesi dikerjakan</p>
            </div>
        </div>
    </section>

    {{-- Asymmetric Workspace: Progres 7 Materi + Penilaian & Piket Mendatang --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section aria-labelledby="materi-progress-heading" class="lg:col-span-7 bg-white rounded-2xl border border-slate-900/10 p-6">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-900/10">
                <h2 id="materi-progress-heading" class="font-display text-base font-semibold text-[#1E293B]">7 Materi Kepalangmerahan</h2>
                <a href="{{ route('materials.index') }}" class="text-xs font-medium text-[#B71C1C] hover:underline">Lihat semua</a>
            </div>
            <ul class="divide-y divide-slate-900/5">
                @foreach($materis as $materi)
                    <li class="py-3 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-lg bg-red-50 text-[#B71C1C] text-xs font-semibold flex items-center justify-center shrink-0 tabular-nums">{{ sprintf('%02d', $materi->sort_order) }}</span>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-[#1E293B] truncate">{{ $materi->title }}</p>
                                <p class="text-xs text-slate-500 tabular-nums">{{ $materi->material_code }} &middot; {{ $materi->children->count() }} sub-bab</p>
                            </div>
                        </div>
                        <a href="{{ route('materials.show', $materi) }}" class="text-xs font-medium px-3 py-1.5 rounded-lg border border-slate-900/15 hover:bg-slate-50 text-[#1E293B] shrink-0">Buka</a>
                    </li>
                @endforeach
            </ul>
        </section>

        <div class="lg:col-span-5 space-y-6">
            <section aria-labelledby="piket-mendatang-heading" class="bg-white rounded-2xl border border-slate-900/10 p-6">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-900/10">
                    <h2 id="piket-mendatang-heading" class="font-display text-base font-semibold text-[#1E293B]">Jadwal piket saya</h2>
                    <a href="{{ route('student.duty_schedules.index') }}" class="text-xs font-medium text-[#B71C1C] hover:underline">Semua jadwal</a>
                </div>

                @forelse($upcomingDuties as $duty)
                    <div class="py-3 border-b border-slate-900/5 last:border-0 flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-[#1E293B]">{{ $duty->dutyTypeLabel() }}</p>
                            <p class="text-xs text-slate-500 mt-0.5 tabular-nums">
                                {{ $duty->duty_date->format('d M Y') }}
                                @if($timeRange = $duty->timeRangeLabel())
                                    &middot; {{ $timeRange }}
                                @endif
                            </p>
                            @if($duty->post_assignment)
                                <p class="text-xs text-slate-600 mt-0.5">{{ $duty->post_assignment }}</p>
                            @endif
                        </div>
                        <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 text-xs font-medium shrink-0">{{ $duty->statusLabel() }}</span>
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-2">Tidak ada jadwal piket mendatang untuk akun Anda.</p>
                @endforelse
            </section>

            <section aria-labelledby="nilai-terbaru-heading" class="bg-white rounded-2xl border border-slate-900/10 p-6">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-900/10">
                    <h2 id="nilai-terbaru-heading" class="font-display text-base font-semibold text-[#1E293B]">Penilaian kompetensi terbaru</h2>
                    <a href="{{ route('student.assessments.index') }}" class="text-xs font-medium text-[#B71C1C] hover:underline">Semua nilai</a>
                </div>

                @forelse($penilaianList->take(4) as $nilai)
                    <div class="py-3 border-b border-slate-900/5 last:border-0">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-sm font-medium text-[#1E293B]">{{ $nilai->competency->competency_name }}</p>
                            <span class="font-display text-base font-semibold text-[#B71C1C] tabular-nums">{{ $nilai->score }}</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5 tabular-nums">{{ $nilai->grade_predicate }} &middot; {{ $nilai->date->format('d M Y') }}</p>
                        @if($nilai->feedback)
                            <p class="text-xs text-slate-600 mt-1">{{ $nilai->feedback }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-slate-500 py-2">Belum ada penilaian praktik yang dicatat pelatih.</p>
                @endforelse
            </section>
        </div>
    </div>
</div>
@endsection
