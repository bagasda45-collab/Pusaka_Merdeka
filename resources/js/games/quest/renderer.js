import { MAP_COLS, MAP_ROWS, TILE, TILE_SIZE } from './map.js';

const NPC_PALETTES = {
    elder: { hair: '#E5E7EB', tunic: '#7F1D1D', accent: '#D4A853', pants: '#374151', skin: '#E6B98A' },
    teacher: { hair: '#292524', tunic: '#1D4ED8', accent: '#FDE68A', pants: '#1E293B', skin: '#ECC49C' },
    artisan: { hair: '#451A03', tunic: '#15803D', accent: '#FBBF24', pants: '#3F2E21', skin: '#D9A679' },
    student: { hair: '#1C1917', tunic: '#B45309', accent: '#FEF3C7', pants: '#1F2937', skin: '#EABFA0' },
    guardian: { hair: '#1E293B', tunic: '#0F766E', accent: '#D4A853', pants: '#1E293B', skin: '#D4A373' },
    boss: { hair: '#111827', tunic: '#1F122B', accent: '#DC2626', pants: '#0F172A', skin: '#C4B5FD' },
};

export class WorldRenderer {
    constructor(canvas, minimapCanvas) {
        this.canvas = canvas;
        this.ctx = canvas.getContext('2d');
        this.minimapCanvas = minimapCanvas;
        this.mctx = minimapCanvas ? minimapCanvas.getContext('2d') : null;
    }

    render(grid, state, player, camera, nearestInteractable, elapsed) {
        const ctx = this.ctx;
        const w = camera.viewportW;
        const h = camera.viewportH;

        ctx.clearRect(0, 0, w, h);
        ctx.save();
        ctx.translate(-Math.round(camera.x), -Math.round(camera.y));

        const startCol = Math.max(0, Math.floor(camera.x / TILE_SIZE) - 1);
        const endCol = Math.min(MAP_COLS - 1, Math.ceil((camera.x + w) / TILE_SIZE) + 1);
        const startRow = Math.max(0, Math.floor(camera.y / TILE_SIZE) - 1);
        const endRow = Math.min(MAP_ROWS - 1, Math.ceil((camera.y + h) / TILE_SIZE) + 1);

        // 1. Ground & Static Tile Layer
        for (let ty = startRow; ty <= endRow; ty++) {
            for (let tx = startCol; tx <= endCol; tx++) {
                this.drawTile(ctx, grid[ty][tx], tx, ty, elapsed, state.gateAnimProgress);
            }
        }

        // 2. Area ground signposts / labels
        this.drawAreaLabels(ctx, state.data.areas || []);

        // 3. Y-sorted entities (NPCs + Player) for authentic top-down depth
        const entities = [];
        for (const npc of state.data.npcs || []) {
            entities.push({
                kind: 'npc',
                y: npc.tile_y * TILE_SIZE + TILE_SIZE / 2,
                npc,
            });
        }
        entities.push({ kind: 'player', y: player.y, player });
        entities.sort((a, b) => a.y - b.y);

        for (const ent of entities) {
            if (ent.kind === 'npc') {
                this.drawNpc(ctx, ent.npc, state, elapsed);
            } else {
                this.drawPlayer(ctx, ent.player, elapsed);
            }
        }

        // 4. Interaction prompt bubble
        if (nearestInteractable) {
            if (nearestInteractable.type === 'npc') {
                const npc = nearestInteractable.target;
                const nx = npc.tile_x * TILE_SIZE + TILE_SIZE / 2;
                const ny = npc.tile_y * TILE_SIZE - 20;
                this.drawPromptBubble(ctx, nx, ny, `[E] Bicara: ${npc.name}`);
            } else if (nearestInteractable.type === 'gate') {
                const { x, y } = nearestInteractable.target;
                const relics = state.data.player.relics_collected || 0;
                this.drawPromptBubble(ctx, x, y - 34, `Gerbang Terkunci (${relics}/3 Relik)`);
            }
        }

        // 5. Floating world popups (+XP, +Relik, etc.)
        for (const p of state.popups) {
            const alpha = Math.max(0, Math.min(1, p.life / p.maxLife));
            ctx.save();
            ctx.globalAlpha = alpha;
            ctx.font = 'bold 13px system-ui, -apple-system, sans-serif';
            ctx.textAlign = 'center';
            ctx.fillStyle = '#111827';
            ctx.fillText(p.text, p.x + 1, p.y + 1);
            ctx.fillStyle = p.color;
            ctx.fillText(p.text, p.x, p.y);
            ctx.restore();
        }

        ctx.restore();

        // 6. Minimap
        if (this.mctx) {
            this.renderMinimap(grid, state, player);
        }
    }

