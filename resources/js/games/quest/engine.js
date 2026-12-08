import { Camera } from './camera.js';
import { findNearestInteractable } from './collision.js';
import { InputManager } from './input.js';
import { buildWorldMap, TILE_SIZE } from './map.js';
import { PlayerController } from './player.js';
import { WorldRenderer } from './renderer.js';
import { GAME_STATES } from './state.js';

export class QuestEngine {
    constructor({ canvas, minimapCanvas, state, api, audio, ui }) {
        this.canvas = canvas;
        this.state = state;
        this.api = api;
        this.audio = audio;
        this.ui = ui;

        this.grid = buildWorldMap();
        this.player = new PlayerController(state.data.player);
        this.camera = new Camera(800, 500);
        this.renderer = new WorldRenderer(canvas, minimapCanvas);

        this.nearestInteractable = null;
        this.elapsed = 0;
        this.lastFrameTime = 0;
        this.rafId = null;
        this.saveTimer = 0;
        this.playSecondsAccum = 0;

        this.input = new InputManager({
            onInteract: () => this.handleInteract(),
            onEscape: () => this.handleEscape(),
        });

        this.handleResize = this.handleResize.bind(this);
        this.loop = this.loop.bind(this);
    }

    start() {
        this.handleResize();
        window.addEventListener('resize', this.handleResize);
        this.camera.follow(this.player.x, this.player.y, 1, true);
        this.lastFrameTime = performance.now();
        this.rafId = requestAnimationFrame(this.loop);
    }

    handleResize() {
        const container = this.canvas.parentElement;
        if (!container) return;
        const rect = container.getBoundingClientRect();
        const width = Math.max(320, Math.floor(rect.width));
        const height = Math.max(300, Math.floor(rect.height));
        const dpr = Math.min(window.devicePixelRatio || 1, 2);

        this.canvas.width = Math.floor(width * dpr);
        this.canvas.height = Math.floor(height * dpr);
        this.canvas.style.width = `${width}px`;
        this.canvas.style.height = `${height}px`;

        const ctx = this.canvas.getContext('2d');
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

        this.camera.resize(width, height);
        this.camera.follow(this.player.x, this.player.y, 1, true);
    }

    loop(now) {
        const dt = Math.min(0.05, Math.max(0.001, (now - this.lastFrameTime) / 1000));
        this.lastFrameTime = now;
        this.elapsed += dt;

        this.update(dt);
        this.renderer.render(this.grid, this.state, this.player, this.camera, this.nearestInteractable, this.elapsed);

        this.rafId = requestAnimationFrame(this.loop);
    }

    update(dt) {
        // Gate opening animation
        if (this.state.gateAnimating) {
            this.state.gateAnimProgress = Math.min(1, this.state.gateAnimProgress + dt * 0.9);
            if (this.state.gateAnimProgress >= 1) {
                this.state.gateAnimating = false;
            }
        }

        // Update floating popups
        for (let i = this.state.popups.length - 1; i >= 0; i--) {
            const p = this.state.popups[i];
            p.life -= dt;
            p.y -= 22 * dt;
            if (p.life <= 0) {
                this.state.popups.splice(i, 1);
            }
        }

        if (this.state.mode !== GAME_STATES.PLAYING) {
            return;
        }

        const vec = this.input.getVector();
        this.player.update(dt, vec, this.grid, this.state, this.audio, (newAreaSlug) => {
            const area = this.state.getAreaBySlug(newAreaSlug);
            if (area) {
                this.ui.showToast(`Memasuki ${area.name}`);
            }
            this.state.notify();
            this.persistPosition();
        });

        this.camera.follow(this.player.x, this.player.y, dt, false);

        this.nearestInteractable = findNearestInteractable(
            this.player.x,
            this.player.y,
            this.state.data.npcs || [],
            Boolean(this.state.data.player.gate_unlocked)
        );
        this.ui.updateInteractHint(this.nearestInteractable);

        this.playSecondsAccum += dt;
        this.saveTimer += dt;
        if (this.saveTimer >= 6) {
            this.saveTimer = 0;
            this.persistPosition();
        }
    }

    handleInteract() {
        if (this.state.mode === GAME_STATES.DIALOGUE) {
            this.ui.advanceDialogue();
            return;
        }

        if (this.state.mode !== GAME_STATES.PLAYING) {
            return;
        }

        if (!this.nearestInteractable) {
            return;
        }

        this.audio.interact();
        if (this.nearestInteractable.type === 'npc') {
            this.ui.openDialogue(this.nearestInteractable.target);
        } else if (this.nearestInteractable.type === 'gate') {
            const count = this.state.data.player.relics_collected || 0;
            this.ui.showToast(`Gerbang Benteng NKRI membutuhkan 3 Relik Nusantara (${count}/3 terkumpul).`);
        }
    }

    handleEscape() {
        if (this.state.mode === GAME_STATES.PLAYING) {
            this.state.setModal('pause');
        } else if (this.state.mode === GAME_STATES.PAUSED) {
            this.state.setModal(null);
        } else if (this.state.mode === GAME_STATES.DIALOGUE) {
            this.ui.closeDialogue();
        }
    }

    teleportToArea(areaSlug) {
        const area = this.state.getAreaBySlug(areaSlug);
        if (!area) return;
        if (area.required_relics > 0 && !this.state.data.player.gate_unlocked) {
            this.ui.showToast('Kumpulkan 3 Relik Nusantara terlebih dahulu untuk membuka Benteng NKRI.');
            return;
        }
        this.player.x = area.spawn_x * TILE_SIZE + TILE_SIZE / 2;
        this.player.y = area.spawn_y * TILE_SIZE + TILE_SIZE / 2;
        this.state.data.player.current_area_slug = area.slug;
        this.camera.follow(this.player.x, this.player.y, 1, true);
        this.state.setModal(null);
        this.ui.showToast(`Berpindah ke ${area.name}`);
        this.persistPosition();
    }

    persistPosition() {
        const totalSeconds = (this.state.data.player.play_seconds || 0) + Math.floor(this.playSecondsAccum);
        this.playSecondsAccum = 0;
        this.state.data.player.play_seconds = totalSeconds;

        this.api.savePosition({
            current_area_slug: this.state.data.player.current_area_slug,
            x: Math.round(this.player.x),
            y: Math.round(this.player.y),
            facing: this.player.facing,
            play_seconds: totalSeconds,
        }).catch(() => {});
    }

    destroy() {
        if (this.rafId) cancelAnimationFrame(this.rafId);
        window.removeEventListener('resize', this.handleResize);
        this.input.destroy();
        this.audio.stopBgm();
    }
}
