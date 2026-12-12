@extends('layouts.app')

@section('title', 'Kelola Quiz')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="pb-6 border-b border-slate-900/10">
        <p class="text-sm font-medium text-[#B71C1C]">Evaluasi Daring</p>
        <h1 class="font-display text-2xl sm:text-3xl font-semibold text-[#1E293B] mt-1">Bank Soal &amp; Sesi Quiz</h1>
        <p class="text-sm text-slate-600 mt-1">Buat paket quiz sekaligus kode token sesinya, kelola bank soal A–E, dan pantau progres ujian secara langsung</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Buat Paket & Sesi Quiz --}}
        <section aria-labelledby="buat-quiz-heading" class="lg:col-span-4 bg-white rounded-2xl border border-slate-900/10 p-6 space-y-4 h-fit">
            <h2 id="buat-quiz-heading" class="font-display text-lg font-semibold text-[#1E293B]">Buat quiz &amp; token baru</h2>
            <form action="{{ route('coach.quizzes.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="material_id" class="block text-sm font-medium text-[#1E293B] mb-1">Materi terkait <span class="text-[#B71C1C]">*</span></label>
                    <select id="material_id" name="material_id" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                        @foreach($materis as $materi)
                            <option value="{{ $materi->id }}" @selected(old('material_id') == $materi->id)>{{ $materi->material_code }} — {{ $materi->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="title" class="block text-sm font-medium text-[#1E293B] mb-1">Judul quiz <span class="text-[#B71C1C]">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required maxlength="200" placeholder="Ujian Dasar Kepalangmerahan" class="w-full min-h-11 px-3.5 rounded-xl border border-slate-300 text-sm">
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-[#1E293B] mb-1">Petunjuk pengerjaan</label>
                    <textarea id="description" name="description" rows="2" class="w-full p-3 rounded-xl border border-slate-300 text-sm">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="duration_minutes" class="block text-sm font-medium text-[#1E293B] mb-1">Durasi (menit)</label>
                        <input type="number" id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', 20) }}" min="1" max="180" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm tabular-nums">
                    </div>
                    <div>
                        <label for="passing_score" class="block text-sm font-medium text-[#1E293B] mb-1">Nilai KKM</label>
                        <input type="number" id="passing_score" name="passing_score" value="{{ old('passing_score', 75) }}" min="0" max="100" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm tabular-nums">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="token_code" class="block text-sm font-medium text-[#1E293B] mb-1">Kode token</label>
                        <input type="text" id="token_code" name="token_code" value="{{ old('token_code') }}" maxlength="20" placeholder="Otomatis" class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm uppercase">
                    </div>
                    <div>
                        <label for="session_status" class="block text-sm font-medium text-[#1E293B] mb-1">Status sesi</label>
                        <select id="session_status" name="session_status" class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                            @foreach(\App\Models\Quiz::sessionStatusOptions() as $val => $lbl)
                                <option value="{{ $val }}" @selected(old('session_status', 'ongoing') === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit" class="w-full min-h-12 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-sm font-medium rm-transition rm-btn">
                    Buat Paket &amp; Sesi Quiz
                </button>
            </form>
        </section>

        {{-- Daftar Paket Quiz --}}
        <section aria-labelledby="daftar-quiz-heading" class="lg:col-span-8 space-y-4">
            <h2 id="daftar-quiz-heading" class="font-display text-lg font-semibold text-[#1E293B]">Daftar paket &amp; sesi quiz</h2>

            @forelse($quizzes as $quiz)
                @php
                    $statusBadge = match($quiz->session_status) {
                        'ongoing' => 'bg-emerald-50 text-emerald-800',
                        'scheduled' => 'bg-amber-50 text-amber-800',
                        default => 'bg-slate-100 text-slate-700',
                    };
                @endphp
                <article class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-medium text-[#B71C1C]">{{ $quiz->material->material_code ?? '' }} &middot; {{ $quiz->material->title ?? '' }}</span>
                                <span class="px-2 py-0.5 rounded text-xs font-medium {{ $statusBadge }}">{{ $quiz->sessionStatusLabel() }}</span>
                            </div>
                            <h3 class="font-display text-lg font-semibold text-[#1E293B] mt-1">{{ $quiz->title }}</h3>
                            <p class="text-xs text-slate-500 mt-1 tabular-nums">
                                Token: <strong class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-900">{{ $quiz->token_code }}</strong> &middot;
                                {{ $quiz->questions_count }} soal &middot; {{ $quiz->attempts_count }} peserta &middot;
                                {{ $quiz->duration_minutes }} menit &middot; KKM {{ $quiz->passing_score }}
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <a href="{{ route('coach.quizzes.show', $quiz) }}" class="min-h-10 inline-flex items-center px-3.5 rounded-xl bg-[#1E293B] hover:bg-slate-800 text-white text-xs font-medium">
                                Kelola Soal
                            </a>
                            <a href="{{ route('coach.quizzes.monitor', $quiz) }}" class="min-h-10 inline-flex items-center gap-1.5 px-3.5 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-xs font-medium">
                                <x-icon name="monitor" class="w-3.5 h-3.5" />
                                <span>Live Monitor</span>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="bg-white rounded-2xl border border-slate-900/10 p-8 text-center text-sm text-slate-500">
                    Belum ada paket quiz.
                </div>
            @endforelse
        </section>
    </div>
</div>
@endsection
