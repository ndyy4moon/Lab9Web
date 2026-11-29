
# PRAKTIKUM 9 – PHP MODULAR
## Modularisasi Program, Function, Template, dan Routing

## A. Identitas dan Capaian Praktikum

Praktikum 9 membahas PHP Modular, yaitu teknik memisahkan program menjadi beberapa file berdasarkan fungsi dan tanggung jawabnya. Materi praktikum meliputi penggunaan include dan require, pembuatan template, function, helper, struktur direktori, routing, serta integrasi aplikasi CRUD dari praktikum sebelumnya.

### Tujuan Praktikum
1. Menjelaskan pengertian, tujuan, dan manfaat modularisasi program.
2. Membedakan penggunaan include, require, include_once, dan require_once.
3. Membuat template halaman web yang digunakan bersama oleh beberapa halaman.
4. Membuat dan menggunakan function PHP dengan parameter dan nilai kembalian.
5. Menyusun struktur direktori aplikasi PHP secara modular.
6. Menerapkan routing berdasarkan parameter URL dengan validasi halaman.
7. Mengintegrasikan modularisasi dan routing ke aplikasi database dari praktikum sebelumnya.

### Tools yang Digunakan
- Visual Studio Code
- XAMPP
- PHP
- MySQL
- Web Browser
- Git dan GitHub

---

## B. Pengantar Modularisasi Program

Modularisasi adalah teknik membagi program menjadi bagian-bagian yang lebih kecil berdasarkan fungsi atau tanggung jawabnya. Dengan modularisasi, kode program menjadi lebih terstruktur, mudah dipahami, digunakan kembali, dan dikembangkan.

### Manfaat Modularisasi
1. Mengurangi penulisan kode yang berulang.
2. Mempermudah pemeliharaan program.
3. Mempermudah pencarian kesalahan.
4. Membuat struktur kode lebih terorganisir.
5. Mempermudah pengembangan aplikasi.

---

## C. Konsep Dasar Pemanggilan File PHP

PHP menyediakan include dan require untuk memanggil serta menjalankan file PHP lain.

### 1. Pengujian Include

Include digunakan untuk memasukkan file PHP lain ke dalam program. Jika file tidak ditemukan, PHP memberikan peringatan tetapi eksekusi program umumnya tetap berlanjut.

![Uji Include](Lab9_php_modular/screenshot/uji-include.png)

### 2. Pengujian Require Normal

Require digunakan untuk memanggil file yang wajib tersedia. Jika file ditemukan, program berjalan sebagaimana mestinya.

![Require Normal](Lab9_php_modular/screenshot/uji-require%20normal.png)

### 3. Pengujian Require Error

Jika file yang dipanggil menggunakan require tidak ditemukan, PHP menghasilkan error fatal dan menghentikan eksekusi program.

![Require Error](Lab9_php_modular/screenshot/uji-require%20error.png)

### Perbedaan Include dan Require

| Perintah | Jika file tidak ditemukan |
|---|---|
| include | Menghasilkan warning, program umumnya tetap berjalan |
| require | Menghasilkan fatal error, program berhenti |
| include_once | File hanya dimuat satu kali |
| require_once | File wajib dimuat dan hanya dipanggil satu kali |

---

## D. Membuat Template Layout dengan PHP

Template merupakan bagian antarmuka yang digunakan bersama oleh beberapa halaman. Template terdiri dari header, navigasi, dan footer, sedangkan konten utama dibuat pada file masing-masing halaman.

### 1. Template Home

![Template Home](Lab9_php_modular/screenshot/template_home.png)

### 2. Template Home Rapi

![Template Home Rapi](Lab9_php_modular/screenshot/template_home%20rapih.png)

### 3. Template About

![Template About](Lab9_php_modular/screenshot/template_about.png)

### Analisis Hasil

**1. Bagian mana yang digunakan bersama oleh semua halaman?**

Bagian yang digunakan bersama adalah header, navigasi, footer, dan struktur layout. Bagian tersebut dipanggil melalui file template agar tidak perlu ditulis berulang pada setiap halaman.

**2. Apa yang terjadi jika teks navigasi diubah pada header.php?**

Perubahan teks navigasi pada header.php akan memengaruhi seluruh halaman yang menggunakan file tersebut sehingga pembaruan dapat dilakukan dari satu file.

**3. Mengapa konten halaman tidak diletakkan seluruhnya di header.php?**

