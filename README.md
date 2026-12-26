# KONTRA CAGE — Official Brand Website

Website resmi **KONTRA CAGE** (Phase 1) dengan konsep **single-page brand showcase & product catalog** bergaya raw streetwear, underground editorial, dan brutalist.

> **Penting:** Website ini **bukan** marketplace atau toko ecommerce dengan transaksi internal. Seluruh CTA pembelian diarahkan ke toko resmi KONTRA CAGE di **Shopee**. Tidak ada keranjang belanja, checkout, payment gateway, akun pelanggan, maupun dashboard admin pada tahap ini.

---

## Persyaratan Environment

- **OS / Stack Lokal:** Windows + Laragon
- **PHP:** `>= 8.2` (diuji lokal dengan PHP `8.2.12` via CLI; Laragon juga memiliki `php-8.3.30`)
  - Ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `xml`, `zip`, `ctype`, `bcmath`
- **Composer:** `2.x`
- **Node.js & npm:** Node `>= 20` (diuji dengan Node `v24.18.0` / npm `11.16.0`)
- **Database:** MySQL (konfigurasi siap untuk tahap lanjutan; **tidak ada tabel database** dibuat pada Phase 1)

---

## Struktur Folder Utama

```text
kontra-cage/
├── app/
│   ├── Http/Controllers/HomeController.php   # Single-action controller untuk route '/'
│   └── Services/BrandCatalogService.php      # Normalisasi data brand, produk, SEO & Shopee URL
├── config/
│   └── kontra.php                            # Sumber konfigurasi terpusat (brand, koleksi, produk, link, SEO)
├── public/
│   ├── favicon.svg
│   ├── robots.txt
│   ├── sitemap.xml
│   └── images/
│       ├── branding/                         # editorial-plate.svg, og-placeholder.svg
│       ├── hero/                             # hero-wallpaper.svg
│       └── products/                         # collection-*.svg, product-01..06.svg
├── resources/
│   ├── css/app.css                           # Tailwind CSS v4 + design tokens brutalist
│   ├── js/app.js                             # Alpine.js + selective Lucide icons
│   └── views/
│       ├── layouts/app.blade.php             # Layout utama + SEO/OG/Twitter/JSON-LD
│       ├── pages/home.blade.php              # Single homepage ('/')
│       └── components/
│           ├── navbar.blade.php
│           ├── hero-section.blade.php
│           ├── brand-introduction.blade.php
│           ├── section-heading.blade.php
│           ├── collection-section.blade.php
│           ├── product-grid.blade.php
│           ├── product-card.blade.php
│           ├── shop-cta.blade.php
│           ├── social-links.blade.php
│           └── footer.blade.php
└── routes/
    └── web.php                               # Hanya memiliki 1 route publik: GET /
```

---

## Instalasi & Setup Lokal

1. Pastikan file `.env` sudah ada (salin dari `.env.example` jika belum):
   ```powershell
   Copy-Item .env.example .env
   ```
2. Install dependency PHP & JavaScript (jika belum terpasang):
   ```powershell
   composer install
   npm install
   ```
3. Generate application key:
   ```powershell
   php artisan key:generate
   ```

---

## Konfigurasi MySQL (`.env`)

Konfigurasi database MySQL sudah disiapkan di `.env` dan `.env.example` menggunakan charset `utf8mb4` dan collation `utf8mb4_unicode_ci`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kontra_cage
DB_USERNAME=root
DB_PASSWORD=
DB_CHARSET=utf8mb4
DB_COLLATION=utf8mb4_unicode_ci
```

Untuk menjaga Phase 1 berjalan tanpa membuat tabel database, driver session, cache, dan queue diset ke mode file/sync:

```env
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

> Saat siap masuk ke pengembangan database dinamis pada tahap berikutnya, buat database `kontra_cage` (`utf8mb4_unicode_ci`) di Laragon/HeidiSQL/MySQL terlebih dahulu. **Jangan** menjalankan `migrate:fresh` atau `db:wipe` pada database berisi data.

---

## Menjalankan Project

### Opsi A — Artisan + Vite Development Server
Jalankan di dua terminal terpisah:

