@extends('layouts.app')

@section('title', $materi->title)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <nav aria-label="Breadcrumb" class="text-sm text-slate-500 flex items-center gap-2">
        <a href="{{ route('materials.index') }}" class="hover:text-[#1E293B] underline underline-offset-4">7 Materi Kepalangmerahan</a>
        <span aria-hidden="true">/</span>
        <span class="text-[#1E293B] font-medium">{{ $materi->material_code }}</span>
    </nav>

    <article class="bg-white rounded-2xl border border-slate-900/10 p-6 sm:p-8 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <span class="text-xs font-semibold uppercase tracking-wider text-[#B71C1C] tabular-nums">{{ $materi->material_code }} &middot; Materi {{ $materi->sort_order }}</span>
            @if(auth()->check() && auth()->user()->isPelatih())
                <a href="{{ route('coach.materials.edit', $materi) }}" class="min-h-10 inline-flex items-center gap-2 px-3.5 rounded-lg border border-slate-900/15 text-xs font-medium text-[#1E293B] hover:bg-slate-50">
                    <x-icon name="pencil" class="w-3.5 h-3.5" />
                    <span>Edit materi &amp; berkas</span>
                </a>
            @endif
        </div>

        <h1 class="font-display text-2xl sm:text-3xl font-semibold text-[#1E293B]">{{ $materi->title }}</h1>

        @if($materi->content)
            <p class="text-base text-slate-700 leading-relaxed">{{ $materi->content }}</p>
        @endif

        @if($materi->competencies->isNotEmpty())
            <div class="pt-4 border-t border-slate-900/10">
                <p class="text-xs font-medium text-slate-500 mb-2">Kompetensi praktik terkait</p>
                <div class="flex flex-wrap gap-2">
                    @foreach($materi->competencies as $komp)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#F8FAFC] border border-slate-900/10 text-xs font-medium text-[#1E293B]">
                            <span>{{ $komp->competency_name }}</span>
                            <span class="text-slate-500 tabular-nums">(KKM {{ $komp->standard_score }})</span>
                        </span>
                    @endforeach
                </div>
            </div>
        @endif
    </article>

    {{-- Sumber Berkas PDF & Google Drive --}}
    <section aria-labelledby="lampiran-heading" class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-4">
        <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-900/10">
            <h2 id="lampiran-heading" class="font-display text-lg font-semibold text-[#1E293B]">Berkas PDF &amp; Tautan Google Drive</h2>
            <span class="text-xs text-slate-500 tabular-nums">{{ $materi->attachments->count() }} sumber</span>
        </div>

        @if($materi->attachments->isNotEmpty())
            <ul class="divide-y divide-slate-900/10">
                @foreach($materi->attachments as $lamp)
                    @php $url = $lamp->resolvedUrl(); @endphp
                    <li class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                        <div class="min-w-0">
                            <span class="inline-block px-2 py-0.5 rounded bg-[#F8FAFC] border border-slate-900/10 text-xs font-medium text-[#1E293B] mr-2">{{ $lamp->fileTypeLabel() }}</span>
                            <span class="text-[#1E293B] font-medium">{{ $lamp->description ?: $lamp->file_path }}</span>
                        </div>
                        @if($url)
                            <div class="flex items-center gap-2 shrink-0">
                                <a
                                    href="{{ $url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="min-h-9 inline-flex items-center px-3.5 rounded-lg bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-xs font-medium rm-transition"
                                >
                                    {{ $lamp->actionLabel() }}
                                </a>
                                @if($lamp->isPdf())
                                    <a
                                        href="{{ $url }}"
                                        download
                                        class="min-h-9 inline-flex items-center px-3 rounded-lg border border-slate-900/15 hover:bg-slate-50 text-xs font-medium text-[#1E293B] rm-transition"
                                    >
                                        Unduh
                                    </a>
                                @endif
                            </div>
                        @else
                            <span class="text-xs text-slate-400">Tautan belum tersedia</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-sm text-slate-500">Belum ada file PDF atau tautan Google Drive untuk materi ini.</p>
        @endif
    </section>

    {{-- Daftar Sub-Materi (Self-Referencing parent_id) --}}
    @if($materi->children->isNotEmpty())
        <section aria-labelledby="sub-materi-heading" class="space-y-4">
            <h2 id="sub-materi-heading" class="font-display text-xl font-semibold text-[#1E293B]">Pokok bahasan ({{ $materi->children->count() }} bab)</h2>

            @foreach($materi->children as $sub)
                @php $isDone = in_array($sub->id, $completedSubIds, true); @endphp
                <article class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <h3 class="font-display text-lg font-semibold text-[#1E293B]">
                            <span class="text-slate-400 tabular-nums mr-1">Bab {{ $sub->sort_order }}.</span>
                            {{ $sub->title }}
                        </h3>

                        @if(auth()->check() && auth()->user()->isMurid())
                            <form action="{{ route('student.materials.progress', $sub) }}" method="POST">
                                @csrf
                                <button type="submit" class="min-h-10 inline-flex items-center gap-2 px-3.5 rounded-lg text-xs font-medium rm-transition {{ $isDone ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'border border-slate-900/15 text-slate-700 hover:bg-slate-50' }}">
                                    <x-icon name="check-circle" class="w-4 h-4" />
                                    <span>{{ $isDone ? 'Selesai dibaca' : 'Tandai selesai' }}</span>
                                </button>
                            </form>
                        @endif
                    </div>

                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed whitespace-pre-line">{{ $sub->content }}</p>
                </article>
            @endforeach
        </section>
    @endif
</div>
@endsection
