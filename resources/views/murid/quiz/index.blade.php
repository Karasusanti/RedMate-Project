@extends('layouts.app')

@section('title', 'Quiz')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="pb-6 border-b border-slate-900/10">
        <p class="text-sm font-medium text-[#B71C1C]">Evaluasi Daring</p>
        <h1 class="font-display text-2xl sm:text-3xl font-semibold text-[#1E293B] mt-1">Quiz Real-Time</h1>
        <p class="text-sm text-slate-600 mt-1">Masukkan kode token ujian dari pelatih untuk memulai atau melanjutkan pengerjaan</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section aria-labelledby="join-token-heading" class="lg:col-span-5 bg-white rounded-2xl border border-slate-900/10 p-6 space-y-4">
            <h2 id="join-token-heading" class="font-display text-lg font-semibold text-[#1E293B]">Masuk ruang ujian</h2>
            <form action="{{ route('student.quizzes.join') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="token_code" class="block text-sm font-medium text-[#1E293B] mb-1.5">
                        Kode token sesi <span class="text-[#B71C1C]" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="text"
                        id="token_code"
                        name="token_code"
                        value="{{ old('token_code') }}"
                        placeholder="Contoh: PMR2026"
                        autocorrect="off"
                        autocapitalize="characters"
                        spellcheck="false"
                        required
                        @error('token_code') aria-invalid="true" aria-describedby="token-error" @enderror
                        class="w-full min-h-12 px-3.5 rounded-xl border {{ $errors->has('token_code') ? 'border-[#D32F2F]' : 'border-slate-300' }} text-base font-medium uppercase tracking-wider text-[#1E293B]"
                    >
                    @error('token_code')
                        <p id="token-error" class="mt-1.5 text-xs text-[#B71C1C]">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="w-full min-h-12 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-sm font-medium rm-transition rm-btn">
                    Mulai Quiz Sekarang
                </button>
            </form>

            @if($ongoingQuizzes->isNotEmpty())
                <div class="pt-4 border-t border-slate-900/10 space-y-2">
                    <p class="text-xs font-medium text-slate-500">Sesi aktif saat ini</p>
                    @foreach($ongoingQuizzes as $quiz)
                        <div class="rounded-xl bg-slate-50 border border-slate-900/10 p-3 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-[#1E293B] truncate">{{ $quiz->title }}</p>
                                <p class="text-xs text-slate-500">{{ $quiz->material->title ?? '-' }} &middot; <span class="tabular-nums">{{ $quiz->duration_minutes }} menit</span></p>
                            </div>
                            <span class="px-2.5 py-1 rounded-md bg-amber-100 text-amber-900 text-xs font-semibold tabular-nums shrink-0">{{ $quiz->token_code }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section aria-labelledby="riwayat-quiz-heading" class="lg:col-span-7 bg-white rounded-2xl border border-slate-900/10 p-6">
            <div tabindex="0" role="region" aria-labelledby="riwayat-quiz-heading" class="table-wrapper">
                <table class="w-full text-left border-collapse text-sm">
                    <caption id="riwayat-quiz-heading" class="text-left font-display text-lg font-semibold text-[#1E293B] pb-4">Riwayat ujian saya</caption>
                    <thead>
                        <tr class="border-b border-slate-900/10 text-xs text-slate-500">
                            <th scope="col" class="py-3 pr-4 font-medium">Ujian</th>
                            <th scope="col" class="py-3 pr-4 font-medium">Token</th>
                            <th scope="col" class="py-3 pr-4 font-medium">Status</th>
                            <th scope="col" class="py-3 pr-4 font-medium text-right">Skor</th>
                            <th scope="col" class="py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-900/5">
                        @forelse($attempts as $att)
                            @php $isDone = in_array($att->status, ['completed', 'timed_out'], true); @endphp
                            <tr>
                                <th scope="row" class="py-3 pr-4 font-medium text-[#1E293B]">{{ $att->quiz->title ?? '-' }}</th>
                                <td class="py-3 pr-4 text-slate-600 tabular-nums">{{ $att->quiz->token_code ?? '-' }}</td>
                                <td class="py-3 pr-4">
                                    <span class="inline-block px-2 py-0.5 rounded text-xs font-medium {{ $isDone ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-800' }}">
                                        {{ $att->statusLabel() }}
                                    </span>
                                </td>
                                <td class="py-3 pr-4 text-right font-semibold tabular-nums text-[#1E293B]">{{ $att->total_score }}</td>
                                <td class="py-3 text-right">
                                    @if($isDone)
                                        <a href="{{ route('student.quizzes.result', $att) }}" class="text-xs font-medium text-[#B71C1C] hover:underline">Lihat hasil</a>
                                    @else
                                        <a href="{{ route('student.quizzes.take', $att) }}" class="text-xs font-medium text-[#B71C1C] hover:underline">Lanjutkan</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-500">Belum ada riwayat pengerjaan quiz.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
