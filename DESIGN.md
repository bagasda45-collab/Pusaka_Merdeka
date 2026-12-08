# DESIGN.md: Pusaka Merdeka

> Belajar Nilai, Bangun Negeri.
> Dokumen arah visual dan sistem desain untuk platform pembelajaran Pendidikan Pancasila (LMS, Gamifikasi, dan Educational Games).

---

## 1. Design Read & Dials

- **Public / Landing**: Reading this as a gamified Pendidikan Pancasila web platform for Indonesian students and teachers, in a warm civic-editorial style, dial `ENERGY 2 / RHYTHM 2 / MOTION 2`.
- **Signed-in App (Murid, Guru, Admin)**: Reading this as a focused learning and classroom management workspace, in a structured civic-editorial style, dial `ENERGY 2 / RHYTHM 2 / MOTION 1`.

### Penjelasan Dial
- **ENERGY 2 (Balanced)**: Tegas dan ramah tanpa berlebihan. Menghindari gaya korporat kaku maupun dekorasi neon/glow berlebihan.
- **RHYTHM 2 (Consistent with purposeful breaks)**: Struktur antar-bagian bervariasi mengikuti kebutuhan konten (alur belajar, daftar modul, pratinjau game), bukan pengulangan kartu identik.
- **MOTION 1-2**: Hover dan transisi state yang responsif pada aplikasi (`MOTION 1`); transisi terukur pada pergantian tab/mode di halaman publik atau game (`MOTION 2`). Tidak ada animasi loop tanpa henti (`pulse`, `bounce`, `float`).

---

## 2. Identitas & Prinsip Visual

- **Karakter**: Platform edukasi kebangsaan yang modern, hangat, jujur, dan terukur.
- **Pemisahan Akademik vs Gamifikasi (Aturan Domain)**:
  - Ranah **Akademik** (materi, kuis, tugas, nilai) menggunakan warna netral dan **Biru Muda** agar terasa tenang, fokus, dan objektif.
  - Ranah **Gamifikasi** (XP, level, koin, badge, challenge) menggunakan aksen **Oranye** secara selektif pada momen pencapaian.
  - Ranah **Identitas & Navigasi Utama** menggunakan **Merah Marun** dan **Merah** sebagai jangkar visual Pusaka Merdeka.
- **Identity Motif**:
  - Sudut terukur (`8px` untuk tombol/input, `12px` untuk kartu konten, `16px` untuk panel utama) tanpa membuat semua elemen berbentuk kapsul/pill.
  - Indikator status menggunakan teks/label jelas dan titik status hanya jika menandai kondisi nyata (misal: `Aktif`, `Tenggat Dekat`, `Draft`), tanpa efek glow atau animasi denyut.

---

## 3. Palet Warna (Maksimal 3 Core + 1 Accent + Neutrals)

| Peran | Nama Token | Light Mode | Dark Mode | Tujuan Penggunaan |
|---|---|---|---|---|
| **Core 1 (Primary Brand)** | `--brand-maroon` | `#7F1D1D` | `#991B1B` | Header utama, tombol primer, penanda identitas Pusaka Merdeka |
| **Core 2 (Civic Red)** | `--brand-red` | `#DC2626` | `#EF4444` | Penekanan aktif, progres bar materi, indikator peringatan tenggat |
| **Core 3 (Academic Info)** | `--brand-sky` | `#0284C7` | `#38BDF8` | Tautan akademik, status materi/kuis, informasi sistem |
| **Accent (Gamification)** | `--accent-orange` | `#EA580C` | `#FB923C` | Momen kunci gamifikasi: perolehan XP, badge baru, tombol mulai misi |
| **Neutral Surface** | `--bg-canvas` | `#FAF9F6` | `#111318` | Latar kanvas utama (hangat di light mode, gelap solid di dark mode) |
| **Neutral Card** | `--bg-surface` | `#FFFFFF` | `#1A1D24` | Permukaan kartu materi, tabel, dan panel kerja |
| **Neutral Border** | `--border-subtle` | `#E2E8F0` | `#2D3340` | Pemisah antar-panel tanpa mengandalkan bayangan berlebih |
| **Text Primary** | `--text-primary` | `#0F172A` | `#F8FAFC` | Judul dan teks isi utama (kontras >= 4.5:1) |
| **Text Muted** | `--text-muted` | `#475569` | `#94A3B8` | Label pendukung, metadata bab, waktu tenggat (kontras >= 4.5:1) |

