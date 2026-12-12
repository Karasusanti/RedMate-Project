@php
    $user = auth()->user();
    $navItems = [];

    if ($user?->isPelatih()) {
        $navItems = [
            ['label' => 'Dashboard', 'route' => 'coach.dashboard', 'active' => 'coach.dashboard', 'icon' => 'layout-grid'],
            ['label' => 'Pengguna', 'route' => 'coach.users.index', 'active' => 'coach.users.*', 'icon' => 'users'],
            ['label' => 'Materi', 'route' => 'coach.materials.index', 'active' => 'coach.materials.*', 'icon' => 'book'],
            ['label' => 'Absensi', 'route' => 'coach.attendances.index', 'active' => 'coach.attendances.*', 'icon' => 'clipboard'],
            ['label' => 'Jadwal Piket', 'route' => 'coach.duty_schedules.index', 'active' => 'coach.duty_schedules.*', 'icon' => 'clock'],
            ['label' => 'Penilaian', 'route' => 'coach.assessments.index', 'active' => 'coach.assessments.*', 'icon' => 'award'],
            ['label' => 'Quiz', 'route' => 'coach.quizzes.index', 'active' => 'coach.quizzes.*', 'icon' => 'monitor'],
        ];
    } elseif ($user?->isMurid()) {
        $navItems = [
            ['label' => 'Dashboard', 'route' => 'student.dashboard', 'active' => 'student.dashboard', 'icon' => 'layout-grid'],
            ['label' => 'Materi', 'route' => 'materials.index', 'active' => 'materials.*', 'icon' => 'book'],
            ['label' => 'Quiz', 'route' => 'student.quizzes.index', 'active' => 'student.quizzes.*', 'icon' => 'monitor'],
            ['label' => 'Absensi', 'route' => 'student.attendances.index', 'active' => 'student.attendances.*', 'icon' => 'clipboard'],
            ['label' => 'Jadwal Piket', 'route' => 'student.duty_schedules.index', 'active' => 'student.duty_schedules.*', 'icon' => 'clock'],
            ['label' => 'Nilai', 'route' => 'student.assessments.index', 'active' => 'student.assessments.*', 'icon' => 'award'],
        ];
    } else {
        $navItems = [
            ['label' => 'Beranda', 'route' => 'home', 'active' => 'home', 'icon' => 'layout-grid'],
            ['label' => 'Materi', 'route' => 'materials.index', 'active' => 'materials.*', 'icon' => 'book'],
        ];
    }

    $initials = $user ? strtoupper(substr($user->displayName(), 0, 2)) : 'RM';
@endphp

