@extends('layouts.app')

@section('title', 'Pancasila Quest 2D - Pusaka Merdeka')

@section('content')
<div
    class="max-w-5xl mx-auto px-4 sm:px-6 py-6 space-y-5"
    x-data="pancasilaQuest2D('{{ route('murid.games.sessions.store', $game) }}', '{{ csrf_token() }}')"
    @keydown.window="handleKey($event, true)"
    @keyup.window="handleKey($event, false)"
>
    <!-- Header & HUD -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">{{ $game->name }}: Petualangan 2D</h1>
            <p class="text-xs sm:text-sm text-[var(--pm-muted)]">Gerakkan penjelajah dengan WASD / Panah / D-Pad. Kumpulkan 3 Relik Wilayah untuk membuka Benteng NKRI dan kalahkan Boss!</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="toggleAudio()" class="pm-focus min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-xs font-semibold" x-text="muted ? 'Suara: Mati' : 'Suara: Aktif'"></button>
            <button type="button" @click="resetGame()" class="pm-focus min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-xs font-semibold">Ulangi</button>
            <a href="{{ route('murid.games.index') }}" class="pm-focus min-h-[40px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-xs font-semibold inline-flex items-center">Hub Game</a>
        </div>
    </div>

    <!-- HUD Bar -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-3.5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] pm-tabular text-sm">
        <div>
            <span class="text-xs text-[var(--pm-muted)] block">Nyawa Penjelajah</span>
            <strong class="text-[var(--pm-red)]" x-text="hearts + ' / 3 Hati'"></strong>
        </div>
        <div>
            <span class="text-xs text-[var(--pm-muted)] block">Relik Terkumpul</span>
            <strong class="text-[var(--pm-orange)]" x-text="relicsCount + ' / 3 Relik'"></strong>
        </div>
        <div>
            <span class="text-xs text-[var(--pm-muted)] block">Skor Petualangan</span>
            <strong x-text="score + ' Poin'"></strong>
        </div>
        <div>
            <span class="text-xs text-[var(--pm-muted)] block">Misi Saat Ini</span>
            <strong class="text-xs text-[var(--pm-sky)]" x-text="objectiveText"></strong>
        </div>
    </div>

    <!-- Area Canvas 2D + D-Pad -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-9 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] p-3 overflow-hidden">
            <canvas
                x-ref="canvas"
                width="640"
                height="380"
                class="w-full h-auto rounded-xl border border-[var(--pm-border)] block select-none"
            ></canvas>
        </div>

        <!-- Kontrol Sentuh / D-Pad & Legenda -->
        <aside class="lg:col-span-3 space-y-4">
            <div class="p-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-3">
                <p class="text-xs font-bold uppercase text-[var(--pm-muted)] text-center">Kontrol Arah</p>
                <div class="grid grid-cols-3 gap-2 max-w-[168px] mx-auto">
                    <div></div>
                    <button type="button" @mousedown="setDir('up', true)" @mouseup="setDir('up', false)" @mouseleave="setDir('up', false)" @touchstart.prevent="setDir('up', true)" @touchend.prevent="setDir('up', false)" aria-label="Gerak ke atas" class="pm-focus min-h-[46px] rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] active:bg-[var(--pm-maroon)] active:text-white font-bold text-xs">Atas</button>
                    <div></div>
                    <button type="button" @mousedown="setDir('left', true)" @mouseup="setDir('left', false)" @mouseleave="setDir('left', false)" @touchstart.prevent="setDir('left', true)" @touchend.prevent="setDir('left', false)" aria-label="Gerak ke kiri" class="pm-focus min-h-[46px] rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] active:bg-[var(--pm-maroon)] active:text-white font-bold text-xs">Kiri</button>
                    <button type="button" @mousedown="setDir('down', true)" @mouseup="setDir('down', false)" @mouseleave="setDir('down', false)" @touchstart.prevent="setDir('down', true)" @touchend.prevent="setDir('down', false)" aria-label="Gerak ke bawah" class="pm-focus min-h-[46px] rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] active:bg-[var(--pm-maroon)] active:text-white font-bold text-xs">Bawah</button>
                    <button type="button" @mousedown="setDir('right', true)" @mouseup="setDir('right', false)" @mouseleave="setDir('right', false)" @touchstart.prevent="setDir('right', true)" @touchend.prevent="setDir('right', false)" aria-label="Gerak ke kanan" class="pm-focus min-h-[46px] rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] active:bg-[var(--pm-maroon)] active:text-white font-bold text-xs">Kanan</button>
                </div>
                <p class="text-[11px] text-[var(--pm-muted)] text-center">Atau tekan tombol Panah / WASD di keyboard.</p>
            </div>

            <div class="p-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-2 text-xs">
                <p class="font-bold uppercase text-[var(--pm-muted)]">Petunjuk Peta</p>
                <p><span class="inline-block w-3 h-3 rounded-full bg-[#0284C7] mr-1.5 align-middle"></span> Penjelajah (Anda)</p>
                <p><span class="inline-block w-3 h-3 rounded-full bg-[#EA580C] mr-1.5 align-middle"></span> Penjaga Wilayah (Relik)</p>
                <p><span class="inline-block w-3 h-3 rounded-full bg-[#7F1D1D] mr-1.5 align-middle"></span> Boss Konflik (Benteng NKRI)</p>
            </div>
        </aside>
    </div>

    <!-- Modal Dialog NPC / Boss Battle -->
    <div x-show="activeEncounter" x-cloak class="fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4" role="dialog" aria-modal="true">
        <div class="w-full max-w-lg rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] p-6 space-y-4 shadow-2xl">
            <template x-if="activeEncounter">
                <div class="space-y-4">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-xs font-bold px-2.5 py-1 rounded bg-[var(--pm-orange-soft)] text-[var(--pm-orange)]" x-text="activeEncounter.isBoss ? 'BOSS BATTLE: BENTENG NKRI' : activeEncounter.zone"></span>
                        <span class="text-xs font-bold text-[var(--pm-red)] pm-tabular" x-text="'Hati Anda: ' + hearts + '/3'"></span>
                    </div>

                    <template x-if="activeEncounter.isBoss">
                        <div class="space-y-1">
                            <div class="flex justify-between text-xs font-bold pm-tabular">
                                <span>HP Boss Konflik</span>
                                <span x-text="bossHp + ' / 3'"></span>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-[var(--pm-surface-alt)] overflow-hidden">
                                <div class="h-full bg-[var(--pm-red)] transition-all duration-300" :style="`width: ${(bossHp / 3) * 100}%`"></div>
                            </div>
                        </div>
                    </template>

                    <h2 class="text-lg font-bold" x-text="activeEncounter.title"></h2>
                    <p class="text-sm text-[var(--pm-muted)] leading-relaxed" x-text="currentQuestion.prompt"></p>

                    <div class="space-y-2">
                        <template x-for="(opt, idx) in currentQuestion.options" :key="opt">
                            <button
                                type="button"
                                @click="answerEncounter(idx)"
                                class="pm-focus w-full text-left min-h-[44px] px-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] hover:border-[var(--pm-maroon)] text-sm font-medium transition-colors"
                                x-text="opt"
                            ></button>
                        </template>
                    </div>

                    <p x-show="encounterFeedback" class="text-xs font-semibold text-[var(--pm-red)]" x-text="encounterFeedback"></p>

                    <div class="flex justify-end">
                        <button type="button" @click="closeEncounter()" class="pm-focus min-h-[38px] px-4 rounded-lg border border-[var(--pm-border)] text-xs font-semibold">Mundur Sementara</button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Banner Hasil Menang / Kalah -->
    <div x-show="gameStatus !== 'playing'" x-cloak class="p-6 rounded-2xl border bg-[var(--pm-surface)] space-y-3" :class="gameStatus === 'won' ? 'border-[var(--pm-success)]' : 'border-[var(--pm-red)]'">
        <h2 class="text-xl font-bold" :class="gameStatus === 'won' ? 'text-[var(--pm-success)]' : 'text-[var(--pm-red)]'" x-text="gameStatus === 'won' ? 'Kemenangan! Benteng NKRI Berhasil Dijaga' : 'Petualangan Terhenti (Nyawa Habis)'"></h2>
        <p class="text-sm text-[var(--pm-muted)]" x-text="statusMessage"></p>
        <div class="flex flex-wrap gap-3 pt-1">
            <button type="button" @click="resetGame()" class="pm-focus min-h-[44px] px-5 rounded-lg bg-[var(--pm-maroon)] text-white text-sm font-semibold">Main Lagi</button>
            <a href="{{ route('murid.games.index') }}" class="pm-focus min-h-[44px] px-5 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kembali ke Hub Game</a>
        </div>
    </div>
