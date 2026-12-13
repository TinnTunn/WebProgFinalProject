# BinuSave — Save food, save money

Setiap malam, warung, toko roti, kafe, dan restoran sering masih punya makanan layak makan yang tidak terjual, lalu akhirnya dibuang.
**BinuSave** mempertemukan toko-toko tersebut dengan pembeli di sekitarnya: toko memasang menu surplus dengan harga diskon dan jam ambil,
pembeli mencari toko terdekat dari lokasinya, memesan, lalu **mengambil sendiri di toko (pickup)** dan membayar di kasir.

Dibuat dengan **Laravel 12**, **MySQL**, dan **Bootstrap 5.0.2** (dipanggil dari folder `public/bootstrap-5.0.2-dist`).

---

## Fitur utama

- **Berbasis lokasi**: tombol *Lokasi saya* memakai lokasi browser, lalu menampilkan toko dalam radius 1/3/5/10 km beserta jaraknya, diurutkan dari yang terdekat. Tanpa izin lokasi, pembeli tetap bisa memilih area.
- **Semua layanan pickup**: setiap menu punya jendela waktu ambil (misal 20:00–21:00). Pembeli mendapat kode ambil dan tombol **Petunjuk arah** ke Google Maps.
- **Transaksi aman**: pemesanan memakai `DB::transaction` + `lockForUpdate`, jadi stok terakhir tidak bisa dibeli dua orang. Pesanan yang dibatalkan mengembalikan stok.
- **Profil pengguna**: semua role bisa mengganti foto profil, nama, email, nomor HP, alamat, dan kata sandi (wajib memasukkan kata sandi lama).
- **Laporan dampak** untuk admin: porsi terselamatkan, uang yang dihemat pembeli, dan pendapatan mitra.

## Role dan hak akses

| Fitur | Tamu | Pembeli | Mitra toko | Admin |
|---|:--:|:--:|:--:|:--:|
| Lihat & cari menu surplus di sekitar | ✅ | ✅ | ✅ | ✅ |
| Daftar akun / login | ✅ | – | – | – |
| Ubah profil, foto profil & kata sandi sendiri | – | ✅ | ✅ | ✅ |
| Pesan menu, lihat & batalkan pesanan sendiri | – | ✅ | – | – |
| CRUD menu surplus milik tokonya | – | – | ✅ | – |
| Lihat pesanan masuk, tandai diambil / batalkan | – | – | ✅ | – |
| CRUD mitra toko, kategori, pengguna | – | – | – | ✅ |
| Laporan dampak | – | – | – | ✅ |

Akun mitra toko dibuat dan diverifikasi oleh admin (alasan keamanan pangan). Akses dibatasi middleware `auth` + middleware `role` (`app/Http/Middleware/CekRole.php`).

## Pemenuhan ketentuan tugas

| Ketentuan | Implementasi |
|---|---|
| Laravel 12 + MySQL | Migration di `database/migrations`, data contoh di `database/seeders/DatabaseSeeder.php` |
| ≥ 4 CRUD | **Menu** (mitra), **Mitra Toko**, **Kategori**, **Pengguna** (admin) |
| ≥ 1 transaksi | **Pemesanan pickup** di `OrderController` (`DB::transaction` + `lockForUpdate`) |
| Auth & Authorization (Middleware) | `AuthController`, middleware `role:admin` / `role:penjual` / `role:pembeli` |
| Validasi semua form | `$request->validate([...])` di setiap controller, pesan error per kolom |
| Notifikasi sukses/error | Flash message di `layout/alert.blade.php` + konfirmasi sebelum hapus/batal |
| Responsive | Bootstrap 5 grid, navbar collapse di HP, tabel bisa digeser |
| 2 bahasa | `lang/id` dan `lang/en`, middleware `SetLocale`, route `/language/{locale}` |
| Tanpa Livewire/Filament | Hanya Blade + Bootstrap + JavaScript biasa |

---

## Instalasi (XAMPP + VS Code)

Prasyarat: **XAMPP dengan PHP 8.2+** dan **Composer**.

1. Buka folder `BinuSave` di VS Code.
2. Di XAMPP Control Panel, klik **Start** pada **MySQL**.
3. Buka <http://localhost/phpmyadmin>, buat database bernama `binusave`.
4. Buka terminal VS Code (menu **Terminal → New Terminal**) lalu jalankan:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