{{-- Mobile Top Bar (< lg) --}}
<header class="lg:hidden sticky top-0 z-40 bg-white border-b border-[#EAE6DF]">
    <div class="px-4 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-lg px-1 py-1" aria-label="RedMate Beranda">
            <x-logo />
        </a>

        <button
            type="button"
            class="inline-flex items-center justify-center gap-2 min-h-11 px-3 rounded-lg border border-[#EAE6DF] text-sm font-semibold text-[#262322] hover:bg-[#FAF8F5] rm-transition"
            popovertarget="mobile-nav-menu"
            popovertargetaction="toggle"
            aria-controls="mobile-nav-menu"
        >
            <x-icon name="menu" />
            <span>Menu</span>
        </button>
    </div>

    <div id="mobile-nav-menu" popover="auto" class="p-4 w-[min(86dvw,20rem)] rounded-2xl border border-[#EAE6DF] bg-white shadow-xl m-auto mt-16 mr-4">
        <ul class="flex flex-col gap-1 text-sm font-medium">
            @foreach($navItems as $item)
                @php $isActive = request()->routeIs($item['active']); @endphp
                <li>
                    <a
                        href="{{ route($item['route']) }}"
                        @if($isActive) aria-current="page" @endif
                        class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg rm-transition {{ $isActive ? 'bg-[#C81E1E]/[0.08] text-[#C81E1E] font-semibold' : 'text-[#262322] hover:bg-[#FAF8F5]' }}"
                    >
                        <x-icon :name="$item['icon']" class="w-4 h-4 shrink-0" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach

            @auth
                <li class="pt-2 mt-2 border-t border-[#EAE6DF]">
                    <div class="px-3 py-1.5 text-xs text-[#6B6560]">
                        {{ $user->displayName() }} ({{ ucfirst($user->role) }})
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2.5 rounded-lg font-semibold text-[#C81E1E] hover:bg-red-50">Keluar</button>
                    </form>
                </li>
            @else
                <li class="pt-2 mt-2 border-t border-[#EAE6DF] flex flex-col gap-2">
                    <a href="{{ route('login') }}" class="block text-center px-3 py-2.5 rounded-lg border border-[#EAE6DF] font-semibold text-[#262322]">Masuk</a>
                    <a href="{{ route('register') }}" class="block text-center px-3 py-2.5 rounded-lg bg-[#C81E1E] font-semibold text-white">Daftar</a>
                </li>
            @endauth
        </ul>
    </div>
</header>

{{-- Desktop Collapsible Sidebar Navbar (>= lg) --}}
<aside
    aria-label="Navigasi utama"
    class="hidden lg:flex fixed inset-y-0 left-0 z-40 w-[3.5rem] hover:w-60 focus-within:w-60 group/nav flex-col bg-white border-r border-[#EAE6DF] transition-[width] duration-200 ease-out overflow-hidden"
>
    {{-- Brand Header --}}
    <div class="h-16 px-3 flex items-center justify-center border-b border-[#EAE6DF] shrink-0">
        <a href="{{ route('home') }}" class="relative flex h-8 w-full items-center justify-center" aria-label="RedMate Beranda">
            <img
                src="{{ asset('images/redmate-logo-icon.svg') }}"
                alt=""
                aria-hidden="true"
                class="absolute left-1/2 top-1/2 h-8 w-8 -translate-x-1/2 -translate-y-1/2 object-contain transition-opacity duration-200 group-hover/nav:opacity-0 group-focus-within/nav:opacity-0"
            >
            <img
                src="{{ asset('images/redmate-logo-horizontal.svg') }}"
                alt=""
                aria-hidden="true"
                class="absolute left-0 top-1/2 h-8 w-auto max-w-full -translate-y-1/2 object-contain opacity-0 transition-opacity duration-200 group-hover/nav:opacity-100 group-focus-within/nav:opacity-100"
            >
        </a>
    </div>

    {{-- Navigation Links --}}
    <nav class="flex-1 overflow-y-auto p-2 space-y-1">
        @foreach($navItems as $item)
            @php $isActive = request()->routeIs($item['active']); @endphp
            <a
                href="{{ route($item['route']) }}"
                @if($isActive) aria-current="page" @endif
                class="flex items-center gap-3 h-10 px-2.5 rounded-lg text-sm rm-transition whitespace-nowrap {{ $isActive ? 'bg-[#C81E1E]/[0.08] text-[#C81E1E] font-semibold' : 'font-medium text-[#6B6560] hover:bg-[#FAF8F5] hover:text-[#262322]' }}"
            >
                <x-icon :name="$item['icon']" class="w-[18px] h-[18px] shrink-0" />
                <span class="opacity-0 group-hover/nav:opacity-100 group-focus-within/nav:opacity-100 transition-opacity duration-150">
                    {{ $item['label'] }}
                </span>
            </a>
        @endforeach
    </nav>

    {{-- Account Footer --}}
    <div class="p-2 border-t border-[#EAE6DF] space-y-1 shrink-0">
        @auth
            <div class="flex items-center gap-3 h-10 px-2 rounded-lg whitespace-nowrap">
                <span class="w-7 h-7 rounded-md bg-[#FBC02D]/30 text-[#262322] text-xs font-semibold flex items-center justify-center shrink-0">
                    {{ $initials }}
                </span>
                <div class="min-w-0 opacity-0 group-hover/nav:opacity-100 group-focus-within/nav:opacity-100 transition-opacity duration-150">
                    <p class="text-xs font-semibold text-[#262322] truncate">{{ $user->displayName() }}</p>
                    <p class="text-[11px] text-[#6B6560] capitalize">{{ $user->role }}</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button
                    type="submit"
                    class="w-full flex items-center gap-3 h-10 px-2.5 rounded-lg text-sm font-medium text-[#6B6560] hover:bg-red-50 hover:text-[#C81E1E] rm-transition whitespace-nowrap"
                >
                    <x-icon name="arrow-right" class="w-[18px] h-[18px] shrink-0" />
                    <span class="opacity-0 group-hover/nav:opacity-100 group-focus-within/nav:opacity-100 transition-opacity duration-150">Keluar</span>
                </button>
            </form>
        @else
            <a
                href="{{ route('login') }}"
                class="flex items-center gap-3 h-10 px-2.5 rounded-lg text-sm font-medium text-[#6B6560] hover:bg-[#FAF8F5] hover:text-[#262322] rm-transition whitespace-nowrap"
            >
                <x-icon name="users" class="w-[18px] h-[18px] shrink-0" />
                <span class="opacity-0 group-hover/nav:opacity-100 group-focus-within/nav:opacity-100 transition-opacity duration-150">Masuk</span>
            </a>
            <a
                href="{{ route('register') }}"
                class="flex items-center gap-3 h-10 px-2.5 rounded-lg text-sm font-semibold bg-[#C81E1E] text-white hover:bg-[#B91C1C] rm-transition whitespace-nowrap"
            >
                <x-icon name="plus" class="w-[18px] h-[18px] shrink-0" />
                <span class="opacity-0 group-hover/nav:opacity-100 group-focus-within/nav:opacity-100 transition-opacity duration-150">Daftar</span>
            </a>
        @endauth
    </div>
</aside>
