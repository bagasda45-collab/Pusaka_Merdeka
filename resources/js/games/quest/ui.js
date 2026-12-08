import { GAME_STATES } from './state.js';

function esc(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

export class QuestUI {
    constructor({ state, api, audio }) {
        this.state = state;
        this.api = api;
        this.audio = audio;
        this.engine = null;
        this.toastTimer = null;
        this.puzzleDraft = {};
        this.bossDraft = {};
        this.selectedSymbol = null;
        this.dialogueTab = 'chat';
        this.els = {};
    }

    attachEngine(engine) {
        this.engine = engine;
        this.cacheElements();
        this.bindStaticEvents();
        this.state.subscribe(() => this.renderAll());
        this.renderAll();
    }

    cacheElements() {
        const ids = [
            'hudPlayerName', 'hudPlayerLevel', 'hudXpBar', 'hudXpText', 'hudHearts',
            'hudAreaName', 'hudMissionTitle', 'hudMissionObjective', 'hudRelicsCount', 'hudScore',
            'questToast', 'mobileInteractBtn', 'mobileInteractLabel',
            'menuOverlay', 'startQuestBtn', 'menuProgressHint',
            'dialogueOverlay', 'dialogueNpcName', 'dialogueNpcRole', 'dialogueText',
            'dialogueChoices', 'dialogueNextBtn', 'dialogueCloseBtn', 'dialogueHistoryPanel', 'dialogueTabChat', 'dialogueTabHistory',
            'puzzleOverlay', 'puzzleTitle', 'puzzlePrompt', 'puzzleBody', 'puzzleFeedback', 'puzzleSubmitBtn', 'puzzleCloseBtn',
            'bossOverlay', 'bossTitle', 'bossScenario', 'bossHpBar', 'bossHpText', 'bossPlayerHearts',
            'bossStepsBody', 'bossFeedback', 'bossSubmitBtn', 'bossCloseBtn',
            'modalOverlay', 'modalTitle', 'modalBody', 'modalCloseBtn',
            'victoryOverlay', 'victorySummary', 'victoryContinueBtn',
            'gameoverOverlay', 'gameoverRetryBtn',
        ];
        for (const id of ids) {
            this.els[id] = document.getElementById(id);
        }
    }

    bindStaticEvents() {
        this.els.startQuestBtn?.addEventListener('click', () => {
            this.audio.ensureContext();
            this.audio.startBgm();
            this.audio.interact();
            this.state.setMode(GAME_STATES.PLAYING);
        });

        // HUD buttons
        document.querySelectorAll('[data-quest-modal]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-quest-modal');
                this.audio.interact();
                this.state.setModal(target);
            });
        });

        this.els.modalCloseBtn?.addEventListener('click', () => this.state.setModal(null));
        this.els.dialogueCloseBtn?.addEventListener('click', () => this.closeDialogue());
        this.els.dialogueNextBtn?.addEventListener('click', () => this.advanceDialogue());
        this.els.dialogueTabChat?.addEventListener('click', () => {
            this.dialogueTab = 'chat';
            this.renderDialogue();
        });
        this.els.dialogueTabHistory?.addEventListener('click', () => {
            this.dialogueTab = 'history';
            this.renderDialogue();
        });

        this.els.puzzleCloseBtn?.addEventListener('click', () => this.closePuzzle());
        this.els.puzzleSubmitBtn?.addEventListener('click', () => this.submitActivePuzzle());

        this.els.bossCloseBtn?.addEventListener('click', () => this.closeBoss());
        this.els.bossSubmitBtn?.addEventListener('click', () => this.submitActiveBossRound());

        this.els.victoryContinueBtn?.addEventListener('click', () => {
            this.state.setMode(GAME_STATES.PLAYING);
        });

        this.els.gameoverRetryBtn?.addEventListener('click', async () => {
            try {
                const res = await this.api.restoreHearts();
                if (res.state) {
                    this.state.syncFromServer(res.state);
                }
                this.audio.pickup();
                this.state.setMode(GAME_STATES.PLAYING);
                this.showToast('Nyawa dipulihkan. Lanjutkan petualanganmu!');
            } catch (err) {
                this.showToast(err.message);
            }
        });

        // Mobile touch controls
        this.engine.input.bindTouchButton(document.getElementById('dpadUp'), 'up');
        this.engine.input.bindTouchButton(document.getElementById('dpadDown'), 'down');
        this.engine.input.bindTouchButton(document.getElementById('dpadLeft'), 'left');
        this.engine.input.bindTouchButton(document.getElementById('dpadRight'), 'right');
        this.els.mobileInteractBtn?.addEventListener('click', () => this.engine.handleInteract());
    }

    showToast(message) {
        if (!this.els.questToast) return;
        this.els.questToast.textContent = message;
        this.els.questToast.classList.remove('hidden');
        if (this.toastTimer) window.clearTimeout(this.toastTimer);
        this.toastTimer = window.setTimeout(() => {
            this.els.questToast?.classList.add('hidden');
        }, 3600);
    }

    updateInteractHint(nearest) {
        if (!this.els.mobileInteractLabel) return;
        if (!nearest) {
            this.els.mobileInteractLabel.textContent = 'Interaksi';
            return;
        }
        this.els.mobileInteractLabel.textContent = nearest.type === 'npc' ? nearest.target.name : 'Cek Gerbang';
    }

    renderAll() {
        this.renderHud();
        this.renderOverlays();
        if (this.state.activeModal) {
            this.renderModalContent(this.state.activeModal);
        }
    }

    renderHud() {
        const p = this.state.data.player;
        const area = this.state.getAreaBySlug(p.current_area_slug);
        const mission = this.state.getActiveMission();

        if (this.els.hudPlayerName) this.els.hudPlayerName.textContent = p.name;
        if (this.els.hudPlayerLevel) this.els.hudPlayerLevel.textContent = p.level_name;

        const xpPct = Math.min(100, Math.round(((p.total_xp || 0) / Math.max(1, p.next_level_xp || 100)) * 100));
        if (this.els.hudXpBar) this.els.hudXpBar.style.width = `${xpPct}%`;
        if (this.els.hudXpText) this.els.hudXpText.textContent = `${p.total_xp} XP`;

        if (this.els.hudHearts) {
            let heartsHtml = '';
            for (let i = 0; i < (p.max_hearts || 3); i++) {
                const filled = i < (p.hearts || 0);
                heartsHtml += `<svg class="w-4 h-4 ${filled ? 'text-red-500' : 'text-stone-300 dark:text-stone-600'}" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>`;
            }
            this.els.hudHearts.innerHTML = heartsHtml;
        }

        if (this.els.hudAreaName) this.els.hudAreaName.textContent = area ? area.name : 'Nusantara';
        if (this.els.hudMissionTitle) {
            this.els.hudMissionTitle.textContent = mission ? mission.title : 'Semua Misi Selesai!';
        }
        if (this.els.hudMissionObjective) {
            this.els.hudMissionObjective.textContent = mission
                ? mission.objective_text
                : 'Nusantara aman dan bersatu. Jelajahi kembali wilayah atau lihat pencapaianmu.';
        }
        if (this.els.hudRelicsCount) this.els.hudRelicsCount.textContent = `${p.relics_collected || 0}/3`;
        if (this.els.hudScore) this.els.hudScore.textContent = `${p.quest_score || 0}`;

        if (this.els.menuProgressHint) {
            const doneCount = (p.completed_missions || []).length;
            this.els.menuProgressHint.textContent = doneCount > 0
                ? `Progres tersimpan: ${doneCount}/6 misi, ${p.relics_collected || 0}/3 Relik, Skor ${p.quest_score || 0}.`
                : 'Kumpulkan 3 Relik Nusantara untuk membuka Benteng NKRI dan kalahkan Penjaga Perpecahan.';
        }
    }

    renderOverlays() {
        const m = this.state.mode;
        this.els.menuOverlay?.classList.toggle('hidden', m !== GAME_STATES.MENU);
        this.els.dialogueOverlay?.classList.toggle('hidden', m !== GAME_STATES.DIALOGUE);
        this.els.puzzleOverlay?.classList.toggle('hidden', m !== GAME_STATES.PUZZLE);
        this.els.bossOverlay?.classList.toggle('hidden', m !== GAME_STATES.BOSS);
        this.els.victoryOverlay?.classList.toggle('hidden', m !== GAME_STATES.VICTORY);
        this.els.gameoverOverlay?.classList.toggle('hidden', m !== GAME_STATES.GAMEOVER);
        this.els.modalOverlay?.classList.toggle('hidden', !this.state.activeModal);
    }

    // ==================== DIALOGUE SYSTEM ====================
    openDialogue(npc) {
        this.state.activeNpc = npc;
        this.state.dialogueIndex = 0;
        this.dialogueTab = 'chat';
        this.state.setMode(GAME_STATES.DIALOGUE);

        const mission = this.state.getNpcMission(npc.slug);
        const lines = mission?.is_completed ? npc.dialogues.completed : npc.dialogues.initial;
        if (lines?.[0]) {
            this.api.talkNpc(npc.slug, lines[0]).then((res) => {
                if (res.dialogue_history) {
                    this.state.data.player.dialogue_history = res.dialogue_history;
                }
            }).catch(() => {});
        }
        this.renderDialogue();
    }

    renderDialogue() {
        const npc = this.state.activeNpc;
        if (!npc) return;

        const mission = this.state.getNpcMission(npc.slug);
        const isDone = Boolean(mission?.is_completed);
        const lines = (isDone ? npc.dialogues.completed : npc.dialogues.initial) || ['Halo petualang!'];

        this.els.dialogueNpcName.textContent = npc.name;
        this.els.dialogueNpcRole.textContent = npc.role_title;

        const showingHistory = this.dialogueTab === 'history';
        this.els.dialogueHistoryPanel.classList.toggle('hidden', !showingHistory);
        this.els.dialogueText.parentElement.classList.toggle('hidden', showingHistory);

        this.els.dialogueTabChat.className = `px-3 py-1 text-xs font-semibold rounded-lg ${!showingHistory ? 'bg-[#7F1D1D] text-white' : 'bg-stone-100 text-stone-700'}`;
        this.els.dialogueTabHistory.className = `px-3 py-1 text-xs font-semibold rounded-lg ${showingHistory ? 'bg-[#7F1D1D] text-white' : 'bg-stone-100 text-stone-700'}`;

        if (showingHistory) {
            const history = this.state.data.player.dialogue_history || [];
            this.els.dialogueHistoryPanel.innerHTML = history.length
                ? history.slice().reverse().map((h) => `
                    <div class="p-2.5 rounded-lg bg-stone-50 border border-stone-200 text-xs">
                        <div class="flex justify-between font-semibold text-[#7F1D1D]">
                            <span>${esc(h.npc)} (${esc(h.role)})</span>
                            <span class="text-stone-400">${esc(h.at)}</span>
                        </div>
                        <p class="mt-1 text-stone-700">${esc(h.line)}</p>
                    </div>
                `).join('')
                : '<p class="text-xs text-stone-500">Belum ada riwayat percakapan.</p>';
            return;
        }

        const idx = Math.min(this.state.dialogueIndex, lines.length - 1);
        this.els.dialogueText.textContent = lines[idx];

        const isLastLine = idx >= lines.length - 1;
        this.els.dialogueNextBtn.classList.toggle('hidden', isLastLine);

        if (!isLastLine) {
            this.els.dialogueChoices.innerHTML = '';
            return;
        }

        const choices = npc.dialogues.choices || [];
        let html = '';
        if (!isDone && choices.length) {
            for (const ch of choices) {
                html += `<button type="button" data-choice-action="${esc(ch.action)}" data-choice-puzzle="${esc(ch.puzzle_slug || '')}" class="px-4 py-2 rounded-xl text-sm font-semibold transition ${ch.action === 'close' ? 'bg-stone-100 text-stone-700 hover:bg-stone-200' : 'bg-[#7F1D1D] text-white hover:bg-[#991B1B]'}">${esc(ch.label)}</button>`;
            }
        } else {
            // Allow replaying puzzle or closing
            if (mission?.puzzle_slug) {
                html += `<button type="button" data-choice-action="start_puzzle" data-choice-puzzle="${esc(mission.puzzle_slug)}" class="px-4 py-2 rounded-xl text-sm font-semibold bg-[#D4A853] text-stone-950 hover:opacity-90">Ulangi Latihan Puzzle</button>`;
            }
            html += `<button type="button" data-choice-action="close" class="px-4 py-2 rounded-xl text-sm font-semibold bg-stone-100 text-stone-700 hover:bg-stone-200">Tutup Dialog</button>`;
        }

        this.els.dialogueChoices.innerHTML = html;
        this.els.dialogueChoices.querySelectorAll('button').forEach((btn) => {
            btn.addEventListener('click', () => {
                const action = btn.getAttribute('data-choice-action');
                const puzzleSlug = btn.getAttribute('data-choice-puzzle');
                this.audio.interact();
                if (action === 'start_puzzle' && puzzleSlug) {
                    this.openPuzzle(puzzleSlug);
                } else if (action === 'start_boss') {
                    this.openBoss();
                } else {
                    this.closeDialogue();
                }
            });
        });
    }

    advanceDialogue() {
        const npc = this.state.activeNpc;
        if (!npc) return;
        const mission = this.state.getNpcMission(npc.slug);
        const lines = (mission?.is_completed ? npc.dialogues.completed : npc.dialogues.initial) || [];
        if (this.state.dialogueIndex < lines.length - 1) {
            this.state.dialogueIndex++;
            this.audio.interact();
            this.renderDialogue();
        }
    }

    closeDialogue() {
        this.state.activeNpc = null;
        this.state.setMode(GAME_STATES.PLAYING);
    }

    // ==================== 5 EDUCATIONAL PUZZLES ====================
    openPuzzle(puzzleSlug) {
        const puzzle = this.state.getPuzzleBySlug(puzzleSlug);
        if (!puzzle) return;
        this.state.activePuzzle = puzzle;
        this.puzzleDraft = {};
        this.selectedSymbol = null;
        this.els.puzzleFeedback.classList.add('hidden');
        this.els.puzzleFeedback.textContent = '';
        this.els.puzzleSubmitBtn.disabled = false;
        this.state.setMode(GAME_STATES.PUZZLE);
        this.renderPuzzle();
    }

    closePuzzle() {
        this.state.activePuzzle = null;
        this.state.setMode(GAME_STATES.PLAYING);
    }

    renderPuzzle() {
        const puzzle = this.state.activePuzzle;
        if (!puzzle) return;

        this.els.puzzleTitle.textContent = puzzle.title;
        this.els.puzzlePrompt.textContent = puzzle.prompt;

        const payload = puzzle.payload || {};
        let html = '';

        if (puzzle.puzzle_type === 'arrange_symbol') {
            html += `<div class="mb-3"><p class="text-xs font-semibold text-stone-600 mb-2">1. Pilih lambang Pancasila:</p><div class="grid grid-cols-2 sm:grid-cols-5 gap-2">`;
            for (const sym of payload.symbols || []) {
                const isSelected = this.selectedSymbol === sym.id;
                const usedIn = Object.values(this.puzzleDraft).includes(sym.id);
                html += `
                    <button type="button" data-sym-pick="${esc(sym.id)}" class="flex flex-col items-center p-2 rounded-xl border text-xs font-semibold transition ${isSelected ? 'border-[#7F1D1D] bg-[#7F1D1D]/10 ring-2 ring-[#7F1D1D]' : usedIn ? 'border-emerald-300 bg-emerald-50 text-emerald-800' : 'border-stone-200 bg-white hover:border-[#D4A853]'}">
                        <img src="${esc(sym.image)}" alt="${esc(sym.label)}" class="w-10 h-10 object-contain mb-1">
                        <span class="text-center leading-tight">${esc(sym.label)}</span>
                    </button>
                `;
            }
            html += `</div></div><div class="space-y-2"><p class="text-xs font-semibold text-stone-600">2. Klik sila tujuan untuk menempatkan lambang:</p>`;
            for (const slot of payload.slots || []) {
                const assignedId = this.puzzleDraft[slot.id];
                const assignedObj = (payload.symbols || []).find((s) => s.id === assignedId);
                html += `
                    <button type="button" data-sym-slot="${esc(slot.id)}" class="w-full flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl border text-left transition ${assignedObj ? 'border-emerald-400 bg-emerald-50' : 'border-stone-200 bg-stone-50 hover:border-[#7F1D1D]'}">
                        <span class="text-sm font-medium text-stone-800">${esc(slot.label)}</span>
                        <span class="shrink-0 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-bold ${assignedObj ? 'bg-emerald-600 text-white' : 'bg-stone-200 text-stone-600'}">
                            ${assignedObj ? `<img src="${esc(assignedObj.image)}" alt="" class="w-4 h-4 object-contain"> ${esc(assignedObj.label)}` : 'Pilih Lambang'}
                        </span>
                    </button>
                `;
            }
            html += `</div>`;
        } else if (puzzle.puzzle_type === 'match_value') {
            html += `<div class="space-y-3">`;
            for (const item of payload.left_items || []) {
                const current = this.puzzleDraft[item.id] || '';
                html += `
                    <div class="p-3 rounded-xl border border-stone-200 bg-stone-50 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <p class="text-sm text-stone-800 font-medium">${esc(item.text)}</p>
                        <select data-match-select="${esc(item.id)}" class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm font-semibold text-stone-800 focus:border-[#7F1D1D] focus:outline-none">
                            <option value="">-- Pilih Sila --</option>
                            ${(payload.right_options || []).map((opt) => `<option value="${esc(opt.id)}" ${current === opt.id ? 'selected' : ''}>${esc(opt.label)}</option>`).join('')}
                        </select>
                    </div>
                `;
            }
            html += `</div>`;
        } else if (puzzle.puzzle_type === 'choose_action' || puzzle.puzzle_type === 'musyawarah') {
            const list = puzzle.puzzle_type === 'choose_action' ? (payload.scenarios || []) : (payload.steps || []);
            html += `<div class="space-y-4">`;
            list.forEach((sc, i) => {
                const text = sc.situation || sc.question;
                html += `<div class="p-3.5 rounded-xl border border-stone-200 bg-stone-50">
                    <p class="text-sm font-semibold text-stone-900 mb-2">${i + 1}. ${esc(text)}</p>
                    <div class="space-y-1.5">`;
                for (const opt of sc.options || []) {
                    const checked = this.puzzleDraft[sc.id] === opt.id;
                    html += `
                        <button type="button" data-choice-q="${esc(sc.id)}" data-choice-v="${esc(opt.id)}" class="w-full text-left px-3 py-2 rounded-lg border text-sm transition ${checked ? 'border-[#7F1D1D] bg-[#7F1D1D] text-white font-semibold' : 'border-stone-200 bg-white text-stone-700 hover:border-[#D4A853]'}">
                            ${esc(opt.text)}
                        </button>
                    `;
                }
                html += `</div></div>`;
            });
            html += `</div>`;
        } else if (puzzle.puzzle_type === 'rights_obligations') {
            html += `<div class="space-y-2.5">`;
            for (const card of payload.cards || []) {
                const chosen = this.puzzleDraft[card.id] || '';
                html += `
                    <div class="p-3 rounded-xl border border-stone-200 bg-stone-50 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <p class="text-sm font-medium text-stone-800">${esc(card.text)}</p>
                        <div class="flex shrink-0 gap-2">
                            <button type="button" data-ro-card="${esc(card.id)}" data-ro-cat="hak" class="px-3 py-1.5 rounded-lg text-xs font-bold border transition ${chosen === 'hak' ? 'bg-[#16A36A] text-white border-[#16A36A]' : 'bg-white text-stone-700 border-stone-300 hover:border-[#16A36A]'}">Hak Warga</button>
                            <button type="button" data-ro-card="${esc(card.id)}" data-ro-cat="kewajiban" class="px-3 py-1.5 rounded-lg text-xs font-bold border transition ${chosen === 'kewajiban' ? 'bg-[#7F1D1D] text-white border-[#7F1D1D]' : 'bg-white text-stone-700 border-stone-300 hover:border-[#7F1D1D]'}">Kewajiban Warga</button>
                        </div>
                    </div>
                `;
            }
            html += `</div>`;
        }

        this.els.puzzleBody.innerHTML = html;

        // Bind dynamic puzzle interactions
        this.els.puzzleBody.querySelectorAll('[data-sym-pick]').forEach((btn) => {
            btn.addEventListener('click', () => {
                this.selectedSymbol = btn.getAttribute('data-sym-pick');
                this.audio.interact();
                this.renderPuzzle();
            });
        });
        this.els.puzzleBody.querySelectorAll('[data-sym-slot]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const slotId = btn.getAttribute('data-sym-slot');
                if (this.selectedSymbol) {
                    this.puzzleDraft[slotId] = this.selectedSymbol;
                    this.selectedSymbol = null;
                    this.audio.interact();
                    this.renderPuzzle();
                } else if (this.puzzleDraft[slotId]) {
                    delete this.puzzleDraft[slotId];
                    this.renderPuzzle();
                }
            });
        });
        this.els.puzzleBody.querySelectorAll('[data-match-select]').forEach((sel) => {
            sel.addEventListener('change', () => {
                this.puzzleDraft[sel.getAttribute('data-match-select')] = sel.value;
            });
        });
        this.els.puzzleBody.querySelectorAll('[data-choice-q]').forEach((btn) => {
            btn.addEventListener('click', () => {
                this.puzzleDraft[btn.getAttribute('data-choice-q')] = btn.getAttribute('data-choice-v');
                this.audio.interact();
                this.renderPuzzle();
            });
        });
        this.els.puzzleBody.querySelectorAll('[data-ro-card]').forEach((btn) => {
            btn.addEventListener('click', () => {
                this.puzzleDraft[btn.getAttribute('data-ro-card')] = btn.getAttribute('data-ro-cat');
                this.audio.interact();
                this.renderPuzzle();
            });
        });
    }

    async submitActivePuzzle() {
        const puzzle = this.state.activePuzzle;
        if (!puzzle) return;

        this.els.puzzleSubmitBtn.disabled = true;
        try {
            const res = await this.api.submitPuzzle(puzzle.slug, this.puzzleDraft);
            if (res.state) {
                this.state.syncFromServer(res.state);
            }

            this.els.puzzleFeedback.classList.remove('hidden');
            if (res.correct) {
                this.audio.correct();
                this.engine.player.triggerVictory();
                let rewardNote = res.explanation || 'Jawaban benar!';
                if (res.items_granted?.length) {
                    this.audio.pickup();
                    rewardNote += ` Item diperoleh: ${res.items_granted.join(', ')}.`;
                    this.state.addPopup(`+${res.items_granted[0]}`, this.engine.player.x, this.engine.player.y - 26, '#FACC15');
                }
                if (res.xp_awarded > 0) {
                    this.state.addPopup(`+${res.xp_awarded} XP`, this.engine.player.x, this.engine.player.y - 44, '#4ADE80');
                }
                if (res.gate_just_unlocked) {
                    this.audio.gateOpen();
                    this.showToast('Ketiga Relik terkumpul! Gerbang Benteng NKRI kini terbuka!');
                } else if (res.new_achievements?.length) {
                    this.showToast(`Pencapaian terbuka: ${res.new_achievements.map((a) => a.name).join(', ')}`);
                }

                this.els.puzzleFeedback.className = 'p-3 rounded-xl text-sm font-medium bg-emerald-50 border border-emerald-300 text-emerald-900';
                this.els.puzzleFeedback.textContent = rewardNote;
                window.setTimeout(() => this.closePuzzle(), 1800);
            } else {
                this.audio.wrong();
                this.engine.player.triggerDamage();
                this.els.puzzleFeedback.className = 'p-3 rounded-xl text-sm font-medium bg-red-50 border border-red-300 text-red-900';
                this.els.puzzleFeedback.textContent = res.message || 'Jawaban masih kurang tepat.';
                this.els.puzzleSubmitBtn.disabled = false;
                if (res.gameover) {
                    this.state.activePuzzle = null;
                    this.state.setMode(GAME_STATES.GAMEOVER);
                }
            }
        } catch (err) {
            this.els.puzzleFeedback.classList.remove('hidden');
            this.els.puzzleFeedback.className = 'p-3 rounded-xl text-sm font-medium bg-red-50 border border-red-300 text-red-900';
            this.els.puzzleFeedback.textContent = err.message;
            this.els.puzzleSubmitBtn.disabled = false;
        }
    }

    // ==================== BOSS BATTLE ====================
    openBoss() {
        if (!this.state.data.player.gate_unlocked) {
            this.showToast('Kumpulkan 3 Relik Nusantara terlebih dahulu!');
            return;
        }
        this.bossDraft = {};
        this.els.bossFeedback.classList.add('hidden');
        this.els.bossSubmitBtn.disabled = false;
        this.state.setMode(GAME_STATES.BOSS);
        this.renderBoss();
    }

    closeBoss() {
        this.state.setMode(GAME_STATES.PLAYING);
    }

    renderBoss() {
        const p = this.state.data.player;
        const rounds = this.state.data.boss_rounds || [];
        const stage = Math.min(p.boss_stage || 0, Math.max(0, rounds.length - 1));
        const round = rounds[stage];
        if (!round) return;

        const bossHp = p.boss_defeated ? 0 : (p.boss_hp ?? 3);
        const hpPct = Math.round((bossHp / 3) * 100);

        this.els.bossTitle.textContent = round.title;
        this.els.bossScenario.textContent = round.scenario;
        this.els.bossHpBar.style.width = `${hpPct}%`;
        this.els.bossHpText.textContent = `HP Penjaga Perpecahan: ${bossHp}/3`;
        this.els.bossPlayerHearts.textContent = `Nyawa Pemain: ${p.hearts}/${p.max_hearts}`;

        let html = '';
        for (const [stepKey, stepData] of Object.entries(round.steps || {})) {
            html += `<div class="p-3 rounded-xl border border-stone-200 bg-stone-50">
                <p class="text-xs font-bold uppercase tracking-wide text-[#7F1D1D] mb-2">${esc(stepData.label)}</p>
                <div class="space-y-1.5">`;
            for (const opt of stepData.options || []) {
                const active = this.bossDraft[stepKey] === opt.id;
                html += `
                    <button type="button" data-boss-step="${esc(stepKey)}" data-boss-val="${esc(opt.id)}" class="w-full text-left px-3 py-2 rounded-lg border text-sm transition ${active ? 'border-[#7F1D1D] bg-[#7F1D1D] text-white font-semibold' : 'border-stone-200 bg-white text-stone-700 hover:border-[#D4A853]'}">
                        ${esc(opt.text)}
                    </button>
                `;
            }
            html += `</div></div>`;
        }
        this.els.bossStepsBody.innerHTML = html;

        this.els.bossStepsBody.querySelectorAll('[data-boss-step]').forEach((btn) => {
            btn.addEventListener('click', () => {
                this.bossDraft[btn.getAttribute('data-boss-step')] = btn.getAttribute('data-boss-val');
                this.audio.interact();
                this.renderBoss();
            });
        });
    }

    async submitActiveBossRound() {
        const p = this.state.data.player;
        const stage = p.boss_stage || 0;
        this.els.bossSubmitBtn.disabled = true;

        try {
            const res = await this.api.submitBoss(stage, this.bossDraft);
            if (res.state) {
                this.state.syncFromServer(res.state);
            }

            this.els.bossFeedback.classList.remove('hidden');
            if (res.correct) {
                this.audio.correct();
                this.els.bossFeedback.className = 'p-3 rounded-xl text-sm font-medium bg-emerald-50 border border-emerald-300 text-emerald-900';
                this.els.bossFeedback.textContent = res.explanation || 'Serangan berhasil!';

                if (res.victory) {
                    this.audio.victory();
                    this.engine.player.triggerVictory();
                    window.setTimeout(() => {
                        const updated = this.state.data.player;
                        this.els.victorySummary.textContent = `Skor Akhir: ${updated.quest_score} | Total XP Quest: ${updated.quest_xp} | Relik: ${updated.relics_collected}/3. Piala Persatuan Nusantara telah ditambahkan ke inventaris!`;
                        this.state.setMode(GAME_STATES.VICTORY);
                    }, 1200);
                } else {
                    this.bossDraft = {};
                    window.setTimeout(() => {
                        this.els.bossSubmitBtn.disabled = false;
                        this.els.bossFeedback.classList.add('hidden');
                        this.renderBoss();
                    }, 1200);
                }
            } else {
                this.audio.wrong();
                this.engine.player.triggerDamage();
                this.els.bossFeedback.className = 'p-3 rounded-xl text-sm font-medium bg-red-50 border border-red-300 text-red-900';
                this.els.bossFeedback.textContent = res.message || 'Analisa kurang tepat!';
                this.els.bossSubmitBtn.disabled = false;
                if (res.gameover) {
                    this.state.setMode(GAME_STATES.GAMEOVER);
                }
            }
        } catch (err) {
            this.els.bossFeedback.classList.remove('hidden');
            this.els.bossFeedback.className = 'p-3 rounded-xl text-sm font-medium bg-red-50 border border-red-300 text-red-900';
            this.els.bossFeedback.textContent = err.message;
            this.els.bossSubmitBtn.disabled = false;
        }
    }

    // ==================== HUD MODALS ====================
    renderModalContent(modalName) {
        const titles = {
            pause: 'Menu Jeda',
            journal: 'Jurnal Misi Nusantara',
            inventory: 'Inventaris & Relik',
            map: 'Peta Wilayah Nusantara',
            achievements: 'Pencapaian Petualang',
            settings: 'Pengaturan Audio & Kontrol',
        };
        this.els.modalTitle.textContent = titles[modalName] || 'Menu';

        if (modalName === 'pause') {
            this.els.modalBody.innerHTML = `
                <div class="grid gap-2.5">
                    <button type="button" id="pauseResumeBtn" class="w-full py-2.5 rounded-xl bg-[#7F1D1D] text-white font-semibold hover:bg-[#991B1B]">Lanjutkan Permainan</button>
                    <button type="button" data-switch-modal="journal" class="w-full py-2.5 rounded-xl bg-stone-100 text-stone-800 font-semibold hover:bg-stone-200">Jurnal Misi</button>
                    <button type="button" data-switch-modal="inventory" class="w-full py-2.5 rounded-xl bg-stone-100 text-stone-800 font-semibold hover:bg-stone-200">Inventaris & Relik</button>
                    <button type="button" data-switch-modal="map" class="w-full py-2.5 rounded-xl bg-stone-100 text-stone-800 font-semibold hover:bg-stone-200">Peta Wilayah</button>
                    <button type="button" data-switch-modal="achievements" class="w-full py-2.5 rounded-xl bg-stone-100 text-stone-800 font-semibold hover:bg-stone-200">Pencapaian</button>
                    <button type="button" data-switch-modal="settings" class="w-full py-2.5 rounded-xl bg-stone-100 text-stone-800 font-semibold hover:bg-stone-200">Pengaturan Audio</button>
                </div>
            `;
            document.getElementById('pauseResumeBtn')?.addEventListener('click', () => this.state.setModal(null));
            this.els.modalBody.querySelectorAll('[data-switch-modal]').forEach((b) => {
                b.addEventListener('click', () => this.state.setModal(b.getAttribute('data-switch-modal')));
            });
        } else if (modalName === 'journal') {
            const missions = this.state.data.missions || [];
            this.els.modalBody.innerHTML = `<div class="space-y-2.5">` + missions.map((m) => `
                <div class="p-3 rounded-xl border ${m.is_completed ? 'border-emerald-300 bg-emerald-50' : 'border-stone-200 bg-stone-50'}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase px-2 py-0.5 rounded-md ${m.quest_type === 'main' ? 'bg-[#7F1D1D] text-white' : m.quest_type === 'boss' ? 'bg-amber-600 text-white' : 'bg-stone-200 text-stone-700'}">${esc(m.quest_type)}</span>
                        <span class="text-xs font-semibold ${m.is_completed ? 'text-emerald-700' : 'text-amber-700'}">${m.is_completed ? 'Selesai' : 'Aktif'}</span>
                    </div>
                    <h4 class="mt-1.5 text-sm font-bold text-stone-900">${esc(m.title)}</h4>
                    <p class="text-xs text-stone-600 mt-0.5">${esc(m.objective_text)}</p>
                    <p class="text-[11px] text-stone-500 mt-1">Wilayah: ${esc(m.area_name)} | Hadiah: +${m.xp_reward} XP, +${m.coin_reward} Koin</p>
                </div>
            `).join('') + `</div>`;
        } else if (modalName === 'inventory') {
            const items = this.state.data.inventory || [];
            const relics = this.state.data.player.relics_collected || 0;
            this.els.modalBody.innerHTML = `
                <div class="mb-3 p-3 rounded-xl bg-[#FAF8F3] border border-[#D4A853]/50 flex items-center justify-between">
                    <span class="text-sm font-bold text-[#7F1D1D]">Relik Nusantara Terkumpul</span>
                    <span class="text-sm font-extrabold text-[#7F1D1D]">${relics} / 3</span>
                </div>
                ${items.length ? `<div class="grid sm:grid-cols-2 gap-2.5">` + items.map((it) => `
                    <div class="p-3 rounded-xl border border-stone-200 bg-white">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-bold text-stone-900">${esc(it.name)}</span>
                            <span class="text-[11px] font-semibold uppercase px-2 py-0.5 rounded bg-amber-100 text-amber-800">${esc(it.item_type)}</span>
                        </div>
                        <p class="text-xs text-stone-600 mt-1">${esc(it.description)}</p>
                    </div>
                `).join('') + `</div>` : '<p class="text-sm text-stone-500">Inventaris masih kosong. Bicaralah dengan warga dan selesaikan puzzle untuk mendapatkan Relik dan item.</p>'}
            `;
        } else if (modalName === 'map') {
            const areas = this.state.data.areas || [];
            const unlockedGate = Boolean(this.state.data.player.gate_unlocked);
            const currentSlug = this.state.data.player.current_area_slug;
            this.els.modalBody.innerHTML = `<div class="grid sm:grid-cols-2 gap-3">` + areas.map((a) => {
                const locked = a.required_relics > 0 && !unlockedGate;
                const isHere = a.slug === currentSlug;
                return `
                    <div class="p-3.5 rounded-xl border ${isHere ? 'border-[#7F1D1D] bg-[#7F1D1D]/5' : 'border-stone-200 bg-white'}">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-sm font-bold text-stone-900">${esc(a.name)}</h4>
                            <span class="text-[11px] font-bold px-2 py-0.5 rounded ${locked ? 'bg-red-100 text-red-700' : isHere ? 'bg-[#7F1D1D] text-white' : 'bg-emerald-100 text-emerald-700'}">${locked ? 'Terkunci (3 Relik)' : isHere ? 'Lokasi Saat Ini' : 'Terbuka'}</span>
                        </div>
                        <p class="text-xs text-stone-600 mt-1">${esc(a.description)}</p>
                        <button type="button" data-travel-area="${esc(a.slug)}" ${locked ? 'disabled' : ''} class="mt-2.5 w-full py-1.5 rounded-lg text-xs font-semibold ${locked ? 'bg-stone-100 text-stone-400 cursor-not-allowed' : 'bg-[#7F1D1D] text-white hover:bg-[#991B1B]'}">
                            ${locked ? 'Butuh 3 Relik' : 'Kunjungi Wilayah'}
                        </button>
                    </div>
                `;
            }).join('') + `</div>`;

            this.els.modalBody.querySelectorAll('[data-travel-area]').forEach((btn) => {
                btn.addEventListener('click', () => this.engine.teleportToArea(btn.getAttribute('data-travel-area')));
            });
        } else if (modalName === 'achievements') {
            const list = this.state.data.achievements || [];
            this.els.modalBody.innerHTML = `<div class="grid sm:grid-cols-2 gap-2.5">` + list.map((a) => `
                <div class="p-3 rounded-xl border ${a.unlocked ? 'border-[#D4A853] bg-amber-50' : 'border-stone-200 bg-stone-50 opacity-75'}">
                    <div class="flex items-center justify-between gap-2">
                        <h4 class="text-sm font-bold text-stone-900">${esc(a.name)}</h4>
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded ${a.unlocked ? 'bg-emerald-600 text-white' : 'bg-stone-200 text-stone-600'}">${a.unlocked ? 'Tercapai' : `+${a.xp_reward} XP`}</span>
                    </div>
                    <p class="text-xs text-stone-600 mt-1">${esc(a.description)}</p>
                </div>
            `).join('') + `</div>`;
        } else if (modalName === 'settings') {
            const volPct = Math.round(this.audio.volume * 100);
            this.els.modalBody.innerHTML = `
                <div class="space-y-4">
                    <div>
                        <label class="flex justify-between text-sm font-semibold text-stone-800 mb-1">
                            <span>Volume Efek & Musik</span>
                            <span id="settingsVolLabel">${volPct}%</span>
                        </label>
                        <input id="settingsVolRange" type="range" min="0" max="100" value="${volPct}" class="w-full accent-[#7F1D1D]">
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-xl bg-stone-50 border border-stone-200">
                        <span class="text-sm font-semibold text-stone-800">Musik Latar Nusantara (BGM)</span>
                        <input id="settingsBgmToggle" type="checkbox" ${this.audio.bgmEnabled ? 'checked' : ''} class="w-5 h-5 accent-[#7F1D1D]">
                    </div>
                    <div class="flex items-center justify-between p-3 rounded-xl bg-stone-50 border border-stone-200">
                        <span class="text-sm font-semibold text-stone-800">Bisukan Semua Suara (Mute)</span>
                        <input id="settingsMuteToggle" type="checkbox" ${this.audio.muted ? 'checked' : ''} class="w-5 h-5 accent-[#7F1D1D]">
                    </div>
                    <div class="p-3 rounded-xl bg-[#FAF8F3] border border-stone-200 text-xs text-stone-700 space-y-1">
                        <p class="font-bold text-[#7F1D1D]">Kontrol Permainan:</p>
                        <p>Gerak: WASD / Tombol Panah / D-Pad Layar Sentuh</p>
                        <p>Interaksi NPC: Tombol E atau Enter</p>
                        <p>Menu Jeda: Tombol Escape</p>
                    </div>
                </div>
            `;
            const range = document.getElementById('settingsVolRange');
            const label = document.getElementById('settingsVolLabel');
            range?.addEventListener('input', () => {
                const v = Number(range.value);
                label.textContent = `${v}%`;
                this.audio.setVolume(v / 100);
            });
            document.getElementById('settingsBgmToggle')?.addEventListener('change', (e) => {
                this.audio.setBgmEnabled(e.target.checked);
            });
            document.getElementById('settingsMuteToggle')?.addEventListener('change', (e) => {
                this.audio.setMuted(e.target.checked);
            });
        }
    }
}