```powershell
# Terminal 1: Laravel dev server
php artisan serve
```

```powershell
# Terminal 2: Vite dev server (hot reload CSS/JS)
npm run dev
```

Akses melalui `http://127.0.0.1:8000`.

### Opsi B — Menggunakan Laragon
1. Letakkan/buka project di `D:\Malbourne\laragon\www\kontra-cage`.
2. Jalankan **Start All** di Laragon (atau aktifkan Apache/Nginx).
3. Pastikan **Document Root** virtual host mengarah ke `D:\Malbourne\laragon\www\kontra-cage\public`.
4. Jalankan `npm run build` agar aset CSS/JS tersedia tanpa dev server, lalu buka URL lokal Laragon (misal `http://kontra-cage.test`).

### Production Build

```powershell
npm run build
```

---

## Cara Memperbarui Konten

Semua konten utama terpusat di `.env` dan `config/kontra.php`.

### 1. Mengganti Hero Image
1. Letakkan foto hero resmi (disarankan format `.webp`/`.avif`, rasio `16:9`, resolusi tinggi) di `public/images/hero/`.
2. Perbarui nilai berikut di `config/kontra.php`:
   - `brand.hero_image`
   - `brand.hero_image_alt`
   - `brand.hero_image_width` & `brand.hero_image_height`
   - `brand.hero_headline` & `brand.hero_subline`

### 2. Menambahkan atau Mengubah Produk
1. Letakkan foto produk di `public/images/products/`.
2. Perbarui array `products` di `config/kontra.php` dengan struktur:
   ```php
   [
       'id' => 'KC-01',
       'name' => 'Nama Produk Resmi',
       'category' => 'Kategori Resmi',
       'description' => 'Deskripsi singkat produk.',
       'image' => '/images/products/nama-file.webp',
       'image_alt' => 'Deskripsi alt text foto produk',
       'width' => 900,
       'height' => 1125,
       'price' => 'Rp XXX.XXX', // atau null jika belum tersedia
       'shopee_url' => 'https://shopee.co.id/...', // atau null untuk fallback ke SHOPEE_STORE_URL
       'layout' => 'tall', // 'tall' | 'wide' | 'square'
       'placeholder' => false,
   ]
   ```

### 3. Mengganti URL Shopee & Instagram
Edit file `.env`:

```env
SHOPEE_STORE_URL=https://shopee.co.id/nama-toko-resmi
INSTAGRAM_URL=https://instagram.com/akun-resmi
```

Aturan link:
- Jika `shopee_url` pada produk diisi, tombol produk memakai link tersebut.
- Jika kosong, tombol otomatis memakai `SHOPEE_STORE_URL`.
- Jika keduanya kosong, tombol otomatis dinonaktifkan dengan status `Pending`.
- Semua link eksternal otomatis memakai `target="_blank" rel="noopener noreferrer"`.

### 4. Mengganti Metadata SEO & Domain
Edit file `.env`:

```env
APP_URL=https://domain-resmi.example
SEO_TITLE="KONTRA CAGE — Official Brand Website"
SEO_DESCRIPTION="Discover KONTRA CAGE and explore our latest collection. Visit our official Shopee store to shop the collection."
SEO_CANONICAL_URL=https://domain-resmi.example
SEO_OG_IMAGE=/images/branding/og-image.jpg
```

Setelah domain resmi aktif:
1. Perbarui URL `<loc>` di `public/sitemap.xml`.
2. Aktifkan baris `Sitemap:` di `public/robots.txt`.
3. `Organization` JSON-LD di `<head>` akan otomatis muncul begitu `SEO_CANONICAL_URL` diisi URL valid.

---

## Placeholder yang Masih Menunggu Data Resmi

- Domain produksi resmi
- URL toko resmi Shopee (`SHOPEE_STORE_URL`)
- URL Instagram & media sosial lain (`INSTAGRAM_URL`)
- Foto hero wallpaper resmi & foto editorial brand
- Sejarah, positioning, dan deskripsi resmi brand
- Nama koleksi, kategori, foto produk, deskripsi, harga (opsional), dan URL Shopee per produk
- Gambar Open Graph (`1200×630`) resmi
