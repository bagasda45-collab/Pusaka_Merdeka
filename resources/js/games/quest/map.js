export const TILE_SIZE = 32;
export const MAP_COLS = 48;
export const MAP_ROWS = 32;
export const WORLD_WIDTH = MAP_COLS * TILE_SIZE;
export const WORLD_HEIGHT = MAP_ROWS * TILE_SIZE;

// Tile type constants
export const TILE = {
    GRASS: 0,
    PATH: 1,
    WATER: 2,
    BRIDGE: 3,
    STONE_FLOOR: 4,
    FORTRESS_FLOOR: 5,
    TREE: 6,
    WALL: 7,
    HOUSE_ROOF: 8,
    HOUSE_WALL: 9,
    GATE: 10,
    FLOWERS: 11,
    SIGN: 12,
    BANNER: 13,
    TORCH: 14,
    HALL_ROOF: 15,
};

export const SOLID_TILES = new Set([
    TILE.WATER,
    TILE.TREE,
    TILE.WALL,
    TILE.HOUSE_ROOF,
    TILE.HOUSE_WALL,
    TILE.HALL_ROOF,
    TILE.SIGN,
    TILE.BANNER,
    TILE.TORCH,
]);

export function buildWorldMap() {
    const grid = Array.from({ length: MAP_ROWS }, () => Array(MAP_COLS).fill(TILE.GRASS));

    const fillRect = (x1, y1, x2, y2, tile) => {
        for (let y = y1; y <= y2; y++) {
            for (let x = x1; x <= x2; x++) {
                if (y >= 0 && y < MAP_ROWS && x >= 0 && x < MAP_COLS) {
                    grid[y][x] = tile;
                }
            }
        }
    };

    // Outer world forest/stone perimeter
    for (let x = 0; x < MAP_COLS; x++) {
        grid[0][x] = x >= 24 ? TILE.WALL : TILE.TREE;
        grid[MAP_ROWS - 1][x] = x >= 24 ? TILE.WALL : TILE.TREE;
    }
    for (let y = 0; y < MAP_ROWS; y++) {
        grid[y][0] = TILE.TREE;
        grid[y][MAP_COLS - 1] = y >= 16 ? TILE.WALL : TILE.TREE;
    }

    // =========================================================
    // AREA 1: DESA DASAR NEGARA (x: 1..23, y: 1..15)
    // =========================================================
    // Main east-west & north-south village paths
    fillRect(3, 7, 24, 9, TILE.PATH);
    fillRect(11, 5, 13, 16, TILE.PATH);

    // Village Hall (Balai Desa) near Pak Darma (tile 9,6)
    fillRect(7, 2, 11, 3, TILE.HALL_ROOF);
    fillRect(7, 4, 11, 4, TILE.HOUSE_WALL);

    // Village houses
    fillRect(2, 2, 5, 3, TILE.HOUSE_ROOF);
    fillRect(2, 4, 5, 4, TILE.HOUSE_WALL);

    fillRect(16, 2, 19, 3, TILE.HOUSE_ROOF);
    fillRect(16, 4, 19, 4, TILE.HOUSE_WALL);

    fillRect(3, 11, 6, 12, TILE.HOUSE_ROOF);
    fillRect(3, 13, 6, 13, TILE.HOUSE_WALL);

    // Library Pavilion near Sari (tile 16,11)
    fillRect(17, 11, 20, 12, TILE.HOUSE_ROOF);
    fillRect(17, 13, 20, 13, TILE.HOUSE_WALL);

    // Village trees & flowers
    [
        [2, 6], [6, 6], [14, 3], [21, 3], [21, 5], [22, 11], [22, 13],
        [8, 12], [9, 14], [14, 13], [2, 14],
    ].forEach(([x, y]) => { grid[y][x] = TILE.TREE; });

    [
        [6, 10], [7, 10], [15, 6], [16, 6], [14, 10], [15, 10], [4, 10],
    ].forEach(([x, y]) => { grid[y][x] = TILE.FLOWERS; });

    grid[6][13] = TILE.SIGN;

    // =========================================================
    // AREA 2: TAMAN BHINNEKA (x: 24..46, y: 1..15)
    // =========================================================
    fillRect(24, 7, 44, 9, TILE.PATH);

    // River cutting north-south through Taman Bhinneka
    fillRect(34, 1, 35, 15, TILE.WATER);
    // Wooden bridge across river
    fillRect(34, 7, 35, 9, TILE.BRIDGE);

    // Park trees & lush tropical flowers
    [
        [25, 2], [27, 2], [31, 2], [32, 3], [37, 2], [40, 2], [44, 2],
        [25, 12], [28, 13], [31, 12], [37, 13], [43, 12], [45, 5], [45, 11],
    ].forEach(([x, y]) => { grid[y][x] = TILE.TREE; });

    [
        [26, 5], [27, 5], [31, 5], [32, 10], [37, 5], [38, 5],
        [41, 6], [42, 6], [38, 11], [39, 11], [42, 11],
    ].forEach(([x, y]) => { grid[y][x] = TILE.FLOWERS; });

    // Pavilion near Bu Lestari
    fillRect(41, 7, 44, 8, TILE.HALL_ROOF);
    fillRect(41, 9, 44, 9, TILE.HOUSE_WALL);
    grid[6][32] = TILE.SIGN;

    // =========================================================
    // AREA 3: BALAI HAK & KEWAJIBAN (x: 1..23, y: 16..30)
    // =========================================================
    // Stone plaza
    fillRect(4, 18, 21, 28, TILE.STONE_FLOOR);
    // South road connecting from Desa Dasar Negara
    fillRect(11, 15, 13, 18, TILE.PATH);
    // East road leading toward Benteng NKRI Gate
    fillRect(21, 22, 23, 24, TILE.STONE_FLOOR);

    // Grand Balai Warga building at bottom center
    fillRect(9, 25, 15, 26, TILE.HALL_ROOF);
    fillRect(9, 27, 15, 27, TILE.HOUSE_WALL);

    // Info boards & lanterns
    grid[19][8] = TILE.SIGN;
    grid[19][16] = TILE.SIGN;
    grid[21][6] = TILE.TORCH;
    grid[21][18] = TILE.TORCH;
    grid[25][6] = TILE.TORCH;
    grid[25][18] = TILE.TORCH;

    // Framing trees around plaza
    [
        [2, 17], [2, 20], [2, 24], [2, 28], [6, 16], [18, 16],
        [22, 17], [22, 19], [22, 27], [6, 29], [18, 29],
    ].forEach(([x, y]) => { grid[y][x] = TILE.TREE; });

    [
        [5, 19], [5, 20], [19, 19], [19, 20], [5, 27], [19, 27],
    ].forEach(([x, y]) => { grid[y][x] = TILE.FLOWERS; });

    // =========================================================
    // AREA 4: BENTENG NKRI (x: 24..46, y: 16..30)
    // =========================================================
    fillRect(25, 17, 46, 30, TILE.FORTRESS_FLOOR);

    // Fortress perimeter walls separating from Taman Bhinneka (top) & Balai (left)
    fillRect(24, 16, 47, 16, TILE.WALL);
    fillRect(24, 16, 24, 31, TILE.WALL);

    // Golden Gate at x=24, y=22..24
    grid[22][24] = TILE.GATE;
    grid[23][24] = TILE.GATE;
    grid[24][24] = TILE.GATE;

    // Arena red carpet/stone path to Boss
    fillRect(25, 22, 37, 24, TILE.STONE_FLOOR);

    // Red-white banners & torches inside fortress
    [
        [28, 19], [32, 19], [36, 19], [41, 19],
        [28, 27], [32, 27], [36, 27], [41, 27],
    ].forEach(([x, y]) => { grid[y][x] = TILE.BANNER; });

    [
        [26, 21], [26, 25], [35, 21], [35, 25], [42, 21], [42, 25],
    ].forEach(([x, y]) => { grid[y][x] = TILE.TORCH; });

    return grid;
}

export function detectAreaSlug(pixelX, pixelY, areas) {
    const tx = Math.floor(pixelX / TILE_SIZE);
    const ty = Math.floor(pixelY / TILE_SIZE);
    for (const area of areas) {
        const b = area.bounds;
        if (b && tx >= b.x1 && tx <= b.x2 && ty >= b.y1 && ty <= b.y2) {
            return area.slug;
        }
    }
    return 'desa-dasar-negara';
}
