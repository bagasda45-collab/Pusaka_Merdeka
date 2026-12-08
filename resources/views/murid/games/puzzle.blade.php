@extends('layouts.app')

@section('title', 'Pancasila Puzzle Arcade - Pusaka Merdeka')

@section('content')
@php
    $silaImages = [];
    foreach (range(1, 5) as $num) {
        $found = null;
        foreach (['png', 'webp', 'svg', 'jpg', 'jpeg'] as $ext) {
            $rel = "images/sila/sila-{$num}.{$ext}";
            if (file_exists(public_path($rel))) {
                $found = asset($rel) . '?v=' . filemtime(public_path($rel));
                break;
            }
        }
        $silaImages[$num] = $found;
    }
@endphp
<div
    class="max-w-5xl mx-auto px-4 sm:px-6 py-6 space-y-5"
    x-data="pancasilaPuzzleArcade('{{ route('murid.games.sessions.store', $game) }}', '{{ csrf_token() }}', @js($silaImages), @js($wordLevels ?? []))"
    @keydown.window="handleArcadeKey($event)"
>
    <!-- Header -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">{{ $game->name }}: Arcade &amp; Perisai</h1>
            <p class="text-xs sm:text-sm text-[var(--pm-muted)]">Rakit Perisai Garuda, pilah kartu perilaku jatuh secara langsung, atau susun kata berbatas waktu.</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="toggleAudio()" class="pm-focus min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-xs font-semibold" x-text="muted ? 'Suara: Mati' : 'Suara: Aktif'"></button>
            <a href="{{ route('murid.games.index') }}" class="pm-focus min-h-[40px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-xs font-semibold inline-flex items-center">Hub Game</a>
        </div>
    </div>

    <!-- Mode Switcher & HUD -->
    <div class="flex flex-wrap items-center justify-between gap-3 p-3.5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
        <div class="flex flex-wrap gap-2" role="tablist">
            <button type="button" @click="switchMode('shield')" :class="mode === 'shield' ? 'bg-[var(--pm-maroon)] text-white' : 'border border-[var(--pm-border)]'" class="pm-focus min-h-[40px] px-3.5 rounded-lg text-xs font-semibold">1. Rakit Perisai Garuda</button>
            <button type="button" @click="switchMode('arcade')" :class="mode === 'arcade' ? 'bg-[var(--pm-maroon)] text-white' : 'border border-[var(--pm-border)]'" class="pm-focus min-h-[40px] px-3.5 rounded-lg text-xs font-semibold">2. Pilah Perilaku Arcade</button>
            <button type="button" @click="switchMode('words')" :class="mode === 'words' ? 'bg-[var(--pm-maroon)] text-white' : 'border border-[var(--pm-border)]'" class="pm-focus min-h-[40px] px-3.5 rounded-lg text-xs font-semibold">3. Susun Kata Cepat</button>
        </div>
        <div class="flex items-center gap-4 text-xs font-bold pm-tabular">
            <span class="text-[var(--pm-red)]" x-text="'Hati: ' + hearts + '/3'"></span>
            <span class="text-[var(--pm-orange)]" x-text="'Combo: x' + combo"></span>
            <span x-text="'Skor: ' + score"></span>
        </div>
    </div>

    <!-- MODE 1: RAKIT PERISAI GARUDA (Interactive Heraldic SVG) -->
    <section x-show="mode === 'shield'" class="p-6 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
        <div class="lg:col-span-6 flex flex-col items-center space-y-3">
            <p class="text-xs font-semibold text-[var(--pm-muted)] text-center">Klik keping simbol di kanan lalu klik ruang perisai (atau seret langsung ke perisai)</p>
            <svg viewBox="0 0 360 390" class="w-full max-w-[330px] h-auto select-none drop-shadow-sm" role="img" aria-label="Perisai Garuda Pancasila Interaktif">
                <defs>
                    <clipPath id="garuda-shield-clip">
                        <path d="M 38 22 H 322 V 188 C 322 284 242 344 180 370 C 118 344 38 284 38 188 Z" />
                    </clipPath>
                </defs>

                <!-- 4 Ruang Kuadran di dalam ClipPath Perisai -->
                <g clip-path="url(#garuda-shield-clip)">
                    <!-- Kiri Atas: Sila 4 (Kepala Banteng - Latar Merah) -->
                    <g @click="placeOnSlot(4)" @dragover.prevent @drop="placeOnSlot(4)" class="cursor-pointer group">
                        <rect x="38" y="22" width="142" height="168" fill="#B91C1C" :fill-opacity="placed[4] ? '1' : '0.88'" class="transition-opacity group-hover:opacity-100" />
                        <g x-show="Boolean(placed[4])">
                            @if ($silaImages[4])
                                <image href="{{ $silaImages[4] }}" x="56" y="52" width="96" height="96" preserveAspectRatio="xMidYMid meet" />
                            @else
                                <g transform="translate(102, 102)">
                                    <path d="M -26 -14 C -28 -26 -14 -30 -8 -18 L 8 -18 C 14 -30 28 -26 26 -14 C 22 -8 18 -4 16 4 L 12 20 L -12 20 L -16 4 C -18 -4 -22 -8 -26 -14 Z" fill="#18181B" stroke="#F8FAFC" stroke-width="1.5" />
                                    <circle cx="-6" cy="-2" r="2" fill="#F8FAFC" />
                                    <circle cx="6" cy="-2" r="2" fill="#F8FAFC" />
                                </g>
                            @endif
                        </g>
                        <g x-show="!placed[4]">
                            <circle cx="102" cy="98" r="26" fill="none" stroke="#FFFFFF" stroke-opacity="0.65" stroke-width="2" stroke-dasharray="5 4" />
                            <text x="102" y="96" text-anchor="middle" font-size="11" font-weight="bold" fill="#FFFFFF">Sila 4</text>
                            <text x="102" y="110" text-anchor="middle" font-size="9" fill="#FEE2E2">Klik / Taruh</text>
                        </g>
                    </g>

                    <!-- Kanan Atas: Sila 3 (Pohon Beringin - Latar Putih) -->
                    <g @click="placeOnSlot(3)" @dragover.prevent @drop="placeOnSlot(3)" class="cursor-pointer group">
                        <rect x="180" y="22" width="142" height="168" fill="#FFFFFF" :fill-opacity="placed[3] ? '1' : '0.94'" />
                        <g x-show="Boolean(placed[3])">
                            @if ($silaImages[3])
                                <image href="{{ $silaImages[3] }}" x="208" y="52" width="96" height="96" preserveAspectRatio="xMidYMid meet" />
                            @else
                                <g transform="translate(258, 102)">
                                    <path d="M 0 -28 C 20 -28 30 -14 24 0 C 20 8 10 8 8 10 L 12 24 H -12 L -8 10 C -10 8 -20 8 -24 0 C -30 -14 -20 -28 0 -28 Z" fill="#15803D" />
                                    <path d="M -5 10 L -14 24 M 5 10 L 14 24 M 0 10 V 24" stroke="#78350F" stroke-width="2.5" stroke-linecap="round" />
                                </g>
                            @endif
                        </g>
                        <g x-show="!placed[3]">
                            <circle cx="258" cy="98" r="26" fill="none" stroke="#64748B" stroke-opacity="0.65" stroke-width="2" stroke-dasharray="5 4" />
                            <text x="258" y="96" text-anchor="middle" font-size="11" font-weight="bold" fill="#0F172A">Sila 3</text>
                            <text x="258" y="110" text-anchor="middle" font-size="9" fill="#475569">Klik / Taruh</text>
                        </g>
                    </g>

                    <!-- Kiri Bawah: Sila 5 (Padi dan Kapas - Latar Putih) -->
                    <g @click="placeOnSlot(5)" @dragover.prevent @drop="placeOnSlot(5)" class="cursor-pointer group">
                        <rect x="38" y="190" width="142" height="184" fill="#FFFFFF" :fill-opacity="placed[5] ? '1' : '0.94'" />
                        <g x-show="Boolean(placed[5])">
                            @if ($silaImages[5])
                                <image href="{{ $silaImages[5] }}" x="66" y="216" width="96" height="96" preserveAspectRatio="xMidYMid meet" />
                            @else
                                <g transform="translate(108, 266)">
                                    <path d="M -18 20 C -22 0 -14 -18 -2 -26" fill="none" stroke="#D97706" stroke-width="3" stroke-linecap="round" />
                                    <circle cx="-18" cy="6" r="4" fill="#F59E0B" />
                                    <circle cx="-15" cy="-6" r="4" fill="#F59E0B" />
                                    <circle cx="-9" cy="-16" r="4" fill="#F59E0B" />
                                    <path d="M 18 20 C 22 0 14 -18 4 -24" fill="none" stroke="#15803D" stroke-width="3" stroke-linecap="round" />
                                    <circle cx="17" cy="4" r="5" fill="#F8FAFC" stroke="#15803D" stroke-width="2" />
                                    <circle cx="13" cy="-9" r="5" fill="#F8FAFC" stroke="#15803D" stroke-width="2" />
                                    <circle cx="6" cy="-19" r="4.5" fill="#F8FAFC" stroke="#15803D" stroke-width="2" />
                                </g>
                            @endif
                        </g>
                        <g x-show="!placed[5]">
                            <circle cx="110" cy="264" r="26" fill="none" stroke="#64748B" stroke-opacity="0.65" stroke-width="2" stroke-dasharray="5 4" />
                            <text x="110" y="262" text-anchor="middle" font-size="11" font-weight="bold" fill="#0F172A">Sila 5</text>
                            <text x="110" y="276" text-anchor="middle" font-size="9" fill="#475569">Klik / Taruh</text>
                        </g>
                    </g>

                    <!-- Kanan Bawah: Sila 2 (Rantai Emas - Latar Merah) -->
                    <g @click="placeOnSlot(2)" @dragover.prevent @drop="placeOnSlot(2)" class="cursor-pointer group">
                        <rect x="180" y="190" width="142" height="184" fill="#B91C1C" :fill-opacity="placed[2] ? '1' : '0.88'" />
                        <g x-show="Boolean(placed[2])">
                            @if ($silaImages[2])
                                <image href="{{ $silaImages[2] }}" x="198" y="216" width="96" height="96" preserveAspectRatio="xMidYMid meet" />
                            @else
                                <g transform="translate(250, 266)">
                                    <circle cx="0" cy="0" r="20" fill="none" stroke="#FACC15" stroke-width="4" stroke-dasharray="9 5" />
                                    <rect x="-8" y="-24" width="16" height="10" rx="2" fill="none" stroke="#FDE047" stroke-width="3" />
                                    <rect x="-8" y="14" width="16" height="10" rx="2" fill="none" stroke="#FDE047" stroke-width="3" />
                                </g>
                            @endif
                        </g>
                        <g x-show="!placed[2]">
                            <circle cx="250" cy="264" r="26" fill="none" stroke="#FFFFFF" stroke-opacity="0.65" stroke-width="2" stroke-dasharray="5 4" />
                            <text x="250" y="262" text-anchor="middle" font-size="11" font-weight="bold" fill="#FFFFFF">Sila 2</text>
                            <text x="250" y="276" text-anchor="middle" font-size="9" fill="#FEE2E2">Klik / Taruh</text>
                        </g>
                    </g>

                    <!-- Garis Khatulistiwa (Garis Hitam Tebal Horizontal) & Pembagi Vertikal -->
                    <line x1="38" y1="190" x2="322" y2="190" stroke="#18181B" stroke-width="8" />
                    <line x1="180" y1="22" x2="180" y2="372" stroke="#18181B" stroke-width="4" />
                </g>

                <!-- Bingkai Luar Perisai Garuda (Emas & Hitam) -->
                <path d="M 38 22 H 322 V 188 C 322 284 242 344 180 370 C 118 344 38 284 38 188 Z" fill="none" stroke="#18181B" stroke-width="7" />
                <path d="M 38 22 H 322 V 188 C 322 284 242 344 180 370 C 118 344 38 284 38 188 Z" fill="none" stroke="#D97706" stroke-width="2.5" />

                <!-- Perisai Kecil Tengah: Sila 1 (Bintang Emas - Latar Hitam) -->
                <g @click="placeOnSlot(1)" @dragover.prevent @drop="placeOnSlot(1)" class="cursor-pointer">
                    <path d="M 134 134 H 226 V 196 C 226 226 198 244 180 254 C 162 244 134 226 134 196 Z" fill="#18181B" stroke="#D97706" stroke-width="3.5" />
                    <g x-show="Boolean(placed[1])">
                        @if ($silaImages[1])
                            <image href="{{ $silaImages[1] }}" x="148" y="160" width="64" height="64" preserveAspectRatio="xMidYMid meet" />
                        @else
                            <polygon points="180,156 188,180 214,180 193,195 201,220 180,205 159,220 167,195 146,180 172,180" fill="#FACC15" stroke="#FEF08A" stroke-width="1.5" />
                        @endif
                    </g>
                    <g x-show="!placed[1]">
                        <text x="180" y="188" text-anchor="middle" font-size="11" font-weight="bold" fill="#FACC15">Sila 1</text>
                        <text x="180" y="204" text-anchor="middle" font-size="9" fill="#E2E8F0">Tengah</text>
                    </g>
                </g>
            </svg>
        </div>

        <div class="lg:col-span-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold">Keping Simbol Garuda</h2>
                <button type="button" @click="resetShield()" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-border)] text-xs font-semibold">Reset Perisai</button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <template x-for="piece in shieldPieces" :key="piece.sila">
                    <button
                        type="button"
                        draggable="true"
                        @dragstart="selectedPiece = piece"
                        @click="selectedPiece = piece; window.GameAudio?.playClick()"
                        :disabled="Boolean(placed[piece.sila])"
                        :class="[
                            placed[piece.sila] ? 'opacity-40 cursor-not-allowed border-[var(--pm-success)]' : '',
                            selectedPiece?.sila === piece.sila ? 'border-[var(--pm-orange)] ring-2 ring-[var(--pm-orange)]' : 'border-[var(--pm-border)]'
                        ]"
                        class="pm-focus p-3.5 rounded-xl border bg-[var(--pm-surface-alt)] text-left flex items-center gap-3 transition-all"
                    >
                        <span class="w-11 h-11 rounded-lg bg-[var(--pm-surface)] border border-[var(--pm-border)] flex items-center justify-center shrink-0 overflow-hidden p-1" aria-hidden="true">
                            <img x-show="silaImages[piece.sila]" :src="silaImages[piece.sila]" :alt="piece.label" class="w-full h-full object-contain" />
                            <svg x-show="!silaImages[piece.sila]" viewBox="0 0 40 40" class="w-7 h-7">
                                <g x-show="piece.sila === 1">
                                    <polygon points="20,4 24,15 36,15 26,22 30,34 20,27 10,34 14,22 4,15 16,15" fill="#EAB308" />
                                </g>
                                <g x-show="piece.sila === 2">
                                    <circle cx="20" cy="20" r="11" fill="none" stroke="#EAB308" stroke-width="4" stroke-dasharray="7 4" />
                                </g>
                                <g x-show="piece.sila === 3">
                                    <path d="M 20 6 C 30 6 34 14 31 22 C 29 26 24 26 23 27 L 25 34 H 15 L 17 27 C 16 26 11 26 9 22 C 6 14 10 6 20 6 Z" fill="#15803D" />
                                </g>
                                <g x-show="piece.sila === 4">
                                    <path d="M 7 13 C 6 6 13 5 16 11 L 24 11 C 27 5 34 6 33 13 C 31 17 28 19 27 24 L 25 32 H 15 L 13 24 C 12 19 9 17 7 13 Z" fill="#1E293B" />
                                </g>
                                <g x-show="piece.sila === 5">
                                    <path d="M 11 32 C 8 21 12 12 19 7" fill="none" stroke="#D97706" stroke-width="3" stroke-linecap="round" />
                                    <path d="M 29 32 C 32 21 28 12 21 7" fill="none" stroke="#15803D" stroke-width="3" stroke-linecap="round" />
                                    <circle cx="27" cy="18" r="3.5" fill="#FFFFFF" stroke="#15803D" stroke-width="1.5" />
                                </g>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="font-bold text-sm truncate" x-text="piece.label"></p>
                            <p class="text-xs text-[var(--pm-muted)] truncate" x-text="piece.hint"></p>
                        </div>
                    </button>
                </template>
            </div>
        </div>
    </section>

    <!-- MODE 2: PILAH PERILAKU ARCADE (Kartu Cepat Sesuai / Tidak Sesuai) -->
    <section x-show="mode === 'arcade'" x-cloak class="p-6 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-lg font-bold">Pilah Perilaku Pancasila</h2>
                    <span class="text-xs font-bold px-2.5 py-0.5 rounded bg-[var(--pm-sky-soft)] text-[var(--pm-sky)]" x-text="'Level ' + arcadeLevel + ' (' + arcadeLevelLabel + ')'"></span>
                </div>
                <p class="text-xs text-[var(--pm-muted)] mt-0.5">Tentukan apakah situasi di bawah mencerminkan nilai Pancasila sebelum waktu habis.</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs font-semibold text-[var(--pm-muted)] pm-tabular" x-text="'Kartu ' + Math.min(arcadeIndex + 1, arcadeDeck.length) + ' / ' + arcadeDeck.length"></span>
                <button type="button" @click="startArcade()" class="pm-focus min-h-[38px] px-3.5 rounded-lg border border-[var(--pm-border)] text-xs font-semibold">Mulai Ulang</button>
            </div>
        </div>

        <!-- Timer Bar per Pertanyaan -->
        <div class="space-y-1.5" x-show="arcadeCard">
            <div class="flex items-center justify-between text-xs font-bold pm-tabular">
                <span class="text-[var(--pm-muted)]">Batas Waktu Pertanyaan</span>
                <span :class="arcadeTimeLeft <= 4 ? 'text-[var(--pm-red)]' : 'text-[var(--pm-text)]'" x-text="'00:' + String(arcadeTimeLeft).padStart(2, '0')"></span>
            </div>
            <div class="w-full h-2 rounded-full bg-[var(--pm-surface-alt)] overflow-hidden">
                <div
                    class="h-full transition-all duration-300"
                    :class="arcadeTimeLeft <= 4 ? 'bg-[var(--pm-red)]' : 'bg-[var(--pm-orange)]'"
                    :style="`width: ${(arcadeTimeLeft / arcadeMaxTime) * 100}%`"
                ></div>
            </div>
        </div>

        <!-- Kartu Situasi -->
        <template x-if="arcadeCard">
            <div class="p-6 sm:p-8 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-center space-y-5">
                <p class="text-lg sm:text-xl font-bold leading-snug max-w-2xl mx-auto" x-text="arcadeCard.text"></p>
                <p class="text-xs sm:text-sm text-[var(--pm-muted)]">Apakah tindakan tersebut mencerminkan nilai Pancasila?</p>

                <!-- Tombol Sesuai / Tidak Sesuai -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-w-lg mx-auto pt-1" x-show="!arcadeAnswered">
                    <button
                        type="button"
                        @click="answerArcade(true)"
                        class="pm-focus min-h-[52px] px-6 rounded-xl bg-[var(--pm-success)] text-white text-sm font-bold hover:opacity-95 transition-opacity"
                    >
                        Sesuai
                    </button>
                    <button
                        type="button"
                        @click="answerArcade(false)"
                        class="pm-focus min-h-[52px] px-6 rounded-xl bg-[var(--pm-red)] text-white text-sm font-bold hover:opacity-95 transition-opacity"
                    >
                        Tidak Sesuai
                    </button>
                </div>

                <!-- Penjelasan Nilai Pancasila Setelah Menjawab -->
                <div x-show="arcadeAnswered" x-cloak class="max-w-xl mx-auto p-4 rounded-xl border bg-[var(--pm-surface)] text-left space-y-3" :class="arcadeLastCorrect ? 'border-[var(--pm-success)]' : 'border-[var(--pm-red)]'">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase" :class="arcadeLastCorrect ? 'text-[var(--pm-success)]' : 'text-[var(--pm-red)]'" x-text="arcadeLastCorrect ? 'Jawaban Tepat!' : (arcadeTimedOut ? 'Waktu Habis!' : 'Kurang Tepat')"></span>
                        <span class="text-xs font-semibold text-[var(--pm-sky)]" x-text="arcadeCard.silaLabel"></span>
                    </div>
                    <p class="text-sm text-[var(--pm-text)] leading-relaxed" x-text="arcadeCard.explanation"></p>
                    <div class="flex justify-end" x-show="hearts > 0 && arcadeRunning">
                        <button type="button" @click="nextArcadeCard()" class="pm-focus min-h-[40px] px-4 rounded-lg bg-[var(--pm-maroon)] text-white text-xs font-semibold">
                            <span x-text="arcadeIndex + 1 < arcadeDeck.length ? 'Kartu Berikutnya' : 'Lihat Hasil Akhir'"></span>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </section>

    <!-- MODE 3: SUSUN KATA CEPAT (10 Level x 5 Kata dari Database) -->
    <section x-show="mode === 'words'" x-cloak class="p-6 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-6">
        <!-- LAYAR 1: PEMILIHAN 10 LEVEL -->
        <div x-show="wordView === 'select'" class="space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-bold tracking-tight">Susun Kata Cepat</h2>
                    <p class="text-sm text-[var(--pm-muted)] mt-0.5">Pilih level tantanganmu. Selesaikan 5 kata di tiap level untuk membuka level berikutnya.</p>
                </div>
                <span class="text-xs font-bold px-3 py-1.5 rounded-lg bg-[var(--pm-sky-soft)] text-[var(--pm-sky)] pm-tabular" x-text="unlockedWordLevelsCount + '/10 terbuka'"></span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                <template x-for="lvl in wordLevels" :key="lvl.id">
                    <button
                        type="button"
                        @click="selectWordLevel(lvl)"
                        :disabled="!lvl.unlocked"
                        :class="[
                            !lvl.unlocked ? 'opacity-50 cursor-not-allowed bg-[var(--pm-surface-alt)] border-[var(--pm-border)]' : 'bg-[var(--pm-surface-alt)] hover:border-[var(--pm-maroon)]',
                            selectedWordLevel?.id === lvl.id && lvl.unlocked ? 'border-[var(--pm-maroon)] ring-2 ring-[var(--pm-maroon)] bg-[var(--pm-surface)]' : 'border-[var(--pm-border)]'
                        ]"
                        class="pm-focus p-3.5 rounded-xl border text-left space-y-1.5 transition-all"
                    >
                        <div class="flex items-center justify-between gap-1">
                            <span class="w-6 h-6 rounded-md text-xs font-bold flex items-center justify-center pm-tabular" :class="lvl.is_completed ? 'bg-[var(--pm-success)] text-white' : (lvl.unlocked ? 'bg-[var(--pm-maroon)] text-white' : 'bg-[var(--pm-border)] text-[var(--pm-muted)]')" x-text="lvl.level_number"></span>
                            <span class="text-[11px] font-semibold" :class="lvl.is_completed ? 'text-[var(--pm-success)]' : (lvl.unlocked ? 'text-[var(--pm-sky)]' : 'text-[var(--pm-muted)]')" x-text="lvl.is_completed ? 'Selesai' : (lvl.unlocked ? 'Tersedia' : 'Terkunci')"></span>
                        </div>
                        <p class="font-bold text-sm leading-tight truncate" x-text="lvl.name"></p>
                        <p class="text-[11px] text-[var(--pm-muted)]" x-text="lvl.difficulty"></p>
                        <div x-show="lvl.is_completed" class="pt-1 text-[11px] font-bold text-[var(--pm-orange)] pm-tabular" x-text="lvl.stars + ' Bintang | Best: ' + lvl.best_score"></div>
                    </button>
                </template>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-[var(--pm-border)]" x-show="selectedWordLevel">
                <div class="text-xs text-[var(--pm-muted)] pm-tabular">
                    Level terpilih: <strong class="text-[var(--pm-text)]" x-text="'Level ' + selectedWordLevel?.level_number + ' (' + selectedWordLevel?.name + ')'"></strong>
                    | 5 Ronde | Waktu <strong x-text="selectedWordLevel?.duration_seconds + ' detik'"></strong>
                </div>
                <button type="button" @click="startSelectedWordLevel()" class="pm-focus min-h-[44px] px-5 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold" x-text="'Mulai Level ' + selectedWordLevel?.level_number"></button>
            </div>
        </div>

        <!-- LAYAR 2: ARENA PERMAINAN 5 RONDE -->
        <div x-show="wordView === 'play'" x-cloak class="space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-lg font-bold" x-text="'LEVEL ' + activeWordLevel?.level_number + ': ' + activeWordLevel?.name"></h2>
                        <span class="text-xs font-bold px-2.5 py-0.5 rounded bg-[var(--pm-sky-soft)] text-[var(--pm-sky)] pm-tabular" x-text="'Ronde ' + (wordRoundIndex + 1) + ' dari ' + (activeWordLevel?.questions.length || 5)"></span>
                    </div>
                    <p class="text-xs text-[var(--pm-muted)] mt-0.5">Susun huruf acak di bawah lalu tekan Periksa Jawaban.</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-sm font-bold pm-tabular" :class="wordTimeLeft <= 10 ? 'text-[var(--pm-red)]' : 'text-[var(--pm-text)]'" x-text="formatSeconds(wordTimeLeft)"></span>
                    <button type="button" @click="backToWordLevels()" class="pm-focus min-h-[38px] px-3.5 rounded-lg border border-[var(--pm-border)] text-xs font-semibold">Pilih Level</button>
                </div>
            </div>

            <template x-if="currentWordItem">
                <div class="p-6 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] space-y-5 text-center">
                    <div class="max-w-xl mx-auto p-3.5 rounded-xl bg-[var(--pm-surface)] border border-[var(--pm-border)]">
                        <p class="text-[11px] font-bold uppercase text-[var(--pm-sky)]">Petunjuk</p>
                        <p class="text-sm sm:text-base font-semibold mt-1" x-text="currentWordItem.clue"></p>
                    </div>

                    <!-- Slot Jawaban Huruf -->
                    <div class="flex flex-wrap justify-center gap-1.5 sm:gap-2">
                        <template x-for="(slot, idx) in wordSlots" :key="idx">
                            <button
                                type="button"
                                @click="removeWordSlot(idx)"
                                :disabled="!slot || wordSolved"
                                :class="[
                                    slot ? 'bg-[var(--pm-maroon)] text-white border-[var(--pm-maroon)]' : 'bg-[var(--pm-surface)] border-dashed border-[var(--pm-border)] text-[var(--pm-muted)]',
                                    wordSolved ? 'bg-[var(--pm-success)] border-[var(--pm-success)]' : ''
                                ]"
                                class="pm-focus w-9 h-11 sm:w-11 sm:h-13 rounded-lg border-2 text-base sm:text-lg font-bold uppercase flex items-center justify-center transition-colors"
                                x-text="slot ? slot.char : ''"
                            ></button>
                        </template>
                    </div>

                    <!-- Ubin Huruf Acak -->
                    <div class="flex flex-wrap justify-center gap-1.5 sm:gap-2" x-show="!wordSolved">
                        <template x-for="(tile, idx) in wordPool" :key="tile.id">
                            <button
                                type="button"
                                @click="pickLetter(idx)"
                                :disabled="tile.used"
                                :class="tile.used ? 'opacity-25 cursor-not-allowed' : 'hover:border-[var(--pm-orange)] hover:-translate-y-0.5'"
                                class="pm-focus w-9 h-11 sm:w-11 sm:h-13 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-base sm:text-lg font-bold uppercase flex items-center justify-center transition-all"
                                x-text="tile.char"
                            ></button>
                        </template>
                    </div>

                    <!-- Tombol Kontrol & Periksa Jawaban -->
                    <div class="flex flex-wrap items-center justify-center gap-2.5" x-show="!wordSolved">
                        <button type="button" @click="backspaceLetter()" class="pm-focus min-h-[42px] px-4 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-xs font-semibold">Hapus</button>
                        <button type="button" @click="clearWordSlots()" class="pm-focus min-h-[42px] px-4 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-xs font-semibold">Reset</button>
                        <button type="button" @click="useWordHint()" :disabled="wordHintsLeft <= 0" :class="wordHintsLeft <= 0 && 'opacity-40 cursor-not-allowed'" class="pm-focus min-h-[42px] px-4 rounded-lg bg-[var(--pm-sky-soft)] text-[var(--pm-sky)] text-xs font-bold" x-text="'Buka 1 Huruf (' + wordHintsLeft + ')'"></button>
                        <button type="button" @click="checkWordAnswer()" class="pm-focus min-h-[42px] px-5 rounded-lg bg-[var(--pm-orange)] text-white text-xs font-bold">Periksa Jawaban</button>
                    </div>

                    <!-- Penjelasan Makna Kata Setelah Benar -->
                    <div x-show="wordSolved" x-cloak class="max-w-xl mx-auto p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-surface)] text-left space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold uppercase text-[var(--pm-success)]" x-text="'Benar! +' + wordLastBonus + ' Poin'"></span>
                            <span class="text-xs font-bold text-[var(--pm-orange)]" x-text="currentWordItem.word"></span>
                        </div>
                        <p class="text-sm text-[var(--pm-text)] leading-relaxed" x-text="currentWordItem.explanation"></p>
                        <div class="flex justify-end">
                            <button type="button" @click="nextWordRound()" class="pm-focus min-h-[40px] px-4 rounded-lg bg-[var(--pm-maroon)] text-white text-xs font-semibold">
                                <span x-text="wordRoundIndex + 1 < activeWordLevel.questions.length ? 'Ronde Berikutnya' : 'Selesaikan Level'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- LAYAR 3: RINGKASAN SELESAI LEVEL -->
        <div x-show="wordView === 'summary'" x-cloak class="p-6 rounded-2xl border border-[var(--pm-success)] bg-[var(--pm-surface-alt)] text-center space-y-4">
            <span class="text-xs font-bold px-3 py-1 rounded bg-[var(--pm-success-soft)] text-[var(--pm-success)]" x-text="'Level ' + activeWordLevel?.level_number + ' Selesai!'"></span>
            <h3 class="text-2xl font-bold" x-text="wordEarnedStars + ' Bintang | Skor: ' + score"></h3>
            <p class="text-sm text-[var(--pm-muted)]" x-text="wordSummaryText"></p>
            <div class="flex flex-wrap justify-center gap-3 pt-2">
                <button type="button" @click="backToWordLevels()" class="pm-focus min-h-[44px] px-5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-sm font-semibold">Daftar 10 Level</button>
                <button type="button" x-show="nextUnlockedWordLevel" @click="playNextWordLevel()" class="pm-focus min-h-[44px] px-5 rounded-lg bg-[var(--pm-maroon)] text-white text-sm font-semibold" x-text="'Lanjut Level ' + nextUnlockedWordLevel?.level_number"></button>
            </div>
        </div>
    </section>

    <!-- Banner Status & Reward -->
    <div x-show="feedback" x-cloak role="status" :class="won ? 'border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-[var(--pm-success)]' : 'border-[var(--pm-red)] bg-red-50 dark:bg-red-950/30 text-[var(--pm-red)]'" class="p-4 rounded-xl border text-sm font-semibold" x-text="feedback"></div>