Karena header.php berisi bagian tampilan yang digunakan bersama, sedangkan konten utama setiap halaman berbeda sehingga harus diletakkan pada file masing-masing.

**4. Apa manfaat menggunakan require_once dibanding menyalin kode header ke setiap halaman?**

require_once mencegah file dimuat berulang kali, mengurangi penulisan kode yang sama, dan mempermudah pengelolaan tampilan aplikasi.

---

## E. Function pada PHP

Function merupakan blok kode yang diberi nama dan dapat dipanggil ketika dibutuhkan. Function digunakan untuk mengurangi pengulangan kode dan memisahkan proses tertentu agar program lebih terstruktur.

### 1. Function Tanpa Parameter

Function tanpa parameter merupakan function yang tidak menerima nilai dari luar ketika dipanggil.

![Fungsi Tanpa Parameter](Lab9_php_modular/screenshot/fungsi%20tanpa%20parameter.png)

### 2. Function dengan Parameter

Parameter digunakan untuk menerima nilai yang dikirim ketika function dipanggil sehingga function dapat digunakan dengan nilai yang berbeda.

![Fungsi Parameter](Lab9_php_modular/screenshot/fungsi%20parameter.png)

### 3. Function dengan Return

Return digunakan untuk mengembalikan nilai dari function kepada bagian program yang memanggilnya.

![Fungsi Return](Lab9_php_modular/screenshot/fungsi%20return.png)

### 4. Type Declaration dan Nilai Default

Type declaration digunakan untuk menentukan tipe data parameter atau nilai kembalian. Nilai default digunakan ketika argumen tidak diberikan saat function dipanggil.

![Fungsi Type Default](Lab9_php_modular/screenshot/fungsi%20type%20default.png)

### 5. Function Konversi Celcius

Function konversi digunakan untuk mengubah suhu dari Celcius ke Fahrenheit menggunakan rumus konversi.

![Fungsi Konversi Celcius](Lab9_php_modular/screenshot/fungsi%20konversi%20celcius.png)

### 6. Function Status Nilai

Function status nilai digunakan untuk menentukan predikat berdasarkan nilai yang diperoleh.

![Fungsi Status Nilai](Lab9_php_modular/screenshot/fungsi%20status%20nilai.png)

### 7. Function Total Belanja

Function total belanja digunakan untuk menghitung total harga berdasarkan harga barang dan jumlah pembelian.

![Fungsi Total Belanja](Lab9_php_modular/screenshot/fungsi%20total%20belanja.png)

### 8. Helper Test

Helper merupakan file yang berisi function umum agar dapat digunakan kembali pada halaman yang berbeda.

![Helper Test](Lab9_php_modular/screenshot/helper-test.png)

### 9. Helper Dua Halaman

Function yang telah dibuat dapat dipanggil pada beberapa halaman tanpa perlu menulis ulang kode function tersebut.

![Helper Dua Halaman](Lab9_php_modular/screenshot/helper%20dua%20halaman.png)

---

## F. Menata Struktur Direktori Aplikasi

Struktur direktori digunakan untuk mengelompokkan file berdasarkan fungsi dan tanggung jawabnya.

Struktur acuan dari modul:

    project/
    ├── index.php
    ├── config/
    │   └── database.php
    ├── views/
    │   ├── header.php
    │   ├── footer.php
    │   └── dashboard.php
    ├── helpers/
    │   └── functions.php
    ├── modules/
    │   ├── user/
    │   │   ├── list.php
    │   │   ├── add.php
    │   │   ├── edit.php
    │   │   └── delete.php
    │   └── auth/
    │       ├── login.php
    │       └── logout.php
    └── assets/
        ├── css/
        └── js/

### Keterangan Direktori
- index.php: titik masuk aplikasi dan pengatur routing.
- config/: menyimpan konfigurasi aplikasi dan database.
- views/: menyimpan template dan komponen tampilan.
- helpers/: menyimpan function umum.
- modules/: menyimpan fitur aplikasi.
- assets/: menyimpan file CSS, JavaScript, dan gambar.

---

## G. Routing Sederhana dengan Parameter URL

Routing digunakan untuk menentukan halaman yang akan ditampilkan berdasarkan parameter URL. Pada praktikum ini, index.php digunakan sebagai pintu masuk aplikasi dan parameter page digunakan untuk menentukan halaman.

### 1. Routing Dashboard

![Routing Dashboard](Lab9_php_modular/screenshot/routing_dashboard.png)

### 2. Routing User List

