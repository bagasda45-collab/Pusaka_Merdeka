@extends('layouts.app')

@section('title', 'Daftar Akun - Pusaka Merdeka')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 sm:py-14">
    <div
        x-data="{ showPassword: false }"
        class="grid lg:grid-cols-12 rounded-3xl overflow-hidden border border-[var(--pm-border)] bg-[var(--pm-surface)] shadow-xl"
    >
        {{-- Left Editorial Brand Panel --}}
        <div class="lg:col-span-5 relative overflow-hidden bg-[#7F1D1D] text-white p-7 sm:p-10 flex flex-col justify-between gap-8">
            <svg class="pointer-events-none absolute inset-0 w-full h-full opacity-[0.07]" aria-hidden="true">
                <defs>
                    <pattern id="pm-register-lattice" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M20 0L40 20L20 40L0 20Z" fill="none" stroke="#FFFFFF" stroke-width="1" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#pm-register-lattice)" />
            </svg>

            <div class="relative z-10 space-y-5">
                <div class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-white/10 border border-[#D4A853]/50 text-xs font-semibold tracking-wide text-[#FDE68A]">
                    <span class="w-2 h-2 rounded-full bg-[#D4A853]"></span>
                    Pendaftaran Murid Baru
                </div>

                <div class="space-y-2.5">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">
                        Mulai Belajar,<br>Raih Prestasi.
                    </h1>
                    <p class="text-sm text-white/80 leading-relaxed">
                        Buat akun murid untuk mengakses materi Pendidikan Pancasila, kuis, tugas kelas, leaderboard, dan empat game edukatif.
                    </p>
                </div>
            </div>

            <div class="relative z-10 space-y-3 pt-4 border-t border-white/15">
                <div class="flex items-start gap-3">
                    <span class="w-8 h-8 rounded-lg bg-white/10 border border-white/15 flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                        <svg class="w-4 h-4 text-[#FDE68A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-white">Langsung Aktif</p>
                        <p class="text-xs text-white/75 mt-0.5">Akun murid langsung bisa digunakan untuk belajar dan bermain.</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-8 h-8 rounded-lg bg-white/10 border border-white/15 flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                        <svg class="w-4 h-4 text-[#FDE68A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-white">Kumpulkan XP, Koin & Badge</p>
                        <p class="text-xs text-white/75 mt-0.5">Progres belajar dan pencapaian tersimpan otomatis di akunmu.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Register Form Panel --}}
        <div class="lg:col-span-7 p-7 sm:p-10 flex flex-col justify-center">
            <div class="max-w-md w-full mx-auto">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[var(--pm-maroon)]">Buat Akun Baru</p>
                    <h2 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1">Daftar Akun Murid</h2>
                    <p class="text-sm text-[var(--pm-muted)] mt-1.5">Lengkapi data di bawah ini untuk bergabung ke Pusaka Merdeka.</p>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mt-5 p-3.5 rounded-xl border border-[var(--pm-danger)] bg-[var(--pm-danger-soft)] text-sm text-[var(--pm-danger)] font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register.submit') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-semibold uppercase tracking-wide text-[var(--pm-muted)] mb-1.5">Nama Lengkap</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            placeholder="Contoh: Bagas Pratama"
                            class="pm-focus w-full min-h-[44px] px-3.5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm transition-colors focus:border-[var(--pm-maroon)]"
                        />
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wide text-[var(--pm-muted)] mb-1.5">Email Sekolah</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            placeholder="nama@smkwikrama.sch.id"
                            class="pm-focus w-full min-h-[44px] px-3.5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm transition-colors focus:border-[var(--pm-maroon)]"
                        />
                        <p class="mt-1 text-[11px] text-[var(--pm-muted)]">Wajib menggunakan email sekolah berakhiran <code class="font-mono">@smkwikrama.sch.id</code>.</p>
                    </div>

                    <div>
                        <label for="class_id" class="block text-xs font-semibold uppercase tracking-wide text-[var(--pm-muted)] mb-1.5">Pilih Kelas</label>
                        <select
                            id="class_id"
                            name="class_id"
                            required
                            class="pm-focus w-full min-h-[46px] px-3.5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm transition-colors focus:border-[var(--pm-maroon)]"
                        >
                            <option value="" disabled @selected(! old('class_id'))>-- Pilih Kelas --</option>
                            @foreach ($classes as $c)
                                <option value="{{ $c->id }}" @selected(old('class_id') == $c->id)>Kelas {{ $c->name }} ({{ $c->academic_year }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wide text-[var(--pm-muted)] mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                :type="showPassword ? 'text' : 'password'"
                                required
                                autocomplete="new-password"
                                placeholder="Minimal 8 karakter"
                                class="pm-focus w-full min-h-[46px] px-3.5 pr-20 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm transition-colors focus:border-[var(--pm-maroon)]"
                            />
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="pm-focus absolute right-2 top-1/2 -translate-y-1/2 min-h-[34px] px-2.5 rounded-lg text-xs font-semibold text-[var(--pm-muted)] hover:bg-[var(--pm-surface-alt)] hover:text-[var(--pm-text)]"
                                x-text="showPassword ? 'Sembunyi' : 'Lihat'"
                            >Lihat</button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wide text-[var(--pm-muted)] mb-1.5">Konfirmasi Kata Sandi</label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            :type="showPassword ? 'text' : 'password'"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi kata sandi"
                            class="pm-focus w-full min-h-[46px] px-3.5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm transition-colors focus:border-[var(--pm-maroon)]"
                        />
                    </div>

                    <button
                        type="submit"
                        class="pm-focus w-full min-h-[48px] px-5 rounded-xl bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-bold shadow-sm transition-colors mt-2"
                    >
                        Daftar Sekarang
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-[var(--pm-muted)]">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="pm-focus font-bold text-[var(--pm-maroon)] hover:underline">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