5. Buka <http://127.0.0.1:8000>.

> Menu contoh berlaku 6 bulan sejak seeder dijalankan (jam ambil tampil 17:00–20:00), jadi bisa dipakai untuk uji coba. Setiap `db:seed` atau deploy akan memperpanjangnya lagi bila sisa waktunya kurang dari sebulan.
> Toko contoh berada di sekitar Kemanggisan, Palmerah, Kebon Jeruk, dan Slipi (Jakarta Barat). Nama toko dan alamatnya fiktif untuk demo.
> Fitur lokasi browser hanya jalan di `localhost`/`127.0.0.1` atau situs HTTPS.

### Akun demo (password semua: `password123`)

| Role | Email |
|---|---|
| Admin | admin@binusave.test |
| Mitra: Warung Nasi Bu Sari (Kemanggisan) | sari@binusave.test |
| Mitra: Roti & Kue Pak Budi (Palmerah) | budi@binusave.test |
| Mitra: Bakmi Mas Joko (Kebon Jeruk) | joko@binusave.test |
| Mitra: Kopi & Donat Kak Dewi (Slipi) | dewi@binusave.test |
| Pembeli | andi@binusave.test |
| Pembeli | citra@binusave.test |
| Uji coba pengguna: Pembeli | usertest@binusave.test |
| Uji coba pengguna: Mitra (Toko Uji Coba, Kemanggisan) | bisnis@binusave.test |

## Alur transaksi (pickup)

1. Mitra memasang menu surplus: harga normal, harga surplus, stok, dan jam ambil.
2. Pembeli menekan **Lokasi saya** (atau memilih area), memilih menu terdekat, lalu memesan → stok berkurang → mendapat **kode ambil** (misal `BS-AB12CD`).
3. Pembeli datang ke toko di jam ambil (bisa pakai **Petunjuk arah**), menunjukkan kode, lalu membayar di kasir.
4. Mitra menekan **Sudah diambil**. Kalau tidak jadi, pembeli atau mitra bisa **Batalkan** dan stok kembali.

## Struktur penting

```
app/Http/Controllers/   Auth, Home, Dashboard, Profile, Menu, Order, Store, Category, User, Report
app/Http/Middleware/    CekRole.php, SetLocale.php
app/Models/             User, Store, Category, Menu, Order
lang/id, lang/en        messages.php (teks UI), validation.php (pesan validasi)
public/css/binusave.css warna & gaya mengikuti desain BinuSave
public/images/          logo BinuSave, foto contoh menu & toko (seed/)
public/uploads/         foto menu (menu/), logo toko (store/), foto profil (avatar/)
resources/views/        layout, home, profile, menu, order, store, category, user, report
routes/web.php          semua route + middleware role
```

## Database untuk dikumpulkan

Setelah `migrate:fresh --seed`, ekspor database dari phpMyAdmin (**Export → SQL**) lalu simpan sebagai `database/binusave.sql` sebelum push ke GitHub.

## Deployment ke Railway (opsional)

1. Push project ke GitHub (`.env` tidak ikut karena sudah ada di `.gitignore`).
2. Railway → **New Project** → **Deploy from GitHub repo** → pilih repo ini.
3. Di project yang sama: **Create → Database → MySQL**.
4. Service aplikasi → **Variables**, isi:

```
APP_NAME=BinuSave
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...        (salin dari .env lokal)
APP_URL=https://nama-domain.up.railway.app
APP_LOCALE=id
DB_CONNECTION=mysql
DB_URL=${{MySQL.MYSQL_URL}}
SESSION_DRIVER=database
LOG_CHANNEL=stderr
```

5. **Settings → Deploy → Pre-Deploy Command**: `php artisan migrate --force --seed`
6. **Settings → Networking → Generate Domain**, lalu samakan `APP_URL` dengan domain tersebut. Domain Railway sudah HTTPS, jadi fitur lokasi berjalan.
7. Tambahkan **Volume** dengan mount path `/app/public/uploads` supaya foto menu dan logo toko tidak hilang saat redeploy.

## Anggota kelompok

| Nama | NIM | Peran |
|---|---|---|
| | | |