    drawTile(ctx, tile, tx, ty, elapsed, gateProgress) {
        const px = tx * TILE_SIZE;
        const py = ty * TILE_SIZE;
        const isPark = tx >= 24 && ty < 16;

        // Base ground under props
        if (tile === TILE.FORTRESS_FLOOR || tile === TILE.BANNER) {
            ctx.fillStyle = (tx + ty) % 2 === 0 ? '#374151' : '#334155';
            ctx.fillRect(px, py, TILE_SIZE, TILE_SIZE);
            ctx.strokeStyle = 'rgba(15,23,42,0.28)';
            ctx.strokeRect(px + 0.5, py + 0.5, TILE_SIZE - 1, TILE_SIZE - 1);
        } else if (tile === TILE.STONE_FLOOR) {
            ctx.fillStyle = (tx + ty) % 2 === 0 ? '#D6D3D1' : '#CBC6C0';
            ctx.fillRect(px, py, TILE_SIZE, TILE_SIZE);
            ctx.strokeStyle = 'rgba(120,113,108,0.25)';
            ctx.strokeRect(px + 0.5, py + 0.5, TILE_SIZE - 1, TILE_SIZE - 1);
        } else if (tile === TILE.PATH) {
            ctx.fillStyle = (tx + ty) % 2 === 0 ? '#D6B88A' : '#CCA978';
            ctx.fillRect(px, py, TILE_SIZE, TILE_SIZE);
            ctx.fillStyle = 'rgba(146,108,67,0.25)';
            ctx.fillRect(px + ((tx * 7) % 20) + 4, py + ((ty * 11) % 20) + 4, 4, 3);
        } else {
            ctx.fillStyle = isPark
                ? ((tx + ty) % 2 === 0 ? '#65A30D' : '#5C960B')
                : ((tx + ty) % 2 === 0 ? '#5B9A42' : '#538E3B');
            ctx.fillRect(px, py, TILE_SIZE, TILE_SIZE);
            if ((tx * 13 + ty * 7) % 5 === 0) {
                ctx.fillStyle = 'rgba(255,255,255,0.09)';
                ctx.fillRect(px + 8, py + 12, 3, 6);
                ctx.fillRect(px + 13, py + 14, 3, 4);
            }
        }

        // Specialized tiles
        if (tile === TILE.WATER) {
            ctx.fillStyle = '#0284C7';
            ctx.fillRect(px, py, TILE_SIZE, TILE_SIZE);
            const wave = Math.sin(elapsed * 2.5 + ty * 0.9 + tx * 0.6) * 4;
            ctx.fillStyle = 'rgba(186,230,253,0.45)';
            ctx.fillRect(px + 4 + wave * 0.4, py + 9, 12, 3);
            ctx.fillRect(px + 14 - wave * 0.4, py + 21, 10, 3);
        } else if (tile === TILE.BRIDGE) {
            ctx.fillStyle = '#0284C7';
            ctx.fillRect(px, py, TILE_SIZE, TILE_SIZE);
            ctx.fillStyle = '#92400E';
            ctx.fillRect(px, py + 2, TILE_SIZE, TILE_SIZE - 4);
            ctx.fillStyle = '#B45309';
            for (let i = 0; i < 4; i++) {
                ctx.fillRect(px + i * 8 + 1, py + 4, 6, TILE_SIZE - 8);
            }
            ctx.fillStyle = '#78350F';
            ctx.fillRect(px, py + 2, TILE_SIZE, 3);
            ctx.fillRect(px, py + TILE_SIZE - 5, TILE_SIZE, 3);
        } else if (tile === TILE.FLOWERS) {
            const colors = ['#F43F5E', '#FBBF24', '#FAF8F3', '#60A5FA'];
            for (let i = 0; i < 4; i++) {
                ctx.fillStyle = colors[(tx + ty + i) % colors.length];
                ctx.fillRect(px + 5 + (i % 2) * 14, py + 6 + Math.floor(i / 2) * 14, 5, 5);
                ctx.fillStyle = '#FEF08A';
                ctx.fillRect(px + 7 + (i % 2) * 14, py + 8 + Math.floor(i / 2) * 14, 2, 2);
            }
        } else if (tile === TILE.TREE) {
            // Ground shadow
            ctx.fillStyle = 'rgba(0,0,0,0.22)';
            ctx.beginPath();
            ctx.ellipse(px + 16, py + 27, 12, 5, 0, 0, Math.PI * 2);
            ctx.fill();
            // Trunk
            ctx.fillStyle = '#6B4226';
            ctx.fillRect(px + 12, py + 17, 8, 11);
            // Layered leafy canopy
            ctx.fillStyle = isPark ? '#15803D' : '#166534';
            ctx.beginPath();
            ctx.arc(px + 16, py + 13, 12, 0, Math.PI * 2);
            ctx.fill();
            ctx.fillStyle = isPark ? '#22C55E' : '#2E7D32';
            ctx.beginPath();
            ctx.arc(px + 13, py + 10, 8, 0, Math.PI * 2);
            ctx.fill();
        } else if (tile === TILE.HOUSE_ROOF || tile === TILE.HALL_ROOF) {
            ctx.fillStyle = tile === TILE.HALL_ROOF ? '#7F1D1D' : '#9A3412';
            ctx.fillRect(px, py, TILE_SIZE, TILE_SIZE);
            ctx.fillStyle = tile === TILE.HALL_ROOF ? '#D4A853' : '#C2410C';
            ctx.fillRect(px, py + TILE_SIZE - 5, TILE_SIZE, 5);
            ctx.strokeStyle = 'rgba(0,0,0,0.2)';
            ctx.strokeRect(px + 0.5, py + 0.5, TILE_SIZE - 1, TILE_SIZE - 1);
        } else if (tile === TILE.HOUSE_WALL) {
            ctx.fillStyle = '#F5EFE6';
            ctx.fillRect(px, py, TILE_SIZE, TILE_SIZE);
            ctx.fillStyle = '#78350F';
            ctx.fillRect(px, py + TILE_SIZE - 4, TILE_SIZE, 4);
            // Window or door accent
            if (tx % 2 === 0) {
                ctx.fillStyle = '#38BDF8';
                ctx.fillRect(px + 9, py + 8, 14, 12);
                ctx.strokeStyle = '#78350F';
                ctx.lineWidth = 2;
                ctx.strokeRect(px + 9, py + 8, 14, 12);
                ctx.lineWidth = 1;
            } else {
                ctx.fillStyle = '#92400E';
                ctx.fillRect(px + 10, py + 8, 12, 20);
                ctx.fillStyle = '#D4A853';
                ctx.fillRect(px + 18, py + 17, 2, 2);
            }
        } else if (tile === TILE.WALL) {
            ctx.fillStyle = '#475569';
            ctx.fillRect(px, py, TILE_SIZE, TILE_SIZE);
            ctx.fillStyle = '#64748B';
            ctx.fillRect(px + 2, py + 2, 13, 12);
            ctx.fillRect(px + 17, py + 2, 13, 12);
            ctx.fillRect(px + 9, py + 17, 14, 12);
            ctx.strokeStyle = '#1E293B';
            ctx.strokeRect(px + 0.5, py + 0.5, TILE_SIZE - 1, TILE_SIZE - 1);
        } else if (tile === TILE.GATE) {
            // Stone threshold beneath gate
            ctx.fillStyle = '#94A3B8';
            ctx.fillRect(px, py, TILE_SIZE, TILE_SIZE);
            if (gateProgress < 0.99) {
                const offset = Math.round(gateProgress * (TILE_SIZE / 2));
                ctx.fillStyle = '#7F1D1D';
                ctx.fillRect(px + 2, py + offset, TILE_SIZE - 4, TILE_SIZE - offset * 2);
                ctx.strokeStyle = '#D4A853';
                ctx.lineWidth = 3;
                ctx.strokeRect(px + 3, py + 1 + offset, TILE_SIZE - 6, Math.max(2, TILE_SIZE - 2 - offset * 2));
                ctx.lineWidth = 1;
                // Gold emblem bar
                ctx.fillStyle = '#FACC15';
                ctx.fillRect(px + 12, py + 12, 8, 8);
            } else {
                // Open golden threshold glow
                ctx.fillStyle = 'rgba(212,168,83,0.28)';
                ctx.fillRect(px, py, TILE_SIZE, TILE_SIZE);
            }
        } else if (tile === TILE.SIGN) {
            ctx.fillStyle = '#78350F';
            ctx.fillRect(px + 14, py + 16, 4, 13);
            ctx.fillStyle = '#B45309';
            ctx.fillRect(px + 5, py + 5, 22, 14);
            ctx.strokeStyle = '#FDE68A';
            ctx.strokeRect(px + 6.5, py + 6.5, 19, 11);
            ctx.fillStyle = '#FEF3C7';
            ctx.fillRect(px + 9, py + 10, 14, 2);
            ctx.fillRect(px + 9, py + 14, 10, 2);
        } else if (tile === TILE.BANNER) {
            ctx.fillStyle = '#94A3B8';
            ctx.fillRect(px + 14, py + 4, 4, 26);
            const flutter = Math.sin(elapsed * 4 + tx) * 2;
            ctx.fillStyle = '#DC2626';
            ctx.fillRect(px + 18, py + 5, 12, 7 + flutter * 0.2);
            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(px + 18, py + 12, 12, 7);
        } else if (tile === TILE.TORCH) {
            ctx.fillStyle = '#475569';
            ctx.fillRect(px + 12, py + 14, 8, 14);
            const flicker = Math.sin(elapsed * 10 + tx * 2 + ty) * 2;
            ctx.fillStyle = 'rgba(251,191,36,0.28)';
            ctx.beginPath();
            ctx.arc(px + 16, py + 12, 12 + flicker * 0.4, 0, Math.PI * 2);
            ctx.fill();
            ctx.fillStyle = '#F97316';
            ctx.beginPath();
            ctx.arc(px + 16, py + 11, 5, 0, Math.PI * 2);
            ctx.fill();
            ctx.fillStyle = '#FEF08A';
            ctx.beginPath();
            ctx.arc(px + 16, py + 10, 2.5, 0, Math.PI * 2);
            ctx.fill();
        }
    }

