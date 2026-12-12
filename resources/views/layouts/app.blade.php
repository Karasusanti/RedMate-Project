<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RedMate') — Platform Edukasi &amp; Manajemen Kepalangmerahan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#F8FAFC] text-[#1E293B] lg:pl-[3.5rem]">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <x-navbar />

    <main id="main-content" tabindex="-1" class="flex-1 min-w-0 w-full">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 flex items-center gap-2">
                    <x-icon name="check-circle" class="w-4 h-4 text-emerald-700 shrink-0" />
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
                    <p class="font-medium mb-1">Periksa kembali data yang dikirim:</p>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-900/10 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
            <p>RedMate — Platform Edukasi Kepalangmerahan &amp; Manajemen Kegiatan Lintas Jenjang</p>
            <p class="tabular-nums">&copy; {{ date('Y') }} RedMate</p>
        </div>
    </footer>

    {{-- Native modal <dialog> for delete confirmation --}}
    <dialog id="confirm-delete-dialog" aria-labelledby="confirm-delete-title">
        <h1 id="confirm-delete-title" class="font-display text-lg font-semibold text-[#1E293B] mb-2">Konfirmasi penghapusan</h1>
        <p class="text-sm text-slate-600 mb-6">
            Apakah Anda yakin ingin menghapus <strong id="confirm-delete-label" class="font-medium text-[#1E293B]">data ini</strong>?
        </p>
        <div class="flex items-center justify-end gap-3">
            <button type="button" data-close-dialog autofocus class="min-h-11 px-4 rounded-lg border border-slate-900/15 text-sm font-medium text-slate-700 hover:bg-slate-50 rm-transition">
                Batal
            </button>
            <form id="confirm-delete-form" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit" class="min-h-11 px-4 rounded-lg bg-[#D32F2F] hover:bg-[#B71C1C] text-white text-sm font-medium rm-transition rm-btn">
                    Hapus data
                </button>
            </form>
        </div>
    </dialog>

    @stack('scripts')
</body>
</html>
