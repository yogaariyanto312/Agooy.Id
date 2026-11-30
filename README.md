# Agooy.Id: Portfolio Yoga Ariyanto

Situs portfolio pribadi dengan panel admin Filament. Satu aplikasi Laravel melayani situs publik (React yang di-build Vite), API publik, dan CMS admin dari satu kode dan satu alamat.

## Teknologi

- Backend: Laravel 13, PHP 8.3 atau lebih baru, MySQL
- CMS admin: Filament 4, di path `/loginadmn`
- Frontend: React 19 + TypeScript, di-build Vite (`laravel-vite-plugin`), CSS tulisan tangan + Tailwind v4
- Login: sesi bawaan Laravel lewat guard panel Filament. Situs publik dan API tidak butuh login.

## Alamat

| Bagian | Path |
| --- | --- |
| Situs publik (React) | `/` |
| Halaman dokumen | `/documents` |
| Panel admin | `/loginadmn` |
| Profil admin | `/loginadmn/profile` |

Path admin sengaja `/loginadmn`, bukan `/admin` bawaan Filament. Diatur di [`app/Providers/Filament/AdminPanelProvider.php`](app/Providers/Filament/AdminPanelProvider.php).

React memanggil `/api/...` dari root domain, jadi aplikasi harus dibuka di root sebuah domain atau port. Membukanya dari subfolder (`localhost/folder/public`) membuat API gagal.

## API publik

| Method | Endpoint | Fungsi |
| --- | --- | --- |
| `GET` | `/api/portfolio` | Semua isi portfolio dalam satu JSON (pengaturan, pengalaman, skill, proyek, dan lain-lain). Kunjungan ikut dicatat. |
| `GET` | `/api/documents` | CV, surat lamaran, dan sertifikat per kategori. Kunjungan ikut dicatat. |
| `GET` | `/api/documents/{id}` | Membuka satu dokumen di browser dan menambah hitungan buka |
| `GET` | `/api/contact/token` | Tiket sekali pakai untuk form kontak |
| `POST` | `/api/contact` | Kirim form kontak, dibatasi 5 per menit dan 20 per hari per IP |

Form kontak dilindungi beberapa lapis: batas ukuran body 32 KB (`body.limit`), batas per IP (`throttle:contact`), honeypot `_gotcha` yang tersembunyi, dan token terenkripsi sekali pakai yang harus berumur minimal dua detik. Pengirim dikenali lewat IP yang di-hash, jadi alamat IP asli tidak pernah disimpan.

Kalau aplikasi berada di belakang load balancer atau Cloudflare, isi `TRUSTED_PROXIES`. Tanpa itu semua pengunjung terbaca sebagai IP proxy dan berbagi satu batas yang sama.

Middleware `SecurityHeaders` memasang `nosniff`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, `Cross-Origin-Opener-Policy`, HSTS (hanya lewat HTTPS), dan Content-Security-Policy di respons HTML. Situs publik tidak memakai `unsafe-inline` maupun `unsafe-eval`; satu-satunya blok inline (JSON-LD) memakai nonce per request. Panel admin memakai aturan script yang lebih longgar karena Livewire dan Alpine membutuhkannya. Kalau menambah script, font, atau API pihak ketiga, tambahkan host-nya di [`app/Http/Middleware/SecurityHeaders.php`](app/Http/Middleware/SecurityHeaders.php), atau browser akan menolaknya tanpa pesan.

## Menjalankan di komputer sendiri

### Kebutuhan

- PHP 8.3+ dengan ekstensi standar Laravel (pdo_mysql, mbstring, dan seterusnya)
- Composer
- MySQL atau MariaDB
- Node.js 20+ dan npm (hanya untuk build frontend)

### Pemasangan

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Isi database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portfolio_v3
DB_USERNAME=root
DB_PASSWORD=
```

Isi juga akun admin sebelum seeding (lihat bagian [Akun admin](#akun-admin)):

```env
ADMIN_NAME="Nama Anda"
ADMIN_EMAIL=email@domain.anda
ADMIN_PASSWORD=
```

Lalu:

```bash
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
```

`npm run build` cukup dijalankan sekali, dan diulang setiap kali kode di `resources/js` atau `resources/css` berubah. Hasilnya ada di `public/build`, dan Laravel langsung memakainya tanpa proses tambahan.

### Pilihan A: CodingTime Launcher (Apache)

1. Taruh folder proyek di `www` launcher.
2. Buat vhost di `etc/apache2/sites-enabled/<nama>.conf` dengan port sendiri dan DocumentRoot ke folder `public`:

   ```apache
   Listen 8082

   <VirtualHost *:8082>
       ServerName localhost
       DocumentRoot "D:/CodingTime/Launcher/www/portfolio-test/public"

       <Directory "D:/CodingTime/Launcher/www/portfolio-test/public">
           AllowOverride All
           Require all granted
           Options -Indexes +FollowSymLinks
       </Directory>
   </VirtualHost>
   ```

3. Di `.env`: `APP_URL=http://localhost:8082`, lalu `php artisan config:clear`.
4. Restart Apache dari tombol Apache di launcher.
5. Buka `http://localhost:8082`.

