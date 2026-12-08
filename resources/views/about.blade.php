@extends('layouts.app')

@section('title', 'Tentang Platform - Pusaka Merdeka')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-10 sm:py-14 space-y-12">
    <section class="space-y-3">
        <p class="text-xs font-bold uppercase tracking-wider text-[var(--pm-maroon)]">Konsep Platform</p>
        <h1 class="text-3xl sm:text-4xl font-bold tracking-tight">Tentang Pusaka Merdeka</h1>
        <p class="max-w-xl text-base text-[var(--pm-muted)] leading-relaxed">
            Pusaka Merdeka adalah platform pembelajaran digital Pendidikan Pancasila yang memadukan manajemen kelas terstruktur (LMS), gamifikasi sehat, dan permainan edukatif berbasis web.
        </p>
    </section>

    <section class="space-y-5">
        <div class="space-y-1.5">
            <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Prinsip Pemisahan Nilai Akademik dan Gamifikasi</h2>
            <p class="max-w-lg text-sm text-[var(--pm-muted)] leading-relaxed">
                Untuk menjaga objektivitas evaluasi belajar, Pusaka Merdeka memisahkan secara tegas antara pencapaian akademik dan poin gamifikasi.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <article class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-2.5">
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-[var(--pm-danger-soft)] text-[var(--pm-maroon)]">Evaluasi Utama</span>
                <h3 class="text-base font-bold">Nilai Akademik</h3>
                <p class="text-sm text-[var(--pm-muted)] leading-relaxed">
                    Berasal dari hasil kuis dan penilaian tugas oleh guru untuk mengukur penguasaan materi tiap bab secara objektif.
                </p>
            </article>

            <article class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-2.5">
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-[var(--pm-sky-soft)] text-[var(--pm-sky)]">Keaktifan Belajar</span>
                <h3 class="text-base font-bold">XP dan Level</h3>
                <p class="text-sm text-[var(--pm-muted)] leading-relaxed">
                    Mengukur keaktifan dan konsistensi siswa dalam menyelesaikan materi, tantangan, serta permainan edukatif.
                </p>
            </article>

            <article class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-2.5">
                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-bold bg-[var(--pm-orange-soft)] text-[var(--pm-orange)]">Apresiasi Motivasi</span>
                <h3 class="text-base font-bold">Koin Virtual dan Badge</h3>
                <p class="text-sm text-[var(--pm-muted)] leading-relaxed">
                    Berfungsi sebagai penghargaan motivasional dan tidak dapat ditukar dengan uang sungguhan maupun menggantikan nilai rapor.
                </p>
            </article>
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="p-6 sm:p-7 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-3">
            <h2 class="text-lg font-bold">Belajar Nilai Pancasila Secara Kontekstual</h2>
            <p class="text-sm text-[var(--pm-muted)] leading-relaxed">
                Materi Pendidikan Pancasila sering terasa teoretis jika hanya dibaca sebagai hafalan. Melalui simulasi kasus, petualangan interaktif, dan latihan ketangkasan, siswa diajak mengambil keputusan nyata berbasis lima sila.
            </p>
            <p class="text-sm text-[var(--pm-muted)] leading-relaxed">
                Seluruh aktivitas terhubung langsung ke kelas sehingga guru dapat memantau perkembangan pemahaman sekaligus partisipasi tiap siswa dari satu dasbor.
            </p>
        </div>

        <div class="p-6 sm:p-7 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-lg font-bold">Empat Pilar Ekosistem Belajar</h2>
            <dl class="space-y-3 text-sm">
                <div class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-md bg-[var(--pm-sky-soft)] text-[var(--pm-sky)] font-bold text-xs flex items-center justify-center shrink-0 pm-tabular">1</span>
                    <div>
                        <dt class="font-semibold">LMS Terstruktur</dt>
                        <dd class="text-[var(--pm-muted)]">Materi per bab, lampiran bahan ajar, dan pelacakan progres baca.</dd>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-md bg-[var(--pm-sky-soft)] text-[var(--pm-sky)] font-bold text-xs flex items-center justify-center shrink-0 pm-tabular">2</span>
                    <div>
                        <dt class="font-semibold">Kuis dan Tugas Terukur</dt>
                        <dd class="text-[var(--pm-muted)]">Penilaian otomatis untuk kuis serta umpan balik langsung guru untuk tugas.</dd>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-md bg-[var(--pm-orange-soft)] text-[var(--pm-orange)] font-bold text-xs flex items-center justify-center shrink-0 pm-tabular">3</span>
                    <div>
                        <dt class="font-semibold">Empat Permainan Edukatif</dt>
                        <dd class="text-[var(--pm-muted)]">Pancasila Quest, Detective, Puzzle, dan Challenge langsung di browser.</dd>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-md bg-[var(--pm-orange-soft)] text-[var(--pm-orange)] font-bold text-xs flex items-center justify-center shrink-0 pm-tabular">4</span>
                    <div>
                        <dt class="font-semibold">Analitik dan Audit Sistem</dt>
                        <dd class="text-[var(--pm-muted)]">Laporan performa kelas, ekspor CSV, dan pencatatan aktivitas sistem.</dd>
                    </div>
                </div>
            </dl>
        </div>
    </section>

    <section class="p-6 sm:p-8 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
        <div class="space-y-1">
            <h2 class="text-lg font-bold">Siap Mulai Belajar Bersama Pusaka Merdeka?</h2>
            <p class="max-w-lg text-sm text-[var(--pm-muted)]">
                Masuk dengan akun sekolah Anda atau daftarkan akun murid untuk langsung bergabung ke kelas.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3 shrink-0">
            @auth
                <a href="{{ auth()->user()->dashboardRoute() }}" class="pm-focus min-h-[48px] px-6 py-3 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold inline-flex items-center justify-center transition-colors">
                    Buka Dashboard Saya
                </a>
            @else
                <a href="{{ route('login') }}" class="pm-focus min-h-[48px] px-6 py-3 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold inline-flex items-center justify-center transition-colors">
                    Masuk ke Akun Pusaka Merdeka
                </a>
                <a href="{{ route('register') }}" class="pm-focus min-h-[48px] px-6 py-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] hover:bg-[var(--pm-surface-alt)] text-sm font-semibold inline-flex items-center justify-center transition-colors">
                    Daftar Akun Murid
                </a>
            @endauth
        </div>
    </section>
</div>
@endsection