![Routing User List](Lab9_php_modular/screenshot/routing_user_list.png)

### 3. Routing Tambah Data Pengguna

![Routing Tambah Data Pengguna](Lab9_php_modular/screenshot/routing_tambah%20data%20pengguna.png)

### 4. Routing 404

![Routing 404](Lab9_php_modular/screenshot/routing_404.png)

### Pengujian Router

Router diuji menggunakan berbagai parameter halaman untuk memastikan halaman yang valid dapat diakses dan halaman yang tidak tersedia menghasilkan 404.

#### Router Dashboard

![Router Dashboard](Lab9_php_modular/screenshot/J3_router_dashboard.png)

#### Router User List

![Router User List](Lab9_php_modular/screenshot/J3_router_user_list.png)

#### Router User Add

![Router User Add](Lab9_php_modular/screenshot/J3_router_user_add.png)

#### Router User Edit

![Router User Edit](Lab9_php_modular/screenshot/J3_router_user_edit.png)

#### Router User Delete

![Router User Delete](Lab9_php_modular/screenshot/J3_router_user_delete.png)

#### Router Parameter Kosong

![Router Parameter Kosong](Lab9_php_modular/screenshot/J3_router_parameter_kosong.png)

#### Router 404

![Router 404](Lab9_php_modular/screenshot/J3_router_404.png)

### Daftar Routing

| Halaman | Parameter |
|---|---|
| Dashboard | `page=dashboard` |
| Daftar Pengguna | `page=user/list` |
| Tambah Pengguna | `page=user/add` |
| Edit Pengguna | `page=user/edit` |
| Hapus Pengguna | `page=user/delete` |
| Halaman Tidak Ditemukan | 404 |

---

## H. URL Lebih Ringkas dengan .htaccess (Opsional)

.htaccess digunakan untuk mengatur URL rewrite pada Apache sehingga URL dapat menjadi lebih ringkas tanpa menampilkan index.php?page=.

Contoh aturan rewrite:

    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.+)$ index.php?page=$1 [QSA,L]

Dengan aturan tersebut, URL seperti:

    http://localhost/project/user/list

dapat diteruskan ke router index.php dengan parameter page=user/list.

Penggunaan .htaccess memerlukan mod_rewrite aktif dan konfigurasi Apache yang mengizinkan penggunaan .htaccess.

---

## I. Integrasi dengan Aplikasi Database Praktikum Sebelumnya

Integrasi dilakukan dengan menerapkan modularisasi pada aplikasi CRUD dari praktikum sebelumnya. File koneksi database, template, helper, dan modul CRUD dipisahkan sesuai tanggung jawabnya.

### Tahapan Integrasi
1. Menyalin project CRUD praktikum sebelumnya sebagai project baru.
2. Membuat direktori config, views, helpers, modules, dan assets.
3. Memindahkan konfigurasi database ke config.
4. Memindahkan header, navigasi, dan footer ke views.
5. Memindahkan function umum ke helpers.
6. Mengelompokkan halaman CRUD ke modules.
7. Membuat index.php sebagai router.
8. Mengubah tautan halaman agar menggunakan parameter routing.
9. Menguji seluruh fitur CRUD.

### 1. Integrasi CRUD List

Menampilkan seluruh data yang tersedia pada database.

![Integrasi CRUD List](Lab9_php_modular/screenshot/integrasi_crud_list.png)

### 2. Integrasi CRUD Tambah

Menambahkan data baru ke dalam database.

![Integrasi CRUD Tambah](Lab9_php_modular/screenshot/integrasi_crud_tambah.png)

### 3. Integrasi CRUD Edit

Mengubah data yang telah tersedia di database.

![Integrasi CRUD Edit](Lab9_php_modular/screenshot/integrasi_crud_edit.png)

### 4. Integrasi CRUD Hapus

Menghapus data dari database.

![Integrasi CRUD Hapus](Lab9_php_modular/screenshot/integrasi_crud_hapus.png)

---

## J. Latihan Terstruktur

### Latihan 1 – Template Multi-Halaman

Membuat aplikasi dengan halaman Home, About, dan halaman lainnya menggunakan header dan footer yang sama.

Kriteria:
- Header dan footer tidak ditulis berulang.
- Navigasi berfungsi.
- Tampilan halaman konsisten.
- Konten setiap halaman berbeda.

Dokumentasi:

![Template Home](Lab9_php_modular/screenshot/template_home.png)

