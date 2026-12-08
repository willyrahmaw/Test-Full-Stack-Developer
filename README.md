# Fresh Consultant — Portal Program Pelatihan (Full Stack Developer Test)

Repository ini berisi implementasi antarmuka portal pelatihan **Fresh Consultant (PT Fresh Galang Mandiri)** dalam dua bentuk:

1. **Static HTML/CSS Template** — slicing halaman daftar pelatihan, detail pelatihan, dan formulir pendaftaran.
2. **Custom WordPress Theme** (`wp-theme/fresh-consultant`) — konversi penuh dari template HTML statis menjadi tema WordPress dinamis dengan Custom Post Type, Custom Taxonomy, Meta Box, pencarian & filter, serta penyimpanan data pendaftaran.

---

## Struktur Direktori

```text
.
├── index.html                          # Halaman utama daftar program pelatihan (Static)
├── detail.html                         # Halaman detail pelatihan (Static)
├── daftar.html                         # Halaman pendaftaran pelatihan (Static)
├── assets/
│   ├── style.css                       # Stylesheet utama (Static)
│   └── main.js                         # Interaksi, animasi, validasi form & toast (Static)
├── wp-theme/
│   └── fresh-consultant/               # Custom WordPress Theme siap pasang
│       ├── style.css                   # Theme header WordPress + stylesheet
│       ├── functions.php               # Setup tema, CPT, Taxonomy, Meta Box, & form handler
│       ├── header.php                  # Header & navigasi dinamis (dengan mode hero di beranda)
│       ├── footer.php                  # Footer perusahaan & navigasi
│       ├── front-page.php              # Beranda katalog pelatihan (Sertifikasi & Non Sertifikasi + Filter)
│       ├── index.php                   # Template fallback standar WordPress
│       ├── single-pelatihan.php        # Halaman detail pelatihan dinamis + form pendaftaran cepat
│       ├── page-daftar.php             # Page Template pendaftaran bertahap (3 langkah)
│       └── assets/
│           └── js/
│               └── main.js             # Interaksi tab detail, accordion modul, & multi-step form
└── README.md
```

---

## Fitur Utama

### 1. Static HTML Template
- **Beranda (`index.html`)**: Hero banner dengan background image dan overlay gelap, bar pencarian interaktif (filter kartu secara langsung) & filter kategori, grid program **Sertifikasi** dan **Non Sertifikasi**, menu mobile responsif, animasi *scroll-reveal*, pagination, serta footer.
- **Detail Pelatihan (`detail.html`)**: Header informasi program, ringkasan jadwal/metode/lokasi, tab navigasi smooth-scroll, accordion modul, persyaratan, fasilitas, metode training, tabel jadwal, form pendaftaran sticky dengan validasi client-side & notifikasi toast/banner, dan pelatihan terkait.
- **Pendaftaran (`daftar.html`)**: Layout split-screen dengan wizard pendaftaran 3 langkah interaktif, validasi per langkah, dan notifikasi sukses/gagal.

### 2. Custom WordPress Theme (`fresh-consultant`)
- **Custom Post Type `pelatihan`**: Mengelola seluruh program pelatihan langsung dari dashboard WordPress tanpa plugin tambahan.
- **Custom Taxonomies**:
  - `kategori_pelatihan` (contoh: *K3 & Safety*)
  - `metode_pelatihan` (contoh: *Online*, *Tatap Muka (Offline)*)
  - `jenis_sertifikasi` (slug: `sertifikasi` dan `non-sertifikasi`)
  - `lokasi_pelatihan` (contoh: *Yogyakarta*, *Jakarta*)
- **Native Meta Box**: Input khusus untuk tanggal pelaksanaan, tempat, info sertifikat, modul/kurikulum, persyaratan peserta, fasilitas, dan training method.
- **Pencarian & Filter Dinamis**: Form pencarian kata kunci dan dropdown filter berbasis taxonomy di `front-page.php`.
- **Responsif (Desktop & Mobile)**: Dilengkapi tombol hamburger menu mobile, grid adaptif, dan layout responsif untuk layar kecil (`<= 900px`).
- **Animasi & Transisi**:
  - Efek *scroll-reveal* halus (`IntersectionObserver`) pada kartu pelatihan, kotak modul, dan panel pendaftaran.
  - Transisi hover pada kartu & tombol, animasi rotasi ikon accordion modul, serta animasi transisi antar-langkah pada form 3 langkah.
