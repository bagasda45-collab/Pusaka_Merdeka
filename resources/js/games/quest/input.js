export class InputManager {
    constructor({ onInteract, onEscape }) {
        this.keys = new Set();
        this.touchDirs = { up: false, down: false, left: false, right: false };
        this.onInteract = onInteract;
        this.onEscape = onEscape;

        this.handleKeyDown = this.handleKeyDown.bind(this);
        this.handleKeyUp = this.handleKeyUp.bind(this);
        this.handleBlur = this.handleBlur.bind(this);

        window.addEventListener('keydown', this.handleKeyDown);
        window.addEventListener('keyup', this.handleKeyUp);
        window.addEventListener('blur', this.handleBlur);
    }

    handleKeyDown(e) {
        const tag = (e.target?.tagName || '').toLowerCase();
        if (tag === 'input' || tag === 'textarea' || tag === 'select') {
            return;
        }

        const key = e.key.toLowerCase();
        if (['arrowup', 'arrowdown', 'arrowleft', 'arrowright', ' '].includes(key)) {
            e.preventDefault();
        }

        if (key === 'e' || key === 'enter') {
            if (!e.repeat && this.onInteract) {
                this.onInteract();
            }
            return;
        }

        if (key === 'escape') {
            if (!e.repeat && this.onEscape) {
                this.onEscape();
            }
            return;
        }

        this.keys.add(key);
    }

    handleKeyUp(e) {
        this.keys.delete(e.key.toLowerCase());
    }

    handleBlur() {
        this.keys.clear();
        this.touchDirs.up = false;
        this.touchDirs.down = false;
        this.touchDirs.left = false;
        this.touchDirs.right = false;
    }

    bindTouchButton(element, dir) {
        if (!element) return;
        const start = (e) => {
            e.preventDefault();
            this.touchDirs[dir] = true;
        };
        const end = (e) => {
            e.preventDefault();
            this.touchDirs[dir] = false;
        };
        element.addEventListener('pointerdown', start);
        element.addEventListener('pointerup', end);
        element.addEventListener('pointerleave', end);
        element.addEventListener('pointercancel', end);
    }

    getVector() {
        let dx = 0;
        let dy = 0;
        if (this.keys.has('w') || this.keys.has('arrowup') || this.touchDirs.up) dy -= 1;
        if (this.keys.has('s') || this.keys.has('arrowdown') || this.touchDirs.down) dy += 1;
        if (this.keys.has('a') || this.keys.has('arrowleft') || this.touchDirs.left) dx -= 1;
        if (this.keys.has('d') || this.keys.has('arrowright') || this.touchDirs.right) dx += 1;

        if (dx !== 0 && dy !== 0) {
            const inv = 1 / Math.SQRT2;
            dx *= inv;
            dy *= inv;
        }
        return { dx, dy };
    }

    destroy() {
        window.removeEventListener('keydown', this.handleKeyDown);
        window.removeEventListener('keyup', this.handleKeyUp);
        window.removeEventListener('blur', this.handleBlur);
    }
}
