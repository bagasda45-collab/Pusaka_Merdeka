@extends('layouts.app')

@section('title', 'Pusaka Merdeka: Belajar Nilai, Bangun Negeri')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-16 space-y-16">
    <!-- Hero: Fokus pada proposisi nilai platform tanpa badge/statistik buatan -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-5">
            <h1 class="text-3xl sm:text-5xl font-bold tracking-tight leading-tight">
                Pembelajaran Pendidikan Pancasila yang Interaktif, Terukur, dan Bermakna.
            </h1>
            <p class="text-base sm:text-lg text-[var(--pm-muted)] leading-relaxed max-w-2xl">
                Pusaka Merdeka menggabungkan Learning Management System (LMS), sistem gamifikasi yang memisahkan poin keaktifan dari nilai rapor, serta empat permainan edukatif untuk menghubungkan nilai Pancasila dengan situasi kehidupan nyata.
            </p>
            <div class="flex flex-wrap items-center gap-3 pt-2">
                @auth
                    <a href="{{ auth()->user()->dashboardRoute() }}" class="pm-focus min-h-[48px] px-6 py-3 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold inline-flex items-center justify-center transition-colors">
                        Buka Dashboard Saya
                    </a>
                @else
                    <a href="{{ route('login') }}" class="pm-focus min-h-[48px] px-6 py-3 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold inline-flex items-center justify-center transition-colors">
                        Masuk ke Portal Belajar
                    </a>
                @endauth
                <a href="{{ route('about') }}" class="pm-focus min-h-[48px] px-6 py-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] hover:bg-[var(--pm-surface-alt)] text-sm font-semibold inline-flex items-center justify-center transition-colors">
                    Pelajari Konsep Platform
                </a>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="p-6 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
                <h2 class="text-base font-bold">Contoh Alur Belajar Topik Bhinneka Tunggal Ika</h2>
                <ol class="space-y-3 text-sm">
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-md bg-[var(--pm-sky-soft)] text-[var(--pm-sky)] font-bold text-xs flex items-center justify-center shrink-0 pm-tabular">1</span>
                        <span>Siswa membaca materi interaktif per bab dan menandai selesai.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-md bg-[var(--pm-sky-soft)] text-[var(--pm-sky)] font-bold text-xs flex items-center justify-center shrink-0 pm-tabular">2</span>
                        <span>Siswa mengerjakan mini kuis untuk mengukur pemahaman akademik.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-md bg-[var(--pm-orange-soft)] text-[var(--pm-orange)] font-bold text-xs flex items-center justify-center shrink-0 pm-tabular">3</span>
                        <span>Siswa memainkan Pancasila Detective dengan kasus keberagaman.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-md bg-[var(--pm-orange-soft)] text-[var(--pm-orange)] font-bold text-xs flex items-center justify-center shrink-0 pm-tabular">4</span>
                        <span>Siswa menyusun sila dan perilaku di Pancasila Puzzle serta tantangan harian.</span>
                    </li>
                </ol>
            </div>
        </div>
    </section>

    <!-- Empat Permainan Edukatif: Komposisi berbeda dari hero -->
    <section class="space-y-6">
        <div class="max-w-2xl">
            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">Empat Permainan Edukatif Terhubung ke Materi</h2>
            <p class="text-sm sm:text-base text-[var(--pm-muted)] mt-2">
                Setiap permainan dirancang bukan sekadar hiburan, melainkan latihan penerapan sila Pancasila yang terikat langsung pada bab pembelajaran.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <article class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-lg font-bold">1. Pancasila Quest</h3>
                    <span class="text-xs font-bold px-2.5 py-1 rounded bg-[var(--pm-orange-soft)] text-[var(--pm-orange)]">Coming Soon</span>
                </div>
                <p class="text-sm text-[var(--pm-muted)] mt-2 leading-relaxed">
                    Permainan petualangan menjelajahi empat area: Dasar Negara, Bhinneka Tunggal Ika, Hak dan Kewajiban, serta Negara Kesatuan Republik Indonesia untuk membuka misi dan tantangan akhir.
                </p>
            </article>
            <article class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-lg font-bold">2. Pancasila Detective</h3>
                    <span class="text-xs font-bold px-2.5 py-1 rounded bg-[var(--pm-orange-soft)] text-[var(--pm-orange)]">Coming Soon</span>
                </div>
                <p class="text-sm text-[var(--pm-muted)] mt-2 leading-relaxed">
                    Siswa berperan sebagai detektif yang membaca kronologi kejadian, mengumpulkan bukti, menganalisis konflik sosial, dan menentukan solusi berdasarkan nilai Pancasila.
                </p>
            </article>
            <article class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
                <h3 class="text-lg font-bold">3. Pancasila Puzzle</h3>
                <p class="text-sm text-[var(--pm-muted)] mt-2 leading-relaxed">
                    Latihan ketangkasan berpikir melalui empat mode: Susun Sila, Pasangkan Simbol Garuda Pancasila, Cocokkan Perilaku Sehari-hari, dan Susun Kata.
                </p>
            </article>
            <article class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
                <h3 class="text-lg font-bold">4. Pancasila Challenge</h3>
                <p class="text-sm text-[var(--pm-muted)] mt-2 leading-relaxed">
                    Sistem misi harian dan mingguan yang menjaga konsistensi belajar siswa melalui target terukur, progres real-time, serta hadiah XP, koin, dan badge.
                </p>
            </article>
        </div>
    </section>

    <!-- Tiga Peran Pengguna -->
    <section class="p-6 sm:p-8 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
        <h2 class="text-xl sm:text-2xl font-bold">Tiga Peran dalam Satu Ekosistem</h2>
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <h3 class="font-bold text-base text-[var(--pm-maroon)]">Admin</h3>
                <p class="text-sm text-[var(--pm-muted)] mt-1.5">Mengelola pengguna, kelas, bank soal, konfigurasi global permainan, aturan XP/level, pengumuman, dan audit log sistem.</p>
            </div>
            <div>
                <h3 class="font-bold text-base text-[var(--pm-sky)]">Guru</h3>
                <p class="text-sm text-[var(--pm-muted)] mt-1.5">Mengelola materi, kuis, tugas beserta nilai dan umpan balik, mengatur game per kelas, serta memantau perkembangan belajar murid.</p>
            </div>
            <div>
                <h3 class="font-bold text-base text-[var(--pm-orange)]">Murid</h3>
                <p class="text-sm text-[var(--pm-muted)] mt-1.5">Mengakses materi per bab, mengerjakan kuis dan tugas, memainkan keempat game edukatif, serta mengumpulkan XP, level, dan badge.</p>
            </div>
        </div>
    </section>
</div>
@endsection