- **Form Pendaftaran Fungsional + Validasi & Notifikasi**:
  - Form cepat di `single-pelatihan.php` dan form 3-langkah interaktif di `page-daftar.php`.
  - Validasi **client-side** (kolom wajib, format email, dan format nomor HP dengan pesan error inline per field) dan **server-side** (`is_email`, sanitasi input, serta validasi **WordPress Nonce** melalui `admin-post.php`).
  - Notifikasi sukses dan gagal tampil dalam bentuk banner inline dan **floating toast notification** yang dapat ditutup atau hilang otomatis.
  - Data pendaftar otomatis tersimpan ke Custom Post Type **`pendaftaran`** di WP Admin.
- **Fallback Demo Cards**: Jika belum ada data `pelatihan` yang diinput di WordPress, beranda tetap menampilkan kartu contoh agar layout dapat langsung dilihat.

---

## Cara Menjalankan

### A. Versi Static HTML
1. Buka langsung file `index.html`, `detail.html`, atau `daftar.html` di browser, atau jalankan menggunakan local server (misalnya VS Code Live Server / Laragon / XAMPP).

### B. Versi WordPress Theme
1. Salin folder `wp-theme/fresh-consultant` ke dalam direktori instalasi WordPress Anda:
   ```text
   <wordpress-root>/wp-content/themes/fresh-consultant
   ```
2. Buka **WP Admin → Appearance → Themes**, lalu klik **Activate** pada tema **Fresh Consultant**.
3. Buka **Settings → Permalinks** dan klik **Save Changes** untuk me-refresh aturan rewrite Custom Post Type `pelatihan`.
4. Buat halaman baru untuk pendaftaran:
   - Masuk ke **Pages → Add New**, beri judul **Daftar** (slug `daftar`).
   - Pada panel **Page Attributes / Template**, pilih **Pendaftaran Pelatihan**, lalu klik **Publish**.
5. (Opsional) Tambahkan data program di menu **Pelatihan → Tambah Pelatihan Baru**, lalu lengkapi taxonomy (`sertifikasi` / `non-sertifikasi`, kategori, metode, lokasi) dan meta box detail pelatihan.
6. Data pendaftaran yang dikirim pengunjung dapat dilihat di menu **WP Admin → Pendaftaran**.

---

## Catatan Penggunaan AI

Dalam pengerjaan repository ini, AI Assistant digunakan secara terarah untuk mempercepat pengembangan dan menjaga kualitas kode pada bagian berikut:

1. **Penyesuaian Styling & Layout CSS**:
   - Mengubah gambar hero pada `index.html` dari tag `<img>` di dalam `.hero-t` menjadi `background` CSS pada `.hero` lengkap dengan gradient overlay gelap agar kontras teks tetap optimal.
   - Memperbaiki styling tombol filter kategori (Kategori, Metode, Sertifikasi, Lokasi, Urutkan) dan ikon tanda panah dropdown: mengganti karakter Unicode `⌄` dengan CSS chevron (`::after`) pada versi static HTML, serta menerapkan `appearance: none` dan ikon chevron SVG kustom pada elemen `<select>` di tema WordPress.
2. **Konversi Template HTML Statis ke WordPress Theme**:
   - Memecah struktur HTML statis menjadi hierarki template WordPress (`header.php`, `footer.php`, `front-page.php`, `index.php`, `single-pelatihan.php`, `page-daftar.php`).
   - Menyesuaikan `style.css` agar memiliki header metadata tema WordPress dan mendukung elemen form HTML asli (`<input>`, `<select>`, `<textarea>`, `<button>`).
3. **Implementasi Fitur Backend WordPress (`functions.php`)**:
   - Mendaftarkan Custom Post Type (`pelatihan`, `pendaftaran`), 4 Custom Taxonomies, serta Meta Box native tanpa dependensi plugin pihak ketiga.
   - Membuat handler pengiriman form (`admin_post_fc_register_training`) lengkap dengan proteksi CSRF (`wp_nonce_field` / `wp_verify_nonce`) dan sanitasi input.
4. **Interaktivitas, Animasi, Validasi & Notifikasi (`assets/js/main.js` & `style.css`)**:
   - Menambahkan menu hamburger responsif untuk mobile, animasi *scroll-reveal* (`IntersectionObserver`), smooth-scroll tab pada halaman detail, dan toggle accordion modul.
   - Menambahkan validasi form client-side inline (wajib isi, format email, nomor HP), wizard 3 langkah pada form pendaftaran, serta floating toast notification untuk status sukses maupun gagal.
5. **Dokumentasi (`README.md`)**:
   - Menyusun struktur dokumentasi proyek, panduan instalasi tema WordPress, dan pencatatan transparansi penggunaan AI.
