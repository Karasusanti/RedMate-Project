@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="pb-6 border-b border-[#EAE6DF]">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#C81E1E]">Palang Merah Remaja</p>
        <h1 class="font-display text-2xl sm:text-3xl font-medium text-[#262322] mt-1">Akun &amp; Peran</h1>
        <p class="text-sm text-[#6B6560] mt-1">Kelola akun pelatih, murid, dan tamu.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Form Tambah Pengguna --}}
        <section aria-labelledby="tambah-user-heading" class="lg:col-span-4 bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-4 h-fit">
            <h2 id="tambah-user-heading" class="font-display text-lg font-medium text-[#262322]">Tambah akun</h2>

            <form action="{{ route('coach.users.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="username" class="block text-sm font-semibold text-[#262322] mb-1">Username <span class="text-[#C81E1E]">*</span></label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" required minlength="4" maxlength="100" placeholder="contoh: anggota01" class="w-full min-h-11 px-3.5 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-[#262322] mb-1">Email <span class="text-[#C81E1E]">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="150" placeholder="nama@sekolah.sch.id" class="w-full min-h-11 px-3.5 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="role" class="block text-sm font-semibold text-[#262322] mb-1">Peran <span class="text-[#C81E1E]">*</span></label>
                        <select id="role" name="role" required class="w-full min-h-11 px-3 rounded-xl border border-[#EAE6DF] text-sm text-[#262322] bg-white">
                            <option value="murid" @selected(old('role', 'murid') === 'murid')>Murid</option>
                            <option value="pelatih" @selected(old('role') === 'pelatih')>Pelatih</option>
                            <option value="guest" @selected(old('role') === 'guest')>Tamu (Guest)</option>
                        </select>
                    </div>
                    <div>
                        <label for="grade_class" class="block text-sm font-semibold text-[#262322] mb-1">Jenjang / Kelas</label>
                        <input type="text" id="grade_class" name="grade_class" value="{{ old('grade_class') }}" maxlength="50" placeholder="Contoh: VIII-A / XI-1" class="w-full min-h-11 px-3 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-[#262322] mb-1">Kata sandi <span class="text-[#C81E1E]">*</span></label>
                    <input type="password" id="password" name="password" required minlength="8" maxlength="32" class="w-full min-h-11 px-3.5 rounded-xl border border-[#EAE6DF] text-sm text-[#262322]">
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" id="is_active" name="is_active" value="1" checked class="w-4 h-4 accent-[#C81E1E] rounded">
                    <label for="is_active" class="text-sm text-[#262322]">Akun aktif</label>
                </div>

                <button type="submit" class="w-full min-h-12 rounded-xl bg-[#C81E1E] hover:bg-[#B91C1C] text-white text-sm font-semibold rm-transition rm-btn">
                    Simpan Pengguna
                </button>
            </form>
        </section>

        {{-- Daftar Pengguna + Filter + SoftDeletes Restore --}}
        <div class="lg:col-span-8 space-y-6">
            <section aria-labelledby="daftar-user-heading" class="bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-4">
                <search>
                    <form method="GET" action="{{ route('coach.users.index') }}" class="flex flex-wrap items-end gap-3 pb-4 border-b border-[#EAE6DF]">
                        <div>
                            <label for="filter-q" class="block text-xs text-[#6B6560] mb-1">Cari username / email</label>
                            <input type="search" id="filter-q" name="q" value="{{ $search }}" placeholder="Kata kunci..." class="min-h-10 px-3 rounded-lg border border-[#EAE6DF] text-xs text-[#262322] bg-white w-44">
                        </div>
                        <div>
                            <label for="filter-role" class="block text-xs text-[#6B6560] mb-1">Peran</label>
                            <select id="filter-role" name="role" class="min-h-10 px-3 rounded-lg border border-[#EAE6DF] text-xs text-[#262322] bg-white">
                                <option value="">Semua peran</option>
                                <option value="pelatih" @selected($role === 'pelatih')>Pelatih</option>
                                <option value="murid" @selected($role === 'murid')>Murid</option>
                                <option value="guest" @selected($role === 'guest')>Tamu</option>
                            </select>
                        </div>
                        <div>
                            <label for="filter-status" class="block text-xs text-[#6B6560] mb-1">Status</label>
                            <select id="filter-status" name="status" class="min-h-10 px-3 rounded-lg border border-[#EAE6DF] text-xs text-[#262322] bg-white">
                                <option value="">Semua</option>
                                <option value="active" @selected($status === 'active')>Aktif</option>
                                <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                            </select>
                        </div>
                        <button type="submit" class="min-h-10 px-4 rounded-lg bg-[#262322] hover:bg-[#3A3533] text-white text-xs font-semibold">Terapkan</button>
                        @if($search !== '' || $role !== '' || $status)
                            <a href="{{ route('coach.users.index') }}" class="min-h-10 inline-flex items-center px-3 rounded-lg border border-[#EAE6DF] text-xs font-semibold text-[#6B6560] hover:bg-[#FAF8F5]">Reset</a>
                        @endif
                    </form>
                </search>

                <div tabindex="0" role="region" aria-labelledby="daftar-user-heading" class="table-wrapper">
                    <table class="w-full text-left border-collapse text-sm">
                        <caption id="daftar-user-heading" class="text-left font-display text-lg font-medium text-[#262322] pb-3">Daftar akun ({{ $users->count() }})</caption>
                        <thead>
                            <tr class="border-b border-[#EAE6DF] text-xs text-[#6B6560]">
                                <th scope="col" class="py-3 pr-4 font-semibold">Pengguna</th>
                                <th scope="col" class="py-3 pr-4 font-semibold">Peran</th>
                                <th scope="col" class="py-3 pr-4 font-semibold">Jenjang / Kelas</th>
                                <th scope="col" class="py-3 pr-4 font-semibold">Status</th>
                                <th scope="col" class="py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EAE6DF]">
                            @forelse($users as $row)
                                <tr>
                                    <th scope="row" class="py-3 pr-4 font-medium text-[#262322]">
                                        <p>{{ $row->username }}</p>
                                        <p class="text-xs font-normal text-[#6B6560]">{{ $row->email }}</p>
                                    </th>
                                    <td class="py-3 pr-4 capitalize text-[#262322]">{{ $row->role }}</td>
                                    <td class="py-3 pr-4 text-[#6B6560]">{{ $row->grade_class ?? '-' }}</td>
                                    <td class="py-3 pr-4">
                                        <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold {{ $row->is_active ? 'bg-emerald-50 text-emerald-800' : 'bg-[#FAF8F5] text-[#6B6560] border border-[#EAE6DF]' }}">
                                            {{ $row->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('coach.users.edit', $row) }}" class="px-2.5 py-1.5 rounded-lg border border-[#EAE6DF] text-xs font-semibold text-[#262322] hover:bg-[#FAF8F5]">Edit</a>
                                            @if($row->id !== auth()->id())
                                                <button
                                                    type="button"
                                                    data-confirm-delete
                                                    data-action="{{ route('coach.users.destroy', $row) }}"
                                                    data-label="akun {{ $row->username }}"
                                                    class="px-2.5 py-1.5 rounded-lg border border-[#C81E1E]/25 text-xs font-semibold text-[#C81E1E] hover:bg-[#C81E1E]/5"
                                                >
                                                    Hapus
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-[#6B6560]">Tidak ada akun yang sesuai.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            @if($trashedUsers->isNotEmpty())
                <section aria-labelledby="restore-user-heading" class="bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-3">
                    <h2 id="restore-user-heading" class="font-display text-base font-medium text-[#262322]">Akun terhapus</h2>
                    <ul class="divide-y divide-[#EAE6DF]">
                        @foreach($trashedUsers as $tr)
                            <li class="py-2.5 flex items-center justify-between gap-4 text-sm">
                                <div>
                                    <p class="font-medium text-[#262322]">{{ $tr->username }} ({{ $tr->email }})</p>
                                    <p class="text-xs text-[#6B6560] tabular-nums">Peran: {{ ucfirst($tr->role) }} &middot; Dihapus {{ $tr->deleted_at->format('d M Y') }}</p>
                                </div>
                                <form action="{{ route('coach.users.restore', $tr->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="min-h-9 inline-flex items-center gap-1.5 px-3 rounded-lg border border-[#EAE6DF] text-xs font-semibold text-[#262322] hover:bg-[#FAF8F5]">
                                        <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                                        <span>Pulihkan</span>
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    </div>
</div>
@endsection
