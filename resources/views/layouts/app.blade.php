<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pusaka Merdeka: Belajar Nilai, Bangun Negeri')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-pusaka-merdeka.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <script>
        if (localStorage.getItem('pm_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[var(--pm-bg)] text-[var(--pm-text)] antialiased">
    @php
        $user = auth()->user();
        $navItems = [];
        $unreadNotificationsCount = 0;

        if ($user) {
            if ($user->hasRole('admin')) {
                $navItems = [
                    ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'paths' => ['M4 4h7v7H4z', 'M13 4h7v4h-7z', 'M13 10h7v10h-7z', 'M4 13h7v7H4z']],
                    ['label' => 'Pengguna', 'url' => route('admin.users.index'), 'active' => request()->routeIs('admin.users.*'), 'paths' => ['M16 20v-1a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v1', 'M12 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z', 'M20 20v-1a3 3 0 0 0-2-2.8']],
                    ['label' => 'Kelas', 'url' => route('admin.classes.index'), 'active' => request()->routeIs('admin.classes.*'), 'paths' => ['M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z']],
                    ['label' => 'Bab', 'url' => route('admin.chapters.index'), 'active' => request()->routeIs('admin.chapters.*'), 'paths' => ['M4 19.5A2.5 2.5 0 0 1 6.5 17H20', 'M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z']],
                    ['label' => 'Materi', 'url' => route('admin.materials.index'), 'active' => request()->routeIs('admin.materials.*'), 'paths' => ['M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z', 'M14 2v6h6', 'M8 13h8', 'M8 17h6']],
                    ['label' => 'Kuis', 'url' => route('admin.quizzes.index'), 'active' => request()->routeIs('admin.quizzes.*'), 'paths' => ['M9 11l3 3L22 4', 'M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11']],
                    ['label' => 'Game Edukatif', 'url' => route('admin.games.index'), 'active' => request()->routeIs('admin.games.*') || request()->routeIs('admin.word-puzzle.*'), 'paths' => ['M6 12h4', 'M8 10v4', 'M15 13h.01', 'M18 11h.01', 'M4 8a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v7a3 3 0 0 1-5 2.2L13 15h-2l-2 2.2A3 3 0 0 1 4 15V8z']],
                    ['label' => 'Gamifikasi', 'url' => route('admin.gamification.index'), 'active' => request()->routeIs('admin.gamification.*'), 'paths' => ['M8 21h8', 'M12 17v4', 'M7 4h10v6a5 5 0 0 1-10 0V4z', 'M5 6h2', 'M17 6h2']],
                    ['label' => 'Analitik', 'url' => route('admin.analytics.index'), 'active' => request()->routeIs('admin.analytics.*'), 'paths' => ['M3 3v18h18', 'M7 14l4-4 4 3 5-6']],
                    ['label' => 'Pengumuman', 'url' => route('admin.announcements.index'), 'active' => request()->routeIs('admin.announcements.*'), 'paths' => ['M3 11l18-5v12L3 14v-3z', 'M11 16v4']],
                    ['label' => 'Audit Log', 'url' => route('admin.audit-logs.index'), 'active' => request()->routeIs('admin.audit-logs.*'), 'paths' => ['M9 12h6', 'M9 16h6', 'M9 8h6', 'M5 4h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z']],
                    ['label' => 'Pengaturan', 'url' => route('admin.settings.index'), 'active' => request()->routeIs('admin.settings.*'), 'paths' => ['M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z', 'M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h.09a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h.09a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v.09a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z']],
                ];
            } elseif ($user->hasRole('guru')) {
                $navItems = [
                    ['label' => 'Dashboard', 'url' => route('guru.dashboard'), 'active' => request()->routeIs('guru.dashboard'), 'paths' => ['M4 4h7v7H4z', 'M13 4h7v4h-7z', 'M13 10h7v10h-7z', 'M4 13h7v7H4z']],
                    ['label' => 'Kelas Saya', 'url' => route('guru.classes.index'), 'active' => request()->routeIs('guru.classes.*'), 'paths' => ['M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z']],
                    ['label' => 'Materi', 'url' => route('guru.materials.index'), 'active' => request()->routeIs('guru.materials.*'), 'paths' => ['M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z', 'M14 2v6h6', 'M8 13h8', 'M8 17h6']],
                    ['label' => 'Kuis', 'url' => route('guru.quizzes.index'), 'active' => request()->routeIs('guru.quizzes.*'), 'paths' => ['M9 11l3 3L22 4', 'M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11']],
                    ['label' => 'Tugas', 'url' => route('guru.assignments.index'), 'active' => request()->routeIs('guru.assignments.*'), 'paths' => ['M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2', 'M9 3h6v4H9z', 'M9 12h6', 'M9 16h4']],
                    ['label' => 'Game Edukatif', 'url' => route('guru.games.index'), 'active' => request()->routeIs('guru.games.*'), 'paths' => ['M6 12h4', 'M8 10v4', 'M15 13h.01', 'M18 11h.01', 'M4 8a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v7a3 3 0 0 1-5 2.2L13 15h-2l-2 2.2A3 3 0 0 1 4 15V8z']],
                    ['label' => 'Laporan', 'url' => route('guru.reports.index'), 'active' => request()->routeIs('guru.reports.*'), 'paths' => ['M3 3v18h18', 'M7 14l4-4 4 3 5-6']],
                    ['label' => 'Pengumuman', 'url' => route('guru.announcements.index'), 'active' => request()->routeIs('guru.announcements.*'), 'paths' => ['M3 11l18-5v12L3 14v-3z', 'M11 16v4']],
                ];
            } else {
                $navItems = [
                    ['label' => 'Dashboard', 'url' => route('murid.dashboard'), 'active' => request()->routeIs('murid.dashboard'), 'paths' => ['M4 4h7v7H4z', 'M13 4h7v4h-7z', 'M13 10h7v10h-7z', 'M4 13h7v7H4z']],
                    ['label' => 'Materi Belajar', 'url' => route('murid.materials.index'), 'active' => request()->routeIs('murid.materials.*'), 'paths' => ['M4 19.5A2.5 2.5 0 0 1 6.5 17H20', 'M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z']],
                    ['label' => 'Kuis', 'url' => route('murid.quizzes.index'), 'active' => request()->routeIs('murid.quizzes.*'), 'paths' => ['M9 11l3 3L22 4', 'M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11']],
                    ['label' => 'Tugas', 'url' => route('murid.assignments.index'), 'active' => request()->routeIs('murid.assignments.*'), 'paths' => ['M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2', 'M9 3h6v4H9z', 'M9 12h6', 'M9 16h4']],
                    ['label' => 'Game Edukatif', 'url' => route('murid.games.index'), 'active' => request()->routeIs('murid.games.*'), 'paths' => ['M6 12h4', 'M8 10v4', 'M15 13h.01', 'M18 11h.01', 'M4 8a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v7a3 3 0 0 1-5 2.2L13 15h-2l-2 2.2A3 3 0 0 1 4 15V8z']],
                    ['label' => 'Pencapaian', 'url' => route('murid.achievements'), 'active' => request()->routeIs('murid.achievements'), 'paths' => ['M8 21h8', 'M12 17v4', 'M7 4h10v6a5 5 0 0 1-10 0V4z', 'M5 6h2', 'M17 6h2']],
                    ['label' => 'Leaderboard', 'url' => route('murid.leaderboard'), 'active' => request()->routeIs('murid.leaderboard'), 'paths' => ['M5 20V10', 'M12 20V4', 'M19 20v-7']],
                    ['label' => 'Profil', 'url' => route('profile.show'), 'active' => request()->routeIs('profile.*'), 'paths' => ['M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2', 'M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z']],
                ];
            }

            $unreadNotificationsCount = \App\Models\UserNotification::where('user_id', $user->id)->whereNull('read_at')->count();
            $brandUrl = $user->dashboardRoute();
        } else {
            $navItems = [
                ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home'), 'paths' => ['M3 10.5L12 3l9 7.5', 'M5 9.5V20h14V9.5', 'M9 20v-6h6v6']],
                ['label' => 'Tentang Platform', 'url' => route('about'), 'active' => request()->routeIs('about'), 'paths' => ['M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20z', 'M12 16v-4', 'M12 8h.01']],
                ['label' => 'Masuk', 'url' => route('login'), 'active' => request()->routeIs('login'), 'paths' => ['M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4', 'M10 17l5-5-5-5', 'M15 12H3']],
                ['label' => 'Daftar Akun', 'url' => route('register'), 'active' => request()->routeIs('register'), 'paths' => ['M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2', 'M8.5 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z', 'M20 8v6', 'M23 11h-6']],
            ];
            $brandUrl = route('home');
        }

        $activeIndex = 0;
        foreach ($navItems as $idx => $item) {
            if ($item['active']) {
                $activeIndex = $idx;
                break;
            }
        }
        $activeLabel = $navItems[$activeIndex]['label'] ?? 'Pusaka Merdeka';
        $rowHeight = 44;
        $hideSidebar = \Illuminate\Support\Facades\View::hasSection('hide_sidebar');
    @endphp

    <div
        x-data="{
            open: localStorage.getItem('pm_sidebar_open') !== 'false',
            mobileOpen: false,
            activeIndex: {{ $activeIndex }},
            hoverIndex: null,
            dark: document.documentElement.classList.contains('dark'),
            toggleSidebar() {
                this.open = !this.open;
                localStorage.setItem('pm_sidebar_open', String(this.open));
            },
            toggleTheme() {
                this.dark = !this.dark;
                document.documentElement.classList.toggle('dark', this.dark);
                localStorage.setItem('pm_theme', this.dark ? 'dark' : 'light');
            }
        }"
        @keydown.escape.window="mobileOpen = false"
        class="min-h-screen flex bg-[var(--pm-bg)]"
    >
        @unless ($hideSidebar)
            <!-- Desktop Animated Collapsible Sidebar (Seragam Publik & Masuk) -->
            <aside
            aria-label="Navigasi utama"
            :class="open ? 'w-60' : 'w-[64px]'"
            class="hidden md:flex shrink-0 flex-col sticky top-0 h-screen border-r border-[var(--pm-border)] bg-[var(--pm-surface-alt)]/60 p-2.5 transition-[width] duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] motion-reduce:transition-none"
        >
            <!-- Brand -->
            <a href="{{ $brandUrl }}" class="pm-focus flex h-11 items-center gap-2.5 overflow-hidden rounded-lg px-1.5">
                <img
                    src="{{ asset('images/logo-pusaka-merdeka.png') }}"
                    alt="Logo Pusaka Merdeka"
                    class="w-8 h-8 shrink-0 object-contain"
                >
                <span
                    :class="open ? 'opacity-100 delay-100' : 'opacity-0'"
                    class="whitespace-nowrap text-sm font-bold tracking-tight transition-opacity duration-200"
                >Pusaka Merdeka</span>
            </a>

            <!-- Daftar Menu dengan Sliding Active Indicator -->
            <ul class="relative mt-4 flex-1 overflow-y-auto overflow-x-hidden pr-0.5" @mouseleave="hoverIndex = null">
                <span
                    aria-hidden="true"
                    class="pointer-events-none absolute inset-x-0 top-0 rounded-lg bg-[var(--pm-surface)] shadow-sm ring-1 ring-[var(--pm-border)] transition-transform duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] motion-reduce:transition-none"
                    :style="`height: {{ $rowHeight - 4 }}px; transform: translateY(${(hoverIndex !== null ? hoverIndex : activeIndex) * {{ $rowHeight }} + 2}px)`"
                ></span>

                @foreach ($navItems as $idx => $item)
                    <li style="height: {{ $rowHeight }}px">
                        <a
                            href="{{ $item['url'] }}"
                            :title="open ? undefined : '{{ $item['label'] }}'"
                            aria-label="{{ $item['label'] }}"
                            @if ($item['active']) aria-current="page" @endif
                            @mouseenter="hoverIndex = {{ $idx }}"
                            class="pm-focus relative flex h-full w-full items-center gap-3 overflow-hidden rounded-lg px-3 text-sm transition-colors {{ $item['active'] ? 'font-semibold text-[var(--pm-maroon)]' : 'text-[var(--pm-muted)] hover:text-[var(--pm-text)]' }}"
                        >
                            <svg viewBox="0 0 24 24" class="size-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                @foreach ($item['paths'] as $path)
                                    <path d="{{ $path }}" />
                                @endforeach
                            </svg>
                            <span
                                :class="open ? 'opacity-100 delay-100' : 'opacity-0'"
                                class="whitespace-nowrap transition-opacity duration-200"
                            >{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <!-- Bagian Bawah Sidebar -->
            <div class="pt-2 border-t border-[var(--pm-border)] space-y-1">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            :title="open ? undefined : 'Keluar'"
                            aria-label="Keluar dari akun"
                            class="pm-focus flex h-10 w-full items-center gap-3 overflow-hidden rounded-lg px-3 text-sm text-[var(--pm-muted)] transition-colors hover:bg-[var(--pm-surface)] hover:text-[var(--pm-red)]"
                        >
                            <svg viewBox="0 0 24 24" class="size-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <path d="M16 17l5-5-5-5" />
                                <path d="M21 12H9" />
                            </svg>
                            <span :class="open ? 'opacity-100 delay-100' : 'opacity-0'" class="whitespace-nowrap transition-opacity duration-200">Keluar</span>
                        </button>
                    </form>
                @endauth

                <button
                    type="button"
                    @click="toggleSidebar()"
                    :aria-expanded="open.toString()"
                    :aria-label="open ? 'Ciutkan sidebar' : 'Perluas sidebar'"
                    class="pm-focus flex h-10 w-full items-center gap-3 overflow-hidden rounded-lg px-3 text-sm text-[var(--pm-muted)] transition-colors hover:bg-[var(--pm-surface)] hover:text-[var(--pm-text)]"
                >
                    <svg viewBox="0 0 24 24" :class="!open && 'rotate-180'" class="size-[18px] shrink-0 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 6-6 6 6 6" />
                    </svg>
                    <span :class="open ? 'opacity-100 delay-100' : 'opacity-0'" class="whitespace-nowrap transition-opacity duration-200">Ciutkan</span>
                </button>
            </div>
        </aside>

        <!-- Mobile Drawer Overlay -->
        <div
            x-show="mobileOpen"
            x-cloak
            class="fixed inset-0 z-40 md:hidden flex"
            role="dialog"
            aria-modal="true"
            aria-label="Menu navigasi mobile"
        >
            <div @click="mobileOpen = false" class="fixed inset-0 bg-black/50"></div>
            <nav class="relative z-10 w-64 max-w-[80vw] h-full bg-[var(--pm-surface)] border-r border-[var(--pm-border)] p-3 flex flex-col">
                <div class="flex items-center justify-between h-11 px-2 mb-3">
                    <span class="flex items-center gap-2 font-bold text-sm">
                        <img src="{{ asset('images/logo-pusaka-merdeka.png') }}" alt="Logo Pusaka Merdeka" class="size-7 shrink-0 object-contain">
                        <span>Pusaka Merdeka</span>
                    </span>
                    <button type="button" @click="mobileOpen = false" aria-label="Tutup menu" class="pm-focus min-h-[36px] min-w-[36px] rounded-lg border border-[var(--pm-border)] text-xs font-bold">X</button>
                </div>
                <ul class="space-y-1 flex-1 overflow-y-auto">
                    @foreach ($navItems as $item)
                        <li>
                            <a href="{{ $item['url'] }}" class="pm-focus flex min-h-[44px] items-center gap-3 rounded-lg px-3 text-sm {{ $item['active'] ? 'bg-[var(--pm-maroon)] text-white font-semibold' : 'text-[var(--pm-muted)] hover:bg-[var(--pm-surface-alt)] hover:text-[var(--pm-text)]' }}">
                                <svg viewBox="0 0 24 24" class="size-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    @foreach ($item['paths'] as $path)
                                        <path d="{{ $path }}" />
                                    @endforeach
                                </svg>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="pt-3 border-t border-[var(--pm-border)]">
                        @csrf
                        <button type="submit" class="pm-focus w-full min-h-[44px] px-3 rounded-lg text-left text-sm font-semibold text-[var(--pm-red)] hover:bg-[var(--pm-surface-alt)]">Keluar</button>
                    </form>
                @endauth
            </nav>
        </div>
        @endunless

        <!-- Area Konten Utama -->
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="sticky top-0 z-20 h-14 border-b border-[var(--pm-border)] bg-[var(--pm-surface)]/90 backdrop-blur-md px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    @unless ($hideSidebar)
                        <button
                            type="button"
                            @click="mobileOpen = true"
                            aria-label="Buka menu navigasi"
                            class="md:hidden pm-focus min-h-[40px] min-w-[40px] rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] hover:bg-[var(--pm-surface-alt)] flex items-center justify-center shrink-0"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    @else
                        <img
                            src="{{ asset('images/logo-pusaka-merdeka.png') }}"
                            alt="Logo Pusaka Merdeka"
                            class="w-7 h-7 shrink-0 object-contain"
                        >
                    @endunless
                    <div class="flex items-center gap-2 text-xs sm:text-sm min-w-0">
                        <span class="hidden sm:inline text-[var(--pm-muted)]">Pusaka Merdeka</span>
                        <span class="hidden sm:inline text-[var(--pm-border)]">/</span>
                        <span class="font-bold text-[var(--pm-text)] truncate">{{ $activeLabel }}</span>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @auth
                        <a
                            href="{{ route('notifications.index') }}"
                            aria-label="Notifikasi"
                            title="Notifikasi"
                            class="relative pm-focus h-9 w-9 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] hover:bg-[var(--pm-surface-alt)] flex items-center justify-center transition-colors"
                        >
                            <svg class="w-4 h-4 text-[var(--pm-muted)]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            @if ($unreadNotificationsCount > 0)
                                <span class="absolute -top-1 -right-1 min-w-[17px] h-[17px] px-1 rounded-full bg-[var(--pm-maroon)] text-white text-[10px] font-bold flex items-center justify-center">{{ min(99, $unreadNotificationsCount) }}</span>
                            @endif
                        </a>
                    @endauth

                    <button
                        type="button"
                        @click="toggleTheme()"
                        aria-label="Ganti mode tampilan terang atau gelap"
                        :title="dark ? 'Mode Terang' : 'Mode Gelap'"
                        class="pm-focus h-9 w-9 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] hover:bg-[var(--pm-surface-alt)] text-[var(--pm-muted)] hover:text-[var(--pm-text)] flex items-center justify-center transition-colors"
                    >
                        <svg x-show="dark" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="4" /><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41" />
                        </svg>
                        <svg x-show="!dark" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                        </svg>
                    </button>

                    @auth
                        <a
                            href="{{ route('profile.show') }}"
                            class="pm-focus hidden sm:flex items-center gap-2.5 pl-1.5 pr-3 h-9 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] hover:bg-[var(--pm-surface-alt)] transition-colors"
                        >
                            <span class="w-6 h-6 rounded-lg bg-[var(--pm-maroon)] text-white text-[10px] font-bold flex items-center justify-center">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </span>
                            <span class="text-xs font-semibold text-[var(--pm-text)] max-w-[140px] truncate">{{ $user->name }}</span>
                            <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-md bg-[var(--pm-surface-alt)] text-[var(--pm-muted)]">{{ $user->role?->label }}</span>
                        </a>
                    @endauth
                </div>
            </header>

            <main class="flex-1">
                @yield('content')
            </main>

            @guest
                <footer class="border-t border-[var(--pm-border)] bg-[var(--pm-surface)] mt-12">
                    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-[var(--pm-muted)]">
                        <p><strong class="text-[var(--pm-text)]">Pusaka Merdeka</strong> | Belajar Nilai, Bangun Negeri.</p>
                        <div class="flex flex-wrap items-center gap-4 font-medium">
                            <a href="{{ route('home') }}" class="pm-focus hover:text-[var(--pm-text)]">Beranda</a>
                            <a href="{{ route('about') }}" class="pm-focus hover:text-[var(--pm-text)]">Tentang Platform</a>
                            <a href="{{ route('login') }}" class="pm-focus hover:text-[var(--pm-text)]">Masuk</a>
                        </div>
                    </div>
                </footer>
            @endguest
        </div>
    </div>
</body>
</html>
