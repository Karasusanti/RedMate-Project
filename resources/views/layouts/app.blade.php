<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RedMate') — Palang Merah Remaja</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#FAF8F5] text-[#262322] lg:pl-[3.5rem]">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <x-navbar />

    <main id="main-content" tabindex="-1" class="flex-1 min-w-0 w-full">
        @if(session('warning'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div role="alert" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                    <span>{{ session('warning') }}</span>
                </div>
            </div>
        @endif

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
                    <p class="font-semibold mb-1">Periksa data berikut:</p>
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

    <footer class="bg-white border-t border-[#EAE6DF] mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#6B6560]">
            <p>RedMate &mdash; Palang Merah Remaja</p>
            <p class="tabular-nums">&copy; {{ date('Y') }} RedMate</p>
        </div>
    </footer>

    {{-- Native modal <dialog> for delete confirmation --}}
    <dialog id="confirm-delete-dialog" aria-labelledby="confirm-delete-title">
        <h1 id="confirm-delete-title" class="font-display text-lg font-medium text-[#262322] mb-2">Hapus data?</h1>
        <p class="text-sm text-[#6B6560] mb-6">
            <strong id="confirm-delete-label" class="font-semibold text-[#262322]">Data ini</strong> akan dihapus.
        </p>
        <div class="flex items-center justify-end gap-3">
            <button type="button" data-close-dialog autofocus class="min-h-11 px-4 rounded-lg border border-[#EAE6DF] text-sm font-semibold text-[#262322] hover:bg-[#FAF8F5] rm-transition">
                Batal
            </button>
            <form id="confirm-delete-form" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit" class="min-h-11 px-4 rounded-lg bg-[#C81E1E] hover:bg-[#B91C1C] text-white text-sm font-semibold rm-transition rm-btn">
                    Hapus
                </button>
            </form>
        </div>
    </dialog>

    @stack('scripts')
</body>
</html>
