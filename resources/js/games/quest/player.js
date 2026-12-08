import { collidesWithWorld } from './collision.js';
import { detectAreaSlug } from './map.js';

export class PlayerController {
    constructor(initialPlayer) {
        this.x = Number(initialPlayer?.x ?? 160);
        this.y = Number(initialPlayer?.y ?? 256);
        this.facing = initialPlayer?.facing || 'down';
        this.speed = 156;
        this.halfW = 10;
        this.halfH = 10;
        this.isMoving = false;
        this.walkTimer = 0;
        this.stepSoundTimer = 0;
        this.damageFlash = 0;
        this.victoryTimer = 0;
    }

    update(dt, inputVec, grid, state, audio, onAreaChange) {
        if (this.damageFlash > 0) this.damageFlash = Math.max(0, this.damageFlash - dt);
        if (this.victoryTimer > 0) this.victoryTimer = Math.max(0, this.victoryTimer - dt);

        const { dx, dy } = inputVec;
        this.isMoving = dx !== 0 || dy !== 0;

        if (!this.isMoving) {
            this.walkTimer = 0;
            return;
        }

        if (Math.abs(dx) > Math.abs(dy)) {
            this.facing = dx > 0 ? 'right' : 'left';
        } else {
            this.facing = dy > 0 ? 'down' : 'up';
        }

        const gateUnlocked = Boolean(state.data.player.gate_unlocked);
        const npcs = state.data.npcs || [];

        const nextX = this.x + dx * this.speed * dt;
        if (!collidesWithWorld(grid, nextX, this.y, this.halfW, this.halfH, gateUnlocked, npcs)) {
            this.x = nextX;
        }

        const nextY = this.y + dy * this.speed * dt;
        if (!collidesWithWorld(grid, this.x, nextY, this.halfW, this.halfH, gateUnlocked, npcs)) {
            this.y = nextY;
        }

        this.walkTimer += dt * 9;
        this.stepSoundTimer += dt;
        if (this.stepSoundTimer >= 0.34) {
            this.stepSoundTimer = 0;
            audio.footstep();
        }

        const newArea = detectAreaSlug(this.x, this.y, state.data.areas || []);
        if (newArea !== state.data.player.current_area_slug) {
            state.data.player.current_area_slug = newArea;
            if (onAreaChange) {
                onAreaChange(newArea);
            }
        }
    }

    triggerDamage() {
        this.damageFlash = 0.7;
    }

    triggerVictory() {
        this.victoryTimer = 2.0;
    }
}
