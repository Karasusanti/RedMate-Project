@extends('layouts.app')

@section('title', 'Daftar Murid')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
        <div class="order-2 lg:order-1 flex items-center justify-center">
            <x-auth-phone-animation />
        </div>

        <div class="order-1 lg:order-2 bg-white rounded-2xl border border-[#EAE6DF] shadow-sm p-6 sm:p-8">
        <div class="mb-6">
            <h1 class="font-display text-2xl font-medium text-[#262322]">Daftar Anggota PMR</h1>
            <p class="text-sm text-[#6B6560] mt-1">Buat akun anggota PMR.</p>
        </div>

        <form action="{{ route('register.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="username" class="block text-sm font-semibold text-[#262322] mb-1.5">
                        Username <span class="text-[#C81E1E]" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        autocorrect="off"
                        autocapitalize="none"
                        spellcheck="false"
                        minlength="4"
                        maxlength="100"
                        required
                        aria-describedby="username-help @error('username') username-error @enderror"
                        @error('username') aria-invalid="true" @enderror
                        class="w-full min-h-12 px-3.5 rounded-xl border {{ $errors->has('username') ? 'border-[#C81E1E]' : 'border-[#EAE6DF]' }} text-base text-[#262322]"
                        placeholder="nadia01"
                    >
                    <p id="username-help" class="mt-1 text-xs text-[#6B6560]">Min. 4 huruf, angka, atau _</p>
                    @error('username')
                        <p id="username-error" class="mt-1 text-xs text-[#C81E1E]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="reg-email" class="block text-sm font-semibold text-[#262322] mb-1.5">
                        Email <span class="text-[#C81E1E]" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="email"
                        id="reg-email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        autocorrect="off"
                        autocapitalize="none"
                        spellcheck="false"
                        maxlength="150"
                        required
                        @error('email') aria-invalid="true" aria-describedby="reg-email-error" @enderror
                        class="w-full min-h-12 px-3.5 rounded-xl border {{ $errors->has('email') ? 'border-[#C81E1E]' : 'border-[#EAE6DF]' }} text-base text-[#262322]"
                        placeholder="nadia@sekolah.sch.id"
                    >
                    @error('email')
                        <p id="reg-email-error" class="mt-1.5 text-xs text-[#C81E1E]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="grade_class" class="block text-sm font-semibold text-[#262322] mb-1.5">Kelas / Rombel</label>
                <input
                    type="text"
                    id="grade_class"
                    name="grade_class"
                    value="{{ old('grade_class') }}"
                    maxlength="50"
                    class="w-full min-h-12 px-3.5 rounded-xl border border-[#EAE6DF] text-base text-[#262322]"
                    placeholder="Contoh: VIII-A / XI-1"
                >
                @error('grade_class')
                    <p class="mt-1 text-xs text-[#C81E1E]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="reg-password" class="block text-sm font-semibold text-[#262322] mb-1.5">
                    Kata sandi <span class="text-[#C81E1E]" aria-hidden="true">*</span>
                </label>
                <div class="relative">
                    <input
                        type="password"
                        id="reg-password"
                        name="password"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="32"
                        required
                        aria-describedby="reg-password-help @error('password') reg-password-error @enderror"
                        @error('password') aria-invalid="true" @enderror
                        class="w-full min-h-12 pl-3.5 pr-20 rounded-xl border {{ $errors->has('password') ? 'border-[#C81E1E]' : 'border-[#EAE6DF]' }} text-base text-[#262322]"
                    >
                    <button
                        type="button"
                        data-toggle-password="reg-password"
                        aria-pressed="false"
                        aria-label="Tampilkan kata sandi"
                        class="absolute right-2 top-1/2 -translate-y-1/2 min-h-9 px-2.5 rounded-lg text-xs font-medium text-[#6B6560] hover:bg-[#FAF8F5]"
                    >
                        <span data-eye-open>Lihat</span>
                        <span data-eye-closed class="hidden">Tutup</span>
                    </button>
                </div>
                <p id="reg-password-help" class="mt-1 text-xs text-[#6B6560]">Min. 8 karakter</p>
                @error('password')
                    <p id="reg-password-error" class="mt-1 text-xs text-[#C81E1E]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-[#262322] mb-1.5">
                    Konfirmasi kata sandi <span class="text-[#C81E1E]" aria-hidden="true">*</span>
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    minlength="8"
                    required
                    class="w-full min-h-12 px-3.5 rounded-xl border border-[#EAE6DF] text-base text-[#262322]"
                >
            </div>

            <button type="submit" class="w-full min-h-12 rounded-xl bg-[#C81E1E] hover:bg-[#B91C1C] text-white font-semibold text-sm rm-transition rm-btn">
                Daftar
            </button>
        </form>

        <p class="text-sm text-[#6B6560] text-center mt-6 pt-5 border-t border-[#EAE6DF]">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-[#C81E1E] hover:underline">Masuk</a>
        </p>
        </div>
    </div>
</div>
@endsection
