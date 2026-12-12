@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16">
    {{-- Asymmetric Hero Split --}}
    <section aria-labelledby="hero-heading" class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center pb-12 border-b border-[#EAE6DF]">
        <div class="lg:col-span-6 space-y-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#C81E1E]">Palang Merah Remaja &middot; Mula, Madya, Wira</p>
            <h1 id="hero-heading" class="font-display text-3xl sm:text-4xl lg:text-5xl font-medium text-[#262322] leading-[1.15]">
                Pembelajaran kepalangmerahan dan manajemen latihan dalam satu tempat
            </h1>
            <p class="text-base sm:text-lg text-[#6B6560] max-w-xl leading-relaxed">
                Tujuh materi inti PMR, kuis bertoken, jadwal piket, absensi, dan nilai praktik dalam satu ruang kerja.
            </p>
            <div class="flex flex-wrap items-center gap-3 pt-2">
                <a href="{{ route('materials.index') }}" class="min-h-12 inline-flex items-center gap-2 px-6 rounded-xl bg-[#C81E1E] hover:bg-[#B91C1C] text-white font-semibold text-sm rm-transition rm-btn rm-heartbeat">
                    <span>Pelajari Materi</span>
                    <x-icon name="arrow-right" class="w-4 h-4" />
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="min-h-12 inline-flex items-center px-5 rounded-xl border border-[#EAE6DF] bg-white hover:bg-[#FAF8F5] text-[#262322] font-semibold text-sm rm-transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="min-h-12 inline-flex items-center px-5 rounded-xl bg-[#FBC02D] hover:bg-[#F9A825] text-[#262322] font-semibold text-sm rm-transition rm-btn">
                        Daftar Anggota
                    </a>
                @endauth
            </div>

            <dl class="grid grid-cols-3 gap-4 pt-6 border-t border-[#EAE6DF] max-w-lg">
                <div>
                    <dt class="text-xs text-[#6B6560]">Materi inti</dt>
                    <dd class="font-display text-2xl font-medium text-[#262322] tabular-nums mt-1">{{ $stats['total_materi'] }} Materi</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#6B6560]">Anggota aktif</dt>
                    <dd class="font-display text-2xl font-medium text-[#262322] tabular-nums mt-1">{{ $stats['total_murid'] }} Murid</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#6B6560]">Quiz aktif</dt>
                    <dd class="font-display text-2xl font-medium text-[#C81E1E] tabular-nums mt-1">{{ $stats['sesi_quiz_aktif'] }} Sesi</dd>
                </div>
            </dl>
        </div>

        {{-- Interactive Heartbeat Widget --}}
        <div class="lg:col-span-6">
            <x-dashboard-heartbeat-widget />
        </div>
    </section>

    {{-- Alur Peran Ringkas --}}
    <section aria-labelledby="roles-heading" class="pt-12">
        <div class="mb-6">
            <h2 id="roles-heading" class="font-display text-2xl font-medium text-[#262322]">Alur penggunaan per peran</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <article class="bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#C81E1E]/[0.08] text-[#C81E1E] flex items-center justify-center">
                    <x-icon name="clipboard" />
                </div>
                <h3 class="font-display text-lg font-medium text-[#262322]">Pelatih</h3>
                <p class="text-sm text-[#6B6560] leading-relaxed">
                    Mengelola materi, membuat soal dan token kuis, menyusun jadwal piket, serta mencatat absensi dan nilai praktik.
                </p>
            </article>

            <article class="bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-800 flex items-center justify-center">
                    <x-icon name="award" />
                </div>
                <h3 class="font-display text-lg font-medium text-[#262322]">Murid</h3>
                <p class="text-sm text-[#6B6560] leading-relaxed">
                    Membaca materi, mencatat progres bab, mengikuti kuis bertoken, serta memantau piket, absensi, dan nilai.
                </p>
            </article>

            <article class="bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-[#FAF8F5] border border-[#EAE6DF] text-[#6B6560] flex items-center justify-center">
                    <x-icon name="book" />
                </div>
                <h3 class="font-display text-lg font-medium text-[#262322]">Tamu</h3>
                <p class="text-sm text-[#6B6560] leading-relaxed">
                    Membaca 7 materi dasar kepalangmerahan dan lampirannya secara terbuka.
                </p>
            </article>
        </div>
    </section>

</div>
@endsection
