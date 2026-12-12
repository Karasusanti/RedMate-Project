@extends('layouts.app')

@section('title', '7 Materi')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    {{-- Editorial Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-[#EAE6DF]">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#C81E1E]">Palang Merah Remaja</p>
            <h1 class="font-display text-2xl sm:text-3xl font-medium text-[#262322] mt-1">7 Materi Kepalangmerahan</h1>
            <p class="text-sm text-[#6B6560] mt-1">Modul PDF dan tautan Google Drive siap dibaca.</p>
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
                    class="min-h-10 px-3 rounded-lg border border-[#EAE6DF] bg-white text-sm text-[#262322] w-48 sm:w-56"
                >
                <button type="submit" class="min-h-10 px-3.5 rounded-lg bg-[#262322] hover:bg-[#3A3533] text-white text-xs font-semibold rm-transition">Cari</button>
                @if(!empty($search))
                    <a href="{{ route('materials.index') }}" class="min-h-10 inline-flex items-center px-3 rounded-lg border border-[#EAE6DF] text-xs font-semibold text-[#6B6560] hover:bg-[#FAF8F5]">Reset</a>
                @endif
            </form>

            @auth
                @if(auth()->user()->isPelatih())
                    <a href="{{ route('coach.materials.index') }}" class="min-h-10 inline-flex items-center gap-2 px-4 rounded-lg bg-[#C81E1E] hover:bg-[#B91C1C] text-white text-xs font-semibold rm-transition">
                        <x-icon name="pencil" class="w-3.5 h-3.5" />
                        <span>Kelola</span>
                    </a>
                @endif
            @endauth
        </div>
    </div>

    {{-- Swiss Editorial List --}}
    <div class="bg-white rounded-2xl border border-[#EAE6DF] divide-y divide-[#EAE6DF]">
        @forelse($materis as $materi)
            @php
                $totalSub = $materi->children->count();
                $doneSub = $materi->children->whereIn('id', $completedSubIds)->count();
                $pct = $totalSub > 0 ? round(($doneSub / $totalSub) * 100) : 0;
                $primaryAttachment = $materi->attachments->first();
                $primaryUrl = $primaryAttachment?->resolvedUrl();
            @endphp
            <article class="p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5 hover:bg-[#FAF8F5] rm-transition">
                <div class="flex items-start gap-4 min-w-0">
                    <span class="w-10 h-10 rounded-lg bg-[#C81E1E]/10 text-[#C81E1E] font-display text-sm font-medium flex items-center justify-center shrink-0 tabular-nums">
                        {{ sprintf('%02d', $materi->sort_order) }}
                    </span>

                    <div class="min-w-0 space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-[#6B6560] tabular-nums">
                            <span class="font-semibold text-[#262322]">{{ $materi->material_code }}</span>
                            <span aria-hidden="true">&middot;</span>
                            <span>{{ $totalSub }} sub-bab</span>
                            @if($materi->attachments->isNotEmpty())
                                <span aria-hidden="true">&middot;</span>
                                <span>{{ $materi->attachments->count() }} berkas</span>
                            @endif
                        </div>

                        <h2 class="font-display text-lg font-medium text-[#262322]">
                            <a href="{{ route('materials.show', $materi) }}" class="hover:text-[#C81E1E] rm-transition">{{ $materi->title }}</a>
                        </h2>

                        @if($materi->content)
                            <p class="text-sm text-[#6B6560] line-clamp-2 max-w-2xl leading-relaxed">{{ $materi->content }}</p>
                        @endif

                        @if(auth()->check() && auth()->user()->isMurid() && $totalSub > 0)
                            <div class="pt-1 max-w-xs">
                                <div class="flex items-center justify-between text-[11px] text-[#6B6560] mb-1">
                                    <span>Progres baca</span>
                                    <span class="font-medium tabular-nums">{{ $doneSub }}/{{ $totalSub }} ({{ $pct }}%)</span>
                                </div>
                                <div class="w-full h-1.5 rounded-full bg-[#FAF8F5] border border-[#EAE6DF] overflow-hidden">
                                    <div class="h-full bg-[#C81E1E] rounded-full" style="width: {{ $pct }}%"></div>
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
                            class="min-h-10 inline-flex items-center gap-2 px-3.5 rounded-lg border border-[#C81E1E]/25 bg-[#C81E1E]/5 hover:bg-[#C81E1E]/10 text-xs font-semibold text-[#C81E1E] rm-transition"
                        >
                            <span>{{ $primaryAttachment->actionLabel() }}</span>
                        </a>
                    @endif

                    <a href="{{ route('materials.show', $materi) }}" class="min-h-10 inline-flex items-center gap-2 px-4 rounded-lg border border-[#EAE6DF] bg-white hover:bg-[#FAF8F5] text-xs font-semibold text-[#262322] rm-transition">
                        <span>Detail</span>
                        <x-icon name="arrow-right" class="w-3.5 h-3.5 text-[#6B6560]" />
                    </a>
                </div>
            </article>
        @empty
            <div class="p-8 text-center text-sm text-[#6B6560]">
                Belum ada materi yang sesuai.
            </div>
        @endforelse
    </div>
</div>
@endsection
