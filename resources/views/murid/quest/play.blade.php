@extends('layouts.app')

@section('title', 'Pancasila Quest: Nusantara Adventure - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 space-y-5">
    {{-- Top Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="flex items-center gap-2 text-xs">
                <a href="{{ route('murid.games.index') }}" class="pm-focus font-semibold text-[var(--pm-maroon)] hover:underline">
                    &larr; Kembali ke Pusat Game
                </a>
                <span class="text-[var(--pm-muted)]">/</span>
                <span class="font-semibold text-[var(--pm-muted)]">Petualangan 2D</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight mt-1">
                Pancasila Quest: Nusantara Adventure
            </h1>
        </div>
        <div class="flex items-center gap-2 text-xs font-semibold pm-tabular">
            <span class="px-3 py-1.5 rounded-lg bg-[var(--pm-surface)] border border-[var(--pm-border)] text-[var(--pm-maroon)]">
                Relik: <strong id="hudRelicsCount">0/3</strong>
            </span>
            <span class="px-3 py-1.5 rounded-lg bg-[var(--pm-surface)] border border-[var(--pm-border)]">
                Skor: <strong id="hudScore">0</strong>
            </span>
        </div>
    </div>

    {{-- Main Game Viewport --}}
    <div class="relative w-full h-[72vh] min-h-[540px] max-h-[780px] rounded-2xl overflow-hidden border-2 border-[var(--pm-border)] bg-slate-950 shadow-lg select-none">
        {{-- HTML5 Canvas World --}}
        <canvas id="questCanvas" class="block w-full h-full"></canvas>

        {{-- TOP-LEFT HUD: Player Status --}}
        <div class="absolute top-3 left-3 z-20 flex items-center gap-2.5 px-3 py-2 rounded-xl bg-[var(--pm-surface)]/95 border border-[var(--pm-border)] shadow-md max-w-[260px]">
            <div class="w-10 h-10 rounded-lg bg-[var(--pm-maroon)] text-white flex items-center justify-center font-extrabold text-sm border border-[var(--pm-gold)] shrink-0">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex items-center justify-between gap-2">
                    <p id="hudPlayerName" class="text-xs font-bold truncate">{{ auth()->user()->name }}</p>
                    <span id="hudPlayerLevel" class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-[var(--pm-surface-alt)] text-[var(--pm-maroon)] border border-[var(--pm-border)] shrink-0">Beginner</span>
                </div>
                <div class="mt-1 flex items-center gap-2">
                    <div class="flex-1 h-1.5 rounded-full bg-[var(--pm-surface-alt)] overflow-hidden">
                        <div id="hudXpBar" class="h-full bg-[var(--pm-gold)] transition-all duration-300" style="width: 25%"></div>
                    </div>
                    <span id="hudXpText" class="text-[10px] font-semibold text-[var(--pm-muted)] shrink-0 pm-tabular">0 XP</span>
                </div>
                <div id="hudHearts" class="mt-1 flex items-center gap-1" aria-label="Nyawa pemain"></div>
            </div>
        </div>

        {{-- TOP-CENTER HUD: Area & Active Mission --}}
        <div class="hidden md:flex flex-col items-center absolute top-3 left-1/2 -translate-x-1/2 z-20 max-w-md w-full px-2 pointer-events-none">
            <div class="px-4 py-2 rounded-xl bg-[var(--pm-surface)]/95 border border-[var(--pm-border)] shadow-md text-center w-full">
                <span id="hudAreaName" class="inline-block text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-[var(--pm-maroon)] text-white">Desa Dasar Negara</span>
                <p id="hudMissionTitle" class="text-xs font-extrabold mt-1 truncate">Memuat misi...</p>
                <p id="hudMissionObjective" class="text-[11px] text-[var(--pm-muted)] truncate"></p>
            </div>
            <div id="questToast" class="hidden mt-2 px-4 py-2 rounded-xl bg-[var(--pm-maroon)] text-white border border-[var(--pm-gold)] text-xs font-semibold shadow-lg"></div>
        </div>

        {{-- TOP-RIGHT HUD: Minimap & Action Controls --}}
        <div class="absolute top-3 right-3 z-20 flex flex-col items-end gap-2">
            <div class="hidden sm:block p-1.5 rounded-xl bg-slate-900/90 border border-[var(--pm-gold)]/70 shadow-md">
                <canvas id="questMinimap" width="144" height="96" class="block rounded-lg"></canvas>
            </div>
            <div class="flex flex-wrap justify-end gap-1.5">
                <button type="button" data-quest-modal="journal" class="pm-focus px-2.5 py-1.5 rounded-lg bg-[var(--pm-surface)]/95 border border-[var(--pm-border)] text-xs font-semibold hover:bg-[var(--pm-surface-alt)] shadow-sm min-h-[36px]">
                    Misi
                </button>
                <button type="button" data-quest-modal="inventory" class="pm-focus px-2.5 py-1.5 rounded-lg bg-[var(--pm-surface)]/95 border border-[var(--pm-border)] text-xs font-semibold hover:bg-[var(--pm-surface-alt)] shadow-sm min-h-[36px]">
                    Tas
                </button>
                <button type="button" data-quest-modal="map" class="pm-focus px-2.5 py-1.5 rounded-lg bg-[var(--pm-surface)]/95 border border-[var(--pm-border)] text-xs font-semibold hover:bg-[var(--pm-surface-alt)] shadow-sm min-h-[36px]">
                    Peta
                </button>
                <button type="button" data-quest-modal="achievements" class="pm-focus px-2.5 py-1.5 rounded-lg bg-[var(--pm-surface)]/95 border border-[var(--pm-border)] text-xs font-semibold hover:bg-[var(--pm-surface-alt)] shadow-sm min-h-[36px]">
                    Lencana
                </button>
                <button type="button" data-quest-modal="settings" class="pm-focus px-2.5 py-1.5 rounded-lg bg-[var(--pm-surface)]/95 border border-[var(--pm-border)] text-xs font-semibold hover:bg-[var(--pm-surface-alt)] shadow-sm min-h-[36px]">
                    Audio
                </button>
                <button type="button" data-quest-modal="pause" class="pm-focus px-2.5 py-1.5 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white border border-[var(--pm-gold)]/70 text-xs font-semibold shadow-sm min-h-[36px]">
                    Jeda
                </button>
            </div>
        </div>

        {{-- BOTTOM CONTROLS: Mobile D-Pad + Interact + Desktop Hint --}}
        <div class="absolute bottom-3 inset-x-3 z-20 flex items-end justify-between pointer-events-none">
            {{-- Virtual D-Pad (hanya tampil di mobile/tablet; desktop pakai keyboard WASD / Panah) --}}
            <div class="grid grid-cols-3 gap-1.5 w-36 pointer-events-auto lg:hidden">
                <div></div>
                <button id="dpadUp" type="button" aria-label="Gerak ke atas (W)" class="w-11 h-11 rounded-xl bg-slate-900/85 border border-[var(--pm-gold)]/70 text-white flex flex-col items-center justify-center active:bg-[var(--pm-maroon)]">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 15l-6-6-6 6"/></svg>
                    <span class="text-[9px] font-bold leading-none opacity-80">W</span>
                </button>
                <div></div>
                <button id="dpadLeft" type="button" aria-label="Gerak ke kiri (A)" class="w-11 h-11 rounded-xl bg-slate-900/85 border border-[var(--pm-gold)]/70 text-white flex flex-col items-center justify-center active:bg-[var(--pm-maroon)]">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
                    <span class="text-[9px] font-bold leading-none opacity-80">A</span>
                </button>
                <button id="dpadDown" type="button" aria-label="Gerak ke bawah (S)" class="w-11 h-11 rounded-xl bg-slate-900/85 border border-[var(--pm-gold)]/70 text-white flex flex-col items-center justify-center active:bg-[var(--pm-maroon)]">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                    <span class="text-[9px] font-bold leading-none opacity-80">S</span>
                </button>
                <button id="dpadRight" type="button" aria-label="Gerak ke kanan (D)" class="w-11 h-11 rounded-xl bg-slate-900/85 border border-[var(--pm-gold)]/70 text-white flex flex-col items-center justify-center active:bg-[var(--pm-maroon)]">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
                    <span class="text-[9px] font-bold leading-none opacity-80">D</span>
                </button>
            </div>

            {{-- Desktop controls hint --}}
            <div class="hidden lg:block px-3 py-1.5 rounded-lg bg-slate-900/80 text-white text-[11px] font-medium border border-white/15">
                WASD / Panah: Gerak | E: Interaksi NPC | Esc: Menu Jeda
            </div>

            {{-- Touch / Quick Interact Button --}}
            <button id="mobileInteractBtn" type="button" class="pm-focus pointer-events-auto min-h-[44px] px-5 py-2 rounded-xl bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white border border-[var(--pm-gold)] font-bold text-sm shadow-lg active:scale-95 transition">
                [E] <span id="mobileInteractLabel">Interaksi</span>
            </button>
        </div>

        {{-- ==================== MAIN MENU OVERLAY ==================== --}}
        <div id="menuOverlay" class="absolute inset-0 z-30 flex items-center justify-center bg-slate-950/75 backdrop-blur-xs p-4">
            <div class="max-w-lg w-full rounded-2xl bg-[var(--pm-surface)] border border-[var(--pm-border)] p-6 sm:p-8 shadow-2xl text-center">
                <span class="inline-block px-3 py-1 rounded-full bg-[var(--pm-maroon)] text-white text-xs font-bold uppercase tracking-wider">
                    Petualangan RPG 2D Edukatif
                </span>
                <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold text-[var(--pm-maroon)]">
                    Pancasila Quest: Nusantara Adventure
                </h2>
                <p id="menuProgressHint" class="mt-2 text-sm text-[var(--pm-muted)] leading-relaxed">
                    Kumpulkan 3 Relik Nusantara untuk membuka Benteng NKRI dan kalahkan Penjaga Perpecahan.
                </p>
                <div class="mt-5 grid grid-cols-2 gap-3 text-left text-xs text-[var(--pm-muted)]">
                    <div class="p-3.5 rounded-xl bg-[var(--pm-surface-alt)] border border-[var(--pm-border)]">
                        <p class="font-bold text-[var(--pm-text)]">4 Wilayah Terhubung</p>
                        <p class="mt-0.5">Desa Dasar Negara, Taman Bhinneka, Balai Hak & Kewajiban, Benteng NKRI.</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-[var(--pm-surface-alt)] border border-[var(--pm-border)]">
                        <p class="font-bold text-[var(--pm-text)]">5 Puzzle & Boss Battle</p>
                        <p class="mt-0.5">Susun lambang, cocokkan nilai, pilih tindakan, musyawarah, hak & kewajiban.</p>
                    </div>
                </div>
                <button id="startQuestBtn" type="button" class="pm-focus mt-6 w-full min-h-[48px] rounded-xl bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white font-bold text-base shadow-md transition">
                    Mulai Petualangan
                </button>
            </div>
        </div>

        {{-- ==================== DIALOGUE OVERLAY ==================== --}}
        <div id="dialogueOverlay" class="hidden absolute inset-x-3 bottom-3 z-30 flex justify-center">
            <div class="max-w-2xl w-full rounded-2xl bg-[var(--pm-surface)] border border-[var(--pm-border)] p-4 sm:p-5 shadow-2xl">
                <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-[var(--pm-border)]">
                    <div>
                        <h3 id="dialogueNpcName" class="text-base font-extrabold text-[var(--pm-maroon)]">NPC</h3>
                        <p id="dialogueNpcRole" class="text-xs font-semibold text-[var(--pm-muted)]">Peran</p>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button id="dialogueTabChat" type="button" class="pm-focus px-3 py-1 text-xs font-semibold rounded-lg bg-[var(--pm-maroon)] text-white">Dialog</button>
                        <button id="dialogueTabHistory" type="button" class="pm-focus px-3 py-1 text-xs font-semibold rounded-lg bg-[var(--pm-surface-alt)] text-[var(--pm-muted)]">Riwayat</button>
                        <button id="dialogueCloseBtn" type="button" class="pm-focus px-2.5 py-1 text-xs font-semibold rounded-lg border border-[var(--pm-border)] text-[var(--pm-muted)] hover:bg-[var(--pm-surface-alt)]">Tutup</button>
                    </div>
                </div>

                <div class="mt-3">
                    <p id="dialogueText" class="text-sm sm:text-base leading-relaxed min-h-[56px]"></p>
                    <div class="mt-3 flex flex-wrap items-center justify-end gap-2">
                        <button id="dialogueNextBtn" type="button" class="pm-focus px-4 py-2 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold">Lanjut [E]</button>
                        <div id="dialogueChoices" class="flex flex-wrap gap-2"></div>
                    </div>
                </div>

                <div id="dialogueHistoryPanel" class="hidden mt-3 max-h-44 overflow-y-auto space-y-2"></div>
            </div>
        </div>

        {{-- ==================== PUZZLE OVERLAY ==================== --}}
        <div id="puzzleOverlay" class="hidden absolute inset-0 z-40 flex items-center justify-center bg-slate-950/75 p-3 sm:p-5">
            <div class="max-w-2xl w-full max-h-full overflow-y-auto rounded-2xl bg-[var(--pm-surface)] border border-[var(--pm-border)] p-5 shadow-2xl">
                <div class="flex items-start justify-between gap-3 pb-3 border-b border-[var(--pm-border)]">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[var(--pm-maroon)]">Tantangan Edukatif Pancasila</span>
                        <h3 id="puzzleTitle" class="text-lg font-extrabold">Judul Puzzle</h3>
                    </div>
                    <button id="puzzleCloseBtn" type="button" class="pm-focus px-3 py-1.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs font-semibold">Tutup</button>
                </div>
                <p id="puzzlePrompt" class="mt-3 text-sm text-[var(--pm-muted)]"></p>
                <div id="puzzleBody" class="mt-4"></div>
                <div id="puzzleFeedback" class="hidden mt-4"></div>
                <div class="mt-5 flex justify-end gap-2">
                    <button id="puzzleSubmitBtn" type="button" class="pm-focus min-h-[42px] px-5 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white font-semibold text-sm transition disabled:opacity-50">
                        Periksa Jawaban
                    </button>
                </div>
            </div>
        </div>

        {{-- ==================== BOSS BATTLE OVERLAY ==================== --}}
        <div id="bossOverlay" class="hidden absolute inset-0 z-40 flex items-center justify-center bg-slate-950/85 p-3 sm:p-5">
            <div class="max-w-2xl w-full max-h-full overflow-y-auto rounded-2xl bg-[var(--pm-surface)] border border-[var(--pm-maroon)] p-5 shadow-2xl">
                <div class="flex items-center justify-between gap-3 pb-3 border-b border-[var(--pm-border)]">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[var(--pm-danger)]">Boss Battle Benteng NKRI</span>
                        <h3 id="bossTitle" class="text-lg font-extrabold">Penjaga Perpecahan</h3>
                    </div>
                    <button id="bossCloseBtn" type="button" class="pm-focus px-3 py-1.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs font-semibold">Mundur</button>
                </div>

                <div class="mt-3 grid sm:grid-cols-2 gap-3">
                    <div class="p-3 rounded-xl bg-[var(--pm-surface-alt)] border border-[var(--pm-border)]">
                        <p id="bossHpText" class="text-xs font-bold text-[var(--pm-danger)]">HP Penjaga Perpecahan: 3/3</p>
                        <div class="mt-1.5 h-2.5 rounded-full bg-[var(--pm-border)] overflow-hidden">
                            <div id="bossHpBar" class="h-full bg-[var(--pm-danger)] transition-all duration-300" style="width: 100%"></div>
                        </div>
                    </div>
                    <div class="p-3 rounded-xl bg-[var(--pm-surface-alt)] border border-[var(--pm-border)] flex items-center justify-between">
                        <span id="bossPlayerHearts" class="text-xs font-bold text-[var(--pm-success)]">Nyawa Pemain: 3/3</span>
                        <span class="text-[11px] font-semibold text-[var(--pm-muted)]">Selesaikan 3 langkah</span>
                    </div>
                </div>

                <div class="mt-3 p-3.5 rounded-xl bg-[var(--pm-surface-alt)] border border-[var(--pm-border)]">
                    <p id="bossScenario" class="text-sm font-medium leading-relaxed"></p>
                </div>

                <div id="bossStepsBody" class="mt-3 space-y-3"></div>
                <div id="bossFeedback" class="hidden mt-3"></div>

                <div class="mt-4 flex justify-end">
                    <button id="bossSubmitBtn" type="button" class="pm-focus min-h-[42px] px-5 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white font-semibold text-sm transition disabled:opacity-50">
                        Lancarkan Argumen Pancasila
                    </button>
                </div>
            </div>
        </div>

        {{-- ==================== GENERAL MODAL ==================== --}}
        <div id="modalOverlay" class="hidden absolute inset-0 z-40 flex items-center justify-center bg-slate-950/70 p-3 sm:p-5">
            <div class="max-w-xl w-full max-h-full overflow-y-auto rounded-2xl bg-[var(--pm-surface)] border border-[var(--pm-border)] p-5 shadow-2xl">
                <div class="flex items-center justify-between pb-3 border-b border-[var(--pm-border)]">
                    <h3 id="modalTitle" class="text-lg font-extrabold text-[var(--pm-maroon)]">Menu</h3>
                    <button id="modalCloseBtn" type="button" class="pm-focus px-3 py-1.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs font-semibold">Tutup</button>
                </div>
                <div id="modalBody" class="mt-4"></div>
            </div>
        </div>

        {{-- ==================== VICTORY OVERLAY ==================== --}}
        <div id="victoryOverlay" class="hidden absolute inset-0 z-50 flex items-center justify-center bg-slate-950/80 p-4">
            <div class="max-w-md w-full rounded-2xl bg-[var(--pm-surface)] border border-[var(--pm-border)] p-6 text-center shadow-2xl">
                <span class="inline-block px-3 py-1 rounded-full bg-[var(--pm-success)] text-white text-xs font-bold uppercase">Kemenangan Nusantara</span>
                <h2 class="mt-3 text-2xl font-extrabold text-[var(--pm-maroon)]">Benteng NKRI Berhasil Diselamatkan!</h2>
                <p id="victorySummary" class="mt-2 text-sm text-[var(--pm-muted)] leading-relaxed"></p>
                <div class="mt-5 flex flex-col gap-2">
                    <button id="victoryContinueBtn" type="button" class="pm-focus w-full min-h-[44px] rounded-xl bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white font-semibold">Lanjut Jelajahi Nusantara</button>
                    <a href="{{ route('murid.games.index') }}" class="pm-focus w-full min-h-[42px] inline-flex items-center justify-center rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] font-semibold text-sm">Kembali ke Pusat Game</a>
                </div>
            </div>
        </div>

        {{-- ==================== GAME OVER OVERLAY ==================== --}}
        <div id="gameoverOverlay" class="hidden absolute inset-0 z-50 flex items-center justify-center bg-slate-950/85 p-4">
            <div class="max-w-md w-full rounded-2xl bg-[var(--pm-surface)] border border-[var(--pm-danger)] p-6 text-center shadow-2xl">
                <span class="inline-block px-3 py-1 rounded-full bg-[var(--pm-danger)] text-white text-xs font-bold uppercase">Nyawa Habis</span>
                <h2 class="mt-3 text-2xl font-extrabold">Jangan Menyerah, Petualang!</h2>
                <p class="mt-2 text-sm text-[var(--pm-muted)]">Seluruh Relik dan misi yang sudah kamu selesaikan tetap tersimpan. Pulihkan 3 nyawa untuk melanjutkan tantangan.</p>
                <button id="gameoverRetryBtn" type="button" class="pm-focus mt-5 w-full min-h-[44px] rounded-xl bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white font-semibold">
                    Pulihkan Nyawa & Coba Lagi
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    window.__QUEST_INITIAL_STATE__ = @json($initialState);
    window.__QUEST_ROUTES__ = {
        savePosition: @json(route('murid.quest.position')),
        talkNpcTemplate: @json(route('murid.quest.npcs.talk', ['questNpc' => '__NPC__'])),
        submitPuzzleTemplate: @json(route('murid.quest.puzzles.submit', ['questPuzzle' => '__PUZZLE__'])),
        submitBoss: @json(route('murid.quest.boss.submit')),
        restoreHearts: @json(route('murid.quest.restore-hearts')),
    };
</script>
@vite(['resources/js/games/quest/main.js'])
@endsection
