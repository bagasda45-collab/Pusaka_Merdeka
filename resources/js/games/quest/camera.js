import { WORLD_HEIGHT, WORLD_WIDTH } from './map.js';

export class Camera {
    constructor(viewportW = 800, viewportH = 500) {
        this.x = 0;
        this.y = 0;
        this.viewportW = viewportW;
        this.viewportH = viewportH;
    }

    resize(viewportW, viewportH) {
        this.viewportW = Math.max(320, viewportW);
        this.viewportH = Math.max(240, viewportH);
    }

    follow(targetX, targetY, dt, immediate = false) {
        const desiredX = targetX - this.viewportW / 2;
        const desiredY = targetY - this.viewportH / 2;

        const maxX = Math.max(0, WORLD_WIDTH - this.viewportW);
        const maxY = Math.max(0, WORLD_HEIGHT - this.viewportH);

        const clampedX = Math.max(0, Math.min(maxX, desiredX));
        const clampedY = Math.max(0, Math.min(maxY, desiredY));

        if (immediate) {
            this.x = clampedX;
            this.y = clampedY;
            return;
        }

        const factor = 1 - Math.exp(-9 * dt);
        this.x += (clampedX - this.x) * factor;
        this.y += (clampedY - this.y) * factor;
    }
}
