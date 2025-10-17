# 🌀 LaraPress — Instalasi & Konfigurasi Laravel Breeze

Proyek ini menggunakan **Laravel Breeze** sebagai sistem autentikasi dasar dengan dukungan Blade dan Tailwind CSS.  
Dokumen ini memandu Anda melalui proses instalasi, konfigurasi, serta pemahaman struktur yang dihasilkan oleh Breeze.

---

## ⚙️ Bagian 1: Instalasi Laravel Breeze

### 1️⃣ Masuk ke Direktori Proyek
Buka terminal dan masuk ke folder proyek **LaraPress**.

### 2️⃣ Instal Breeze via Composer
Lakukan instalasi paket **Laravel Breeze** untuk menambahkan fitur autentikasi dasar.

<img width="342" height="41" alt="ss4prak4" src="https://github.com/user-attachments/assets/913b729d-67bd-40b6-8fe1-668346836105" />


### 3️⃣ Jalankan Perintah Instalasi Breeze
Setelah instalasi selesai, jalankan proses publikasi file Breeze agar semua komponen (controller, view, dan route) ditambahkan ke dalam proyek.  
Saat proses ini berjalan, pilih opsi berikut:
- Pilih **Blade with Alpine** (opsi nomor 0)  
- Pilih **No** untuk Dark Mode support  
- Pilih **Pest** (opsi nomor 0) sebagai testing framework

<img width="1207" height="346" alt="ss5prak4" src="https://github.com/user-attachments/assets/f3803388-2528-4426-ba33-d00acf57004e" />

### 4️⃣ Instalasi Dependensi Frontend
Breeze menggunakan **Tailwind CSS**, sehingga perlu menginstal dependensi JavaScript agar tampilan dapat dikompilasi dengan benar.

<img width="469" height="233" alt="ss6prak4" src="https://github.com/user-attachments/assets/3a727c5f-708b-4f1b-9ac4-3db925e58d16" />

### 5️⃣ Kompilasi Aset Frontend
Lakukan proses kompilasi untuk menyiapkan file CSS dan JavaScript yang akan digunakan di browser.

<img width="347" height="280" alt="ss7prak4" src="https://github.com/user-attachments/assets/b59654d8-6e82-4322-abcb-39c107910393" />

### 6️⃣ Jalankan Migrasi Database
Migrasi ini menambahkan kolom `remember_token` pada tabel `users` dan membuat tabel `password_reset_tokens` yang dibutuhkan untuk autentikasi.

<img width="1219" height="317" alt="image" src="https://github.com/user-attachments/assets/58c7410f-d5aa-429f-945f-d9d0a3bb05b6" />

### 7️⃣ Jalankan Aplikasi
Setelah semua langkah selesai, jalankan server Laravel dan buka proyek di browser.  
Jika berhasil, akan muncul tautan **“Log in”** dan **“Register”** di pojok kanan atas.  
Cobalah membuat akun baru dan login untuk memastikan sistem autentikasi berfungsi.

<img width="1366" height="768" alt="ss2prak4" src="https://github.com/user-attachments/assets/aea7d407-f338-4f8f-90de-70e65353fd5e" />

---

## 🧩 Bagian 2: Membedah Hasil Instalasi Breeze

Bagian ini bertujuan agar Anda memahami apa saja yang telah ditambahkan oleh Breeze ke dalam proyek.

### 🔹 Rute Baru
Buka file `routes/web.php` dan perhatikan baris pemanggilan `require __DIR__.'/auth.php';`.  
File `routes/auth.php` berisi semua rute yang berhubungan dengan autentikasi seperti login, register, logout, dan reset password.

### 🔹 Controller Baru
Masuk ke folder `app/Http/Controllers/Auth/`.  
Di sini terdapat beberapa controller baru, seperti:
- `AuthenticatedSessionController` untuk menangani proses login dan logout.  
- `RegisteredUserController` untuk registrasi pengguna baru.  
- `PasswordResetLinkController` untuk fitur lupa kata sandi.

Pelajari isi tiap file untuk memahami logika alur autentikasi di Laravel.

### 🔹 View Baru
Lihat folder `resources/views/auth/`.  
Folder ini berisi semua tampilan form autentikasi, termasuk halaman login, register, dan reset password.

---

## 🔐 Bagian 3: Mengamankan Rute CRUD

Gunakan sistem autentikasi Breeze untuk melindungi fitur-fitur CRUD postingan yang sudah dibuat.

1. Buka file `routes/web.php`.  
2. Temukan semua rute yang berkaitan dengan pembuatan, penyimpanan, pengeditan, pembaruan, dan penghapusan postingan.  
3. Bungkus semua rute tersebut di dalam **route group** yang menggunakan `middleware('auth')`.  
   Dengan cara ini, hanya pengguna yang sudah login yang dapat mengakses halaman CRUD.  
4. Setelah itu, logout dari aplikasi lalu coba akses halaman pembuatan postingan secara langsung.  
   Laravel akan otomatis mengarahkan Anda ke halaman login, menandakan proteksi berhasil.

<img width="1366" height="768" alt="image" src="https://github.com/user-attachments/assets/63a1860c-e56b-4117-b3da-232e5a25dfd7" />

---

## 🧠 Uji Coba Keamanan
1. Logout dari akun Anda.  
2. Coba buka URL pembuatan postingan secara langsung di browser.  
3. Jika sistem mengarahkan Anda ke halaman login, artinya fitur middleware autentikasi sudah berfungsi dengan benar.

---

## 📚 Kesimpulan
Setelah mengikuti seluruh langkah:
- **Laravel Breeze** telah berhasil diinstal dan dikonfigurasi.  
- Proyek **LaraPress** kini memiliki sistem autentikasi lengkap (login, register, logout).  
- Semua fitur CRUD postingan kini dilindungi oleh autentikasi pengguna.

---
Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