    drawAreaLabels(ctx, areas) {
        ctx.save();
        ctx.font = 'bold 12px system-ui, -apple-system, sans-serif';
        ctx.textAlign = 'center';
        const markers = [
            { slug: 'desa-dasar-negara', x: 9 * TILE_SIZE, y: 1.4 * TILE_SIZE },
            { slug: 'taman-bhinneka', x: 35 * TILE_SIZE, y: 1.4 * TILE_SIZE },
            { slug: 'balai-hak-kewajiban', x: 12 * TILE_SIZE, y: 17.3 * TILE_SIZE },
            { slug: 'benteng-nkri', x: 35 * TILE_SIZE, y: 17.6 * TILE_SIZE },
        ];
        for (const m of markers) {
            const area = areas.find((a) => a.slug === m.slug);
            if (!area) continue;
            const text = area.name.toUpperCase();
            const width = ctx.measureText(text).width + 18;
            ctx.fillStyle = 'rgba(15,23,42,0.72)';
            ctx.beginPath();
            ctx.roundRect(m.x - width / 2, m.y - 11, width, 20, 6);
            ctx.fill();
            ctx.strokeStyle = 'rgba(212,168,83,0.7)';
            ctx.stroke();
            ctx.fillStyle = '#FAF8F3';
            ctx.fillText(text, m.x, m.y + 3);
        }
        ctx.restore();
    }