</div>

<script>
function pancasilaPuzzleArcade(saveUrl, csrfToken, silaImages = {}, initialWordLevels = []) {
    const shieldPieces = [
        { sila: 1, label: 'Bintang Emas', hint: 'Ketuhanan Yang Maha Esa' },
        { sila: 2, label: 'Rantai Emas', hint: 'Kemanusiaan yang Adil dan Beradab' },
        { sila: 3, label: 'Pohon Beringin', hint: 'Persatuan Indonesia' },
        { sila: 4, label: 'Kepala Banteng', hint: 'Kerakyatan & Musyawarah' },
        { sila: 5, label: 'Padi dan Kapas', hint: 'Keadilan Sosial' }
    ];

    const arcadeDeck = [
        {
            level: 1, time: 15, isAppropriate: true, silaLabel: 'Sila ke-2',
            text: 'Membantu teman yang sedang kesulitan tanpa membeda-bedakan.',
            explanation: 'Tindakan ini mencerminkan Sila ke-2 (Kemanusiaan yang Adil dan Beradab) karena menolong sesama tanpa diskriminasi.'
        },
        {
            level: 1, time: 15, isAppropriate: false, silaLabel: 'Sila ke-3',
            text: 'Membeda-bedakan teman berdasarkan asal daerah atau suku.',
            explanation: 'Tidak sesuai dengan Sila ke-3 (Persatuan Indonesia) dan semboyan Bhinneka Tunggal Ika yang menjunjung persatuan dalam keberagaman.'
        },
        {
            level: 1, time: 15, isAppropriate: true, silaLabel: 'Sila ke-3',
            text: 'Melakukan kerja bakti membersihkan lingkungan kelas bersama.',
            explanation: 'Kerja bakti menumbuhkan semangat gotong royong dan memperkuat Persatuan Indonesia (Sila ke-3).'
        },
        {
            level: 2, time: 12, isAppropriate: true, silaLabel: 'Sila ke-4',
            text: 'Menghormati teman yang berbeda pendapat saat diskusi kelompok.',
            explanation: 'Menghargai perbedaan pendapat adalah inti dari Sila ke-4 (Kerakyatan yang Dipimpin oleh Hikmat Kebijaksanaan dalam Permusyawaratan/Perwakilan).'
        },
        {
            level: 2, time: 12, isAppropriate: true, silaLabel: 'Sila ke-4',
            text: 'Mengikuti musyawarah kelas dan menghargai hasil keputusan bersama.',
            explanation: 'Aktif bermusyawarah dan menghormati keputusan mufakat mencerminkan nilai demokrasi Pancasila pada Sila ke-4.'
        },
        {
            level: 2, time: 12, isAppropriate: false, silaLabel: 'Sila ke-4',
            text: 'Memotong pembicaraan teman karena merasa pendapat sendiri paling benar.',
            explanation: 'Memaksakan kehendak bertentangan dengan semangat musyawarah mufakat dan sikap saling menghormati pada Sila ke-4.'
        },
        {
            level: 3, time: 10, isAppropriate: true, silaLabel: 'Sila ke-1',
            text: 'Memberi kesempatan teman beribadah sesuai keyakinannya tanpa mengganggu.',
            explanation: 'Toleransi antarumat beragama merupakan penerapan nyata Sila ke-1 (Ketuhanan Yang Maha Esa).'
        },
        {
            level: 3, time: 10, isAppropriate: false, silaLabel: 'Sila ke-5',
            text: 'Mengutamakan kepentingan kelompok sendiri saat pembagian fasilitas sekolah.',
            explanation: 'Sikap tidak adil terhadap hak siswa lain bertentangan dengan Sila ke-5 (Keadilan Sosial bagi Seluruh Rakyat Indonesia).'
        },
        {
            level: 3, time: 10, isAppropriate: true, silaLabel: 'Sila ke-4 & 5',
            text: 'Melaksanakan keputusan musyawarah kelas dengan penuh tanggung jawab meski usulan pribadi tidak terpilih.',
            explanation: 'Menerima dan menjalankan hasil mufakat dengan lapang dada mencerminkan kedewasaan berdemokrasi (Sila ke-4) dan keadilan bersama (Sila ke-5).'
        }
    ];

    const wordDeck = [
        {
            word: 'KEADILAN',
            clue: 'Inti Sila ke-5: bersikap adil dan tidak berat sebelah kepada sesama.',
            meaning: 'Keadilan berarti menempatkan hak dan kewajiban secara seimbang bagi seluruh rakyat Indonesia tanpa diskriminasi (Sila ke-5).'
        },
        {
            word: 'PERSATUAN',
            clue: 'Inti Sila ke-3: bersatu dalam keberagaman Bhinneka Tunggal Ika.',
            meaning: 'Persatuan adalah tekad menjaga keutuhan bangsa Indonesia di atas perbedaan suku, agama, ras, dan budaya (Sila ke-3).'
        },
        {
            word: 'KETUHANAN',
            clue: 'Inti Sila ke-1: beriman dan saling menghormati antarumat beragama.',
            meaning: 'Ketuhanan Yang Maha Esa menegaskan pengakuan bangsa Indonesia terhadap Tuhan serta kebebasan dan toleransi beragama (Sila ke-1).'
        },
        {
            word: 'DEMOKRASI',
            clue: 'Sistem pemerintahan dari rakyat, oleh rakyat, dan untuk rakyat.',
            meaning: 'Demokrasi Pancasila mengutamakan kedaulatan rakyat yang dijalankan dengan hikmat kebijaksanaan melalui musyawarah mufakat (Sila ke-4).'
        },
        {
            word: 'MUSYAWARAH',
            clue: 'Cara mengambil keputusan bersama dengan mendengar semua pendapat.',
            meaning: 'Musyawarah adalah pembahasan bersama untuk mencapai mufakat demi kepentingan bersama tanpa memaksakan kehendak (Sila ke-4).'
        },
        {
            word: 'KEMANUSIAAN',
            clue: 'Inti Sila ke-2: menjunjung tinggi martabat dan hak asasi manusia.',
            meaning: 'Kemanusiaan yang Adil dan Beradab mengajarkan sikap saling menghargai, berempati, dan memperlakukan sesama secara bermartabat (Sila ke-2).'
        }
    ];

    return {
        silaImages,
        muted: window.GameAudio ? window.GameAudio.muted : false,
        mode: 'shield',
        hearts: 3,
        combo: 1,
        score: 0,
        won: false,
        feedback: '',

        // Mode 1: Shield
        shieldPieces: [...shieldPieces].sort(() => Math.random() - 0.5),
        selectedPiece: null,
        placed: {},

        // Mode 2: Pilah Perilaku (Kartu Cepat Sesuai / Tidak Sesuai)
        arcadeDeck,
        arcadeRunning: false,
        arcadeIndex: 0,
        arcadeCard: null,
        arcadeTimeLeft: 15,
        arcadeMaxTime: 15,
        arcadeTimer: null,
        arcadeAnswered: false,
        arcadeLastCorrect: false,
        arcadeTimedOut: false,

        get arcadeLevel() {
            return this.arcadeCard ? this.arcadeCard.level : 1;
        },
        get arcadeLevelLabel() {
            return this.arcadeLevel === 1 ? 'Mudah' : (this.arcadeLevel === 2 ? 'Menengah' : 'Sulit');
        },

        // Mode 3: Susun Kata Cepat (10 Level x 5 Ronde)
        wordLevels: initialWordLevels,
        wordView: 'select',
        selectedWordLevel: initialWordLevels[0] || null,
        activeWordLevel: null,
        wordRoundIndex: 0,
        wordRoundAttempts: [],
        wordRoundStartTs: 0,
        wordPool: [],
        wordSlots: [],
        wordTimeLeft: 45,
        wordTimer: null,
        wordHintsLeft: 2,
        wordSolved: false,
        wordLastBonus: 0,
        wordEarnedStars: 0,
        wordSummaryText: '',

        get unlockedWordLevelsCount() {
            return this.wordLevels.filter(l => l.unlocked).length;
        },
        get currentWordItem() {
            return this.activeWordLevel?.questions?.[this.wordRoundIndex] || null;
        },
        get nextUnlockedWordLevel() {
            if (!this.activeWordLevel) return null;
            return this.wordLevels.find(l => l.level_number === this.activeWordLevel.level_number + 1 && l.unlocked) || null;
        },

        init() {
            this.resetShield();
        },
        toggleAudio() {
            if (window.GameAudio) this.muted = window.GameAudio.toggleMute();
        },
        switchMode(nextMode) {
            this.stopTimers();
            this.mode = nextMode;
            this.hearts = 3;
            this.combo = 1;
            this.score = 0;
            this.won = false;
            this.feedback = '';
            if (nextMode === 'shield') this.resetShield();
            if (nextMode === 'arcade') this.startArcade();
            if (nextMode === 'words') this.startWords();
        },
        stopTimers() {
            this.arcadeRunning = false;
            if (this.arcadeTimer) clearInterval(this.arcadeTimer);
            if (this.wordTimer) clearInterval(this.wordTimer);
        },

        // --- MODE 1: SHIELD ---
        resetShield() {
            this.placed = {};
            this.selectedPiece = null;
            this.hearts = 3;
            this.combo = 1;
            this.score = 0;
            this.won = false;
            this.feedback = '';
            this.shieldPieces = [...shieldPieces].sort(() => Math.random() - 0.5);
        },
        async placeOnSlot(slotSila) {
            if (!this.selectedPiece || this.placed[slotSila] || this.hearts <= 0) return;
            if (this.selectedPiece.sila === slotSila) {
                this.placed[slotSila] = this.selectedPiece.label;
                this.score += 20;
                window.GameAudio?.playCorrect(this.combo);
                this.combo++;
                this.selectedPiece = null;
                if (Object.keys(this.placed).length === 5) {
                    this.won = true;
                    window.GameAudio?.playWin();
                    await this.saveSession('Rakit Perisai Garuda', 100, true);
                }
            } else {
                this.hearts--;
                this.combo = 1;
                window.GameAudio?.playWrong();
                this.feedback = 'Slot perisai belum tepat! Nyawa berkurang 1.';
                if (this.hearts <= 0) {
                    this.won = false;
                    await this.saveSession('Rakit Perisai Garuda', this.score, false);
                }
            }
        },

        // --- MODE 2: PILAH PERILAKU (SESUAI / TIDAK SESUAI) ---
        startArcade() {
            this.stopTimers();
            this.hearts = 3;
            this.combo = 1;
            this.score = 0;
            this.won = false;
            this.feedback = '';
            this.arcadeIndex = 0;
            this.arcadeRunning = true;
            this.loadArcadeCard();
        },
        loadArcadeCard() {
            if (this.arcadeTimer) clearInterval(this.arcadeTimer);
            if (this.arcadeIndex >= this.arcadeDeck.length) {
                this.arcadeRunning = false;
                this.arcadeCard = null;
                this.won = true;
                window.GameAudio?.playWin();
                this.saveSession('Pilah Perilaku Pancasila', Math.min(100, this.score), true);
                return;
            }
            this.arcadeCard = this.arcadeDeck[this.arcadeIndex];
            this.arcadeMaxTime = this.arcadeCard.time;
            this.arcadeTimeLeft = this.arcadeCard.time;
            this.arcadeAnswered = false;
            this.arcadeLastCorrect = false;
            this.arcadeTimedOut = false;

            this.arcadeTimer = setInterval(() => {
                if (this.arcadeAnswered || !this.arcadeRunning) return;
                this.arcadeTimeLeft--;
                if (this.arcadeTimeLeft <= 0) {
                    clearInterval(this.arcadeTimer);
                    this.handleArcadeTimeout();
                }
            }, 1000);
        },
        handleArcadeTimeout() {
            this.arcadeAnswered = true;
            this.arcadeLastCorrect = false;
            this.arcadeTimedOut = true;
            this.hearts--;
            this.combo = 1;
            window.GameAudio?.playWrong();
            if (this.hearts <= 0) {
                this.arcadeRunning = false;
                this.won = false;
                this.saveSession('Pilah Perilaku Pancasila', Math.min(100, this.score), false);
            }
        },
        answerArcade(choice) {
            if (this.arcadeAnswered || !this.arcadeCard || !this.arcadeRunning) return;
            clearInterval(this.arcadeTimer);
            this.arcadeAnswered = true;
            this.arcadeTimedOut = false;

            if (choice === this.arcadeCard.isAppropriate) {
                this.arcadeLastCorrect = true;
                this.score += 10 + (this.combo * 2);
                window.GameAudio?.playCorrect(this.combo);
                this.combo++;
            } else {
                this.arcadeLastCorrect = false;
                this.hearts--;
                this.combo = 1;
                window.GameAudio?.playWrong();
                if (this.hearts <= 0) {
                    this.arcadeRunning = false;
                    this.won = false;
                    this.saveSession('Pilah Perilaku Pancasila', Math.min(100, this.score), false);
                }
            }
        },
        nextArcadeCard() {
            if (!this.arcadeRunning) return;
            window.GameAudio?.playClick();
            this.arcadeIndex++;
            this.loadArcadeCard();
        },
        handleArcadeKey(e) {
            if (this.mode === 'arcade' && this.arcadeRunning && this.arcadeCard) {
                if (!this.arcadeAnswered) {
                    if (e.code === 'Digit1' || e.code === 'ArrowLeft') {
                        e.preventDefault();
                        this.answerArcade(true);
                    } else if (e.code === 'Digit2' || e.code === 'ArrowRight') {
                        e.preventDefault();
                        this.answerArcade(false);
                    }
                } else if (e.code === 'Enter' || e.code === 'Space') {
                    e.preventDefault();
                    this.nextArcadeCard();
                }
                return;
            }

            if (this.mode === 'words' && this.wordView === 'play' && this.currentWordItem) {
                if (this.wordSolved) {
                    if (e.code === 'Enter' || e.code === 'Space') {
                        e.preventDefault();
                        this.nextWordRound();
                    }
                    return;
                }
                if (e.code === 'Enter') {
                    e.preventDefault();
                    this.checkWordAnswer();
                } else if (e.code === 'Backspace') {
                    e.preventDefault();
                    this.backspaceLetter();
                } else if (/^[a-zA-Z]$/.test(e.key)) {
                    const ch = e.key.toUpperCase();
                    const idx = this.wordPool.findIndex(t => !t.used && t.char === ch);
                    if (idx !== -1) {
                        e.preventDefault();
                        this.pickLetter(idx);
                    }
                }
            }
        },

        // --- MODE 3: SUSUN KATA CEPAT (10 LEVEL x 5 RONDE) ---
        formatSeconds(sec) {
            const m = Math.floor(sec / 60);
            const s = sec % 60;
            return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        },
        startWords() {
            this.stopTimers();
            this.wordView = 'select';
            this.feedback = '';
            const firstPlayable = this.wordLevels.find(l => l.unlocked && !l.is_completed) || this.wordLevels[0] || null;
            this.selectedWordLevel = firstPlayable;
        },
        selectWordLevel(lvl) {
            if (!lvl.unlocked) return;
            window.GameAudio?.playClick();
            this.selectedWordLevel = lvl;
        },
        backToWordLevels() {
            this.stopTimers();
            this.wordView = 'select';
            this.feedback = '';
        },
        startSelectedWordLevel() {
            if (!this.selectedWordLevel || !this.selectedWordLevel.unlocked) return;
            this.stopTimers();
            this.activeWordLevel = this.selectedWordLevel;
            this.wordView = 'play';
            this.hearts = 3;
            this.combo = 1;
            this.score = 0;
            this.won = false;
            this.feedback = '';
            this.wordRoundIndex = 0;
            this.wordRoundAttempts = [];
            this.wordHintsLeft = 2;
            this.wordTimeLeft = this.activeWordLevel.duration_seconds;
            this.loadWordRound();

            this.wordTimer = setInterval(() => {
                if (this.wordView !== 'play' || this.wordSolved) return;
                this.wordTimeLeft--;
                if (this.wordTimeLeft <= 0) {
                    clearInterval(this.wordTimer);
                    window.GameAudio?.playWrong();
                    this.won = false;
                    this.feedback = 'Waktu level habis! Silakan coba ulangi level ini.';
                    this.wordView = 'select';
                }
            }, 1000);
        },
        loadWordRound() {
            const item = this.currentWordItem;
            if (!item) return;

            const chars = item.word.split('');
            let shuffled = [...chars].sort(() => Math.random() - 0.5);
            if (shuffled.join('') === item.word) {
                shuffled.reverse();
            }

            this.wordPool = shuffled.map((char, idx) => ({ id: `${this.wordRoundIndex}-${idx}`, char, used: false }));
            this.wordSlots = Array(chars.length).fill(null);
            this.wordSolved = false;
            this.wordLastBonus = 0;
            this.wordRoundStartTs = Date.now();
            this.feedback = '';
        },
        pickLetter(poolIdx) {
            if (this.wordSolved || this.wordTimeLeft <= 0) return;
            const tile = this.wordPool[poolIdx];
            if (!tile || tile.used) return;
            const emptyIdx = this.wordSlots.findIndex(s => s === null);
            if (emptyIdx === -1) return;

            tile.used = true;
            this.wordSlots[emptyIdx] = tile;
            window.GameAudio?.playClick();
        },
        removeWordSlot(slotIdx) {
            if (this.wordSolved) return;
            const tile = this.wordSlots[slotIdx];
            if (!tile) return;
            tile.used = false;
            this.wordSlots[slotIdx] = null;
            window.GameAudio?.playClick();
        },
        backspaceLetter() {
            if (this.wordSolved) return;
            for (let i = this.wordSlots.length - 1; i >= 0; i--) {
                if (this.wordSlots[i] !== null) {
                    this.removeWordSlot(i);
                    break;
                }
            }
        },
        clearWordSlots() {
            if (this.wordSolved) return;
            this.wordSlots.forEach(t => { if (t) t.used = false; });
            this.wordSlots = Array(this.wordSlots.length).fill(null);
            window.GameAudio?.playClick();
        },
        useWordHint() {
            if (this.wordSolved || this.wordHintsLeft <= 0) return;
            this.wordHintsLeft--;
            const target = this.currentWordItem.word;
            const firstWrongOrEmpty = this.wordSlots.findIndex((s, i) => !s || s.char !== target[i]);
            if (firstWrongOrEmpty !== -1) {
                if (this.wordSlots[firstWrongOrEmpty]) {
                    this.wordSlots[firstWrongOrEmpty].used = false;
                    this.wordSlots[firstWrongOrEmpty] = null;
                }
                const neededChar = target[firstWrongOrEmpty];
                const matchingTile = this.wordPool.find(t => !t.used && t.char === neededChar);
                if (matchingTile) {
                    matchingTile.used = true;
                    this.wordSlots[firstWrongOrEmpty] = matchingTile;
                }
            }
            window.GameAudio?.playPickup();
        },
        checkWordAnswer() {
            if (this.wordSolved || !this.currentWordItem) return;
            if (this.wordSlots.some(s => s === null)) {
                this.won = false;
                this.feedback = 'Lengkapi seluruh kotak huruf terlebih dahulu.';
                return;
            }
            const attempt = this.wordSlots.map(s => s.char).join('');
            const spent = Math.max(1, Math.round((Date.now() - this.wordRoundStartTs) / 1000));
            const isCorrect = attempt === this.currentWordItem.word;

            this.wordRoundAttempts.push({
                question_id: this.currentWordItem.id,
                submitted_answer: attempt,
                is_correct: isCorrect,
                time_spent_seconds: spent
            });

            if (isCorrect) {
                this.wordSolved = true;
                const bonus = 15 + (this.combo * 3);
                this.wordLastBonus = bonus;
                this.score += bonus;
                window.GameAudio?.playCorrect(this.combo);
                this.combo++;
                this.feedback = '';
            } else {
                this.hearts--;
                this.combo = 1;
                this.wordTimeLeft = Math.max(1, this.wordTimeLeft - 5);
                window.GameAudio?.playWrong();
                if (this.hearts <= 0) {
                    clearInterval(this.wordTimer);
                    this.won = false;
                    this.feedback = 'Nyawa habis pada level ini. Silakan ulangi dari awal level.';
                    this.wordView = 'select';
                } else {
                    this.feedback = 'Jawaban belum tepat (-1 Hati, -5 detik). Coba susun ulang hurufnya!';
                }
            }
        },
        async nextWordRound() {
            window.GameAudio?.playClick();
            if (this.wordRoundIndex + 1 < this.activeWordLevel.questions.length) {
                this.wordRoundIndex++;
                this.loadWordRound();
            } else {
                clearInterval(this.wordTimer);
                await this.finishWordLevel();
            }
        },
        async finishWordLevel() {
            const finalScore = Math.min(100, this.score + Math.round(this.wordTimeLeft / 2));
            this.score = finalScore;
            this.wordEarnedStars = (this.hearts === 3 && this.wordTimeLeft >= 10) ? 3 : (this.hearts >= 2 ? 2 : 1);
            this.won = true;
            window.GameAudio?.playWin();

            try {
                const res = await fetch(this.activeWordLevel.complete_url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({
                        score: finalScore,
                        stars: this.wordEarnedStars,
                        duration_seconds: Math.max(1, this.activeWordLevel.duration_seconds - this.wordTimeLeft),
                        attempts: this.wordRoundAttempts
                    })
                });
                const data = await res.json();

                // Update state progres & buka level berikutnya langsung di UI
                this.activeWordLevel.is_completed = true;
                this.activeWordLevel.best_score = Math.max(this.activeWordLevel.best_score, data.best_score ?? finalScore);
                this.activeWordLevel.stars = Math.max(this.activeWordLevel.stars, data.stars ?? this.wordEarnedStars);
                if (data.next_level_number) {
                    const nextLvl = this.wordLevels.find(l => l.level_number === data.next_level_number);
                    if (nextLvl) nextLvl.unlocked = true;
                }
                this.wordSummaryText = `Progres tersimpan (+${data.xp_awarded} XP, +${data.coin_awarded} Koin).` + (data.next_level_number ? ` Level ${data.next_level_number} kini terbuka!` : ' Seluruh 10 level telah ditaklukkan!');
            } catch (e) {
                this.wordSummaryText = 'Level selesai, namun gagal menghubungi server.';
            }
            this.wordView = 'summary';
        },
        playNextWordLevel() {
            if (!this.nextUnlockedWordLevel) return;
            this.selectedWordLevel = this.nextUnlockedWordLevel;
            this.startSelectedWordLevel();
        },

        async saveSession(modeLabel, finalScore, isWon) {
            try {
                const res = await fetch(saveUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({
                        mode: modeLabel,
                        score: finalScore,
                        max_score: 100,
                        is_won: isWon
                    })
                });
                const data = await res.json();
                this.feedback = isWon
                    ? `Menang di ${modeLabel}! Skor ${finalScore}/100 (+${data.xp_awarded} XP, +${data.coin_awarded} Koin).`
                    : `Permainan selesai dengan skor ${finalScore}/100. Coba lagi untuk meraih kemenangan!`;
            } catch (e) {
                this.feedback = 'Gagal menyimpan skor ke server.';
            }
        }
    };
}
</script>
@endsection
