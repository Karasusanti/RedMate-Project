@extends('layouts.app')

@section('title', 'Dashboard Pelatih')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-[#EAE6DF]">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#C81E1E]">Palang Merah Remaja</p>
            <h1 class="font-display text-2xl sm:text-3xl font-medium text-[#262322] mt-1">Ringkasan Latihan</h1>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('coach.attendances.index') }}" class="min-h-11 inline-flex items-center gap-2 px-4 rounded-xl bg-[#C81E1E] hover:bg-[#B91C1C] text-white text-sm font-semibold rm-transition rm-btn rm-heartbeat">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Catat Absensi</span>
            </a>
            <a href="{{ route('coach.duty_schedules.index') }}" class="min-h-11 inline-flex items-center gap-2 px-4 rounded-xl bg-[#FBC02D] hover:bg-[#F9A825] text-[#262322] text-sm font-semibold rm-transition rm-btn">
                <span>Jadwal Piket</span>
            </a>
            <a href="{{ route('coach.assessments.index') }}" class="min-h-11 inline-flex items-center gap-2 px-4 rounded-xl border border-[#EAE6DF] bg-white hover:bg-[#FAF8F5] text-[#262322] text-sm font-semibold rm-transition">
                <span>Input Nilai</span>
            </a>
        </div>
    </div>

    {{-- Stat Cards --}}
    <section aria-label="Statistik utama">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-[#EAE6DF] p-5">
                <p class="text-xs text-[#6B6560]">Anggota aktif</p>
                <p class="font-display text-2xl font-medium text-[#262322] tabular-nums mt-2">{{ $totalMurid }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-[#EAE6DF] p-5">
                <p class="text-xs text-[#6B6560]">Materi aktif</p>
                <p class="font-display text-2xl font-medium text-[#262322] tabular-nums mt-2">{{ $totalMateri }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-[#EAE6DF] p-5">
                <p class="text-xs text-[#6B6560]">Sesi absensi</p>
                <p class="font-display text-2xl font-medium text-[#262322] tabular-nums mt-2">{{ $totalSesiAbsensi }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-[#EAE6DF] p-5">
                <p class="text-xs text-[#6B6560]">Quiz berlangsung</p>
                <p class="font-display text-2xl font-medium text-[#C81E1E] tabular-nums mt-2">{{ $sesiQuizAktif->count() }}</p>
            </div>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Sesi Absensi Terbaru --}}
        <section aria-labelledby="recent-absensi-heading" class="lg:col-span-7 bg-white rounded-2xl border border-[#EAE6DF] p-6">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-[#EAE6DF]">
                <h2 id="recent-absensi-heading" class="font-display text-lg font-medium text-[#262322]">Sesi absensi terbaru</h2>
                <a href="{{ route('coach.attendances.index') }}" class="text-xs font-semibold text-[#C81E1E] hover:underline">Lihat semua</a>
            </div>
            <div class="table-wrapper" tabindex="0" role="region" aria-labelledby="recent-absensi-heading">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-[#EAE6DF] text-xs text-[#6B6560]">
                            <th scope="col" class="py-2.5 pr-4 font-medium">Tanggal</th>
                            <th scope="col" class="py-2.5 pr-4 font-medium">Sesi</th>
                            <th scope="col" class="py-2.5 pr-4 font-medium">Jenis</th>
                            <th scope="col" class="py-2.5 text-right font-medium">Hadir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAE6DF]/70">
                        @forelse($recentAbsensi as $sesi)
                            <tr>
                                <th scope="row" class="py-3 pr-4 font-medium text-[#262322] tabular-nums whitespace-nowrap">{{ $sesi->date->format('d M Y') }}</th>
                                <td class="py-3 pr-4">
                                    <a href="{{ route('coach.attendances.edit', $sesi) }}" class="font-medium text-[#262322] hover:text-[#C81E1E]">{{ $sesi->session_name }}</a>
                                </td>
                                <td class="py-3 pr-4 text-[#6B6560]">{{ $sesi->activity_type ?? '-' }}</td>
                                <td class="py-3 text-right tabular-nums text-[#262322]">{{ $sesi->attendances_count }} murid</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-[#6B6560]">Belum ada sesi absensi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Sesi Quiz Aktif & Jadwal Piket Mendatang --}}
        <div class="lg:col-span-5 space-y-6">
            <section aria-labelledby="live-quiz-heading" class="bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-3">
                <div class="flex items-center justify-between pb-3 border-b border-[#EAE6DF]">
                    <h2 id="live-quiz-heading" class="font-display text-lg font-medium text-[#262322]">Quiz berlangsung</h2>
                    <a href="{{ route('coach.quizzes.index') }}" class="text-xs font-semibold text-[#C81E1E] hover:underline">Kelola</a>
                </div>
                @forelse($sesiQuizAktif as $quiz)
                    <div class="rounded-xl bg-[#FAF8F5] border border-[#EAE6DF] p-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-[#262322] truncate">{{ $quiz->title }}</p>
                            <p class="text-xs text-[#6B6560] tabular-nums">Token: <strong class="text-[#C81E1E]">{{ $quiz->token_code }}</strong></p>
                        </div>
                        <a href="{{ route('coach.quizzes.monitor', $quiz) }}" class="min-h-9 inline-flex items-center gap-1.5 px-3 rounded-lg bg-[#C81E1E] hover:bg-[#B91C1C] text-white text-xs font-semibold shrink-0">
                            <x-icon name="monitor" class="w-3.5 h-3.5" />
                            <span>Live Monitor</span>
                        </a>
                    </div>
                @empty
                    <p class="text-sm text-[#6B6560]">Belum ada kuis aktif.</p>
                @endforelse
            </section>

            <section aria-labelledby="upcoming-duty-heading" class="bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-3">
                <div class="flex items-center justify-between pb-3 border-b border-[#EAE6DF]">
                    <h2 id="upcoming-duty-heading" class="font-display text-lg font-medium text-[#262322]">Jadwal piket mendatang</h2>
                    <a href="{{ route('coach.duty_schedules.index') }}" class="text-xs font-semibold text-[#C81E1E] hover:underline">Kelola</a>
                </div>
                <ul class="divide-y divide-[#EAE6DF]/70 text-xs">
                    @forelse($upcomingDuties as $duty)
                        <li class="py-2.5 flex items-start justify-between gap-3">
                            <div>
                                <p class="font-medium text-[#262322]">{{ $duty->user?->displayName() ?? '-' }} &middot; {{ $duty->dutyTypeLabel() }}</p>
                                <p class="text-[#6B6560] mt-0.5">{{ $duty->post_assignment ?? 'Pos PMR' }}</p>
                            </div>
                            <span class="text-[#6B6560] tabular-nums shrink-0">{{ $duty->duty_date->format('d M') }}</span>
                        </li>
                    @empty
                        <li class="py-3 text-[#6B6560]">Belum ada jadwal piket.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>
</div>
@endsection
