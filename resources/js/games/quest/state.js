export const GAME_STATES = {
    LOADING: 'loading',
    MENU: 'menu',
    PLAYING: 'playing',
    DIALOGUE: 'dialogue',
    PUZZLE: 'puzzle',
    PAUSED: 'paused',
    BOSS: 'boss',
    VICTORY: 'victory',
    GAMEOVER: 'gameover',
};

export class QuestState {
    constructor(initialData) {
        this.mode = GAME_STATES.MENU;
        this.data = initialData;
        this.activeModal = null;
        this.activeNpc = null;
        this.dialogueIndex = 0;
        this.activePuzzle = null;
        this.popups = [];
        this.gateAnimProgress = initialData.player?.gate_unlocked ? 1 : 0;
        this.gateAnimating = false;
        this.listeners = new Set();
    }

    subscribe(fn) {
        this.listeners.add(fn);
        return () => this.listeners.delete(fn);
    }

    notify() {
        for (const fn of this.listeners) {
            fn(this);
        }
    }

    setMode(mode) {
        this.mode = mode;
        this.notify();
    }

    setModal(modalName) {
        this.activeModal = modalName;
        if (modalName) {
            if (this.mode === GAME_STATES.PLAYING) {
                this.mode = GAME_STATES.PAUSED;
            }
        } else if (this.mode === GAME_STATES.PAUSED) {
            this.mode = GAME_STATES.PLAYING;
        }
        this.notify();
    }

    syncFromServer(newData) {
        const wasUnlocked = Boolean(this.data?.player?.gate_unlocked);
        this.data = newData;
        const isNowUnlocked = Boolean(newData?.player?.gate_unlocked);
        if (!wasUnlocked && isNowUnlocked) {
            this.gateAnimating = true;
            this.gateAnimProgress = 0;
        } else if (isNowUnlocked) {
            this.gateAnimProgress = 1;
        }
        this.notify();
    }

    addPopup(text, x, y, color = '#D4A853') {
        this.popups.push({
            text,
            x,
            y,
            color,
            life: 2.0,
            maxLife: 2.0,
        });
    }

    getAreaBySlug(slug) {
        return (this.data.areas || []).find((a) => a.slug === slug) || this.data.areas?.[0] || null;
    }

    getActiveMission() {
        const missions = this.data.missions || [];
        return (
            missions.find((m) => m.quest_type === 'main' && !m.is_completed) ||
            missions.find((m) => m.quest_type === 'boss' && !m.is_completed) ||
            missions.find((m) => !m.is_completed) ||
            null
        );
    }

    getPuzzleBySlug(slug) {
        return (this.data.puzzles || []).find((p) => p.slug === slug) || null;
    }

    getNpcMission(npcSlug) {
        return (this.data.missions || []).find((m) => m.npc_slug === npcSlug) || null;
    }
}
