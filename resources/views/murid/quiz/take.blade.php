@extends('layouts.app')

@section('title', 'Pengerjaan Quiz')

@section('content')
@php
    $attemptFinished = in_array($attempt->status, ['completed', 'timed_out'], true) || $attempt->finished_at !== null;
@endphp
<div class="w-full max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    {{-- Header Status & Timer --}}
    <div class="bg-white rounded-2xl border border-slate-900/10 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 sticky top-20 lg:top-4 z-30 shadow-sm min-w-0">
        <div class="min-w-0 flex-1">
            <p class="text-xs font-medium text-[#B71C1C] tabular-nums">Token {{ $attempt->quiz->token_code }}</p>
            <h1 class="font-display text-lg sm:text-xl font-semibold text-[#1E293B] break-words [overflow-wrap:anywhere]">{{ $attempt->quiz->title }}</h1>
        </div>

        <div class="flex items-center justify-between sm:justify-end gap-4 shrink-0">
            <div class="text-left sm:text-right">
                <p class="text-xs text-slate-500">Terjawab</p>
                <p class="text-sm font-semibold text-[#1E293B] tabular-nums">
                    <span id="answered-count">{{ $attempt->answered_count }}</span>/{{ $attempt->quiz->questions->count() }}
                </p>
            </div>
            <div class="px-3.5 py-2 rounded-xl bg-red-50 border border-red-200 text-right shrink-0">
                <p class="text-[11px] text-[#B71C1C]">Sisa waktu</p>
                <p id="quiz-timer" class="font-display text-lg font-semibold text-[#B71C1C] tabular-nums" data-seconds="{{ $remainingSeconds }}">--:--</p>
            </div>
        </div>
    </div>

    <div id="save-status" role="status" class="text-xs text-slate-500 px-1 break-words">{{ $attemptFinished ? 'Ujian ini sudah dikumpulkan.' : 'Pilih jawaban pada setiap soal. Jawaban tersimpan otomatis.' }}</div>

    {{-- Daftar Soal --}}
    <div class="space-y-5 min-w-0">
        @foreach($attempt->quiz->questions as $idx => $question)
            <article class="bg-white rounded-2xl border border-slate-900/10 p-5 sm:p-6 space-y-4 overflow-hidden min-w-0 w-full">
                <h2 id="question-title-{{ $question->id }}" class="font-display text-base font-semibold text-[#1E293B] leading-relaxed break-words [overflow-wrap:anywhere]">
                    <span class="text-[#B71C1C] tabular-nums mr-1.5">{{ $idx + 1 }}.</span>
                    {{ $question->question_text }}
                </h2>

                @if($question->question_image)
                    @php
                        $imageSrc = str_starts_with($question->question_image, 'http://') || str_starts_with($question->question_image, 'https://')
                            ? $question->question_image
                            : asset('storage/' . ltrim($question->question_image, '/'));
                    @endphp
                    <div class="rounded-xl border border-slate-900/10 bg-[#F8FAFC] p-2 overflow-hidden">
                        <img
                            src="{{ $imageSrc }}"
                            alt="Ilustrasi soal {{ $idx + 1 }}"
                            class="max-w-full max-h-72 h-auto mx-auto rounded-lg object-contain"
                        >
                    </div>
                @endif

                <fieldset aria-labelledby="question-title-{{ $question->id }}" class="min-w-0 w-full border-0 p-0 m-0">
                    <legend class="visually-hidden">Pilihan jawaban soal {{ $idx + 1 }}</legend>
                    <div class="grid grid-cols-1 gap-2.5">
                        @foreach($question->optionsArray() as $letter => $optionText)
                            @php $checked = ($answersMap[$question->id] ?? null) === $letter; @endphp
                            <label
                                for="opt-{{ $question->id }}-{{ $letter }}"
                                class="flex items-start gap-3 p-3.5 rounded-xl border border-slate-900/15 hover:bg-slate-50 cursor-pointer rm-transition has-[:checked]:border-[#D32F2F] has-[:checked]:bg-red-50/50 w-full min-w-0 overflow-hidden"
                            >
                                <input
                                    type="radio"
                                    id="opt-{{ $question->id }}-{{ $letter }}"
                                    name="question_{{ $question->id }}"
                                    value="{{ $letter }}"
                                    data-question="{{ $question->id }}"
                                    class="mt-1 w-4 h-4 shrink-0 accent-[#D32F2F] quiz-option-input"
                                    @checked($checked)
                                    @disabled($attemptFinished)
                                >
                                <span class="text-sm text-[#1E293B] leading-relaxed min-w-0 flex-1 break-words [overflow-wrap:anywhere]">
                                    <strong class="font-semibold mr-1">{{ $letter }}.</strong>
                                    {{ $optionText }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            </article>
        @endforeach
    </div>

    <form id="submit-quiz-form" action="{{ route('student.quizzes.submit', $attempt) }}" method="POST" class="flex flex-wrap items-center justify-end pt-2">
        @csrf
        <button type="submit" class="w-full sm:w-auto min-h-12 px-6 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-sm font-medium rm-transition rm-btn rm-heartbeat" @disabled($attemptFinished)>
            Selesaikan &amp; Kumpulkan Ujian
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        window.location.reload();
    }
});

window.addEventListener('popstate', () => {
    window.location.reload();
});

document.addEventListener('DOMContentLoaded', () => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const statusEl = document.getElementById('save-status');
    const countEl = document.getElementById('answered-count');
    const timerEl = document.getElementById('quiz-timer');
    const submitForm = document.getElementById('submit-quiz-form');
    const answerUrl = @json(route('student.quizzes.answer', $attempt));
    const attemptFinished = @json($attemptFinished);

    if (attemptFinished) {
        document.querySelectorAll('.quiz-option-input, #submit-quiz-form button').forEach((input) => {
            input.disabled = true;
        });

        return;
    }

    document.querySelectorAll('.quiz-option-input').forEach((input) => {
        input.addEventListener('change', async () => {
            statusEl.textContent = 'Menyimpan jawaban...';
            try {
                const res = await fetch(answerUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        question_id: Number(input.dataset.question),
                        selected_option: input.value,
                    }),
                });
                const data = await res.json();
                if (res.ok && data.saved) {
                    countEl.textContent = data.answered_count;
                    statusEl.textContent = 'Jawaban tersimpan otomatis pada ' + new Date().toLocaleTimeString('id-ID');
                } else {
                    statusEl.textContent = data.message || 'Gagal menyimpan jawaban.';
                }
            } catch {
                statusEl.textContent = 'Koneksi terganggu. Coba klik ulang pilihan Anda.';
            }
        });
    });

    if (timerEl) {
        let remaining = Number(timerEl.dataset.seconds || 0);
        const render = () => {
            const mins = Math.floor(remaining / 60);
            const secs = remaining % 60;
            timerEl.textContent = String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
        };
        render();
        const interval = setInterval(() => {
            if (remaining <= 0) {
                clearInterval(interval);
                submitForm?.submit();
                return;
            }
            remaining -= 1;
            render();
        }, 1000);
    }
});
</script>
@endpush
