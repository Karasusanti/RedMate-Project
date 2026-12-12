@extends('layouts.app')

@section('title', 'Edit Pengguna: ' . $user->username)

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <a href="{{ route('coach.users.index') }}" class="text-sm text-slate-600 hover:text-[#1E293B] underline underline-offset-4">Kembali ke Manajemen Pengguna</a>
        <h1 class="font-display text-2xl font-semibold text-[#1E293B] mt-2">Edit Akun: {{ $user->username }}</h1>
    </div>

    <form action="{{ route('coach.users.update', $user) }}" method="POST" class="bg-white rounded-2xl border border-slate-900/10 p-6 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="username" class="block text-sm font-medium text-[#1E293B] mb-1">Username <span class="text-[#B71C1C]">*</span></label>
                <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required minlength="4" maxlength="100" class="w-full min-h-11 px-3.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-[#1E293B] mb-1">Email <span class="text-[#B71C1C]">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="150" class="w-full min-h-11 px-3.5 rounded-xl border border-slate-300 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="role" class="block text-sm font-medium text-[#1E293B] mb-1">Peran <span class="text-[#B71C1C]">*</span></label>
                <select id="role" name="role" required class="w-full min-h-11 px-3 rounded-xl border border-slate-300 text-sm bg-white">
                    <option value="murid" @selected(old('role', $user->role) === 'murid')>Murid</option>
                    <option value="pelatih" @selected(old('role', $user->role) === 'pelatih')>Pelatih</option>
                    <option value="guest" @selected(old('role', $user->role) === 'guest')>Tamu (Guest)</option>
                </select>
            </div>
            <div>
                <label for="grade_class" class="block text-sm font-medium text-[#1E293B] mb-1">Jenjang / Kelas</label>
                <input type="text" id="grade_class" name="grade_class" value="{{ old('grade_class', $user->grade_class) }}" maxlength="50" class="w-full min-h-11 px-3.5 rounded-xl border border-slate-300 text-sm">
            </div>
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-[#1E293B] mb-1">Kata sandi baru (opsional)</label>
            <input type="password" id="password" name="password" minlength="8" maxlength="32" placeholder="Kosongkan jika tidak ingin mengubah kata sandi" class="w-full min-h-11 px-3.5 rounded-xl border border-slate-300 text-sm">
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $user->is_active)) class="w-4 h-4 accent-[#D32F2F] rounded">
            <label for="is_active" class="text-sm text-slate-700">Akun aktif</label>
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('coach.users.index') }}" class="min-h-11 inline-flex items-center px-4 rounded-xl border border-slate-900/15 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="min-h-11 px-5 rounded-xl bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-sm font-medium rm-transition rm-btn">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
