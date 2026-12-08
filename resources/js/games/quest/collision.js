import { MAP_COLS, MAP_ROWS, SOLID_TILES, TILE, TILE_SIZE } from './map.js';

export function isTileSolid(grid, tx, ty, gateUnlocked) {
    if (tx < 0 || ty < 0 || tx >= MAP_COLS || ty >= MAP_ROWS) {
        return true;
    }
    const tile = grid[ty][tx];
    if (tile === TILE.GATE) {
        return !gateUnlocked;
    }
    return SOLID_TILES.has(tile);
}

export function collidesWithWorld(grid, px, py, halfW, halfH, gateUnlocked, npcs = []) {
    const left = Math.floor((px - halfW) / TILE_SIZE);
    const right = Math.floor((px + halfW) / TILE_SIZE);
    const top = Math.floor((py - halfH) / TILE_SIZE);
    const bottom = Math.floor((py + halfH) / TILE_SIZE);

    for (let ty = top; ty <= bottom; ty++) {
        for (let tx = left; tx <= right; tx++) {
            if (isTileSolid(grid, tx, ty, gateUnlocked)) {
                return true;
            }
        }
    }

    // Soft collision with NPC bodies
    for (const npc of npcs) {
        const nx = npc.tile_x * TILE_SIZE + TILE_SIZE / 2;
        const ny = npc.tile_y * TILE_SIZE + TILE_SIZE / 2;
        const dx = px - nx;
        const dy = py - ny;
        if (Math.abs(dx) < 20 && Math.abs(dy) < 18) {
            return true;
        }
    }

    return false;
}

export function findNearestInteractable(px, py, npcs, gateUnlocked) {
    let bestNpc = null;
    let bestDist = 56;

    for (const npc of npcs) {
        const nx = npc.tile_x * TILE_SIZE + TILE_SIZE / 2;
        const ny = npc.tile_y * TILE_SIZE + TILE_SIZE / 2;
        const dist = Math.hypot(px - nx, py - ny);
        if (dist < bestDist) {
            bestDist = dist;
            bestNpc = npc;
        }
    }

    if (bestNpc) {
        return { type: 'npc', target: bestNpc, dist: bestDist };
    }

    // Check locked gate proximity (tile 24, 23)
    if (!gateUnlocked) {
        const gx = 24 * TILE_SIZE + TILE_SIZE / 2;
        const gy = 23 * TILE_SIZE + TILE_SIZE / 2;
        const gDist = Math.hypot(px - gx, py - gy);
        if (gDist < 60) {
            return { type: 'gate', target: { x: gx, y: gy }, dist: gDist };
        }
    }

    return null;
}