</div>

<script>
function pancasilaQuest2D(saveUrl, csrfToken) {
    const encountersData = [
        {
            id: 'dasar',
            zone: 'Desa Dasar Negara',
            title: 'Penjaga Relik Dasar Negara',
            x: 145, y: 95, color: '#EA580C', isBoss: false,
            questions: [
                {
                    prompt: 'Untuk membuka Relik Pertama, jelaskan kedudukan Pancasila dalam sistem hukum Indonesia:',
                    options: [
                        'Sumber dari segala sumber hukum negara',
                        'Aturan tambahan di tingkat sekolah',
                        'Pedoman sementara sebelum pemilu'
                    ],
                    correct: 0
                }
            ]
        },
        {
            id: 'bhinneka',
            zone: 'Taman Bhinneka',
            title: 'Penjaga Relik Persatuan',
            x: 145, y: 290, color: '#EA580C', isBoss: false,
            questions: [
                {
                    prompt: 'Dua kelompok warga berbeda adat berselisih saat festival desa. Tindakan yang mencerminkan Bhinneka Tunggal Ika adalah:',
                    options: [
                        'Menampilkan hanya budaya mayoritas',
                        'Memadukan pertunjukan kedua adat dalam satu panggung bersama',
                        'Membatalkan festival seluruhnya'
                    ],
                    correct: 1
                }
            ]
        },
        {
            id: 'hak',
            zone: 'Balai Hak & Kewajiban',
            title: 'Penjaga Relik Keadilan',
            x: 495, y: 95, color: '#EA580C', isBoss: false,
            questions: [
                {
                    prompt: 'Warga menuntut fasilitas umum yang bersih. Kewajiban apa yang harus dijalankan secara seimbang?',
                    options: [
                        'Menunggu petugas membersihkan tanpa ikut menjaga',
                        'Ikut menjaga kebersihan dan menaati tata tertib fasilitas umum',
                        'Melarang warga desa lain berkunjung'
                    ],
                    correct: 1
                }
            ]
        },
        {
            id: 'boss',
            zone: 'Benteng NKRI',
            title: 'Boss Konflik Perpecahan',
            x: 500, y: 285, color: '#7F1D1D', isBoss: true,
            questions: [
                {
                    prompt: 'Ronde 1: Pasal 1 Ayat (1) UUD 1945 menyatakan Negara Indonesia adalah Negara Kesatuan yang berbentuk...',
                    options: ['Serikat', 'Monarki', 'Republik'],
                    correct: 2
                },
                {
                    prompt: 'Ronde 2: Berita bohong menyebar untuk mengadu domba antar daerah. Sikap penjaga NKRI adalah...',
                    options: [
                        'Langsung membagikan ulang agar ramai',
                        'Memeriksa kebenaran informasi dan menolak ujaran kebencian',
                        'Ikut menyalahkan daerah tertentu'
                    ],
                    correct: 1
                },
                {
                    prompt: 'Ronde 3 (Serangan Akhir): Pengambilan keputusan bersama di kelas atau masyarakat sesuai Sila ke-4 dilakukan melalui...',
                    options: [
                        'Musyawarah untuk mufakat',
                        'Keputusan sepihak yang paling kuat',
                        'Menolak pendapat yang berbeda'
                    ],
                    correct: 0
                }
            ]
        }
    ];

    return {
        muted: window.GameAudio ? window.GameAudio.muted : false,
        player: { x: 320, y: 190, r: 14, speed: 3.1 },
        keys: { up: false, down: false, left: false, right: false },
        hearts: 3,
        score: 0,
        bossHp: 3,
        bossRound: 0,
        solvedIds: [],
        activeEncounter: null,
        encounterFeedback: '',
        gameStatus: 'playing',
        statusMessage: '',
        popups: [],
        startTime: Date.now(),
        rafId: null,

        get relicsCount() {
            return this.solvedIds.filter(id => id !== 'boss').length;
        },
        get gateOpen() {
            return this.relicsCount >= 3;
        },
        get objectiveText() {
            if (this.gameStatus === 'won') return 'Misi Selesai!';
            if (this.gameStatus === 'lost') return 'Coba Lagi';
            return this.gateOpen ? 'Masuki Benteng NKRI (Kanan Bawah)!' : `Kumpulkan ${3 - this.relicsCount} Relik lagi`;
        },
        get currentQuestion() {
            if (!this.activeEncounter) return { prompt: '', options: [], correct: 0 };
            const idx = this.activeEncounter.isBoss ? this.bossRound : 0;
            return this.activeEncounter.questions[idx] || this.activeEncounter.questions[0];
        },

        init() {
            this.loop();
        },
        toggleAudio() {
            if (window.GameAudio) this.muted = window.GameAudio.toggleMute();
        },
        setDir(dir, state) {
            this.keys[dir] = state;
        },
        handleKey(e, isDown) {
            const map = { ArrowUp: 'up', KeyW: 'up', ArrowDown: 'down', KeyS: 'down', ArrowLeft: 'left', KeyA: 'left', ArrowRight: 'right', KeyD: 'right' };
            if (map[e.code]) {
                if (this.gameStatus === 'playing' && !this.activeEncounter) {
                    e.preventDefault();
                }
                this.keys[map[e.code]] = isDown;
            }
        },
        resetGame() {
            this.player = { x: 320, y: 190, r: 14, speed: 3.1 };
            this.hearts = 3;
            this.score = 0;
            this.bossHp = 3;
            this.bossRound = 0;
            this.solvedIds = [];
            this.activeEncounter = null;
            this.encounterFeedback = '';
            this.gameStatus = 'playing';
            this.statusMessage = '';
            this.popups = [];
            this.startTime = Date.now();
        },
        closeEncounter() {
            // Dorong pemain menjauh sedikit agar tidak langsung memicu dialog lagi
            this.player.x = 320;
            this.player.y = 190;
            this.activeEncounter = null;
            this.encounterFeedback = '';
        },
        addPopup(text, x, y, color = '#EA580C') {
            this.popups.push({ text, x, y, color, life: 45 });
        },
        async answerEncounter(optIdx) {
            const q = this.currentQuestion;
            if (optIdx === q.correct) {
                if (this.activeEncounter.isBoss) {
                    window.GameAudio?.playHit();
                    this.bossHp--;
                    this.score += 20;
                    this.encounterFeedback = '';
                    if (this.bossHp <= 0) {
                        this.solvedIds.push('boss');
                        this.activeEncounter = null;
                        this.gameStatus = 'won';
                        window.GameAudio?.playWin();
                        await this.saveSession(true);
                    } else {
                        this.bossRound++;
                    }
                } else {
                    window.GameAudio?.playPickup();
                    this.solvedIds.push(this.activeEncounter.id);
                    this.score += 15;
                    this.addPopup('+Relik!', this.activeEncounter.x, this.activeEncounter.y - 20, '#15803D');
                    this.activeEncounter = null;
                    this.encounterFeedback = '';
                }
            } else {
                window.GameAudio?.playWrong();
                this.hearts--;
                this.encounterFeedback = 'Jawaban kurang tepat! Nyawa berkurang 1.';
                if (this.hearts <= 0) {
                    this.activeEncounter = null;
                    this.gameStatus = 'lost';
                    this.statusMessage = 'Nyawa habis saat menghadapi tantangan. Pelajari kembali materi dan coba lagi!';
                    await this.saveSession(false);
                }
            }
        },
        async saveSession(isWon) {
            const duration = Math.round((Date.now() - this.startTime) / 1000);
            const finalScore = Math.min(100, this.score + (isWon ? this.hearts * 5 : 0));
            try {
                const res = await fetch(saveUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({
                        mode: 'Quest 2D RPG',
                        score: finalScore,
                        max_score: 100,
                        is_won: isWon,
                        duration_seconds: duration
                    })
                });
                const data = await res.json();
                if (isWon) {
                    const stars = this.hearts === 3 ? '3 Bintang' : (this.hearts === 2 ? '2 Bintang' : '1 Bintang');
                    this.statusMessage = `Skor ${finalScore}/100 (${stars}) tersimpan! Anda meraih +${data.xp_awarded} XP dan +${data.coin_awarded} Koin.`;
                }
            } catch (e) {
                if (isWon) this.statusMessage = 'Menang! Namun gagal menyimpan skor ke server.';
            }
        },
        update() {
            if (this.gameStatus !== 'playing' || this.activeEncounter) return;

            let nx = this.player.x;
            let ny = this.player.y;
            if (this.keys.up) ny -= this.player.speed;
            if (this.keys.down) ny += this.player.speed;
            if (this.keys.left) nx -= this.player.speed;
            if (this.keys.right) nx += this.player.speed;

            nx = Math.max(22, Math.min(618, nx));
            ny = Math.max(22, Math.min(358, ny));

            // Penghalang Benteng NKRI sebelum 3 relik terkumpul
            if (!this.gateOpen && nx > 360 && ny > 210) {
                if (this.player.x <= 360) nx = 360;
                if (this.player.y <= 210) ny = 210;
            }

            this.player.x = nx;
            this.player.y = ny;

            // Cek interaksi NPC / Boss
            for (const enc of encountersData) {
                if (this.solvedIds.includes(enc.id)) continue;
                if (enc.isBoss && !this.gateOpen) continue;
                const dist = Math.hypot(this.player.x - enc.x, this.player.y - enc.y);
                if (dist < 30) {
                    this.keys = { up: false, down: false, left: false, right: false };
                    window.GameAudio?.playClick();
                    this.activeEncounter = enc;
                    this.encounterFeedback = '';
                    break;
                }
            }

            this.popups = this.popups.filter(p => {
                p.y -= 0.7;
                p.life--;
                return p.life > 0;
            });
        },
        draw() {
            const canvas = this.$refs.canvas;
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            const isDark = document.documentElement.classList.contains('dark');

            // 4 Wilayah Peta
            ctx.fillStyle = isDark ? '#14261c' : '#ecfdf5';
            ctx.fillRect(0, 0, 320, 190);
            ctx.fillStyle = isDark ? '#11252c' : '#ecfeff';
            ctx.fillRect(0, 190, 320, 190);
            ctx.fillStyle = isDark ? '#182235' : '#eff6ff';
            ctx.fillRect(320, 0, 320, 190);
            ctx.fillStyle = isDark ? '#2b1619' : '#fef2f2';
            ctx.fillRect(320, 190, 320, 190);

            // Jalan Setapak Penghubung
            ctx.fillStyle = isDark ? '#2d3340' : '#e2e8f0';
            ctx.fillRect(296, 0, 48, 380);
            ctx.fillRect(0, 166, 640, 48);

            // Label Wilayah
            ctx.font = 'bold 12px sans-serif';
            ctx.fillStyle = isDark ? '#94a3b8' : '#475569';
            ctx.fillText('1. DESA DASAR NEGARA', 16, 24);
            ctx.fillText('2. TAMAN BHINNEKA', 16, 366);
            ctx.fillText('3. BALAI HAK & KEWAJIBAN', 455, 24);
            ctx.fillText('4. BENTENG NKRI (BOSS)', 470, 366);

            // Penghalang Gerbang Benteng jika belum 3 relik
            if (!this.gateOpen) {
                ctx.strokeStyle = '#EA580C';
                ctx.lineWidth = 4;
                ctx.setLineDash([8, 6]);
                ctx.strokeRect(365, 215, 265, 155);
                ctx.setLineDash([]);
                ctx.fillStyle = '#EA580C';
                ctx.font = 'bold 11px sans-serif';
                ctx.fillText('TERKUNCI (BUTUH 3 RELIK)', 420, 238);
            }

            // Gambar NPC & Boss
            for (const enc of encountersData) {
                const done = this.solvedIds.includes(enc.id);
                ctx.beginPath();
                ctx.arc(enc.x, enc.y, enc.isBoss ? 20 : 15, 0, Math.PI * 2);
                ctx.fillStyle = done ? '#15803D' : enc.color;
                ctx.fill();
                ctx.lineWidth = 3;
                ctx.strokeStyle = '#ffffff';
                ctx.stroke();

                ctx.fillStyle = '#ffffff';
                ctx.font = 'bold 11px sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText(done ? 'OK' : (enc.isBoss ? 'BOSS' : 'NPC'), enc.x, enc.y + 4);
                ctx.textAlign = 'start';
            }

            // Gambar Pemain
            ctx.beginPath();
            ctx.arc(this.player.x, this.player.y, this.player.r, 0, Math.PI * 2);
            ctx.fillStyle = '#0284C7';
            ctx.fill();
            ctx.lineWidth = 3;
            ctx.strokeStyle = '#ffffff';
            ctx.stroke();

            // Floating popups
            for (const p of this.popups) {
                ctx.fillStyle = p.color;
                ctx.font = 'bold 13px sans-serif';
                ctx.fillText(p.text, p.x - 16, p.y);
            }
        },
        loop() {
            this.update();
            this.draw();
            this.rafId = requestAnimationFrame(() => this.loop());
        }
    };
}
</script>
@endsection