### Aturan Kontras & Efek
- Semua teks normal wajib memenuhi rasio kontras minimal **4.5:1**, teks besar (18px+) minimal **3:1**.
- Tidak menggunakan gradien biru-ungu, orb radial, atau grid blueprint di latar belakang.
- `backdrop-filter` (glassmorphism) dibatasi maksimal 1 elemen (misal header sticky) atau tidak digunakan sama sekali agar hierarki tetap solid.
- Shadow hanya dipakai pada elemen melayang (dropdown, modal, popover) sebagai penanda elevasi.

---

## 4. Tipografi

- **Font Utama (Display & Body)**: `Plus Jakarta Sans` (bobot 400, 500, 600, 700).
  - *Alasan*: Geometris humanis yang modern, sangat terbaca untuk kalimat panjang berbahasa Indonesia pada materi Pendidikan Pancasila, dan memiliki karakter ramah bagi siswa maupun guru.
- **Angka Terstruktur**: Gunakan `font-variant-numeric: tabular-nums` pada skor kuis, XP, koin, timer permainan, dan peringkat leaderboard agar kolom angka selalu sejajar.
- **Skala Ukuran**:
  - `H1`: `1.875rem` - `2.25rem` (`30px-36px`), weight `700`, line-height `1.2`
  - `H2`: `1.375rem` - `1.5rem` (`22px-24px`), weight `700`, line-height `1.3`
  - `H3`: `1.125rem` (`18px`), weight `600`, line-height `1.4`
  - `Body`: `0.9375rem` - `1rem` (`15px-16px`), weight `400`, line-height `1.6`
  - `Caption / Label`: `0.75rem` - `0.8125rem` (`12px-13px`), weight `500`, minimal `12px`.

---

## 5. Layout, Spasi, dan Responsivitas

- **Skala Spasi**: Kelipatan `4px` (`8px`, `12px`, `16px`, `24px`, `32px`, `48px`).
- **Tap Target**: Seluruh tombol, tab, dan kontrol interaktif minimal `44px x 44px` pada layar sentuh.
- **Fokus Keyboard**: Setiap elemen interaktif wajib memiliki ring fokus yang jelas (`focus-visible:outline-2 focus-visible:outline-offset-2`), tidak pernah menghapus outline tanpa pengganti.
- **UI States Wajib**: Setiap tampilan data (daftar materi, kuis, tugas, leaderboard, riwayat game) wajib menyediakan:
  1. **Normal State**: Data nyata atau sampel berlabel jelas.
  2. **Empty State**: Menjelaskan penyebab kosong dan satu aksi berikutnya.
  3. **Loading State**: Indikator proses yang jelas menyebutkan apa yang sedang dimuat.
  4. **Error State**: Menjelaskan apa yang gagal dan tombol coba lagi.

---

## 6. Aturan Konten & Kejujuran Data

- Dilarang menggunakan karakter em dash dalam teks antarmuka. Gunakan koma, titik, titik dua, atau tanda kurung.
- Dilarang menggunakan emoji dekoratif pada judul, tombol, atau daftar fitur. Gunakan ikon vektor SVG yang relevan dengan konteks (buku, perisai, kuis, piala) dengan `aria-hidden="true"` jika mendampingi teks.
- Dilarang menampilkan statistik fiktif, testimoni buatan, atau nama pengguna tiruan (`John Doe`). Pada prototipe, setiap angka sampel wajib ditandai jelas sebagai data contoh/simulasi.
- Tidak ada kontrol atau tautan mati: setiap tombol/tab/modal/toggle harus bekerja nyata atau diberi label `Segera Hadir` secara eksplisit.
