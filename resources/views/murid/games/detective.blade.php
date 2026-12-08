@extends('layouts.app')

@section('title', 'Pancasila Detective: Investigasi TKP - Pusaka Merdeka')

@section('content')
<div
    class="max-w-5xl mx-auto px-4 sm:px-6 py-6 space-y-5"
    x-data="pancasilaDetectiveV2('{{ route('murid.games.sessions.store', $game) }}', '{{ csrf_token() }}')"
>
    <!-- Header -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">{{ $game->name }}: Investigasi TKP</h1>
            <p class="text-xs sm:text-sm text-[var(--pm-muted)]">Periksa objek tersembunyi di TKP, temukan kontradiksi pada kesaksian, lalu ajukan bukti yang tepat!</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="toggleAudio()" class="pm-focus min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-xs font-semibold" x-text="muted ? 'Suara: Mati' : 'Suara: Aktif'"></button>
            <a href="{{ route('murid.games.index') }}" class="pm-focus min-h-[40px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-xs font-semibold inline-flex items-center">Hub Game</a>
        </div>
    </div>

    <!-- Pemilih Kasus + Trust Meter -->
    <div class="flex flex-wrap items-center justify-between gap-4 p-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)]">
        <div class="flex flex-wrap gap-2">
            <template x-for="(c, idx) in cases" :key="c.short">
                <button type="button" @click="selectCase(idx)" :class="caseIdx === idx ? 'bg-[var(--pm-maroon)] text-white' : 'border border-[var(--pm-border)]'" class="pm-focus min-h-[38px] px-3.5 rounded-lg text-xs font-semibold" x-text="'Kasus ' + (idx + 1) + ': ' + c.short"></button>
            </template>
        </div>
        <div class="w-full sm:w-56 space-y-1">
            <div class="flex justify-between text-xs font-bold pm-tabular">
                <span class="text-[var(--pm-muted)]">Kepercayaan (Trust)</span>
                <span :class="trust > 50 ? 'text-[var(--pm-success)]' : 'text-[var(--pm-red)]'" x-text="trust + '%'"></span>
            </div>
            <div class="w-full h-2 rounded-full bg-[var(--pm-surface-alt)] overflow-hidden">
                <div class="h-full transition-all duration-300" :class="trust > 50 ? 'bg-[var(--pm-sky)]' : 'bg-[var(--pm-red)]'" :style="`width: ${trust}%`"></div>
            </div>
        </div>
    </div>

    <!-- TAHAP 1: EKSPLORASI TKP VISUAL (SVG INTERAKTIF) -->
    <div x-show="stage === 'scene'" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <section class="lg:col-span-8 p-5 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-base font-bold" x-text="'TKP: ' + current.sceneName"></h2>
                <span class="text-xs font-bold text-[var(--pm-orange)] pm-tabular" x-text="bag.length + ' / 3 Bukti Ditemukan'"></span>
            </div>
            <p class="text-xs text-[var(--pm-muted)]" x-text="current.chronology"></p>

            <!-- Skena Ruangan SVG dengan 3 Hotspot Bukti -->
            <svg viewBox="0 0 560 300" class="w-full h-auto rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] select-none">
                <!-- Lantai & Dinding -->
                <rect x="0" y="0" width="560" height="72" fill="var(--pm-border)" fill-opacity="0.45" />
                <line x1="0" y1="72" x2="560" y2="72" stroke="var(--pm-border)" stroke-width="2" />

                <!-- Papan Tulis / Pengumuman -->
                <rect x="190" y="12" width="180" height="46" rx="4" fill="var(--pm-surface)" stroke="var(--pm-maroon)" stroke-width="2" />
                <text x="280" y="39" text-anchor="middle" font-size="11" font-weight="bold" fill="var(--pm-text)" x-text="current.sceneName"></text>

                <!-- Meja Utama -->
                <rect x="160" y="130" width="240" height="90" rx="10" fill="var(--pm-surface)" stroke="var(--pm-border)" stroke-width="2" />
                <text x="280" y="179" text-anchor="middle" font-size="11" fill="var(--pm-muted)">Area Meja &amp; Diskusi</text>

                <!-- 3 Hotspot Bukti Interaktif (tanpa template di dalam SVG) -->
                @for ($h = 0; $h < 3; $h++)
                    <g @click="inspectClue(current.clues[{{ $h }}])" class="cursor-pointer">
                        <circle
                            :cx="current.clues[{{ $h }}].x"
                            :cy="current.clues[{{ $h }}].y"
                            r="24"
                            :fill="hasClue(current.clues[{{ $h }}].id) ? '#15803D' : '#EA580C'"
                            fill-opacity="0.22"
                            :stroke="hasClue(current.clues[{{ $h }}].id) ? '#15803D' : '#EA580C'"
                            stroke-width="2.5"
                        />
                        <circle :cx="current.clues[{{ $h }}].x" :cy="current.clues[{{ $h }}].y" r="8" :fill="hasClue(current.clues[{{ $h }}].id) ? '#15803D' : '#EA580C'" />
                        <text :x="current.clues[{{ $h }}].x" :y="current.clues[{{ $h }}].y + 38" text-anchor="middle" font-size="10" font-weight="bold" fill="var(--pm-text)" x-text="current.clues[{{ $h }}].label"></text>
                    </g>
                @endfor
            </svg>
        </section>

        <!-- Tas Bukti Detektif -->
        <aside class="lg:col-span-4 p-5 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-base font-bold">Tas Bukti Detektif</h2>
            <template x-if="bag.length === 0">
                <p class="text-xs text-[var(--pm-muted)]">Klik 3 titik oranye pada gambar TKP di sebelah kiri untuk mengumpulkan barang bukti.</p>
            </template>
            <ul class="space-y-2.5">
                <template x-for="item in bag" :key="item.id">
                    <li class="p-3 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-surface-alt)] space-y-1">
                        <p class="text-xs font-bold" x-text="item.label"></p>
                        <p class="text-xs text-[var(--pm-muted)]" x-text="item.detail"></p>
                    </li>
                </template>
            </ul>
            <button
                type="button"
                @click="startInterrogation()"
                :disabled="bag.length < 3"
                :class="bag.length < 3 ? 'opacity-40 cursor-not-allowed' : ''"
                class="pm-focus w-full min-h-[44px] px-4 rounded-lg bg-[var(--pm-maroon)] text-white text-sm font-semibold"
            >
                Mulai Interogasi Saksi
            </button>
        </aside>
    </div>

    <!-- TAHAP 2: INTEROGASI SAKSI & DETEKSI KONTRADIKSI -->
    <div x-show="stage === 'interrogation'" x-cloak class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <section class="lg:col-span-7 p-6 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-5">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold px-2.5 py-1 rounded bg-[var(--pm-sky-soft)] text-[var(--pm-sky)]" x-text="'Kesaksian ' + (stmtIdx + 1) + ' dari ' + current.statements.length"></span>
                <span class="text-xs font-semibold text-[var(--pm-muted)]" x-text="'Saksi: ' + current.witness"></span>
            </div>

            <blockquote class="p-5 rounded-xl border-l-4 border-[var(--pm-maroon)] bg-[var(--pm-surface-alt)] text-base font-semibold leading-relaxed" x-text="'&ldquo;' + current.statements[stmtIdx].text + '&rdquo;'"></blockquote>

            <div class="flex items-center justify-between gap-3">
                <button type="button" @click="stmtIdx = Math.max(0, stmtIdx - 1); window.GameAudio?.playClick()" :disabled="stmtIdx === 0" :class="stmtIdx === 0 && 'opacity-40'" class="pm-focus min-h-[40px] px-4 rounded-lg border border-[var(--pm-border)] text-xs font-semibold">Pernyataan Sebelumnya</button>
                <button type="button" @click="stmtIdx = Math.min(current.statements.length - 1, stmtIdx + 1); window.GameAudio?.playClick()" :disabled="stmtIdx === current.statements.length - 1" :class="stmtIdx === current.statements.length - 1 && 'opacity-40'" class="pm-focus min-h-[40px] px-4 rounded-lg border border-[var(--pm-border)] text-xs font-semibold">Pernyataan Berikutnya</button>
            </div>
        </section>

        <!-- Panel Ajukan Bukti -->
        <aside class="lg:col-span-5 p-6 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-base font-bold">Pilih Bukti untuk Membantah</h2>
            <p class="text-xs text-[var(--pm-muted)]">Jika pernyataan saksi di samping bertentangan dengan bukti, pilih bukti di bawah lalu tekan Ajukan Bukti!</p>
            <div class="space-y-2">
                <template x-for="item in bag" :key="item.id">
                    <button
                        type="button"
                        @click="selectedEvidenceId = item.id; window.GameAudio?.playClick()"
                        :class="selectedEvidenceId === item.id ? 'border-[var(--pm-orange)] ring-2 ring-[var(--pm-orange)]' : 'border-[var(--pm-border)]'"
                        class="pm-focus w-full p-3 rounded-xl border bg-[var(--pm-surface-alt)] text-left space-y-0.5"
                    >
                        <p class="text-xs font-bold" x-text="item.label"></p>
                        <p class="text-xs text-[var(--pm-muted)]" x-text="item.detail"></p>
                    </button>
                </template>
            </div>
            <button type="button" @click="presentEvidence()" class="pm-focus w-full min-h-[44px] px-4 rounded-lg bg-[var(--pm-orange)] text-white text-sm font-bold">
                Ajukan Bukti!
            </button>
        </aside>
    </div>

    <!-- TAHAP 3: PUTUSAN NILAI PANCASILA -->
    <section x-show="stage === 'verdict'" x-cloak class="p-6 rounded-2xl border border-[var(--pm-success)] bg-[var(--pm-surface)] space-y-5">
        <div>
            <span class="text-xs font-bold px-2.5 py-1 rounded bg-[var(--pm-success-soft)] text-[var(--pm-success)]">Kontradiksi Terbongkar!</span>
            <h2 class="text-xl font-bold mt-2">Tentukan Sila Pancasila yang Menjadi Landasan Solusi</h2>
            <p class="text-sm text-[var(--pm-muted)] mt-1" x-text="current.verdictPrompt"></p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-5 gap-2.5">
            <template x-for="sila in [1,2,3,4,5]" :key="sila">
                <button type="button" @click="submitVerdict(sila)" class="pm-focus min-h-[56px] p-3 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] hover:border-[var(--pm-maroon)] hover:bg-[var(--pm-maroon)] hover:text-white text-xs font-bold transition-colors" x-text="'Sila ke-' + sila"></button>
            </template>
        </div>
    </section>

    <!-- Feedback -->
    <div x-show="feedback" x-cloak role="status" :class="won ? 'border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-[var(--pm-success)]' : 'border-[var(--pm-red)] bg-red-50 dark:bg-red-950/30 text-[var(--pm-red)]'" class="p-4 rounded-xl border text-sm font-semibold" x-text="feedback"></div>
