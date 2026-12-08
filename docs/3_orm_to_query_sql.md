# Konversi ORM Laravel ke Query SQL Mentah

**Proyek:** Pusaka Merdeka (Platform Pembelajaran Digital Pendidikan Pancasila)
**Database:** MySQL (`pusaka_merdeka`)
**Nama / Rombel:** `[Isi Nama Lengkap / Rombel Anda]`

---

## Proses 1: ORM tanpa relasi

**Lokasi file dan method:** `app/Http/Controllers/AuthController.php`, method `showRegister`

### Kode ORM
```php
$classes = SchoolClass::where('is_active', true)
    ->orderBy('grade_level')
    ->orderBy('name')
    ->get();
```

### Query SQL mentah
```sql
SELECT id, name, grade_level, academic_year, is_active
FROM classes
WHERE is_active = ?
ORDER BY grade_level ASC, name ASC;
```

### Implementasi di Laravel
```php
$classes = DB::select(
    'SELECT id, name, grade_level, academic_year, is_active
     FROM classes
     WHERE is_active = ?
     ORDER BY grade_level ASC, name ASC',
    [1]
);
```

**Penjelasan:** Query ini mengambil seluruh daftar kelas yang berstatus aktif dari satu tabel (`classes`) untuk ditampilkan pada dropdown pilihan kelas di halaman pendaftaran murid (`/register`). Parameter binding `?` digunakan untuk nilai `is_active = 1` agar aman dari SQL Injection, lalu hasilnya diurutkan berdasarkan tingkat kelas dan nama kelas secara menaik.

---

## Proses 2: ORM dengan relasi

**Lokasi file dan method:** `app/Http/Controllers/UserController.php`, method `index`

### Kode ORM
```php
$users = User::query()
    ->with('role')
    ->where('role_id', $roleId)
    ->where('is_active', true)
    ->latest()
    ->get();
```

### Query SQL mentah
```sql
SELECT users.id,
       users.name,
       users.email,
       users.is_active,
       users.created_at,
       roles.name AS role_name,
       roles.label AS role_label
FROM users
INNER JOIN roles ON roles.id = users.role_id
WHERE users.role_id = ?
  AND users.is_active = ?
ORDER BY users.created_at DESC;
```

### Implementasi di Laravel
```php
$users = DB::select(
    'SELECT users.id, users.name, users.email, users.is_active, users.created_at,
            roles.name AS role_name, roles.label AS role_label
     FROM users
     INNER JOIN roles ON roles.id = users.role_id
     WHERE users.role_id = ? AND users.is_active = ?
     ORDER BY users.created_at DESC',
    [$roleId, 1]
);
```

**Penjelasan (jenis JOIN dan kolom penghubung):** Eager loading `with('role')` pada relasi `User belongsTo Role` menjalankan dua query terpisah; versi SQL mentah menggabungkannya dalam satu query menggunakan `INNER JOIN` pada kolom penghubung `roles.id = users.role_id` karena setiap pengguna wajib memiliki peran. Filter `role_id` dan `is_active` memakai parameter binding `?` untuk keamanan query.

---

## Proses 3: ORM dengan relasi

**Lokasi file dan method:** `app/Http/Controllers/MaterialController.php`, method `index`

### Kode ORM
```php
$materials = Material::with(['chapter', 'author'])
    ->where('is_published', true)
    ->orderBy('chapter_id')
    ->orderBy('sort_order')
    ->get();
```

### Query SQL mentah
```sql
SELECT materials.id,
       materials.title,
       materials.sort_order,
       materials.is_published,
       chapters.title AS chapter_title,
       users.name AS author_name
FROM materials
INNER JOIN chapters ON chapters.id = materials.chapter_id
LEFT JOIN users ON users.id = materials.created_by
WHERE materials.is_published = ?
ORDER BY materials.chapter_id ASC, materials.sort_order ASC;
```

### Implementasi di Laravel
```php
$materials = DB::select(
    'SELECT materials.id, materials.title, materials.sort_order, materials.is_published,
            chapters.title AS chapter_title, users.name AS author_name
     FROM materials
     INNER JOIN chapters ON chapters.id = materials.chapter_id
     LEFT JOIN users ON users.id = materials.created_by
     WHERE materials.is_published = ?
     ORDER BY materials.chapter_id ASC, materials.sort_order ASC',
    [1]
);
```

**Penjelasan (jenis JOIN dan kolom penghubung):** Query ini menggabungkan tiga tabel menggunakan `INNER JOIN` antara `materials` dan `chapters` pada kolom `chapters.id = materials.chapter_id` (karena setiap materi wajib berada di dalam satu bab), serta `LEFT JOIN` ke tabel `users` pada kolom `users.id = materials.created_by` agar materi tetap tampil meskipun data pembuatnya bernilai `NULL`.

---

## Proses 4: ORM dengan database transaction dan/atau trigger

