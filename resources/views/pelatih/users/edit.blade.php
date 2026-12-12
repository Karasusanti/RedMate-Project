@extends('layouts.app')

@section('title', 'Edit Pengguna: ' . $user->username)

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <a href="{{ route('coach.users.index') }}" class="text-sm text-[#6B6560] hover:text-[#262322] underline underline-offset-4">Kembali</a>
        <h1 class="font-display text-2xl font-medium text-[#262322] mt-2">Edit Akun: {{ $user->username }}</h1>
    </div>

    <form action="{{ route('coach.users.update', $user) }}" method="POST" class="bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="username" class="block text-sm font-semibold text-[#262322] mb-1">Username <span class="text-[#C81E1E]">*</span></label>
                <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required minlength="4" maxlength="100" class="w-full min-h-11 px-3.5 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
            </div>
            <div>
                <label for="email" class="block text-sm font-semibold text-[#262322] mb-1">Email <span class="text-[#C81E1E]">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="150" class="w-full min-h-11 px-3.5 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="role" class="block text-sm font-semibold text-[#262322] mb-1">Peran <span class="text-[#C81E1E]">*</span></label>
                <select id="role" name="role" required class="w-full min-h-11 px-3 rounded-xl border border-[#EAE6DF] text-sm text-[#262322] bg-white">
                    <option value="murid" @selected(old('role', $user->role) === 'murid')>Murid</option>
                    <option value="pelatih" @selected(old('role', $user->role) === 'pelatih')>Pelatih</option>
                    <option value="guest" @selected(old('role', $user->role) === 'guest')>Tamu (Guest)</option>
                </select>
            </div>
            <div>
                <label for="grade_class" class="block text-sm font-semibold text-[#262322] mb-1">Jenjang / Kelas</label>
                <input type="text" id="grade_class" name="grade_class" value="{{ old('grade_class', $user->grade_class) }}" maxlength="50" class="w-full min-h-11 px-3.5 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
            </div>
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-[#262322] mb-1">Kata sandi baru (opsional)</label>
            <input type="password" id="password" name="password" minlength="8" maxlength="32" placeholder="Kosongkan jika tidak diubah" class="w-full min-h-11 px-3.5 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $user->is_active)) class="w-4 h-4 accent-[#C81E1E] rounded">
            <label for="is_active" class="text-sm text-[#262322]">Akun aktif</label>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('coach.users.index') }}" class="min-h-11 inline-flex items-center px-4 rounded-xl border border-[#EAE6DF] text-sm font-semibold text-[#6B6560] hover:bg-[#FAF8F5]">Batal</a>
            <button type="submit" class="min-h-11 px-5 rounded-xl bg-[#C81E1E] hover:bg-[#B91C1C] text-white text-sm font-semibold rm-transition rm-btn">Simpan</button>
        </div>
    </form>
</div>
@endsection
