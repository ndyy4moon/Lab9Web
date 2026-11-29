# Lab9Web - PHP Modular

**Nama :** Nadya Nisaqilah Putri Budiman<br>
**NIM :** 312510191<br>
**Mata Kuliah :** Pemrograman Web

## Tujuan Project

Project ini dibuat untuk Praktikum 9 Pemrograman Web tentang PHP modular. Tujuannya adalah memecah program PHP menjadi beberapa file sesuai tanggung jawabnya, yaitu:

- memakai `include`, `require`, dan `require_once` untuk memanggil file lain,
- membuat template header dan footer yang dipakai bersama,
- membuat function dan memindahkannya ke file helper,
- membuat routing sederhana lewat `index.php?page=...` dengan whitelist rute,
- merapikan aplikasi CRUD dari praktikum sebelumnya ke struktur folder modular.

## Kebutuhan Perangkat

- XAMPP (Apache, PHP, MySQL/MariaDB)
- Browser (Chrome, Edge, dll.)
- Text editor (Visual Studio Code)
- phpMyAdmin untuk mengelola database

## Cara Menjalankan Aplikasi

1. Simpan folder project di `D:\xampp\htdocs\Lab9_php_modular`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buat database di phpMyAdmin, lalu sesuaikan nama database, user, dan password di `config/database.php`.
4. Buka browser dan akses:
   ```
   http://localhost/Lab9_php_modular/index.php
   ```
5. Pindah halaman lewat menu navigasi atau dengan mengganti parameter `page` di URL.

## Struktur Direktori

```
Lab9_php_modular/
├── index.php              # router / pintu masuk aplikasi
├── config/
│   └── database.php       # koneksi database
├── views/
│   ├── header.php         # awal HTML, judul, navigasi
│   ├── footer.php         # penutup halaman
│   ├── dashboard.php
│   └── 404.php
├── helpers/
│   └── functions.php      # kumpulan function bantu
├── modules/
│   └── user/
│       ├── list.php
│       ├── add.php
│       ├── edit.php
│       └── delete.php
├── assets/
│   └── css/
│       └── style.css
└── screenshot/            # dokumentasi hasil praktikum
```

## Daftar Rute

| URL | File yang dimuat | Keterangan |
|---|---|---|
| `index.php` | `views/dashboard.php` | Halaman awal (default) |
| `index.php?page=dashboard` | `views/dashboard.php` | Dashboard |
| `index.php?page=user/list` | `modules/user/list.php` | Daftar pengguna |
| `index.php?page=user/add` | `modules/user/add.php` | Tambah pengguna |
| `index.php?page=user/edit&id=...` | `modules/user/edit.php` | Edit pengguna |
| `index.php?page=user/delete&id=...` | `modules/user/delete.php` | Hapus pengguna |
| Rute lain yang tidak terdaftar | `views/404.php` | Halaman tidak ditemukan (status 404) |

Router hanya memuat file yang ada di daftar rute (whitelist). Nilai `page` dari URL tidak pernah langsung dipakai sebagai path file.

## Langkah Praktikum

### 1. Percobaan include dan require

Membuat `pesan.php` lalu memanggilnya dari `uji-include.php`. Setelah itu nama `pesan.php` diubah sementara untuk melihat bedanya. Dengan `include` muncul warning dan baris berikutnya tetap jalan, sedangkan dengan `require` muncul fatal error dan program langsung berhenti.

![Uji include](screnshot/ujiinclude.png)

![Uji require normal](screnshot/ujirequirenormal.png)

![Uji require error](screnshot/ujirequireerror.png)

### 2. Template Layout

Membuat `header.php` dan `footer.php`, lalu memanggilnya di setiap halaman dengan `require_once`. Semua halaman jadi punya header, navigasi, dan footer yang sama tanpa menyalin kode.

![Template home](screnshot/template_home.png)

![Template about](screnshot/template_about.png)

![Template home setelah dirapikan](screnshot/template_homerapih.png)

### 3. Function

Mencoba function tanpa parameter, dengan parameter, dengan return, serta type declaration dan nilai default.