![Template About](Lab9_php_modular/screenshot/template_about.png)

### Latihan 2 – Library Function

Membuat helper function yang dapat digunakan kembali pada minimal dua halaman.

Function yang dipelajari:
- Function tanpa parameter.
- Function dengan parameter.
- Function dengan return.
- Function dengan type declaration.
- Function dengan nilai default.
- Function konversi Celcius.
- Function status nilai.
- Function total belanja.

Dokumentasi:

![Helper Home](Lab9_php_modular/screenshot/J2_helper_home.png)

![Helper About](Lab9_php_modular/screenshot/J2_helper_about.png)

![Helper Library](Lab9_php_modular/screenshot/J2_helper_library.png)

![Pengujian Helper](Lab9_php_modular/screenshot/J2_pengujian_helper.png)

### Latihan 3 – Router Aman

Membuat routing dengan minimal lima rute, halaman 404, serta validasi halaman menggunakan whitelist.

Kriteria:
- Rute valid dapat diakses.
- Rute tidak dikenal menghasilkan halaman 404.
- Parameter URL divalidasi.
- Input URL tidak langsung digunakan sebagai path file.

Dokumentasi:

![Router Dashboard](Lab9_php_modular/screenshot/J3_router_dashboard.png)

![Router User List](Lab9_php_modular/screenshot/J3_router_user_list.png)

![Router User Add](Lab9_php_modular/screenshot/J3_router_user_add.png)

![Router User Edit](Lab9_php_modular/screenshot/J3_router_user_edit.png)

![Router User Delete](Lab9_php_modular/screenshot/J3_router_user_delete.png)

![Router 404](Lab9_php_modular/screenshot/J3_router_404.png)

### Latihan 4 – Refactoring CRUD

Melakukan refactoring aplikasi CRUD praktikum sebelumnya menggunakan struktur modular.

Kriteria:
- Operasi CRUD tetap berjalan.
- Template digunakan bersama.
- Koneksi database dikelola pada satu file.
- Tautan antarhalaman menggunakan routing.
- Struktur file lebih terorganisir.

Dokumentasi:

![CRUD List](Lab9_php_modular/screenshot/J4_CRUD_list.png)

![CRUD Add](Lab9_php_modular/screenshot/J4_CRUD_add.png)

![CRUD Edit](Lab9_php_modular/screenshot/J4_CRUD_edit.png)

![CRUD Delete](Lab9_php_modular/screenshot/J4_CRUD_delete.png)

---

## K. Debugging dan Permasalahan Umum

| Kendala | Penyebab | Solusi |
|---|---|---|
| Failed opening required | Path file salah atau file tidak tersedia | Memeriksa struktur folder dan menggunakan __DIR__ |
| Function already declared | File function dimuat lebih dari satu kali | Menggunakan require_once |
| CSS tidak tampil | Path CSS tidak sesuai | Memeriksa lokasi dan URL CSS |
| Halaman 404 dari router | Parameter tidak terdaftar | Memeriksa daftar route dan parameter URL |
| URL rewrite tidak bekerja | mod_rewrite belum aktif | Memeriksa konfigurasi Apache |
| Konten tampil ganda | Header atau footer dipanggil berulang | Mengatur pemanggilan template dengan benar |
| Data CRUD tidak muncul | Koneksi atau query database bermasalah | Memeriksa konfigurasi database dan query |

---

## L. Pertanyaan Pemahaman

### 1. Jelaskan pengertian modularisasi program dan minimal tiga manfaatnya.

Modularisasi program merupakan teknik membagi kode program menjadi beberapa bagian berdasarkan fungsi dan tanggung jawabnya. Manfaat modularisasi yaitu mengurangi kode berulang, mempermudah pemeliharaan, mempermudah pencarian error, serta membuat program lebih terstruktur.

### 2. Apa perbedaan include dan require ketika file yang dipanggil tidak ditemukan?

Include akan menghasilkan warning tetapi program umumnya tetap melanjutkan eksekusi. Require akan menghasilkan fatal error sehingga program berhenti ketika file yang dibutuhkan tidak ditemukan.

### 3. Mengapa require_once sesuai digunakan untuk memuat konfigurasi database?

Require_once memastikan file konfigurasi database dimuat satu kali saja. Hal ini mencegah pemanggilan berulang dan menghindari deklarasi variabel atau fungsi yang sama secara berulang.

### 4. Jelaskan perbedaan parameter, argumen, dan nilai return pada function.