    drawPlayer(ctx, player, elapsed) {
        const px = Math.round(player.x);
        const py = Math.round(player.y);
        const bob = player.isMoving ? Math.abs(Math.sin(player.walkTimer)) * 2.5 : Math.sin(elapsed * 2.6) * 0.7;
        const swing = player.isMoving ? Math.sin(player.walkTimer) * 4 : 0;

        ctx.save();
        if (player.damageFlash > 0 && Math.floor(player.damageFlash * 16) % 2 === 0) {
            ctx.globalAlpha = 0.45;
        }

        // Shadow
        ctx.fillStyle = 'rgba(0,0,0,0.32)';
        ctx.beginPath();
        ctx.ellipse(px, py + 11, 10, 4.5, 0, 0, Math.PI * 2);
        ctx.fill();

        // Legs (dark trousers + shoes)
        ctx.fillStyle = '#1E293B';
        ctx.fillRect(px - 6, py + 2 + swing * 0.45, 5, 9);
        ctx.fillRect(px + 1, py + 2 - swing * 0.45, 5, 9);

        // Torso: white shirt + Nusantara red adventurer vest + gold sash
        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(px - 8, py - 9 - bob, 16, 12);
        ctx.fillStyle = '#991B1B';
        ctx.fillRect(px - 8, py - 9 - bob, 5, 11);
        ctx.fillRect(px + 3, py - 9 - bob, 5, 11);
        ctx.fillStyle = '#D4A853';
        ctx.fillRect(px - 8, py + 1 - bob, 16, 2);

        // Arms
        const armRaise = player.victoryTimer > 0 ? -7 : 0;
        ctx.fillStyle = '#ECC49C';
        ctx.fillRect(px - 11, py - 7 - bob - swing * 0.35 + armRaise, 3, 8);
        ctx.fillRect(px + 8, py - 7 - bob + swing * 0.35 + armRaise, 3, 8);

        // Head
        ctx.fillStyle = '#F3C9A0';
        ctx.fillRect(px - 7, py - 21 - bob, 14, 12);

        // Hair + Red-White Adventurer Headband
        ctx.fillStyle = '#1C1917';
        ctx.fillRect(px - 8, py - 24 - bob, 16, 6);
        ctx.fillStyle = '#DC2626';
        ctx.fillRect(px - 8, py - 19 - bob, 16, 2.5);
        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(px - 8, py - 16.5 - bob, 16, 1.5);

        // Eyes by facing direction
        ctx.fillStyle = '#111827';
        if (player.facing === 'down') {
            ctx.fillRect(px - 4, py - 14 - bob, 2, 3);
            ctx.fillRect(px + 2, py - 14 - bob, 2, 3);
        } else if (player.facing === 'left') {
            ctx.fillRect(px - 5, py - 14 - bob, 2, 3);
        } else if (player.facing === 'right') {
            ctx.fillRect(px + 3, py - 14 - bob, 2, 3);
        }

        ctx.restore();
    }