`npm run dev` tidak diperlukan selama file `public/hot` tidak ada.

### Pilihan B: server bawaan Laravel

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000`. Situs, API, dan `/loginadmn` ada di alamat yang sama.

### Mengubah frontend dengan hot reload

Jalankan di terminal terpisah, bersama salah satu pilihan di atas:

```bash
npm run dev
```

Vite membuat file `public/hot` selama berjalan. Hentikan dengan Ctrl+C; file itu ikut terhapus dan Laravel kembali memakai `public/build`. Kalau `npm run dev` mati tidak wajar dan halaman jadi kosong, hapus `public/hot` secara manual.

## Uji

```bash
composer test
```

## Deploy ke server

Langkah umum untuk server Linux (Apache atau Nginx) dengan PHP-FPM dan MySQL:

```bash
git clone https://github.com/yogaariyanto312/Agooy.Id.git
cd Agooy.Id
composer install --no-dev --optimize-autoloader
npm install
npm run build
cp .env.example .env
php artisan key:generate
```

Kalau server tidak punya Node, jalankan `npm run build` di komputer sendiri dan unggah folder `public/build` bersama kode lainnya.

Isi `.env` untuk produksi:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.com

DB_DATABASE=nama_db
DB_USERNAME=user_db
DB_PASSWORD=password_db
```

Lalu:

```bash
php artisan migrate --force --seed
php artisan storage:link
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache   # sesuaikan user web server
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Setelah mengubah `.env`, jalankan `php artisan config:clear` dulu, atau perubahannya tidak terbaca sampai cache dibuat ulang.

Arahkan document root vhost ke folder `public/`, bukan root proyek. Apache cukup `AllowOverride All` karena `public/.htaccess` sudah ada. Untuk Nginx:

```nginx
server {
    listen 80;
    server_name domain-anda.com;
    root /path/ke/Agooy.Id/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Pasang HTTPS (Let's Encrypt atau SSL dari hosting). Jangan buka panel admin lewat HTTP biasa di produksi.

## Akun admin

Satu akun menjaga seluruh panel, jadi pengamanannya ketat.

| Tindakan | Syarat |
| --- | --- |
| Masuk | Password dan kode 6 digit yang dikirim ke email akun. Selalu, tidak bisa dimatikan. |
| Ganti password | Password lama dan kode dari email |
| Ganti email | Password lama, lalu konfirmasi lewat link di email baru. Email lama diberi tahu dan mendapat link untuk membatalkan. |
| Ganti nama | Tanpa syarat tambahan |

Seeder membuat akun dari `ADMIN_NAME`, `ADMIN_EMAIL`, dan `ADMIN_PASSWORD`. Kalau `ADMIN_PASSWORD` kosong, seeder membuat password kuat dan menampilkannya sekali di terminal. Salin saat itu juga, karena password itu tidak disimpan di tempat lain. Menjalankan seeder ulang tidak pernah mengubah password akun yang sudah ada.

Kode masuk dikirim lewat email. Dengan `MAIL_MAILER=log` (bawaan), kode ditulis ke `storage/logs/laravel.log`; ini hanya cocok untuk development. Sebelum deploy, arahkan `MAIL_*` ke SMTP sungguhan dan isi `MAIL_FROM_ADDRESS` dengan alamat di domain sendiri supaya kode tidak masuk spam.

Tidak ada kredensial di repo ini, dan jangan pernah ditambahkan.

### Terkunci?

```bash
php artisan admin:account
```

Perintah ini menampilkan akun saat ini. Opsi `--name`, `--email`, dan `--password` mengubahnya tanpa kode email, karena akses shell ke server sudah cukup sebagai bukti. Ini jalan masuk kalau pengiriman email bermasalah.

## Struktur proyek

```text
app/
  Filament/              Panel admin: Resource, Page, form dan tabel kustom
  Http/Controllers/Api/  Controller API publik (Portfolio, Document, Contact)
  Http/Resources/        Bentuk JSON untuk API
  Models/                Model Eloquent
resources/
  css/app.css            Seluruh gaya situs
  js/                    Aplikasi React
    App.tsx              Router: "/" portfolio, "/documents" halaman dokumen
    main.tsx             Titik masuk Vite
    pages/               LandingPage (/api/portfolio), DocumentsPage (/api/documents)
    components/          Satu komponen per bagian halaman (Hero, About, Projects, ...)
    lib/api.ts           Klien API bertipe
  views/app.blade.php    Kerangka SPA: meta tag, JSON-LD, @vite(), div #root
routes/
  web.php                Semua path ke kerangka SPA, kecuali api, loginadmn, livewire, storage, build
  api.php                /api/portfolio, /api/documents, /api/contact (+ batas request)
database/seeders/
  PortfolioSeeder.php    Isi portfolio asli + akun admin
```
