@extends('layouts.app')

@section('title', 'Masuk - Pusaka Merdeka')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 sm:py-14">
    <div
        x-data="{
            email: @js(old('email', '')),
            password: '',
            showPassword: false,
            fillDemo(addr) {
                this.email = addr;
                this.password = 'password';
                this.$nextTick(() => this.$refs.submitBtn?.focus());
            }
        }"
        class="grid lg:grid-cols-12 rounded-3xl overflow-hidden border border-[var(--pm-border)] bg-[var(--pm-surface)] shadow-xl"
    >
        {{-- Left Editorial Brand Panel --}}
        <div class="lg:col-span-5 relative overflow-hidden bg-[#7F1D1D] text-white p-7 sm:p-10 flex flex-col justify-between gap-8">
            {{-- Subtle Geometric Nusantara Lattice --}}
            <svg class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.07]" aria-hidden="true">
                <defs>
                    <pattern id="pm-login-lattice" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M20 0L40 20L20 40L0 20Z" fill="none" stroke="#FFFFFF" stroke-width="1" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#pm-login-lattice)" />
            </svg>

            <div class="relative z-10 space-y-5">
                <div class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-white/10 border border-[#D4A853]/50 text-xs font-semibold tracking-wide text-[#FDE68A]">
                    <span class="w-2 h-2 rounded-full bg-[#D4A853]"></span>
                    Platform Pendidikan Pancasila
                </div>

                <div class="space-y-2.5">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">
                        Belajar Nilai,<br>Bangun Negeri.
                    </h1>
                    <p class="text-sm text-white/80 leading-relaxed">
                        Akses materi terstruktur, kuis, tugas kelas, dan empat permainan edukatif Pancasila dalam satu ruang belajar.
                    </p>
                </div>
            </div>

            <div class="relative z-10 space-y-3 pt-4 border-t border-white/15">
                <div class="flex items-start gap-3">
                    <span class="w-8 h-8 rounded-lg bg-white/10 border border-white/15 flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                        <svg class="w-4 h-4 text-[#FDE68A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-white">LMS & Evaluasi Terpisah</p>
                        <p class="text-xs text-white/75 mt-0.5">Materi, kuis, dan tugas terkelola rapi per kelas dan bab.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-8 h-8 rounded-lg bg-white/10 border border-white/15 flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                        <svg class="w-4 h-4 text-[#FDE68A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-white">4 Game Edukatif Pancasila</p>
                        <p class="text-xs text-white/75 mt-0.5">Puzzle, Detective, Nusantara Quest 2D, dan Tantangan Harian.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-8 h-8 rounded-lg bg-white/10 border border-white/15 flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                        <svg class="w-4 h-4 text-[#FDE68A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-white">Akses Berbasis Peran</p>
                        <p class="text-xs text-white/75 mt-0.5">Ruang kerja khusus untuk Admin, Guru, dan Murid.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Login Form Panel --}}
        <div class="lg:col-span-7 p-7 sm:p-10 flex flex-col justify-center">
            <div class="max-w-md w-full mx-auto">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[var(--pm-maroon)]">Portal Masuk</p>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1">Masuk ke Akun Anda</h2>
                    <p class="text-sm text-[var(--pm-muted)] mt-1.5">Gunakan email dan kata sandi akun Admin, Guru, atau Murid.</p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mt-5 p-3.5 rounded-xl border border-[var(--pm-danger)] bg-[var(--pm-danger-soft)] text-sm text-[var(--pm-danger)] font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wide text-[var(--pm-muted)] mb-1.5">Alamat Email</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[var(--pm-muted)]" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                x-model="email"
                                required
                                autofocus
                                autocomplete="email"
                                placeholder="nama@pusakamerdeka.id"
                                class="pm-focus w-full min-h-[46px] pl-10 pr-3.5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm transition-colors focus:border-[var(--pm-maroon)]"
                            />
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wide text-[var(--pm-muted)] mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[var(--pm-muted)]" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </span>
                            <input
                                id="password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                x-model="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan kata sandi"
                                class="pm-focus w-full min-h-[46px] pl-10 pr-20 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm transition-colors focus:border-[var(--pm-maroon)]"
                            />
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="pm-focus absolute right-2 top-1/2 -translate-y-1/2 min-h-[34px] px-2.5 rounded-lg text-xs font-semibold text-[var(--pm-muted)] hover:bg-[var(--pm-surface-alt)] hover:text-[var(--pm-text)]"
                                x-text="showPassword ? 'Sembunyi' : 'Lihat'"
                            >Lihat</button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2">
                        <label class="inline-flex items-center gap-2.5 cursor-pointer">
                            <input id="remember" name="remember" type="checkbox" class="pm-focus w-4 h-4 rounded border-[var(--pm-border)] accent-[var(--pm-maroon)]">
                            <span class="text-sm text-[var(--pm-muted)]">Ingat sesi saya di perangkat ini</span>
                        </label>
                    </div>

                    <button
                        x-ref="submitBtn"
                        type="submit"
                        class="pm-focus w-full min-h-[48px] px-5 rounded-xl bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-bold shadow-sm transition-colors"
                    >
                        Masuk ke Pusaka Merdeka
                    </button>
                </form>

                <p class="mt-5 text-center text-sm text-[var(--pm-muted)]">
                    Belum punya akun murid?
                    <a href="{{ route('register') }}" class="pm-focus font-bold text-[var(--pm-maroon)] hover:underline">Daftar sekarang</a>
                </p>

                @if (app()->isLocal())
                    <div class="mt-7 pt-5 border-t border-[var(--pm-border)] space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-semibold text-[var(--pm-text)]">Akses Cepat Pengujian Lokal</p>
                            <span class="text-[11px] text-[var(--pm-muted)]">Sandi: <code class="font-mono">password</code></span>
                        </div>
                        <div class="grid grid-cols-3 gap-2">
                            <button
                                type="button"
                                @click="fillDemo('admin@pusakamerdeka.id')"
                                class="pm-focus min-h-[40px] px-3 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] hover:border-[var(--pm-maroon)] text-xs font-semibold transition-colors"
                            >
                                Admin
                            </button>
                            <button
                                type="button"
                                @click="fillDemo('guru@pusakamerdeka.id')"
                                class="pm-focus min-h-[40px] px-3 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] hover:border-[var(--pm-maroon)] text-xs font-semibold transition-colors"
                            >
                                Guru
                            </button>
                            <button
                                type="button"
                                @click="fillDemo('murid@pusakamerdeka.id')"
                                class="pm-focus min-h-[40px] px-3 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] hover:border-[var(--pm-maroon)] text-xs font-semibold transition-colors"
                            >
                                Murid
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