</div>

<script>
function pancasilaDetectiveV2(saveUrl, csrfToken) {
    const cases = [
        {
            short: 'Rapat OSIS',
            sceneName: 'Ruang Rapat OSIS',
            witness: 'Ketua Panitia Pentas Seni',
            chronology: 'Beberapa anggota OSIS melapor bahwa tema pentas seni diputuskan sepihak. Periksa 3 titik bukti di Ruang Rapat OSIS!',
            clues: [
                { id: 'c1', x: 110, y: 120, label: 'Notulen Rapat', detail: 'Tercatat 3 usulan tema budaya Nusantara, tetapi kolom pembahasan masih kosong.' },
                { id: 'c2', x: 280, y: 245, label: 'Rekaman Suara', detail: 'Ketua menutup rapat dalam 5 menit tanpa memberi kesempatan anggota berbicara.' },
                { id: 'c3', x: 455, y: 125, label: 'Tata Tertib OSIS', detail: 'Pasal 4: Keputusan kegiatan sekolah wajib melalui musyawarah mufakat.' }
            ],
            statements: [
                { text: 'Rapat OSIS memang diadakan pada hari Selasa sore di ruang rapat.', isLie: false },
                { text: 'Semua anggota sudah diberi kesempatan menyampaikan usulan dan kita membahasnya panjang lebar.', isLie: true, counterClue: 'c2' },
                { text: 'Saya hanya ingin persiapan pentas seni cepat selesai.', isLie: false }
            ],
            verdictPrompt: 'Dengan terbongkarnya keputusan sepihak tersebut, sila manakah yang menekankan musyawarah untuk mufakat?',
            correctSila: 4
        },
        {
            short: 'Piket Kelas',
            sceneName: 'Ruang Kelas VIII',
            witness: 'Koordinator Kebersihan',
            chronology: 'Siswa kelompok A mengeluh mendapat jadwal piket jauh lebih berat dibanding kelompok lain. Kumpulkan 3 bukti di Ruang Kelas!',
            clues: [
                { id: 'p1', x: 105, y: 115, label: 'Papan Jadwal', detail: 'Kelompok A dijadwalkan piket 3 kali seminggu, kelompok C tidak tercantum.' },
                { id: 'p2', x: 285, y: 245, label: 'Daftar Hadir', detail: 'Kelompok A selalu hadir membersihkan kelas setiap pagi.' },
                { id: 'p3', x: 455, y: 125, label: 'Kesepakatan Kelas', detail: 'Setiap kelompok wajib mendapat giliran piket yang sama rata.' }
            ],
            statements: [
                { text: 'Setiap pagi kelas memang harus dibersihkan sebelum bel berbunyi.', isLie: false },
                { text: 'Pembagian jadwal piket sudah adil karena semua kelompok mendapat porsi hari yang sama.', isLie: true, counterClue: 'p1' },
                { text: 'Alat kebersihan sudah diletakkan di sudut belakang kelas.', isLie: false }
            ],
            verdictPrompt: 'Pembagian tugas piket yang adil bagi seluruh warga kelas mencerminkan sila ke berapa?',
            correctSila: 5
        }
    ];

    return {
        muted: window.GameAudio ? window.GameAudio.muted : false,
        cases,
        caseIdx: 0,
        stage: 'scene',
        bag: [],
        stmtIdx: 0,
        selectedEvidenceId: null,
        trust: 100,
        won: false,
        feedback: '',

        get current() { return this.cases[this.caseIdx]; },
        toggleAudio() {
            if (window.GameAudio) this.muted = window.GameAudio.toggleMute();
        },
        selectCase(idx) {
            this.caseIdx = idx;
            this.stage = 'scene';
            this.bag = [];
            this.stmtIdx = 0;
            this.selectedEvidenceId = null;
            this.trust = 100;
            this.won = false;
            this.feedback = '';
        },
        hasClue(id) {
            return this.bag.some(b => b.id === id);
        },
        inspectClue(clue) {
            if (!this.hasClue(clue.id)) {
                this.bag.push(clue);
                window.GameAudio?.playPickup();
            } else {
                window.GameAudio?.playClick();
            }
        },
        startInterrogation() {
            if (this.bag.length < 3) return;
            window.GameAudio?.playClick();
            this.stage = 'interrogation';
            this.stmtIdx = 0;
            this.feedback = '';
        },
        presentEvidence() {
            if (!this.selectedEvidenceId) {
                this.feedback = 'Pilih salah satu barang bukti dari tas terlebih dahulu.';
                this.won = false;
                return;
            }
            const stmt = this.current.statements[this.stmtIdx];
            if (stmt.isLie && stmt.counterClue === this.selectedEvidenceId) {
                window.GameAudio?.playCorrect(3);
                this.stage = 'verdict';
                this.won = true;
                this.feedback = 'Keberatan diterima! Bukti tersebut membantah kesaksian saksi. Sekarang tentukan Sila Pancasila yang sesuai.';
            } else {
                window.GameAudio?.playWrong();
                this.trust = Math.max(0, this.trust - 25);
                this.won = false;
                this.feedback = this.trust > 0
                    ? 'Bukti atau pernyataan yang dipilih belum bertentangan! Kepercayaan berkurang 25%.'
                    : 'Kepercayaan habis! Silakan ulangi kasus ini.';
                if (this.trust === 0) {
                    this.saveSession(0, false);
                }
            }
        },
        async submitVerdict(sila) {
            if (sila === this.current.correctSila) {
                window.GameAudio?.playWin();
                this.won = true;
                await this.saveSession(this.trust, true);
            } else {
                window.GameAudio?.playWrong();
                this.trust = Math.max(25, this.trust - 25);
                this.won = false;
                this.feedback = 'Sila belum tepat. Pikirkan kembali inti permasalahan kasus ini!';
            }
        },
        async saveSession(finalScore, isWon) {
            try {
                const res = await fetch(saveUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({
                        mode: 'TKP ' + this.current.short,
                        score: finalScore,
                        max_score: 100,
                        is_won: isWon
                    })
                });
                const data = await res.json();
                this.feedback = isWon
                    ? `Kasus ${this.current.short} terpecahkan! Skor Detektif ${finalScore}/100 (+${data.xp_awarded} XP, +${data.coin_awarded} Koin).`
                    : 'Investigasi gagal karena kepercayaan habis. Pilih ulang kasus untuk mencoba lagi.';
            } catch (e) {
                this.feedback = 'Gagal menyimpan skor investigasi.';
            }
        }
    };
}
</script>
@endsection
