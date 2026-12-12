@extends('layouts.app')

@section('title', '7 Materi')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    {{-- Editorial Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-slate-900/10">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#B71C1C]">Kurikulum Lintas Jenjang (SD &middot; SMP &middot; SMA/SMK)</p>
            <h1 class="font-display text-2xl sm:text-3xl font-semibold text-[#1E293B] mt-1">7 Materi Kepalangmerahan</h1>
            <p class="text-sm text-slate-600 mt-1">Akses modul PDF dan tautan Google Drive untuk pembelajaran terstruktur</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <form method="GET" action="{{ route('materials.index') }}" class="flex items-center gap-2">
                <label for="search-materi" class="visually-hidden">Cari materi</label>
                <input
                    type="search"
                    id="search-materi"
                    name="q"
                    value="{{ $search ?? '' }}"
                    placeholder="Cari kode atau judul..."
                    class="min-h-10 px-3 rounded-lg border border-slate-300 bg-white text-sm text-[#1E293B] w-48 sm:w-56"
                >
                <button type="submit" class="min-h-10 px-3.5 rounded-lg bg-[#1E293B] text-white text-xs font-medium rm-transition">Cari</button>
                @if(!empty($search))
                    <a href="{{ route('materials.index') }}" class="min-h-10 inline-flex items-center px-3 rounded-lg border border-slate-900/15 text-xs text-slate-700 hover:bg-slate-50">Reset</a>
                @endif
            </form>

            @auth
                @if(auth()->user()->isPelatih())
                    <a href="{{ route('coach.materials.index') }}" class="min-h-10 inline-flex items-center gap-2 px-4 rounded-lg bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-xs font-medium rm-transition">
                        <x-icon name="pencil" class="w-3.5 h-3.5" />
                        <span>Kelola Materi</span>
                    </a>
                @endif
            @endauth
        </div>
    </div>

    {{-- Swiss Editorial List (No uniform 3-card AI slop) --}}
    <div class="bg-white rounded-2xl border border-slate-900/10 divide-y divide-slate-900/10">
        @forelse($materis as $materi)
            @php
                $totalSub = $materi->children->count();
                $doneSub = $materi->children->whereIn('id', $completedSubIds)->count();
                $pct = $totalSub > 0 ? round(($doneSub / $totalSub) * 100) : 0;
                $primaryAttachment = $materi->attachments->first();
                $primaryUrl = $primaryAttachment?->resolvedUrl();
            @endphp
            <article class="p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5 hover:bg-[#F8FAFC]/60 rm-transition">
                <div class="flex items-start gap-4 min-w-0">
                    <span class="w-10 h-10 rounded-lg bg-red-50 text-[#B71C1C] font-display text-sm font-semibold flex items-center justify-center shrink-0 tabular-nums">
                        {{ sprintf('%02d', $materi->sort_order) }}
                    </span>

                    <div class="min-w-0 space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 tabular-nums">
                            <span class="font-semibold text-[#1E293B]">{{ $materi->material_code }}</span>
                            <span aria-hidden="true">&middot;</span>
                            <span>{{ $totalSub }} sub-bab</span>
                            @if($materi->attachments->isNotEmpty())
                                <span aria-hidden="true">&middot;</span>
                                <span>{{ $materi->attachments->count() }} berkas</span>
                            @endif
                        </div>

                        <h2 class="font-display text-lg font-semibold text-[#1E293B]">
                            <a href="{{ route('materials.show', $materi) }}" class="hover:text-[#D32F2F] rm-transition">{{ $materi->title }}</a>
                        </h2>

                        @if($materi->content)
                            <p class="text-sm text-slate-600 line-clamp-2 max-w-2xl leading-relaxed">{{ $materi->content }}</p>
                        @endif

                        @if(auth()->check() && auth()->user()->isMurid() && $totalSub > 0)
                            <div class="pt-1 max-w-xs">
                                <div class="flex items-center justify-between text-[11px] text-slate-500 mb-1">
                                    <span>Progres baca</span>
                                    <span class="font-medium tabular-nums">{{ $doneSub }}/{{ $totalSub }} ({{ $pct }}%)</span>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full bg-[#D32F2F] rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0 pl-14 lg:pl-0">
                    @if($primaryAttachment && $primaryUrl)
                        <a
                            href="{{ $primaryUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="min-h-10 inline-flex items-center gap-2 px-3.5 rounded-lg border border-[#D32F2F]/30 bg-red-50/50 hover:bg-red-50 text-xs font-medium text-[#B71C1C] rm-transition"
                        >
                            <span>{{ $primaryAttachment->actionLabel() }}</span>
                        </a>
                    @endif

                    <a href="{{ route('materials.show', $materi) }}" class="min-h-10 inline-flex items-center gap-2 px-4 rounded-lg border border-slate-900/15 bg-white hover:bg-slate-50 text-xs font-medium text-[#1E293B] rm-transition">
                        <span>Detail materi</span>
                        <x-icon name="arrow-right" class="w-3.5 h-3.5 text-slate-500" />
                    </a>
                </div>
            </article>
        @empty
            <div class="p-8 text-center text-sm text-slate-500">
                Tidak ada materi yang sesuai dengan pencarian Anda.
            </div>
        @endforelse
    </div>
</div>
@endsection
