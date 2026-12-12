@extends('layouts.app')

@section('title', 'Quiz')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="pb-6 border-b border-[#EAE6DF]">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#C81E1E]">Palang Merah Remaja</p>
        <h1 class="font-display text-2xl sm:text-3xl font-medium text-[#262322] mt-1">Quiz</h1>
        <p class="text-sm text-[#6B6560] mt-1">Masukkan token sesi dari pelatih untuk mulai.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section aria-labelledby="join-token-heading" class="lg:col-span-5 bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-4">
            <h2 id="join-token-heading" class="font-display text-lg font-medium text-[#262322]">Masuk ruang quiz</h2>
            <form action="{{ route('student.quizzes.join') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="token_code" class="block text-sm font-semibold text-[#262322] mb-1.5">
                        Token sesi <span class="text-[#C81E1E]" aria-hidden="true">*</span>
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
                        class="w-full min-h-12 px-3.5 rounded-xl border {{ $errors->has('token_code') ? 'border-[#C81E1E]' : 'border-[#EAE6DF]' }} text-base font-medium uppercase tracking-wider text-[#262322]"
                    >
                    @error('token_code')
                        <p id="token-error" class="mt-1.5 text-xs text-[#C81E1E]">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="w-full min-h-12 rounded-xl bg-[#C81E1E] hover:bg-[#B91C1C] text-white text-sm font-semibold rm-transition rm-btn">
                    Mulai Quiz
                </button>
            </form>

            @if($ongoingQuizzes->isNotEmpty())
                <div class="pt-4 border-t border-[#EAE6DF] space-y-2">
                    <p class="text-xs font-semibold text-[#6B6560]">Sesi berlangsung</p>
                    @foreach($ongoingQuizzes as $quiz)
                        <div class="rounded-xl bg-[#FAF8F5] border border-[#EAE6DF] p-3 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-[#262322] truncate">{{ $quiz->title }}</p>
                                <p class="text-xs text-[#6B6560]">{{ $quiz->material->title ?? '-' }} &middot; <span class="tabular-nums">{{ $quiz->duration_minutes }} menit</span></p>
                            </div>
                            <span class="px-2.5 py-1 rounded-md bg-amber-100 text-amber-900 text-xs font-semibold tabular-nums shrink-0">{{ $quiz->token_code }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section aria-labelledby="riwayat-quiz-heading" class="lg:col-span-7 bg-white rounded-2xl border border-[#EAE6DF] p-6">
            <div tabindex="0" role="region" aria-labelledby="riwayat-quiz-heading" class="table-wrapper">
                <table class="w-full text-left border-collapse text-sm">
                    <caption id="riwayat-quiz-heading" class="text-left font-display text-lg font-medium text-[#262322] pb-4">Riwayat quiz</caption>
                    <thead>
                        <tr class="border-b border-[#EAE6DF] text-xs text-[#6B6560]">
                            <th scope="col" class="py-3 pr-4 font-semibold">Quiz</th>
                            <th scope="col" class="py-3 pr-4 font-semibold">Token</th>
                            <th scope="col" class="py-3 pr-4 font-semibold">Status</th>
                            <th scope="col" class="py-3 pr-4 font-semibold text-right">Skor</th>
                            <th scope="col" class="py-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAE6DF]">
                        @forelse($attempts as $att)
                            @php $isDone = in_array($att->status, ['completed', 'timed_out'], true); @endphp
                            <tr>
                                <th scope="row" class="py-3 pr-4 font-medium text-[#262322]">{{ $att->quiz->title ?? '-' }}</th>
                                <td class="py-3 pr-4 text-[#6B6560] tabular-nums">{{ $att->quiz->token_code ?? '-' }}</td>
                                <td class="py-3 pr-4">
                                    <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold {{ $isDone ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-800' }}">
                                        {{ $att->statusLabel() }}
                                    </span>
                                </td>
                                <td class="py-3 pr-4 text-right font-semibold tabular-nums text-[#262322]">{{ $att->total_score }}</td>
                                <td class="py-3 text-right">
                                    @if($isDone)
                                        <a href="{{ route('student.quizzes.result', $att) }}" class="text-xs font-semibold text-[#C81E1E] hover:underline">Lihat hasil</a>
                                    @else
                                        <a href="{{ route('student.quizzes.take', $att) }}" class="text-xs font-semibold text-[#C81E1E] hover:underline">Lanjutkan</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-[#6B6560]">Belum ada riwayat quiz.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
