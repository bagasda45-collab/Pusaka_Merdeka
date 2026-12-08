export class QuestAudio {
    constructor() {
        this.ctx = null;
        this.muted = localStorage.getItem('quest_muted') === 'true';
        this.volume = Number(localStorage.getItem('quest_volume') ?? 0.45);
        this.bgmEnabled = localStorage.getItem('quest_bgm') !== 'false';
        this.bgmTimer = null;
        this.bgmStep = 0;
        // Nusantara Slendro-inspired pentatonic frequencies
        this.melody = [261.63, 293.66, 329.63, 392.0, 440.0, 392.0, 329.63, 293.66];
    }

    ensureContext() {
        if (!this.ctx) {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (AudioCtx) {
                this.ctx = new AudioCtx();
            }
        }
        if (this.ctx && this.ctx.state === 'suspended') {
            this.ctx.resume().catch(() => {});
        }
        return this.ctx;
    }

    setVolume(val) {
        this.volume = Math.max(0, Math.min(1, Number(val)));
        localStorage.setItem('quest_volume', String(this.volume));
    }

    setMuted(flag) {
        this.muted = Boolean(flag);
        localStorage.setItem('quest_muted', String(this.muted));
        if (this.muted) {
            this.stopBgm();
        } else if (this.bgmEnabled) {
            this.startBgm();
        }
    }

    setBgmEnabled(flag) {
        this.bgmEnabled = Boolean(flag);
        localStorage.setItem('quest_bgm', String(this.bgmEnabled));
        if (this.bgmEnabled && !this.muted) {
            this.startBgm();
        } else {
            this.stopBgm();
        }
    }

    playTone(freq, duration = 0.12, type = 'triangle', gainScale = 0.25, delay = 0) {
        if (this.muted || this.volume <= 0) return;
        const ctx = this.ensureContext();
        if (!ctx) return;

        const now = ctx.currentTime + delay;
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = type;
        osc.frequency.setValueAtTime(freq, now);

        const peak = Math.max(0.001, this.volume * gainScale);
        gain.gain.setValueAtTime(peak, now);
        gain.gain.exponentialRampToValueAtTime(0.0001, now + duration);

        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.start(now);
        osc.stop(now + duration + 0.02);
    }

    startBgm() {
        if (this.muted || !this.bgmEnabled || this.bgmTimer) return;
        this.bgmTimer = window.setInterval(() => {
            if (this.muted || !this.bgmEnabled || document.hidden) return;
            const freq = this.melody[this.bgmStep % this.melody.length];
            this.playTone(freq, 0.42, 'sine', 0.06, 0);
            this.bgmStep++;
        }, 680);
    }

    stopBgm() {
        if (this.bgmTimer) {
            window.clearInterval(this.bgmTimer);
            this.bgmTimer = null;
        }
    }

    footstep() {
        this.playTone(135 + Math.random() * 25, 0.045, 'triangle', 0.08);
    }

    interact() {
        this.playTone(440, 0.08, 'sine', 0.2);
        this.playTone(587.33, 0.1, 'sine', 0.18, 0.06);
    }

    pickup() {
        this.playTone(523.25, 0.1, 'triangle', 0.24, 0);
        this.playTone(659.25, 0.12, 'triangle', 0.24, 0.08);
        this.playTone(783.99, 0.18, 'triangle', 0.26, 0.16);
    }

    correct() {
        this.playTone(523.25, 0.11, 'sine', 0.25, 0);
        this.playTone(659.25, 0.11, 'sine', 0.25, 0.09);
        this.playTone(1046.5, 0.24, 'sine', 0.28, 0.18);
    }

    wrong() {
        this.playTone(210, 0.14, 'sawtooth', 0.18, 0);
        this.playTone(165, 0.22, 'sawtooth', 0.18, 0.12);
    }

    gateOpen() {
        [293.66, 369.99, 440, 587.33].forEach((f, i) => {
            this.playTone(f, 0.24, 'triangle', 0.25, i * 0.11);
        });
    }

    victory() {
        [523.25, 659.25, 783.99, 1046.5, 1318.5].forEach((f, i) => {
            this.playTone(f, 0.26, 'triangle', 0.28, i * 0.11);
        });
    }
}
