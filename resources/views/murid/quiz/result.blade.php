@extends('layouts.app')

@section('title', 'Hasil Quiz')

@section('content')
@php
    $kkm = $attempt->quiz->passing_score ?? 75;
    $passed = $attempt->total_score >= $kkm;
@endphp
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="bg-white rounded-2xl border border-slate-900/10 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div>
            <p class="text-xs font-medium text-[#B71C1C]">Token {{ $attempt->quiz->token_code }}</p>
            <h1 class="font-display text-2xl font-semibold text-[#1E293B] mt-1">{{ $attempt->quiz->title }}</h1>
            <p class="text-sm text-slate-600 mt-1 tabular-nums">
                Terjawab {{ $attempt->answered_count }} dari {{ $attempt->quiz->questions->count() }} soal &middot; KKM {{ $kkm }}
            </p>
        </div>
        <div class="text-left sm:text-right">
            <p class="text-xs text-slate-500">Skor akhir</p>
            <p class="font-display text-4xl font-semibold tabular-nums {{ $passed ? 'text-emerald-700' : 'text-[#B71C1C]' }}">{{ $attempt->total_score }}</p>
            <span class="inline-block mt-1 px-2.5 py-0.5 rounded text-xs font-medium {{ $passed ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-[#B71C1C]' }}">
                {{ $passed ? 'Lulus KKM' : 'Belum Memenuhi KKM' }}
            </span>
        </div>
    </div>

    <div class="space-y-4">
        <h2 class="font-display text-lg font-semibold text-[#1E293B]">Pembahasan jawaban</h2>
        @php $answerByQ = $attempt->answers->keyBy('question_id'); @endphp
        @foreach($attempt->quiz->questions as $idx => $q)
            @php $ans = $answerByQ->get($q->id); @endphp
            <article class="bg-white rounded-2xl border border-slate-900/10 p-5 space-y-2 overflow-hidden min-w-0">
                <p class="text-sm font-semibold text-[#1E293B] break-words [overflow-wrap:anywhere]">
                    <span class="tabular-nums mr-1">{{ $idx + 1 }}.</span> {{ $q->question_text }}
                </p>
                <p class="text-xs text-slate-600 break-words [overflow-wrap:anywhere]">
                    Jawaban Anda:
                    @if($ans && $ans->selected_option)
                        <span class="font-medium {{ $ans->is_correct ? 'text-emerald-700' : 'text-[#B71C1C]' }}">
                            {{ $ans->selected_option }}. {{ $q->optionText($ans->selected_option) }}
                            ({{ $ans->is_correct ? 'Benar' : 'Kurang tepat' }})
                        </span>
                    @else
                        <span class="text-slate-400">Tidak dijawab</span>
                    @endif
                </p>
            </article>
        @endforeach
    </div>

    <div>
        <a href="{{ route('student.quizzes.index') }}" class="min-h-11 inline-flex items-center px-4 rounded-xl border border-slate-900/15 bg-white hover:bg-slate-50 text-sm font-medium text-[#1E293B]">
            Kembali ke halaman Quiz
        </a>
    </div>
</div>
@endsection
