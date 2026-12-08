@extends('layouts.app')

@section('title', 'Kasus ' . $detectiveCase->level_number . ': ' . $detectiveCase->title . ' - Pancasila Detective')

@section('content')
<div
    class="max-w-6xl mx-auto px-4 sm:px-6 py-6 space-y-5"
    x-data="hybridDetective(@js($casePayload), '{{ csrf_token() }}', '{{ route('murid.detective.index') }}')"
>
    <!-- Header Kasus & Kontrol -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-bold px-2.5 py-0.5 rounded bg-[#7F1D1D] text-white pm-tabular">Kasus {{ $detectiveCase->level_number }}</span>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded bg-[#DCEAF5] text-[#0F172A]">{{ $detectiveCase->pancasila_value }}</span>
                <span class="text-xs text-[var(--pm-muted)]">{{ $detectiveCase->difficulty }}</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold tracking-tight mt-1">{{ $detectiveCase->title }}</h1>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" @click="toggleAudio()" class="pm-focus min-h-[38px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-xs font-semibold" x-text="muted ? 'Suara: Mati' : 'Suara: Aktif'"></button>
            <button type="button" @click="reducedAnim = !reducedAnim" class="pm-focus min-h-[38px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-xs font-semibold" x-text="reducedAnim ? 'Animasi: Minimal' : 'Animasi: Aktif'"></button>
            <a href="{{ route('murid.detective.index') }}" class="pm-focus min-h-[38px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-surface)] text-xs font-semibold inline-flex items-center">Daftar Kasus</a>
        </div>
    </div>

    <!-- HUD: Stepper 4 Tahap + Trust Meter + Skor -->
    <div class="p-4 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-4 items-center">
        <nav aria-label="Tahap investigasi" class="lg:col-span-7 flex flex-wrap gap-1.5">
            <button type="button" @click="stage = 'scene'" :disabled="stage === 'result'" :class="stage === 'scene' ? 'bg-[#7F1D1D] text-white' : 'bg-[var(--pm-surface-alt)] text-[var(--pm-muted)] hover:text-[var(--pm-text)]'" class="pm-focus min-h-[38px] px-3 rounded-lg text-xs font-semibold">1. TKP</button>
            <button type="button" @click="stage = 'interrogation'" :disabled="stage === 'result'" :class="stage === 'interrogation' ? 'bg-[#7F1D1D] text-white' : 'bg-[var(--pm-surface-alt)] text-[var(--pm-muted)] hover:text-[var(--pm-text)]'" class="pm-focus min-h-[38px] px-3 rounded-lg text-xs font-semibold">2. Interogasi</button>
            <button type="button" @click="stage = 'analysis'" :disabled="stage === 'result'" :class="stage === 'analysis' ? 'bg-[#7F1D1D] text-white' : 'bg-[var(--pm-surface-alt)] text-[var(--pm-muted)] hover:text-[var(--pm-text)]'" class="pm-focus min-h-[38px] px-3 rounded-lg text-xs font-semibold">3. Evidence Board</button>
            <button type="button" @click="stage = 'verdict'" :disabled="stage === 'result'" :class="stage === 'verdict' ? 'bg-[#7F1D1D] text-white' : 'bg-[var(--pm-surface-alt)] text-[var(--pm-muted)] hover:text-[var(--pm-text)]'" class="pm-focus min-h-[38px] px-3 rounded-lg text-xs font-semibold">4. Kesimpulan</button>
        </nav>

        <div class="lg:col-span-5 flex flex-wrap items-center justify-between lg:justify-end gap-5 pm-tabular">
            <div class="w-40 space-y-1">
                <div class="flex justify-between text-xs font-bold">
                    <span class="text-[var(--pm-muted)]">Trust</span>
                    <span :class="trust >= 60 ? 'text-[#16A36A]' : (trust >= 35 ? 'text-[#D4A853]' : 'text-[#DC4545]')" x-text="trust + '%'"></span>
                </div>
                <div class="w-full h-2 rounded-full bg-[var(--pm-surface-alt)] overflow-hidden">
                    <div class="h-full transition-all duration-300" :class="trust >= 60 ? 'bg-[#16A36A]' : (trust >= 35 ? 'bg-[#D4A853]' : 'bg-[#DC4545]')" :style="`width: ${trust}%`"></div>
                </div>
            </div>
            <div class="text-right">
                <span class="text-[11px] text-[var(--pm-muted)] block">Skor Investigasi</span>
                <strong class="text-lg text-[#7F1D1D] dark:text-[#FB923C]" x-text="score"></strong>
            </div>
        </div>
    </div>

    <!-- Brief Kasus -->
    <div x-show="stage !== 'result'" class="p-4 rounded-xl border border-[#D4A853]/40 bg-[#FAF8F3] dark:bg-[var(--pm-surface-alt)] text-sm space-y-1">
        <p class="font-bold text-[#7F1D1D] dark:text-[#F8FAFC]">Laporan Awal Kasus:</p>
        <p class="text-[var(--pm-muted)] leading-relaxed">{{ $detectiveCase->opening_story }} <strong class="text-[var(--pm-text)]">{{ $detectiveCase->problem_description }}</strong></p>
    </div>

    <!-- ========================================================= -->
    <!-- TAHAP 1: INVESTIGASI TKP (HIDDEN OBJECT ILLUSTRATED ROOM) -->
    <!-- ========================================================= -->
    <section x-show="stage === 'scene'" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-8 p-5 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] shadow-sm space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-base font-bold">Lokasi TKP: {{ $detectiveCase->location_name }}</h2>
                <span class="text-xs font-bold px-2.5 py-1 rounded bg-[#D4A853]/20 text-[#92400E] dark:text-[#FDE68A] pm-tabular" x-text="foundEvidence.length + ' / ' + data.evidence.length + ' Bukti Ditemukan'"></span>
            </div>
            <p class="text-xs text-[var(--pm-muted)]">Arahkan kaca pembesar dan klik objek mencurigakan yang menyatu di dalam ruangan untuk memeriksanya.</p>

            <!-- Ilustrasi Ruangan TKP dengan Objek Visual Tersembunyi -->
            <svg viewBox="0 0 600 320" class="w-full h-auto rounded-xl border border-[var(--pm-border)] select-none" style="cursor: zoom-in;" role="img" aria-label="Ilustrasi TKP {{ $detectiveCase->location_name }}">
                <!-- Dinding Cream & Lantai Kayu Hangat -->
                <rect x="0" y="0" width="600" height="125" fill="#FAF8F3" />
                <rect x="0" y="125" width="600" height="195" fill="#EFE8D8" />
                <line x1="0" y1="125" x2="600" y2="125" stroke="#D6CBB5" stroke-width="3" />

                <!-- Jendela Sekolah -->
                <rect x="30" y="20" width="120" height="80" rx="6" fill="#DCEAF5" stroke="#8C6D46" stroke-width="4" />
                <line x1="90" y1="20" x2="90" y2="100" stroke="#8C6D46" stroke-width="3" />
                <line x1="30" y1="60" x2="150" y2="60" stroke="#8C6D46" stroke-width="3" />

                <!-- Papan Nama Lokasi -->
                <rect x="195" y="24" width="210" height="58" rx="6" fill="#7F1D1D" stroke="#D4A853" stroke-width="3" />
                <text x="300" y="57" text-anchor="middle" font-size="12" font-weight="bold" fill="#FFFFFF">{{ $detectiveCase->location_name }}</text>

                <!-- Meja Besar di Tengah Ruangan -->
                <rect x="135" y="155" width="290" height="110" rx="12" fill="#B68A57" stroke="#78532A" stroke-width="3" />
                <rect x="147" y="165" width="266" height="90" rx="8" fill="#C99D69" />

                <!-- Kursi Dekoratif -->
                <rect x="175" y="274" width="52" height="18" rx="5" fill="#7F1D1D" />
                <rect x="275" y="274" width="52" height="18" rx="5" fill="#7F1D1D" />
                <rect x="365" y="274" width="52" height="18" rx="5" fill="#7F1D1D" />

                <!-- Objek Bukti Visual Menyatu dengan Ruangan (tanpa template di dalam SVG) -->
                @foreach ($detectiveCase->evidence as $ev)
                    <g
                        @click="inspectEvidence({{ $ev->id }})"
                        class="cursor-pointer group"
                        transform="translate({{ $ev->pos_x }}, {{ $ev->pos_y }})"
                    >
                        <!-- Efek Highlight Halus saat Ditemukan / Hover -->
                        <rect
                            x="-36" y="-28" width="72" height="56" rx="10"
                            :fill="isEvidenceFound({{ $ev->id }}) ? '#16A36A' : '#D4A853'"
                            :fill-opacity="isEvidenceFound({{ $ev->id }}) ? '0.22' : '0.12'"
                            :stroke="isEvidenceFound({{ $ev->id }}) ? '#16A36A' : '#D4A853'"
                            stroke-width="2"
                            stroke-dasharray="4 3"
                        />

                        @if ($ev->object_type === 'board')
                            <rect x="-26" y="-18" width="52" height="36" rx="3" fill="#FFFFFF" stroke="#7F1D1D" stroke-width="2.5" />
                            <line x1="-18" y1="-8" x2="18" y2="-8" stroke="#7F1D1D" stroke-width="2" />
                            <line x1="-18" y1="0" x2="12" y2="0" stroke="#64748B" stroke-width="2" />
                            <line x1="-18" y1="8" x2="16" y2="8" stroke="#64748B" stroke-width="2" />
                        @elseif ($ev->object_type === 'recorder')
                            <rect x="-14" y="-20" width="28" height="40" rx="5" fill="#1E293B" stroke="#D4A853" stroke-width="2" />
                            <circle cx="0" cy="-6" r="6" fill="#DC4545" />
                            <rect x="-8" y="6" width="16" height="6" rx="2" fill="#94A3B8" />
                        @elseif ($ev->object_type === 'box' || $ev->object_type === 'locker')
                            <rect x="-22" y="-18" width="44" height="36" rx="4" fill="#92400E" stroke="#FDE68A" stroke-width="2" />
                            <line x1="-22" y1="-4" x2="22" y2="-4" stroke="#FDE68A" stroke-width="2" />
                            <rect x="-6" y="2" width="12" height="8" rx="2" fill="#D4A853" />
                        @elseif ($ev->object_type === 'folder' || $ev->object_type === 'ledger')
                            <path d="M -24 -14 H -6 L 0 -18 H 24 V 18 H -24 Z" fill="#D4A853" stroke="#78350F" stroke-width="2" />
                            <rect x="-18" y="-6" width="36" height="18" rx="2" fill="#FFFBEB" />
                        @else
                            <rect x="-20" y="-18" width="40" height="36" rx="3" fill="#FFFFFF" stroke="#1E293B" stroke-width="2" />
                            <rect x="-20" y="-18" width="8" height="36" fill="#7F1D1D" />
                            <line x1="-6" y1="-8" x2="14" y2="-8" stroke="#475569" stroke-width="2" />
                            <line x1="-6" y1="0" x2="14" y2="0" stroke="#475569" stroke-width="2" />
                            <line x1="-6" y1="8" x2="10" y2="8" stroke="#475569" stroke-width="2" />
                        @endif

                        <text x="0" y="40" text-anchor="middle" font-size="10" font-weight="bold" fill="#0F172A">{{ $ev->name }}</text>
                    </g>
                @endforeach
            </svg>

            <!-- Detail Bukti yang Sedang Diperiksa -->
            <div x-show="activeEvidence" x-cloak class="p-4 rounded-xl border border-[#16A36A] bg-[#16A36A]/10 space-y-1">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-sm font-bold text-[#16A36A]" x-text="'Bukti Diperiksa: ' + activeEvidence?.name"></p>
                    <span class="text-xs font-semibold text-[var(--pm-muted)]">Tersimpan di Tas Bukti</span>
                </div>
                <p class="text-sm text-[var(--pm-text)] leading-relaxed" x-text="activeEvidence?.detail_clue"></p>
            </div>
        </div>

        <!-- Tas Bukti Detektif -->
        <aside class="lg:col-span-4 p-5 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] shadow-sm space-y-4">
            <h2 class="text-base font-bold">Tas Bukti Detektif</h2>
            <template x-if="foundEvidence.length === 0">
                <p class="text-xs text-[var(--pm-muted)]">Belum ada bukti terkumpul. Klik objek visual pada ilustrasi TKP di sebelah kiri untuk mulai memeriksa.</p>
            </template>
            <ul class="space-y-2.5">
                <template x-for="ev in foundEvidence" :key="ev.id">
                    <li>
                        <button type="button" @click="activeEvidence = ev; window.GameAudio?.playClick()" class="pm-focus w-full p-3 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] hover:border-[#D4A853] text-left space-y-1">
                            <p class="text-xs font-bold text-[#7F1D1D] dark:text-[#F8FAFC]" x-text="ev.name"></p>
                            <p class="text-xs text-[var(--pm-muted)] leading-relaxed" x-text="ev.detail_clue"></p>
                        </button>
                    </li>
                </template>
            </ul>

            <button
                type="button"
                @click="stage = 'interrogation'; window.GameAudio?.playClick()"
                class="pm-focus w-full min-h-[44px] px-4 rounded-xl bg-[#7F1D1D] hover:bg-[#991B1B] text-white text-sm font-semibold"
            >
                Lanjut ke Interogasi Saksi
            </button>
        </aside>
    </section>

    <!-- ========================================================= -->
    <!-- TAHAP 2: INTEROGASI SAKSI (VISUAL NOVEL)                  -->
    <!-- ========================================================= -->
    <section x-show="stage === 'interrogation'" x-cloak class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        <div class="lg:col-span-8 p-6 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] shadow-sm space-y-5">
            <!-- Pemilih Saksi -->
            <div class="flex flex-wrap gap-2">
                <template x-for="(w, idx) in data.witnesses" :key="w.id">
                    <button
                        type="button"
                        @click="selectWitness(idx)"
                        :class="witnessIdx === idx ? 'bg-[#7F1D1D] text-white border-[#7F1D1D]' : 'bg-[var(--pm-surface-alt)] border-[var(--pm-border)]'"
                        class="pm-focus min-h-[44px] px-3.5 rounded-xl border flex items-center gap-2.5 text-left"
                    >
                        <span class="w-7 h-7 rounded-full text-white text-xs font-bold flex items-center justify-center shrink-0" :style="`background-color: ${w.avatar_color}`" x-text="w.name.charAt(0)"></span>
                        <div>
                            <p class="text-xs font-bold leading-tight" x-text="w.name"></p>
                            <p class="text-[11px] opacity-80" x-text="w.role_title"></p>
                        </div>
                    </button>
                </template>
            </div>

            <!-- Kotak Dialog Visual Novel -->
            <template x-if="currentWitness">
                <div class="p-5 rounded-2xl border border-[#D4A853]/50 bg-[#FAF8F3] dark:bg-[var(--pm-surface-alt)] space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl text-white text-lg font-bold flex items-center justify-center shrink-0 shadow-sm" :style="`background-color: ${currentWitness.avatar_color}`" x-text="currentWitness.name.charAt(0)"></div>
                        <div>
                            <p class="font-bold text-base" x-text="currentWitness.name"></p>
                            <p class="text-xs text-[var(--pm-muted)]" x-text="currentWitness.role_title + ' — ' + currentWitness.bio"></p>
                        </div>
                    </div>
                    <p class="text-sm sm:text-base leading-relaxed font-medium p-4 rounded-xl bg-[var(--pm-surface)] border border-[var(--pm-border)]" x-text="'&ldquo;' + currentDialogue + '&rdquo;'"></p>
                </div>
            </template>

            <!-- Pilihan Pertanyaan Interogasi -->
            <template x-if="currentWitness">
                <div class="space-y-2.5">
                    <p class="text-xs font-bold uppercase text-[var(--pm-muted)]">Ajukan Pertanyaan:</p>
                    <template x-for="q in currentWitness.questions" :key="q.id">
                        <button
                            type="button"
                            @click="askQuestion(q)"
                            :disabled="q.required_evidence_code && !hasEvidenceCode(q.required_evidence_code)"
                            :class="[
                                q.required_evidence_code && !hasEvidenceCode(q.required_evidence_code) ? 'opacity-50 cursor-not-allowed' : 'hover:border-[#7F1D1D]',
                                askedQuestionIds.includes(q.id) ? 'border-[#16A36A] bg-[#16A36A]/10' : 'border-[var(--pm-border)] bg-[var(--pm-surface-alt)]'
                            ]"
                            class="pm-focus w-full p-3.5 rounded-xl border text-left flex flex-wrap items-center justify-between gap-2 text-sm font-medium transition-colors"
                        >
                            <span x-text="q.question_text"></span>
                            <span x-show="q.required_evidence_code" class="text-[11px] font-bold px-2 py-0.5 rounded bg-[#D4A853]/20 text-[#92400E] dark:text-[#FDE68A]" x-text="hasEvidenceCode(q.required_evidence_code) ? 'Gunakan Bukti' : 'Butuh Bukti TKP'"></span>
                        </button>
                    </template>
                </div>
            </template>
        </div>

        <!-- Riwayat Dialog -->
        <aside class="lg:col-span-4 p-5 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] shadow-sm space-y-4">
            <h2 class="text-base font-bold">Riwayat Dialog Saksi</h2>
            <template x-if="dialogueLog.length === 0">
                <p class="text-xs text-[var(--pm-muted)]">Pilih pertanyaan untuk mewawancarai saksi dan menggali keterangan resmi.</p>
            </template>
            <ul class="space-y-2.5 max-h-72 overflow-y-auto pr-1">
                <template x-for="(entry, i) in dialogueLog" :key="i">
                    <li class="p-3 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] space-y-1 text-xs">
                        <p class="font-bold text-[#7F1D1D] dark:text-[#FB923C]" x-text="'Tanya ke ' + entry.witness"></p>
                        <p class="text-[var(--pm-muted)] italic" x-text="entry.q"></p>
                        <p class="text-[var(--pm-text)] pt-1" x-text="entry.a"></p>
                    </li>
                </template>
            </ul>
            <button type="button" @click="stage = 'analysis'; window.GameAudio?.playClick()" class="pm-focus w-full min-h-[44px] px-4 rounded-xl bg-[#7F1D1D] hover:bg-[#991B1B] text-white text-sm font-semibold">
                Buka Evidence Board
            </button>
        </aside>
    </section>

    <!-- ========================================================= -->
    <!-- TAHAP 3: EVIDENCE BOARD (INVESTIGATION PUZZLE)            -->
    <!-- ========================================================= -->
    <section x-show="stage === 'analysis'" x-cloak class="space-y-5">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            <!-- Kiri: Kartu Bukti -->
            <div class="lg:col-span-5 p-5 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] shadow-sm space-y-3">
                <h2 class="text-base font-bold">1. Pilih Kartu Bukti dari Tas</h2>
                <template x-if="foundEvidence.length === 0">
                    <p class="text-xs text-[var(--pm-muted)]">Tas bukti masih kosong. Kembali ke Tahap 1 (TKP) untuk mengumpulkan bukti terlebih dahulu.</p>
                </template>
                <div class="space-y-2.5">
                    <template x-for="ev in foundEvidence" :key="ev.id">
                        <button
                            type="button"
                            @click="selectedBoardEvidenceId = ev.id; window.GameAudio?.playClick()"
                            :class="selectedBoardEvidenceId === ev.id ? 'border-[#D4A853] ring-2 ring-[#D4A853] bg-[#D4A853]/10' : 'border-[var(--pm-border)] bg-[var(--pm-surface-alt)]'"
                            class="pm-focus w-full p-3.5 rounded-xl border text-left space-y-1 transition-all"
                        >
                            <p class="text-xs font-bold" x-text="ev.name"></p>
                            <p class="text-xs text-[var(--pm-muted)] leading-relaxed" x-text="ev.detail_clue"></p>
                        </button>
                    </template>
                </div>
            </div>

            <!-- Kanan: Kartu Kesaksian untuk Dicocokkan -->
            <div class="lg:col-span-7 p-5 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] shadow-sm space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold">2. Cocokkan dengan Pernyataan Saksi</h2>
                    <span class="text-xs font-bold text-[#16A36A] pm-tabular" x-text="solvedAnalysisIds.length + ' / ' + data.analyses.length + ' Teranalisis'"></span>
                </div>

                <div class="space-y-3">
                    <template x-for="item in data.analyses" :key="item.id">
                        <div class="p-4 rounded-xl border space-y-3" :class="solvedAnalysisIds.includes(item.id) ? 'border-[#16A36A] bg-[#16A36A]/10' : 'border-[var(--pm-border)] bg-[var(--pm-surface-alt)]'">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-xs font-bold text-[#7F1D1D] dark:text-[#FB923C]" x-text="'Kesaksian ' + item.witness_name"></span>
                                <span class="text-[11px] font-bold px-2 py-0.5 rounded" :class="item.relation_type === 'contradicts' ? 'bg-[#DC4545]/15 text-[#DC4545]' : 'bg-[#DCEAF5] text-[#0F172A]'" x-text="item.relation_type === 'contradicts' ? 'Cari Kontradiksi' : 'Cari Bukti Pendukung'"></span>
                            </div>
                            <p class="text-sm font-semibold" x-text="'&ldquo;' + item.statement_text + '&rdquo;'"></p>

                            <template x-if="!solvedAnalysisIds.includes(item.id)">
                                <button
                                    type="button"
                                    @click="submitAnalysis(item)"
                                    class="pm-focus min-h-[40px] px-4 rounded-lg bg-[#D4A853] hover:opacity-95 text-[#0F172A] text-xs font-bold"
                                >
                                    Hubungkan Bukti Terpilih
                                </button>
                            </template>
                            <template x-if="solvedAnalysisIds.includes(item.id)">
                                <p class="text-xs font-bold text-[#16A36A]">Analisis Tepat! Hubungan bukti dan kesaksian terverifikasi.</p>
                            </template>
                        </div>
                    </template>
                </div>

                <div x-show="boardFeedback" x-cloak class="p-3.5 rounded-xl border text-xs font-semibold" :class="boardFeedbackOk ? 'border-[#16A36A] bg-[#16A36A]/10 text-[#16A36A]' : 'border-[#DC4545] bg-[#DC4545]/10 text-[#DC4545]'" x-text="boardFeedback"></div>

                <div class="flex justify-end pt-2">
                    <button type="button" @click="stage = 'verdict'; window.GameAudio?.playClick()" class="pm-focus min-h-[44px] px-5 rounded-xl bg-[#7F1D1D] hover:bg-[#991B1B] text-white text-sm font-semibold">
                        Lanjut ke Kesimpulan Kasus
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================= -->
    <!-- TAHAP 4: KESIMPULAN KASUS (FINAL VERDICT)                 -->
    <!-- ========================================================= -->
    <section x-show="stage === 'verdict'" x-cloak class="p-6 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface)] shadow-sm space-y-6">
        <div>
            <h2 class="text-xl font-bold">Kesimpulan Akhir &amp; Solusi Pancasila</h2>
            <p class="text-sm text-[var(--pm-muted)] mt-1">
                Berdasarkan <strong x-text="foundEvidence.length"></strong> bukti TKP dan <strong x-text="solvedAnalysisIds.length"></strong> analisis Evidence Board, pilih kesimpulan yang paling objektif dan adil.
            </p>
        </div>

        <div class="space-y-3">
            <template x-for="v in data.verdicts" :key="v.id">
                <button
                    type="button"
                    @click="submitVerdict(v)"
                    :disabled="submittingVerdict"
                    class="pm-focus w-full p-5 rounded-2xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] hover:border-[#7F1D1D] hover:bg-[var(--pm-surface)] text-left space-y-2 transition-all"
                >
                    <p class="font-bold text-sm sm:text-base" x-text="v.conclusion_text"></p>
                    <p class="text-xs sm:text-sm text-[var(--pm-muted)]"><strong class="text-[#7F1D1D] dark:text-[#FB923C]">Tindakan Penyelesaian:</strong> <span x-text="v.action_text"></span></p>
                </button>
            </template>
        </div>
    </section>

    <!-- ========================================================= -->
    <!-- RESULT SCREEN: HASIL INVESTIGASI                          -->
    <!-- ========================================================= -->
    <section x-show="stage === 'result'" x-cloak class="p-6 sm:p-8 rounded-2xl border bg-[var(--pm-surface)] shadow-md space-y-6" :class="result?.is_correct ? 'border-[#16A36A]' : 'border-[#DC4545]'">
        <template x-if="result">
            <div class="space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-[var(--pm-border)]">
                    <div>
                        <span class="text-xs font-bold uppercase px-3 py-1 rounded-md text-white" :class="result.is_correct ? 'bg-[#16A36A]' : 'bg-[#DC4545]'" x-text="result.is_correct ? 'Kasus Berhasil Diselesaikan' : 'Kesimpulan Perlu Ditinjau Ulang'"></span>
                        <h2 class="text-2xl sm:text-3xl font-bold mt-2" x-text="result.stars + ' / 3 Bintang | Skor ' + result.score"></h2>
                        <p class="text-sm text-[var(--pm-muted)] mt-1">Nilai Pancasila: <strong class="text-[var(--pm-text)]" x-text="result.pancasila_value"></strong></p>
                    </div>
                    <div class="text-left sm:text-right pm-tabular" x-show="result.is_correct">
                        <p class="text-xs text-[var(--pm-muted)]">Reward Diperoleh</p>
                        <p class="text-xl font-bold text-[#D4A853]" x-text="'+' + result.xp_awarded + ' XP | +' + result.coin_awarded + ' Koin'"></p>
                    </div>
                </div>

                <!-- Penjelasan Objektif -->
                <div class="p-4 rounded-xl bg-[var(--pm-surface-alt)] border border-[var(--pm-border)] text-sm leading-relaxed">
                    <p class="font-bold mb-1">Evaluasi Investigasi:</p>
                    <p x-text="result.explanation"></p>
                </div>

                <!-- Grid Metrik Hasil -->
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 pm-tabular text-center">
                    <div class="p-3.5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)]">
                        <p class="text-[11px] text-[var(--pm-muted)]">Bukti TKP</p>
                        <p class="text-lg font-bold mt-1" x-text="result.found_evidence_count + '/' + result.total_evidence_count"></p>
                    </div>
                    <div class="p-3.5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)]">
                        <p class="text-[11px] text-[var(--pm-muted)]">Pertanyaan</p>
                        <p class="text-lg font-bold mt-1" x-text="result.asked_questions_count"></p>
                    </div>
                    <div class="p-3.5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)]">
                        <p class="text-[11px] text-[var(--pm-muted)]">Akurasi Board</p>
                        <p class="text-lg font-bold mt-1" x-text="result.analysis_accuracy + '%'"></p>
                    </div>
                    <div class="p-3.5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)]">
                        <p class="text-[11px] text-[var(--pm-muted)]">Trust Akhir</p>
                        <p class="text-lg font-bold mt-1" x-text="result.trust + '%'"></p>
                    </div>
                    <div class="p-3.5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)]">
                        <p class="text-[11px] text-[var(--pm-muted)]">Waktu</p>
                        <p class="text-lg font-bold mt-1" x-text="result.duration_seconds + ' dtk'"></p>
                    </div>
                </div>

                <!-- Achievement Baru -->
                <div x-show="result.new_achievements && result.new_achievements.length > 0" class="p-4 rounded-xl border border-[#D4A853] bg-[#D4A853]/15 space-y-2">
                    <p class="text-xs font-bold uppercase text-[#92400E] dark:text-[#FDE68A]">Achievement Baru Terbuka!</p>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="ach in result.new_achievements" :key="ach.code">
                            <span class="text-xs font-bold px-3 py-1 rounded-lg bg-[#7F1D1D] text-white" x-text="ach.name"></span>
                        </template>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ route('murid.detective.play', $detectiveCase) }}" class="pm-focus min-h-[44px] px-5 rounded-xl border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Mainkan Lagi</a>
                    <template x-if="result.is_correct && result.next_case_slug">
                        <a :href="'/murid/detective/cases/' + result.next_case_slug" class="pm-focus min-h-[44px] px-5 rounded-xl bg-[#7F1D1D] hover:bg-[#991B1B] text-white text-sm font-semibold inline-flex items-center">Kasus Berikutnya</a>
                    </template>
                    <a href="{{ route('murid.detective.index') }}" class="pm-focus min-h-[44px] px-5 rounded-xl border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kembali ke Daftar Kasus</a>
                </div>
            </div>
        </template>
    </section>
