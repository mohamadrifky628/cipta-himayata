# Panduan Instalasi & Kustomisasi Tema WordPress — PT. Cipta Himayata

Tema WordPress kustom ini dibangun untuk **PT. Cipta Himayata** dengan desain 10 section interaktif (identik dengan struktur template Finsyc), seluruh aset visual terintegrasi, Blog dinamis dari **WordPress Posts**, serta pengaturan utama yang dapat diubah dari **WordPress Customizer**.

---

## 1. File Penting di Folder Proyek
- **`cipta-himayata-wp-theme.zip`** — Paket tema WordPress siap upload (`.zip` kompatibel Linux/cPanel/LiteSpeed/Nginx).
- **`preview-website.html`** — Live preview lokal yang dapat langsung dibuka di browser (Chrome/Edge/Firefox) tanpa perlu instal PHP/WordPress terlebih dahulu.
- **`wp-theme/cipta-himayata/`** — Source code lengkap tema WordPress.
- **`public/assets/preview.html`** — Galeri preview terpisah untuk seluruh 32 aset visual.

---

## 2. Cara Upload ke Hosting WordPress
1. Login ke dashboard admin WordPress Anda (`https://domainanda.com/wp-admin`).
2. Masuk ke menu **Appearance → Themes → Add New → Upload Theme**.
3. Pilih file **`cipta-himayata-wp-theme.zip`**.
4. Klik **Install Now**, tunggu proses selesai, lalu klik **Activate**.
5. Website langsung tampil lengkap dengan 10 section dan seluruh aset visual bawaan tanpa konfigurasi tambahan!

*(Catatan ukuran upload: file ZIP berukuran ~17,8 MB. Jika hosting Anda memiliki batas `upload_max_filesize` di bawah 20 MB, naikkan sementara melalui cPanel → Select PHP Version → Options, atau ekstrak folder `cipta-himayata/` langsung ke `/wp-content/themes/` via File Manager / FTP).*

---

## 3. Cara Mengedit Konten & Pengaturan di WordPress

### A. Mengubah Nomor WhatsApp, CTA, Teks Hero, Metrik & Sosial Media
1. Masuk ke **Appearance → Customize → Pengaturan PT. Cipta Himayata**.
2. Pilih panel:
   - **Kontak & Tombol CTA**: Ubah nomor WhatsApp (format `628...`), URL CTA kustom, atau email perusahaan.
   - **Hero / Bagian Atas**: Ubah teks badge, subjudul Hero, dan label tombol utama.
   - **Rekam Jejak / Metrik**: Ubah angka `350` (dokumen), `99` (% kelulusan), dan `120` (klien).
   - **Footer & Sosial Media**: Ubah URL LinkedIn, Instagram, Facebook, dan teks hak cipta.
3. Klik **Publish**.

### B. Mengelola Artikel / Blog (Section 9)
- Cukup buat artikel baru di **Posts → Add New**.
- Tambahkan **Featured Image** (disarankan rasio lanskap `1224×880`), **Excerpt** (ringkasan singkat), dan **Tags** (mis. `Regulasi`, `AMDAL`, `ESG`, `PROPER`).
- **2 artikel terbaru** akan otomatis muncul di Section 9 landing page! Selama Anda belum mempublikasikan 2 artikel baru (di luar `Hello world!`), tema menampilkan 2 artikel contoh bawaan PT. Cipta Himayata agar tampilan tetap rapi.

### C. Menjadikan Halaman Ini Sebagai Halaman Depan Statis (Opsional)
Secara default, tema sudah menggunakan `front-page.php` untuk halaman utama. Jika Anda ingin membuat halaman arsip Blog terpisah:
1. Buat 2 halaman kosong di **Pages**: `Beranda` dan `Artikel`.
2. Masuk ke **Settings → Reading**, pilih **A static page**:
   - **Homepage**: `Beranda`
   - **Posts page**: `Artikel`
3. Klik **Save Changes**.

---

## 4. Catatan Teknis
- **Kompatibilitas**: WordPress 6.0+ & PHP 7.4+ (teruji rapi di PHP 8.x).
- **Optimasi Performa Hosting**: Karena memuat video `hero-bg.mp4` (`~687 KB`) dan beberapa gambar PNG resolusi tinggi, aktifkan cache browser / LiteSpeed Cache / Cloudflare CDN di hosting Anda agar waktu muat semakin cepat.
- **Kustomisasi Lanjutan**: Seluruh logika animasi berada di `assets/js/main.js`, stylesheet kustom di `assets/css/theme.css`, dan template halaman utama di `front-page.php`.
