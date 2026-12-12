@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
        <div class="order-2 lg:order-1 flex items-center justify-center">
            <x-auth-phone-animation />
        </div>

        <div class="order-1 lg:order-2 bg-white rounded-2xl border border-[#EAE6DF] shadow-sm p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="font-display text-2xl font-medium text-[#262322]">Masuk ke RedMate</h1>
            <p class="text-sm text-[#6B6560] mt-1">Masuk dengan email atau username.</p>
        </div>

        <form action="{{ route('login.store') }}" method="POST" class="space-y-5" novalidate>
            @csrf

            <div>
                <label for="login-email" class="block text-sm font-semibold text-[#262322] mb-1.5">
                    Email atau username <span class="text-[#C81E1E]" aria-hidden="true">*</span>
                </label>
                <input
                    type="text"
                    id="login-email"
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    autocorrect="off"
                    autocapitalize="none"
                    spellcheck="false"
                    enterkeyhint="next"
                    required
                    @error('email') aria-invalid="true" aria-describedby="login-email-error" @enderror
                    class="w-full min-h-12 px-3.5 rounded-xl border {{ $errors->has('email') ? 'border-[#C81E1E]' : 'border-[#EAE6DF]' }} bg-white text-base text-[#262322] placeholder:text-[#6B6560]/60"
                    placeholder="pelatih@redmate.sch.id"
                >
                @error('email')
                    <p id="login-email-error" class="mt-1.5 text-xs text-[#C81E1E]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="login-password" class="block text-sm font-semibold text-[#262322] mb-1.5">
                    Kata sandi <span class="text-[#C81E1E]" aria-hidden="true">*</span>
                </label>
                <div class="relative">
                    <input
                        type="password"
                        id="login-password"
                        name="password"
                        autocomplete="current-password"
                        enterkeyhint="done"
                        required
                        @error('password') aria-invalid="true" aria-describedby="login-password-error" @enderror
                        class="w-full min-h-12 pl-3.5 pr-24 rounded-xl border {{ $errors->has('password') ? 'border-[#C81E1E]' : 'border-[#EAE6DF]' }} bg-white text-base text-[#262322]"
                    >
                    <button
                        type="button"
                        data-toggle-password="login-password"
                        aria-pressed="false"
                        aria-label="Tampilkan kata sandi"
                        class="absolute right-2 top-1/2 -translate-y-1/2 min-h-9 px-2.5 rounded-lg text-xs font-medium text-[#6B6560] hover:bg-[#FAF8F5] rm-transition"
                    >
                        <span data-eye-open>Lihat</span>
                        <span data-eye-closed class="hidden">Tutup</span>
                    </button>
                </div>
                @error('password')
                    <p id="login-password-error" class="mt-1.5 text-xs text-[#C81E1E]">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" id="remember" name="remember" value="1" class="w-4 h-4 accent-[#C81E1E] rounded">
                <label for="remember" class="text-sm text-[#6B6560]">Tetap masuk</label>
            </div>

            <button type="submit" class="w-full min-h-12 rounded-xl bg-[#C81E1E] hover:bg-[#B91C1C] text-white font-semibold text-sm rm-transition rm-btn">
                Masuk
            </button>
        </form>

        <p class="text-sm text-[#6B6560] text-center mt-6 pt-5 border-t border-[#EAE6DF]">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-[#C81E1E] hover:underline">Daftar</a>
        </p>
        </div>
    </div>
</div>
@endsection
