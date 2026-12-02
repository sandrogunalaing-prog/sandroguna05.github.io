# Pertemuan6 — Mini Toko dengan Login dan Keranjang Belanja

Aplikasi web **Mini Toko Periferal PC (BaliTech Peripheral)** berbasis PHP yang mengimplementasikan sistem autentikasi pengguna menggunakan `password_hash()` dan `password_verify()`, manajemen keranjang belanja berbasis `$_SESSION`, pola *Post/Redirect/Get (PRG)*, *flash message*, serta fitur *"Ingat username"* menggunakan *Cookie*.

## Identitas Mahasiswa
* **Nama:** Engelbertus Alessandro Gunalaing
* **NIM:** 2601020012
* **Mata Kuliah:** Pemrograman Web (Pertemuan 6)

---

## Akun Uji Coba
Sesuai aturan keamanan repositori publik, seluruh password di bawah ini hanya merupakan password contoh latihan:

| Role | Username | Password |
| :--- | :--- | :--- |
| Pemilik / Mahasiswa | `***` | `***` |
| Admin | `***` | `***` |
| Pelanggan | `***` | `***` |

---

## Fitur Utama yang Diimplementasikan
1. **Autentikasi & Keamanan Session:** Validasi login dengan `password_verify()`, regenerasi ID session (`session_regenerate_id(true)`), dan logout menggunakan metode `POST`.
2. **Proteksi Halaman:** Halaman `keranjang.php` dan `keranjang-aksi.php` dilindungi fungsi `wajibLogin()` agar tidak dapat diakses sebelum login.
3. **Keranjang Belanja & Validasi Stok:** Mendukung aksi tambah, kurangi, hapus item, dan kosongkan keranjang dengan pengecekan batas stok produk.
4. **Post/Redirect/Get (PRG) & Flash Message:** Mencegah duplikasi pengiriman form saat halaman di-refresh dan menampilkan notifikasi sekali tampil.
5. **Cookie "Ingat Username":** Menyimpan username pengguna selama 30 hari di browser jika opsi dicentang saat login.

---

## Dokumentasi Pengujian (Screenshot)

### 1. Contoh Halaman Salah Login
Menampilkan pesan kesalahan umum (*"Username atau password salah."*) ketika kredensial yang dimasukkan tidak cocok tanpa membocorkan bagian mana yang keliru.

![Contoh Halaman Salah Login](screenshots/salah-login.png)

### 2. Kondisi Keranjang Berisi
Menampilkan daftar produk periferal PC yang ditambahkan ke dalam keranjang beserta perhitungan subtotal, total belanja, diskon belanja, dan total akhir yang harus dibayar.

![Kondisi Keranjang Berisi](screenshots/keranjang.png)

### 3. Kondisi Keranjang Saat Stok Limit
Menampilkan *flash message* peringatan (*"Stok VortexSeries Mono 65% Mechanical Keyboard tidak mencukupi."*) ketika pengguna mencoba menambah jumlah barang melebihi batas stok yang tersedia.

![Kondisi Keranjang Saat Stok Limit](screenshots/stok-limit.png)

### 4. Cookie `PHPSESSID` di DevTools
Menampilkan bukti penyimpanan cookie sesi `PHPSESSID` pada tab *Application → Cookies* di browser setelah sesi dimulai.

![Cookie PHPSESSID](screenshots/cookie.png)