    drawNpc(ctx, npc, state, elapsed) {
        const px = npc.tile_x * TILE_SIZE + TILE_SIZE / 2;
        const py = npc.tile_y * TILE_SIZE + TILE_SIZE / 2;
        const pal = NPC_PALETTES[npc.sprite_key] || NPC_PALETTES.elder;
        const bob = Math.sin(elapsed * 2.2 + npc.id) * 1.1;
        const isBoss = npc.sprite_key === 'boss';
        const mission = state.getNpcMission(npc.slug);
        const completed = mission?.is_completed;

        ctx.save();

        // Boss crimson aura
        if (isBoss && !state.data.player.boss_defeated) {
            ctx.fillStyle = 'rgba(220,38,38,0.22)';
            ctx.beginPath();
            ctx.arc(px, py - 4, 22 + Math.sin(elapsed * 4) * 3, 0, Math.PI * 2);
            ctx.fill();
        }

        // Shadow
        ctx.fillStyle = 'rgba(0,0,0,0.3)';
        ctx.beginPath();
        ctx.ellipse(px, py + 11, isBoss ? 14 : 10, 4.5, 0, 0, Math.PI * 2);
        ctx.fill();

        const scale = isBoss ? 1.25 : 1;
        ctx.translate(px, py);
        ctx.scale(scale, scale);

        // Legs
        ctx.fillStyle = pal.pants;
        ctx.fillRect(-5, 2, 4, 8);
        ctx.fillRect(1, 2, 4, 8);

        // Tunic + Accent sash
        ctx.fillStyle = pal.tunic;
        ctx.fillRect(-8, -9 - bob, 16, 12);
        ctx.fillStyle = pal.accent;
        ctx.fillRect(-8, -2 - bob, 16, 3);

        // Head
        ctx.fillStyle = pal.skin;
        ctx.fillRect(-6, -20 - bob, 12, 11);

        // Hair / Hat
        ctx.fillStyle = pal.hair;
        ctx.fillRect(-7, -23 - bob, 14, 5);
        if (isBoss) {
            ctx.fillStyle = '#DC2626';
            ctx.fillRect(-5, -16 - bob, 3, 2);
            ctx.fillRect(2, -16 - bob, 3, 2);
        } else {
            ctx.fillStyle = '#111827';
            ctx.fillRect(-4, -15 - bob, 2, 2.5);
            ctx.fillRect(2, -15 - bob, 2, 2.5);
        }

        ctx.restore();

        // Quest indicator above NPC head
        if (mission) {
            const floatY = py - (isBoss ? 40 : 32) + Math.sin(elapsed * 4 + npc.id) * 2;
            ctx.save();
            ctx.fillStyle = completed ? '#16A36A' : '#D4A853';
            ctx.beginPath();
            ctx.arc(px, floatY, 8, 0, Math.PI * 2);
            ctx.fill();
            ctx.strokeStyle = '#FFFFFF';
            ctx.lineWidth = 1.5;
            ctx.stroke();
            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 11px system-ui, sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(completed ? 'V' : '!', px, floatY + 4);
            ctx.restore();
        }
    }