**Lokasi file dan method:** `app/Http/Controllers/ClassController.php`, method `moveStudent`

### Kode ORM
```php
DB::transaction(function () use ($schoolClass, $targetClass, $user) {
    $schoolClass->students()->detach($user->id);
    $targetClass->students()->syncWithoutDetaching([$user->id]);
});
```

### Query SQL mentah
```sql
START TRANSACTION;

DELETE FROM class_user
WHERE class_id = ? AND user_id = ?;

INSERT IGNORE INTO class_user (class_id, user_id, joined_at, created_at, updated_at)
VALUES (?, ?, NOW(), NOW(), NOW());

COMMIT;

-- Apabila salah satu perintah di atas gagal:
-- ROLLBACK;
```

### Implementasi di Laravel
```php
DB::beginTransaction();

try {
    DB::delete(
        'DELETE FROM class_user WHERE class_id = ? AND user_id = ?',
        [$schoolClass->id, $user->id]
    );

    DB::insert(
        'INSERT IGNORE INTO class_user (class_id, user_id, joined_at, created_at, updated_at)
         VALUES (?, ?, NOW(), NOW(), NOW())',
        [$targetClass->id, $user->id]
    );

    DB::commit();
} catch (\Throwable $e) {
    DB::rollBack();
    throw $e;
}
```

**Penjelasan (urutan operasi dalam transaction):** Proses pemindahan murid antar kelas membungkus dua operasi yang harus berhasil bersama-sama: pertama `DELETE` untuk mengeluarkan murid dari kelas asal di tabel pivot `class_user`, lalu `INSERT IGNORE` untuk mendaftarkan murid ke kelas tujuan. Jika langkah kedua gagal, perintah `ROLLBACK` membatalkan penghapusan pada langkah pertama sehingga murid tidak pernah kehilangan kelas secara tidak sengaja.

---

## Proses 5: ORM agregasi atau operasi kompleks

**Lokasi file dan method:** `app/Http/Controllers/GamificationController.php`, method `leaderboard` (scope `weekly`)

### Kode ORM
```php
$entries = DB::table('xp_transactions')
    ->join('users', 'users.id', '=', 'xp_transactions.user_id')
    ->leftJoin('student_xp', 'student_xp.user_id', '=', 'users.id')
    ->leftJoin('levels', 'levels.id', '=', 'student_xp.current_level_id')
    ->where('xp_transactions.created_at', '>=', now()->startOfWeek())
    ->where('users.role_id', $muridRoleId)
    ->groupBy('xp_transactions.user_id', 'users.name', 'levels.name')
    ->select(
        'xp_transactions.user_id',
        'users.name',
        'levels.name as level_name',
        DB::raw('SUM(xp_transactions.amount) as period_xp')
    )
    ->havingRaw('SUM(xp_transactions.amount) > ?', [0])
    ->orderByDesc('period_xp')
    ->limit(25)
    ->get();
```

### Query SQL mentah
```sql
SELECT xp_transactions.user_id,
       users.name,
       levels.name AS level_name,
       SUM(xp_transactions.amount) AS period_xp
FROM xp_transactions
INNER JOIN users ON users.id = xp_transactions.user_id
LEFT JOIN student_xp ON student_xp.user_id = users.id
LEFT JOIN levels ON levels.id = student_xp.current_level_id
WHERE xp_transactions.created_at >= ?
  AND users.role_id = ?
GROUP BY xp_transactions.user_id, users.name, levels.name
HAVING SUM(xp_transactions.amount) > ?
ORDER BY period_xp DESC
LIMIT 25;
```

### Implementasi di Laravel
```php
$entries = DB::select(
    'SELECT xp_transactions.user_id, users.name, levels.name AS level_name,
            SUM(xp_transactions.amount) AS period_xp
     FROM xp_transactions
     INNER JOIN users ON users.id = xp_transactions.user_id
     LEFT JOIN student_xp ON student_xp.user_id = users.id
     LEFT JOIN levels ON levels.id = student_xp.current_level_id
     WHERE xp_transactions.created_at >= ?
       AND users.role_id = ?
     GROUP BY xp_transactions.user_id, users.name, levels.name
     HAVING SUM(xp_transactions.amount) > ?
     ORDER BY period_xp DESC
     LIMIT 25',
    [now()->startOfWeek()->toDateTimeString(), $muridRoleId, 0]
);
```

**Penjelasan (fungsi agregat dan kolom GROUP BY / HAVING yang dipakai):** Query ini menghitung total perolehan XP mingguan tiap murid menggunakan fungsi agregat `SUM(xp_transactions.amount)` dengan pengelompokan `GROUP BY` pada `xp_transactions.user_id`, `users.name`, dan `levels.name`. Klausa `HAVING SUM(xp_transactions.amount) > ?` menyaring hanya murid dengan total XP mingguan positif, lalu mengurutkan 25 peringkat teratas pada Leaderboard Mingguan.
