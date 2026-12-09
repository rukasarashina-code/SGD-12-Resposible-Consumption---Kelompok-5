# Trashpoint — Bank Sampah Digital

Aplikasi web full-stack berbasis **Laravel** (PHP 8.x, MySQL, Blade) untuk Proyek Akhir Semester
Pemrograman Web Full Stack. Tema: **SDG 12 — Responsible Consumption & Production**.

## 1. Masalah SDGs
Sampah anorganik rumah tangga jarang dipilah dan berakhir di TPA. Warga tidak punya insentif untuk memilah,
sementara bank sampah konvensional masih mencatat manual dan rantai pengepulnya panjang.

**Solusi:** warga menyetor sampah anorganik terpilah → petugas menimbang & memverifikasi → warga mendapat
**poin** yang dapat ditukar **sembako**.

## 2. Business Value
| Pemangku kepentingan | Nilai |
|---|---|
| Warga | Sampah terpilah bernilai ekonomi (Rp/kg → poin) yang bisa ditukar kebutuhan pokok. |
| Bank sampah / petugas | Pencatatan digital, verifikasi berbasis timbangan, stok hadiah terpantau. |
| Pemerintah desa / CSR | Dashboard terukur: total kg terkumpul, **nilai ekonomi sampah (Rp)**, poin diterbitkan. |

Nilai bisnis tercermin langsung di fitur: `estimated_value` (Rp) dan `points_earned` dihitung otomatis
saat verifikasi, dan dirangkum pada dashboard admin & warga.

## 3. Alur Transaksi Inti (MVP)
```
Warga setor sampah (deposits: pending)
   └─> Admin timbang & verifikasi  → poin = floor(berat × poin/kg), saldo warga bertambah (transaksi DB atomik)
        └─> Warga tukar poin di katalog (redemptions: pending) → saldo dipotong, stok dikurangi (row-locking)
             ├─> Admin tandai SELESAI (barang diserahkan)
             └─> Admin BATALKAN → poin dikembalikan & stok dipulihkan
```

## 4. ERD
```mermaid
erDiagram
    users ||--o{ deposits : "menyetor"
    users ||--o{ redemptions : "menukar"
    users ||--o{ deposits : "verified_by"
    users ||--o{ redemptions : "processed_by"
    waste_categories ||--o{ deposits : "dikategorikan"
    reward_items ||--o{ redemptions : "ditukar"

    users { bigint id PK
        string name
        string email
        string role "admin|warga"
        bigint points_balance }
    waste_categories { bigint id PK
        string name
        string slug
        int price_per_kg
        int points_per_kg
        bool is_active }
    deposits { bigint id PK
        bigint user_id FK
        bigint waste_category_id FK
        decimal weight_kg
        decimal verified_weight_kg
        int estimated_value
        int points_earned
        string status "pending|verified|rejected"
        bigint verified_by FK }
    reward_items { bigint id PK
        string name
        int points_cost
        int stock
        bool is_active }
    redemptions { bigint id PK
        string code UK
        bigint user_id FK
        bigint reward_item_id FK
        int quantity
        int points_spent
        string status "pending|completed|cancelled"
        bigint processed_by FK }
```
> Untuk laporan PDF, ekspor diagram di atas ke gambar (mermaid.live) dan simpan di `docs/erd.png`.

## 5. Instalasi Lokal
Prasyarat: PHP ≥ 8.2, Composer, MySQL.

Jika menggunakan Nix, jalankan `nix-shell` di folder repo untuk menyediakan PHP,
Composer, dan alat MySQL. Server MySQL tetap perlu disiapkan dan dijalankan sendiri.

**Opsi A — otomatis** (dari folder ZIP ini): `bash scripts/install.sh`

**Opsi B — manual**
```bash
composer create-project laravel/laravel trashpoint
# salin folder app, database, public, resources, routes, tests + .env.example dari repo ini (timpa file yang sama)
cd trashpoint
cp .env.example .env && php artisan key:generate
# buat database "trashpoint" di MySQL, sesuaikan DB_USERNAME / DB_PASSWORD di .env
php artisan migrate:fresh --seed
php artisan serve
```
Setelah repo ini menjadi repo utama, anggota lain cukup: `git clone` → `composer install` → langkah `.env` → `migrate --seed`.

**Akun demo** (password semua: `password`)
- Admin: `admin@trashpoint.test`
- Warga: `siti@trashpoint.test`, `budi@trashpoint.test`, `dewi@trashpoint.test`

**Menjalankan test:** `php artisan test`

## 7. Git Workflow (wajib diikuti)
- Dilarang push langsung ke `main` / `develop`. Kerja di `feature/*`, merge via **Pull Request ke `develop`**, minimal **1 approval** anggota lain.
- Kolaborator dosen: **@rudyekoprasetya** (undang sejak minggu pertama).
- Pesan commit: `feat:`, `fix:`, `docs:`, `refactor:`.

**Urutan yang disarankan** (karena ada ketergantungan FK): Krisna push inti (users + auth + layout) dulu →
Basun & Hakim → Krisna (deposits) → Khorin → Zidane.

```bash
# Setup awal (1 orang): push kode ini ke GitHub, buat branch develop dari main
git checkout -b develop && git push -u origin develop

# Harian (tiap anggota, contoh Basun)
git checkout develop && git pull origin develop
git checkout -b feature/waste-categories
git add <berkas milik sendiri>
git commit -m "feat: menambahkan CRUD kategori sampah beserta validasi"
git push origin feature/waste-categories     # lalu buka Pull Request -> develop
```
Contoh pesan commit: `feat: membuat alur verifikasi setoran & penambahan poin` ·
`fix: memperbaiki pengembalian stok saat penukaran dibatalkan` · `docs: menambahkan ERD pada README`.

> Penilaian individu diaudit dari riwayat commit/PR masing-masing, jadi **setiap anggota wajib commit sendiri
> dari akunnya**, dan memahami kode di berkas bagiannya.