    drawPromptBubble(ctx, x, y, text) {
        ctx.save();
        ctx.font = 'bold 11px system-ui, -apple-system, sans-serif';
        const padX = 10;
        const w = ctx.measureText(text).width + padX * 2;
        const h = 22;
        ctx.fillStyle = 'rgba(127, 29, 29, 0.94)';
        ctx.beginPath();
        ctx.roundRect(x - w / 2, y - h, w, h, 8);
        ctx.fill();
        ctx.strokeStyle = '#D4A853';
        ctx.lineWidth = 1.5;
        ctx.stroke();
        ctx.fillStyle = '#FAF8F3';
        ctx.textAlign = 'center';
        ctx.fillText(text, x, y - 7);
        ctx.restore();
    }

    renderMinimap(grid, state, player) {
        const mctx = this.mctx;
        const mw = this.minimapCanvas.width;
        const mh = this.minimapCanvas.height;
        const sx = mw / MAP_COLS;
        const sy = mh / MAP_ROWS;

        mctx.clearRect(0, 0, mw, mh);

        for (let y = 0; y < MAP_ROWS; y++) {
            for (let x = 0; x < MAP_COLS; x++) {
                const t = grid[y][x];
                if (t === TILE.WATER) mctx.fillStyle = '#0284C7';
                else if (t === TILE.PATH || t === TILE.BRIDGE) mctx.fillStyle = '#D6B88A';
                else if (t === TILE.STONE_FLOOR) mctx.fillStyle = '#D6D3D1';
                else if (t === TILE.FORTRESS_FLOOR) mctx.fillStyle = '#334155';
                else if (t === TILE.WALL) mctx.fillStyle = '#0F172A';
                else if (t === TILE.GATE) mctx.fillStyle = state.data.player.gate_unlocked ? '#16A36A' : '#DC2626';
                else if (t === TILE.TREE) mctx.fillStyle = '#166534';
                else if (t === TILE.HOUSE_ROOF || t === TILE.HALL_ROOF) mctx.fillStyle = '#7F1D1D';
                else mctx.fillStyle = x >= 24 && y < 16 ? '#65A30D' : '#5B9A42';

                mctx.fillRect(x * sx, y * sy, Math.ceil(sx), Math.ceil(sy));
            }
        }

        // NPC dots
        for (const npc of state.data.npcs || []) {
            const mission = state.getNpcMission(npc.slug);
            mctx.fillStyle = mission?.is_completed ? '#16A36A' : '#FACC15';
            mctx.fillRect(npc.tile_x * sx - 1.5, npc.tile_y * sy - 1.5, 4, 4);
        }

        // Player pulsing marker
        const px = (player.x / TILE_SIZE) * sx;
        const py = (player.y / TILE_SIZE) * sy;
        mctx.fillStyle = '#FFFFFF';
        mctx.beginPath();
        mctx.arc(px, py, 3.6, 0, Math.PI * 2);
        mctx.fill();
        mctx.fillStyle = '#DC2626';
        mctx.beginPath();
        mctx.arc(px, py, 2.2, 0, Math.PI * 2);
        mctx.fill();
    }
}