Parameter adalah variabel yang ditentukan pada deklarasi function. Argumen adalah nilai yang diberikan ketika function dipanggil. Return merupakan nilai yang dikembalikan oleh function kepada bagian program yang memanggilnya.

### 5. Mengapa header dan footer sebaiknya dipisahkan dari konten halaman?

Header dan footer merupakan bagian tampilan yang digunakan bersama oleh beberapa halaman. Dengan memisahkannya, perubahan tampilan dapat dilakukan pada satu file tanpa perlu mengubah semua halaman. Konten utama tetap dipisahkan karena setiap halaman memiliki isi yang berbeda.

### 6. Apa fungsi index.php pada pola routing yang dipraktikkan?

Index.php berfungsi sebagai pintu masuk utama aplikasi sekaligus router yang membaca parameter URL, menentukan halaman yang diminta, memvalidasi route, dan memanggil file halaman yang sesuai.

### 7. Mengapa router sebaiknya menggunakan whitelist rute?

Whitelist digunakan untuk membatasi halaman yang boleh diakses. Dengan demikian, router hanya memanggil file yang telah ditentukan sehingga lebih aman dan mencegah akses ke file yang tidak seharusnya.

### 8. Apa risiko jika input page langsung digabungkan menjadi path file yang di-require?

Cara tersebut berisiko menyebabkan path traversal atau pemanggilan file yang tidak diizinkan. Pengguna dapat memanipulasi parameter URL untuk mencoba mengakses file lain. Oleh karena itu, routing harus menggunakan whitelist.

### 9. Apa fungsi aturan RewriteCond dan RewriteRule pada .htaccess?

RewriteCond digunakan untuk menentukan kondisi sebelum aturan rewrite dijalankan, misalnya memastikan URL bukan file atau direktori yang sudah tersedia. RewriteRule digunakan untuk mengubah atau meneruskan URL ke tujuan tertentu, seperti index.php dengan parameter routing.

### 10. Sebutkan bagian aplikasi CRUD yang paling tepat dipindahkan ke config, views, helpers, dan modules.

- config: konfigurasi koneksi database.
- views: header, footer, dashboard, dan komponen tampilan.
- helpers: function umum, validasi, dan format data.
- modules: fitur CRUD seperti list, add, edit, dan delete.

---

## M. Ketentuan Laporan Praktikum

1. Membuat repository baru dengan nama Lab9Web.
2. Mengerjakan seluruh latihan secara berurutan.
3. Menyertakan screenshot struktur direktori, template, function, routing, dan pengujian CRUD.
4. Membuat README.md berisi tujuan project, kebutuhan perangkat, cara menjalankan aplikasi, struktur direktori, daftar rute, dan langkah praktikum.
5. Menuliskan kendala dan cara mengatasinya.
6. Melakukan commit hasil pekerjaan pada repository GitHub.
7. Mengirim URL repository melalui e-learning sesuai instruksi dosen.

---

## N. Rubrik Penilaian

| Aspek | Indikator | Bobot |
|---|---|---|
| Modularisasi Template | Header, footer, dan layout digunakan bersama | 20% |
| Penggunaan Function | Function memiliki parameter/return yang tepat dan digunakan ulang | 15% |
| Struktur Direktori | File dikelompokkan sesuai tanggung jawab | 15% |
| Routing | Router berjalan, whitelist diterapkan, dan halaman 404 tersedia | 20% |
| Integrasi CRUD | Fitur database tetap berjalan melalui struktur modular | 20% |
| Dokumentasi | README, screenshot, dan repository tersusun baik | 10% |
| **Total** | | **100%** |

---

## Kesimpulan

Praktikum 9 membahas modularisasi program PHP dengan memisahkan kode ke dalam file-file berdasarkan fungsi dan tanggung jawabnya. Penggunaan include dan require membantu memanggil file lain, template digunakan untuk menyatukan tampilan, function dan helper mengurangi penulisan kode berulang, routing mengatur akses halaman berdasarkan parameter URL, serta integrasi CRUD memungkinkan aplikasi database sebelumnya dikembangkan menjadi struktur modular.

Dengan menerapkan modularisasi, program menjadi lebih terstruktur, mudah dipahami, mudah diperbaiki, dan lebih mudah dikembangkan.

---

## Identitas Mahasiswa

Nama: Nadya Nisaqilah Putri Budiman

NIM: 312510191

Mata Kuliah: Pemrograman Web

Praktikum: 9 – PHP Modular
