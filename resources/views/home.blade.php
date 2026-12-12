@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-16">
    {{-- Asymmetric Hero Split --}}
    <section aria-labelledby="hero-heading" class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center pb-12 border-b border-slate-900/10">
        <div class="lg:col-span-6 space-y-6">
            <p class="text-sm font-medium text-[#B71C1C]">Palang Merah Remaja &middot; Mula, Madya, Wira</p>
            <h1 id="hero-heading" class="font-display text-3xl sm:text-4xl lg:text-5xl font-semibold tracking-tight text-[#1E293B] leading-[1.12]">
                Pembelajaran kepalangmerahan dan manajemen latihan dalam satu tempat
            </h1>
            <p class="text-base sm:text-lg text-slate-600 max-w-xl leading-relaxed">
                Baca 7 materi standar PMI, kerjakan Quiz dengan token sesi, pantau jadwal piket UKS/upacara, serta lihat rekap absensi dan nilai praktik anggota.
            </p>
            <div class="flex flex-wrap items-center gap-3 pt-2">
                <a href="{{ route('materials.index') }}" class="min-h-12 inline-flex items-center gap-2 px-6 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white font-medium text-sm rm-transition rm-btn rm-heartbeat">
                    <span>Pelajari Materi</span>
                    <x-icon name="arrow-right" class="w-4 h-4" />
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="min-h-12 inline-flex items-center px-5 rounded-xl border border-slate-900/15 bg-white hover:bg-slate-50 text-[#1E293B] font-medium text-sm rm-transition">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="min-h-12 inline-flex items-center px-5 rounded-xl bg-[#FBC02D] hover:bg-[#F9A825] text-[#1E293B] font-medium text-sm rm-transition rm-btn">
                        Bergabung
                    </a>
                @endauth
            </div>

            <dl class="grid grid-cols-3 gap-4 pt-6 border-t border-slate-900/10 max-w-lg">
                <div>
                    <dt class="text-xs text-slate-500">Kurikulum baku</dt>
                    <dd class="font-display text-2xl font-semibold text-[#1E293B] tabular-nums mt-1">{{ $stats['total_materi'] }} Materi</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Anggota aktif</dt>
                    <dd class="font-display text-2xl font-semibold text-[#1E293B] tabular-nums mt-1">{{ $stats['total_murid'] }} Murid</dd>
                </div>
                <div>
                    <dt class="text-xs text-slate-500">Ujian berlangsung</dt>
                    <dd class="font-display text-2xl font-semibold text-[#B71C1C] tabular-nums mt-1">{{ $stats['sesi_quiz_aktif'] }} Sesi</dd>
                </div>
            </dl>
        </div>

        {{-- Interactive Heartbeat Widget --}}
        <div class="lg:col-span-6">
            <x-dashboard-heartbeat-widget
                title="Simulasi Detak & Kesiapan Unit PMR"
                subtitle="Klik untuk menguji respon cepat & ritme ECG"
            />
        </div>
    </section>

    {{-- Alur Peran Ringkas --}}
    <section aria-labelledby="roles-heading" class="pt-12">
        <div class="mb-6">
            <h2 id="roles-heading" class="font-display text-xl font-semibold text-[#1E293B]">Alur penggunaan per peran</h2>
            <p class="text-sm text-slate-600 mt-1">Hak akses terpisah agar pembelajaran dan administrasi unit berjalan tertib</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <article class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-red-50 text-[#B71C1C] flex items-center justify-center">
                    <x-icon name="clipboard" />
                </div>
                <h3 class="font-display text-base font-semibold text-[#1E293B]">Pelatih PMR</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Mengelola 7 materi kepalangmerahan, membuat bank soal dan token Quiz, menjadwalkan piket UKS &amp; upacara, serta mencatat absensi dan penilaian praktik.
                </p>
            </article>

            <article class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-800 flex items-center justify-center">
                    <x-icon name="award" />
                </div>
                <h3 class="font-display text-base font-semibold text-[#1E293B]">Murid Anggota</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Mendaftar mandiri, melacak progres baca tiap bab materi, mengerjakan Quiz dengan kode token sesi, serta melihat jadwal piket, absensi, dan nilai praktik.
                </p>
            </article>

            <article class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-3">
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                    <x-icon name="book" />
                </div>
                <h3 class="font-display text-base font-semibold text-[#1E293B]">Tamu (Read-only)</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Membaca seluruh 7 materi dasar kepalangmerahan sebagai referensi terbuka tanpa akses ke ujian, jadwal piket, absensi, maupun penilaian anggota.
                </p>
            </article>
        </div>
    </section>

</div>
@endsection
