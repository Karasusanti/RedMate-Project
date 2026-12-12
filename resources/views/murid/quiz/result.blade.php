@extends('layouts.app')

@section('title', 'Hasil Quiz')

@section('content')
@php
    $kkm = $attempt->quiz->passing_score ?? 75;
    $passed = $attempt->total_score >= $kkm;
@endphp
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="bg-white rounded-2xl border border-[#EAE6DF] p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div>
            <p class="text-xs font-semibold text-[#C81E1E]">Token {{ $attempt->quiz->token_code }}</p>
            <h1 class="font-display text-2xl font-medium text-[#262322] mt-1">{{ $attempt->quiz->title }}</h1>
            <p class="text-sm text-[#6B6560] mt-1 tabular-nums">
                Terjawab {{ $attempt->answered_count }} dari {{ $attempt->quiz->questions->count() }} soal &middot; KKM {{ $kkm }}
            </p>
        </div>
        <div class="text-left sm:text-right">
            <p class="text-xs text-[#6B6560]">Skor akhir</p>
            <p class="font-display text-4xl font-medium tabular-nums {{ $passed ? 'text-emerald-700' : 'text-[#C81E1E]' }}">{{ $attempt->total_score }}</p>
            <span class="inline-block mt-1 px-2.5 py-0.5 rounded text-xs font-semibold {{ $passed ? 'bg-emerald-50 text-emerald-800' : 'bg-[#C81E1E]/10 text-[#C81E1E]' }}">
                {{ $passed ? 'Lulus KKM' : 'Belum Memenuhi KKM' }}
            </span>
        </div>
    </div>

    <div class="space-y-4">
        <h2 class="font-display text-lg font-medium text-[#262322]">Pembahasan jawaban</h2>
        @php $answerByQ = $attempt->answers->keyBy('question_id'); @endphp
        @foreach($attempt->quiz->questions as $idx => $q)
            @php $ans = $answerByQ->get($q->id); @endphp
            <article class="bg-white rounded-2xl border border-[#EAE6DF] p-5 space-y-2 overflow-hidden min-w-0">
                <p class="text-sm font-semibold text-[#262322] break-words [overflow-wrap:anywhere]">
                    <span class="tabular-nums mr-1">{{ $idx + 1 }}.</span> {{ $q->question_text }}
                </p>
                <p class="text-xs text-[#6B6560] break-words [overflow-wrap:anywhere]">
                    Jawaban Anda:
                    @if($ans && $ans->selected_option)
                        <span class="font-semibold {{ $ans->is_correct ? 'text-emerald-700' : 'text-[#C81E1E]' }}">
                            {{ $ans->selected_option }}. {{ $q->optionText($ans->selected_option) }}
                            ({{ $ans->is_correct ? 'Benar' : 'Kurang tepat' }})
                        </span>
                    @else
                        <span class="text-[#6B6560]">Tidak dijawab</span>
                    @endif
                </p>
            </article>
        @endforeach
    </div>

    <div>
        <a href="{{ route('student.quizzes.index') }}" class="min-h-11 inline-flex items-center px-4 rounded-xl border border-[#EAE6DF] bg-white hover:bg-[#FAF8F5] text-sm font-semibold text-[#262322]">
            Kembali ke Quiz
        </a>
    </div>
</div>
@endsection