</div>

<script>
function hybridDetective(caseData, csrfToken, indexUrl) {
    return {
        data: caseData,
        stage: 'scene',
        muted: window.GameAudio ? window.GameAudio.muted : false,
        reducedAnim: false,
        trust: 50,
        score: 0,
        foundEvidence: [],
        activeEvidence: null,
        witnessIdx: 0,
        currentDialogue: caseData.witnesses[0]?.opening_dialogue || '',
        askedQuestionIds: [],
        dialogueLog: [],
        selectedBoardEvidenceId: null,
        solvedAnalysisIds: [],
        boardFeedback: '',
        boardFeedbackOk: false,
        submittingVerdict: false,
        result: null,

        get currentWitness() {
            return this.data.witnesses[this.witnessIdx] || null;
        },
        toggleAudio() {
            if (window.GameAudio) this.muted = window.GameAudio.toggleMute();
        },
        isEvidenceFound(id) {
            return this.foundEvidence.some(e => e.id === id);
        },
        hasEvidenceCode(code) {
            return this.foundEvidence.some(e => e.code === code);
        },
        selectWitness(idx) {
            this.witnessIdx = idx;
            this.currentDialogue = this.data.witnesses[idx]?.opening_dialogue || '';
            window.GameAudio?.playClick();
        },
        async inspectEvidence(evidenceId) {
            const evMeta = this.data.evidence.find(e => e.id === evidenceId);
            if (!evMeta) return;
            try {
                const res = await fetch(evMeta.inspect_url, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                });
                const payload = await res.json();
                this.score = payload.score;
                this.trust = payload.trust;
                this.activeEvidence = payload.evidence;
                if (!this.isEvidenceFound(payload.evidence.id)) {
                    this.foundEvidence.push(payload.evidence);
                    window.GameAudio?.playPickup();
                } else {
                    window.GameAudio?.playClick();
                }
            } catch (e) {
                console.error(e);
            }
        },
        async askQuestion(q) {
            try {
                const res = await fetch(q.ask_url, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                });
                if (!res.ok) return;
                const payload = await res.json();
                this.score = payload.score;
                this.trust = payload.trust;
                this.askedQuestionIds = payload.asked_question_ids;
                this.currentDialogue = payload.answer_text;
                window.GameAudio?.playClick();
                if (payload.is_new) {
                    this.dialogueLog.unshift({
                        witness: payload.witness_name,
                        q: payload.question_text,
                        a: payload.answer_text
                    });
                }
            } catch (e) {
                console.error(e);
            }
        },
        async submitAnalysis(analysisItem) {
            if (!this.selectedBoardEvidenceId) {
                this.boardFeedbackOk = false;
                this.boardFeedback = 'Pilih satu kartu bukti di sebelah kiri terlebih dahulu.';
                return;
            }
            try {
                const res = await fetch(analysisItem.submit_url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({ evidence_id: this.selectedBoardEvidenceId })
                });
                const payload = await res.json();
                this.score = payload.score;
                this.trust = payload.trust;
                this.solvedAnalysisIds = payload.solved_analysis_ids;
                this.boardFeedbackOk = payload.correct;
                this.boardFeedback = payload.feedback;
                if (payload.correct) {
                    window.GameAudio?.playCorrect(2);
                } else {
                    window.GameAudio?.playWrong();
                }
            } catch (e) {
                console.error(e);
            }
        },
        async submitVerdict(verdictItem) {
            if (this.submittingVerdict) return;
            this.submittingVerdict = true;
            try {
                const res = await fetch(verdictItem.submit_url, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken }
                });
                const payload = await res.json();
                this.result = payload;
                this.score = payload.score;
                this.trust = payload.trust;
                this.stage = 'result';
                if (payload.is_correct) {
                    window.GameAudio?.playWin();
                } else {
                    window.GameAudio?.playWrong();
                }
            } catch (e) {
                console.error(e);
            } finally {
                this.submittingVerdict = false;
            }
        }
    };
}
</script>
@endsection
