// Lightweight Web Audio API sound synthesizer for educational games (no external audio assets needed).
class GameAudioEngine {
    constructor() {
        this.ctx = null;
        this.muted = localStorage.getItem('pm_game_muted') === 'true';
    }

    ensureContext() {
        if (this.muted) return null;
        if (!this.ctx) {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return null;
            this.ctx = new AudioCtx();
        }
        if (this.ctx.state === 'suspended') {
            this.ctx.resume();
        }
        return this.ctx;
    }

    toggleMute() {
        this.muted = !this.muted;
        localStorage.setItem('pm_game_muted', String(this.muted));
        return this.muted;
    }

    tone(freq, duration, type = 'sine', gainValue = 0.08, delay = 0) {
        const ctx = this.ensureContext();
        if (!ctx) return;

        const now = ctx.currentTime + delay;
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();

        osc.type = type;
        osc.frequency.setValueAtTime(freq, now);

        gain.gain.setValueAtTime(0.0001, now);
        gain.gain.exponentialRampToValueAtTime(gainValue, now + 0.015);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);

        osc.connect(gain);
        gain.connect(ctx.destination);

        osc.start(now);
        osc.stop(now + duration + 0.02);
    }

    playClick() {
        this.tone(520, 0.06, 'triangle', 0.05);
    }

    playPickup() {
        this.tone(587.33, 0.09, 'sine', 0.08, 0);
        this.tone(880, 0.14, 'sine', 0.08, 0.07);
    }

    playCorrect(combo = 1) {
        const boost = Math.min(combo - 1, 6) * 45;
        this.tone(523.25 + boost, 0.1, 'triangle', 0.09, 0);
        this.tone(659.25 + boost, 0.14, 'triangle', 0.09, 0.08);
    }

    playWrong() {
        this.tone(190, 0.16, 'sawtooth', 0.06, 0);
        this.tone(150, 0.2, 'sawtooth', 0.06, 0.1);
    }

    playHit() {
        this.tone(320, 0.08, 'square', 0.07, 0);
        this.tone(180, 0.12, 'square', 0.07, 0.06);
    }

    playWin() {
        const notes = [523.25, 659.25, 783.99, 1046.5];
        notes.forEach((n, i) => this.tone(n, 0.18, 'triangle', 0.09, i * 0.09));
    }
}

window.GameAudio = new GameAudioEngine();