![Function tanpa parameter](screnshot/fungsitanpaparameter.png)

![Function dengan parameter](screnshot/fungsiparameter.png)

![Function dengan return](screnshot/fungsireturn.png)

![Type declaration dan default](screnshot/fungsitypedefault.png)

Latihan function: konversi Celcius ke Fahrenheit, status nilai, dan total belanja.

![Konversi Celcius](screnshot/fungsikonversicelcius.png)

![Status nilai](screnshot/fungsistatusnilai.png)

![Total belanja](screnshot/fungsitotalbelanja.png)

Semua function dipindahkan ke file helper dan dipanggil dari dua halaman berbeda.

![Helper test](screnshot/helper-test.png)

![Helper dua halaman](screnshot/helper%20dua%20halaman.png)

### 4. Routing Sederhana

Membuat `index.php` sebagai router. Halaman yang dibuka ditentukan oleh parameter `page`.

![Dashboard](screnshot/dashboard.png)

![User list](screnshot/userlist.png)

![User add](screnshot/useradd.png)

![Routing dashboard](screnshot/routing_dashboard.png)

![Routing user list](screnshot/routing_user_list.png)

![Routing tambah data pengguna](screnshot/routing_tambahdatapengguna.png)

![Routing 404](screnshot/routing_404.png)

### 5. Integrasi dengan CRUD Praktikum Sebelumnya

Koneksi database dipindahkan ke `config/database.php`, sedangkan halaman CRUD dipindahkan ke `modules/user/`. Semua halaman diakses lewat router.

![Integrasi CRUD list](screnshot/integrasi_crud_list.png)

![Integrasi CRUD tambah](screnshot/integrasi_crud_tambah.png)

![Integrasi CRUD edit](screnshot/integrasi_crud_edit.png)

![Integrasi CRUD hapus](screnshot/integrasi_crud_hapus.png)

## Latihan Terstruktur

### Latihan 2 - Library Function

Membuat `helpers/functions.php` berisi `formatRupiah()`, `hitungDiskon()`, `validasiEmail()`, dan `ringkasTeks()`, lalu memakainya di halaman Home dan About.

![Helper library](screnshot/J2_helper_library.png)

![Helper di home](screnshot/J2_helper_home.png)

![Helper di about](screnshot/J2_helper_about.png)

![Pengujian helper](screnshot/J2_pengujian_helper.png)

### Latihan 3 - Router Aman

Router dengan lima rute (dashboard, user/list, user/add, user/edit, user/delete) dan halaman 404 untuk rute yang tidak dikenal.

![Router dashboard](screnshot/J3_router_dashboard.png)

![Router user list](screnshot/J3_router_user_list.png)

![Router user add](screnshot/J3_router_user_add.png)

![Router user edit](screnshot/J3_router_user_edit.png)

![Router user delete](screnshot/J3_router_user_delete.png)

![Router 404](screnshot/J3_router_404.png)

![Router parameter kosong](screnshot/J3_router_parameter_kosong.png)

### Latihan 4 - Refactoring CRUD

Aplikasi CRUD dirapikan mengikuti struktur folder modular. Semua operasi tetap berjalan dan semua tautan memakai routing.

![CRUD list](screnshot/J4_CRUD_list.png)

![CRUD add](screnshot/J4_CRUD_add.png)

![CRUD edit](screnshot/J4_CRUD_edit.png)

![CRUD delete](screnshot/J4_CRUD_delete.png)

## Kendala dan Solusi

| Kendala | Solusi |
|---|---|
| Muncul error `Failed opening required` karena path file salah | Memakai `__DIR__` supaya path selalu relatif terhadap lokasi file |
| CSS tidak terbaca setelah file dipindah ke folder lain | Menyesuaikan path link CSS di `header.php` |
| Error `Cannot redeclare function` karena file helper terpanggil dua kali | Mengganti `require` menjadi `require_once` |
| Link navigasi masih mengarah ke file lama | Mengubah semua link menjadi format `index.php?page=...` |