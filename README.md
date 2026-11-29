
# PRAKTIKUM 9 – PHP MODULAR
### Modularisasi Program, Function, Template, dan Routing

---

## A. IDENTITAS MAHASISWA

- **Nama:** Anggun Kusuma Wardani
- **NIM:** [312510045]
- **Kelas:** [I253A]
- **Mata Kuliah:** Pemrograman Web
- **Dosen Pengampu:** [Agung Nugroho, S.Kom., M.Kom., S.Kom., M. Kom]
- **Praktikum:** 9 – PHP Modular

---

## B. TUJUAN PRAKTIKUM

Tujuan dari pelaksanaan Praktikum 9 adalah:

1. Memahami pengertian, tujuan, dan manfaat modularisasi program.
2. Membedakan penggunaan `include`, `require`, `include_once`, dan `require_once`.
3. Membuat template halaman web yang digunakan bersama oleh beberapa halaman.
4. Membuat dan menggunakan function PHP dengan parameter dan nilai kembalian.
5. Menyusun struktur direktori aplikasi PHP secara modular.
6. Menerapkan routing berdasarkan parameter URL dengan validasi halaman.
7. Mengintegrasikan modularisasi dan routing ke aplikasi database.
8. Memahami pengelolaan data menggunakan operasi CRUD.
9. Menerapkan pembatasan akses menggunakan session.
10. Menggunakan URL Rewrite untuk membuat alamat halaman lebih sederhana.

---

## C. DASAR TEORI

### 1. Modularisasi Program

Modularisasi merupakan teknik membagi program menjadi beberapa bagian kecil berdasarkan fungsi dan tanggung jawab masing-masing. Dalam PHP, modularisasi dilakukan dengan memisahkan kode ke dalam beberapa file agar program lebih terstruktur.

Manfaat modularisasi antara lain mempermudah pemeliharaan program, mengurangi pengulangan kode, mempermudah pengembangan aplikasi, serta membuat kode lebih mudah dipahami.

### 2. Include dan Require

`include` dan `require` merupakan perintah PHP yang digunakan untuk memasukkan file lain ke dalam program.

Perbedaannya terletak pada penanganan ketika file yang dipanggil tidak ditemukan. `include` menghasilkan peringatan atau warning, tetapi proses program umumnya tetap dilanjutkan. Sedangkan `require` menghasilkan error fatal sehingga proses program dihentikan.

### 3. Include_once dan Require_once

`include_once` dan `require_once` merupakan pengembangan dari perintah include dan require yang memastikan sebuah file hanya dimuat satu kali.

Penggunaan keduanya dapat membantu mencegah pemanggilan file berulang yang menyebabkan deklarasi function atau variabel menjadi ganda.

### 4. Function PHP

Function merupakan kumpulan perintah yang dibuat untuk menjalankan tugas tertentu dan dapat dipanggil kembali ketika diperlukan.

Function dapat menggunakan parameter sebagai masukan dan `return` untuk mengembalikan hasil proses. Dengan adanya function, kode dapat digunakan kembali tanpa harus menuliskan perintah yang sama secara berulang.

### 5. Template Header dan Footer

Template merupakan bagian halaman yang digunakan bersama oleh beberapa halaman aplikasi. Header biasanya berisi struktur awal HTML, judul, dan navigasi, sedangkan footer berisi bagian penutup halaman.

Pemisahan header dan footer membantu menjaga tampilan halaman agar tetap konsisten serta mempermudah perubahan desain.

### 6. Routing

Routing merupakan mekanisme untuk menentukan halaman yang akan ditampilkan berdasarkan alamat URL atau parameter tertentu.

Pada praktikum ini, routing dilakukan melalui file `index.php` dengan menggunakan parameter `page`. Parameter tersebut diperiksa berdasarkan daftar rute yang telah ditentukan sebelum file halaman dipanggil.

### 7. Database

Database merupakan kumpulan data yang disimpan secara terstruktur sehingga dapat dikelola, diakses, dan diperbarui dengan mudah.

Pada aplikasi Lab9Web, database digunakan untuk menyimpan informasi pengguna melalui tabel `users`.

### 8. PDO

PDO (PHP Data Objects) merupakan antarmuka PHP untuk mengakses database. PDO menyediakan metode untuk membuat koneksi, menyiapkan perintah SQL, dan menjalankan operasi database.

Pada praktikum ini PDO digunakan untuk menghubungkan aplikasi PHP dengan database MySQL.

### 9. CRUD

CRUD merupakan empat operasi utama dalam pengelolaan data, yaitu:

- **Create:** Menambahkan data baru ke dalam database.
- **Read:** Menampilkan data yang tersimpan dalam database.
- **Update:** Mengubah data yang sudah tersimpan.
- **Delete:** Menghapus data dari database.

### 10. Session

Session merupakan mekanisme PHP untuk menyimpan informasi pengguna selama sesi berlangsung. Pada praktikum ini session digunakan untuk menyimpan status login dan membatasi akses ke halaman tertentu.

### 11. URL Rewrite

URL Rewrite merupakan teknik untuk mengubah alamat URL menjadi lebih sederhana menggunakan konfigurasi `.htaccess`.

Pada praktikum ini URL Rewrite digunakan agar halaman dapat diakses melalui alamat seperti `/dashboard` tanpa harus menuliskan `index.php?page=dashboard`.

---

## D. PERANGKAT YANG DIGUNAKAN

1. Laptop atau komputer.
2. Visual Studio Code sebagai text editor.
3. XAMPP sebagai web server dan database server.
4. PHP sebagai bahasa pemrograman server-side.
5. MySQL sebagai sistem pengelola database.
6. phpMyAdmin untuk mengelola database.
7. Browser untuk menjalankan dan menguji aplikasi.
8. Git dan GitHub untuk menyimpan hasil praktikum.

---

## E. STRUKTUR FOLDER PROJECT

Berikut struktur direktori project Lab9Web yang digunakan untuk mengelompokkan file berdasarkan fungsi masing-masing.

```text
Lab9Web/
│
├── config/
│   ├── config.php
│   └── database.php
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── pages/
│   ├── dashboard.php
│   ├── users.php
│   ├── create.php
│   ├── edit.php
│   ├── delete.php
│   ├── login.php
│   ├── logout.php
│   └── 404.php
│
├── latihan2/
│   ├─ helpers/
│   │  ├─ halaman1.php
│   │  ├─ halaman2.php
│
├── latihan4/
│   ├─ assets
│   │  ├─ style.css
│   ├─ config
│   │  ├─ database.php
│   ├─ helpers
│   │  ├─ functions.php
│   ├─ includes
│   │  ├─ footer.php
│   │  ├─ header.php
│   ├─ modules
│   │  ├─ user
│   │    ├─ add.php
│   │    ├─ delete.php
│   │    ├─ edit.php
│   │    ├─ list.php
│   ├─ pages
│   │  ├─ 404.php
│   │  ├─ dashboard.php
│   ├─ index.php
│
├── Screenshot/
│   ├── 01.png
│   ├── 02.png
│   ├── 03.png
│   ├── 04.png
│   ├── 05.png
│   ├── 06.png
│   ├── 07.png
│   ├── 08.png
│   ├── 09.png
│   ├── 10.png
│   ├── 11.png
│   ├── 12.png
│   ├── 13.png
│   ├── 14.png
│   ├── 15.png
│   ├── 16.png
│   ├── 17.png
│   ├── 18.1.png
│   ├── 18.2.png
│   ├── 19.png
│   ├── 20.png
│   ├── 21.1.png
│   ├── 21.2.png
│   ├── 22.png
│   ├── 23.png
│   ├── 24.png
│   ├── 25.png
│   ├── 26.png
│   ├── 27.png
│   ├── 28.png
│   ├── 29.png
│   └── 30.png
│
├── helpers.php
├── index.php
├── test_function.php
├── test_database.php
├── fungsi.php
├── index.php
├── konversi.php
├── pesan.php
├── status_nilai.php
├── total_belanja.php
├── uji-include.php
├── .htaccess
└── README.md
```

### Keterangan Struktur Folder

- **config/** digunakan untuk menyimpan konfigurasi aplikasi, termasuk koneksi database.
- **includes/** digunakan untuk menyimpan template header dan footer aplikasi utama.
- **pages/** berisi halaman Dashboard, Data User, Tambah, Edit, Delete, Login, Logout, dan 404.
- **Screenshot/** digunakan untuk menyimpan bukti hasil pengerjaan praktikum.
- **helpers.php** berisi function umum yang dapat digunakan kembali oleh beberapa halaman.
- **index.php** merupakan file utama yang mengatur routing aplikasi.
- **test_function.php** digunakan untuk menguji function PHP.
- **test_database.php** digunakan untuk menguji koneksi database.
- **.htaccess** digunakan untuk mengatur URL Rewrite.

---

## F. LANGKAH KERJA PRAKTIKUM

### 1. Persiapan XAMPP

Menjalankan aplikasi XAMPP, kemudian mengaktifkan Apache dan MySQL agar web server dan database server dapat digunakan.

### 2. Membuat Folder Project

Membuat folder `Lab9Web` di dalam direktori `htdocs` XAMPP.

Lokasi folder:

```text
C:\xampp\htdocs\Lab9Web
```

Project dapat diakses melalui browser menggunakan alamat:

```text
http://localhost/Lab9Web/
```

### 3. Membuat File Include dan Require

Membuat file yang berisi pesan sederhana, kemudian membuat file pengujian untuk memanggil file tersebut menggunakan perintah `include`.

Latihan ini bertujuan memahami cara PHP memanggil dan menggunakan isi file lainnya.

### 4. Membuat Function PHP

Membuat beberapa function yang memiliki tugas berbeda, seperti menampilkan pesan, menyapa pengguna, menghitung luas persegi, melakukan konversi suhu, menentukan status nilai, dan menghitung total belanja.

Setiap function dibuat agar proses tertentu dapat digunakan kembali.

### 5. Membuat Template Header dan Footer

Membuat file `header.php` dan `footer.php` yang digunakan sebagai template bersama.

Selanjutnya membuat halaman Home, About, dan Kontak yang memanggil kedua file tersebut menggunakan `require_once`.

Dengan demikian, ketiga halaman memiliki tampilan yang konsisten tanpa harus menuliskan ulang struktur header dan footer.

### 6. Membuat File Helpers

Membuat file `helpers.php` untuk menyimpan function umum yang dapat digunakan oleh beberapa halaman aplikasi.

Function yang digunakan antara lain:

- `konversiCelciusKeFahrenheit()`
- `tentukanStatusNilai()`
- `hitungTotal()`
- `setFlashMessage()`
- `showFlashMessage()`

File helpers digunakan agar function tidak perlu ditulis berulang kali pada setiap halaman.

### 7. Membuat Koneksi Database

Membuat folder `config` dan file `database.php` untuk mengatur koneksi PHP dengan database MySQL.

Database yang digunakan adalah `db_lab9web`, dengan tabel `users` yang memiliki kolom `id`, `nama`, `email`, dan `created_at`.

Koneksi dilakukan menggunakan PDO agar halaman aplikasi dapat menjalankan proses pengelolaan data.

### 8. Membuat Template Aplikasi Utama

Membuat folder `includes` yang berisi `header.php` dan `footer.php`.

Header digunakan untuk menampilkan bagian atas aplikasi dan navigasi, sedangkan footer digunakan untuk menampilkan bagian penutup halaman.

Seluruh halaman utama menggunakan template tersebut agar tampilan aplikasi tetap konsisten.

### 9. Membuat Routing

Membuat file `index.php` sebagai router utama aplikasi.

Routing menggunakan parameter `page` yang disimpan dalam array `$routes`. Setiap nilai parameter akan diperiksa terlebih dahulu sebelum file halaman dipanggil.

Jika halaman tidak terdaftar, sistem akan menampilkan halaman 404.

### 10. Menampilkan Data User (Read)

Membuat file `users.php` untuk menampilkan seluruh data pengguna dari tabel `users`.

Pengambilan data dilakukan menggunakan perintah SQL `SELECT`, kemudian hasilnya ditampilkan dalam bentuk tabel yang berisi ID, nama, email, tanggal dibuat, serta tombol Edit dan Delete.

### 11. Menambahkan Data User (Create)

Membuat file `create.php` yang berisi formulir untuk menambahkan pengguna baru.

Formulir terdiri dari nama dan email. Data yang dimasukkan akan diperiksa terlebih dahulu, kemudian disimpan ke database menggunakan perintah SQL `INSERT`.

### 12. Mengubah Data User (Update)

Membuat file `edit.php` untuk mengubah data pengguna berdasarkan ID.

Sistem mengambil data pengguna dari database, menampilkannya pada formulir, kemudian menyimpan perubahan menggunakan perintah SQL `UPDATE`.

### 13. Menghapus Data User (Delete)

Membuat file `delete.php` untuk menghapus data pengguna berdasarkan ID.

Proses penghapusan menggunakan perintah SQL `DELETE`. Setelah proses selesai, pengguna diarahkan kembali ke halaman Data User.

### 14. Membuat Flash Message

Menerapkan flash message menggunakan function `setFlashMessage()` dan `showFlashMessage()`.

Flash message digunakan untuk memberikan pemberitahuan setelah proses CRUD, baik ketika data berhasil maupun ketika proses mengalami kegagalan.

### 15. Membuat Login dan Logout

Membuat file `login.php` dan `logout.php`.

Login digunakan untuk memeriksa username dan password. Jika data sesuai, sistem menyimpan status login melalui session.

Logout digunakan untuk mengakhiri session sehingga pengguna harus melakukan login kembali untuk mengakses halaman yang dilindungi.

### 16. Membuat Active Navigation

Menerapkan active navigation untuk memberikan penanda pada menu yang sedang dibuka.

Sistem memeriksa parameter halaman dan memberikan class CSS `active` pada menu yang sesuai.

### 17. Menerapkan URL Rewrite

Membuat file `.htaccess` pada root project untuk mengatur URL Rewrite.

Konfigurasi digunakan untuk mengubah URL seperti:

```text
http://localhost/Lab9Web/index.php?page=dashboard
```

Menjadi:

```text
http://localhost/Lab9Web/dashboard
```

Pengaturan ini membutuhkan modul `mod_rewrite` aktif dan `AllowOverride` yang sesuai pada Apache.

---

## G. LATIHAN TERSTRUKTUR

### 1. Latihan 1 – Template Multi-Halaman

Pada latihan pertama, dibuat aplikasi sederhana yang memiliki tiga halaman, yaitu Home, Profil, dan Kontak. Ketiganya harus menggunakan header dan footer yang sama agar tidak terjadi pengulangan kode.

**Pengerjaan:**

Membuat file `header.php` yang berisi struktur awal HTML, judul aplikasi, dan navigasi.

```php
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi PHP Modular</title>
</head>
<body>

<div class="container">
    <header>
        <h1>Aplikasi PHP Modular</h1>
        <p>Contoh pemisahan template dan konten</p>
    </header>

    <nav>
        <a href="home.php">Home</a>
        <a href="profil.php">Profil</a>
        <a href="kontak.php">Kontak</a>
    </nav>

    <main>
```

Selanjutnya membuat file `footer.php`.

```php
    </main>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> - Praktikum Pemrograman Web</p>
    </footer>
</div>

</body>
</html>
```

Kemudian membuat halaman Home, Profil, dan Kontak dengan memanggil template menggunakan `require_once`.

**Contoh halaman Home:**

```php
<?php require_once __DIR__ . '/header.php'; ?>

<section class="content">
    <h2>Halaman Home</h2>
    <p>Ini adalah konten khusus halaman beranda.</p>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>
```

**Contoh halaman Profil:**

```php
<?php require_once __DIR__ . '/header.php'; ?>

<section class="content">
    <h2>Halaman Profil</h2>
    <p>Halaman ini berisi informasi mengenai profil aplikasi.</p>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>
```

**Contoh halaman Kontak:**

```php
<?php require_once __DIR__ . '/header.php'; ?>

<section class="content">
    <h2>Halaman Kontak</h2>
    <p>Halaman ini berisi informasi kontak.</p>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>
```

**Penjelasan:**

File header dan footer digunakan bersama oleh seluruh halaman. Konten khusus tetap ditulis pada masing-masing halaman sehingga setiap halaman mempunyai informasi berbeda, tetapi tampilan utama tetap konsisten.

**Kriteria Keberhasilan:**

- Tidak ada salinan kode header dan footer pada setiap halaman.
- Navigasi antarhalaman dapat digunakan.
- Tampilan halaman konsisten.

**Hasil yang Diharapkan:**

Halaman Home, Profil, dan Kontak berhasil ditampilkan dengan header, navigasi, dan footer yang sama, sedangkan bagian kontennya berbeda.

**Bukti Screenshot:**
![screenshot 24](screenshot/24.png)

### 2. Latihan 2 – Library Function

Pada latihan kedua, dibuat file `helpers/functions.php` yang berisi minimal empat function, yaitu `formatRupiah()`, `hitungDiskon()`, `validasiEmail()`, dan `ringkasTeks()`.

**Pengerjaan:**

Membuat empat function yang memiliki tugas berbeda dan dapat digunakan kembali pada beberapa halaman.

**Kode Program:**

```php
<?php

function formatRupiah($angka) {
    return "Rp " . number_format(
        $angka,
        0,
        ',',
        '.'
    );
}

function hitungDiskon($harga, $persen) {
    $diskon = $harga * $persen / 100;

    return $harga - $diskon;
}

function validasiEmail($email) {
    return filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    ) !== false;
}

function ringkasTeks($teks, $panjang = 30) {
    if (strlen($teks) > $panjang) {
        return substr($teks, 0, $panjang) . "...";
    }

    return $teks;
}
```

**Contoh penggunaan pada halaman pertama:**

```php
<?php

require_once __DIR__ . '/helpers/functions.php';

$harga = 100000;
$hargaDiskon = hitungDiskon($harga, 20);

?>

<h2>Informasi Produk</h2>

<p>Harga Awal:
    <?= formatRupiah($harga); ?>
</p>

<p>Harga Setelah Diskon:
    <?= formatRupiah($hargaDiskon); ?>
</p>

<p>Nama Produk:
    <?= ringkasTeks("Produk Elektronik Terbaru", 15); ?>
</p>
```

**Contoh penggunaan pada halaman kedua:**

```php
<?php

require_once __DIR__ . '/helpers/functions.php';

$email = "pengguna@gmail.com";

?>

<h2>Validasi Pengguna</h2>

<p>Email:
    <?= htmlspecialchars($email); ?>
</p>

<?php if (validasiEmail($email)): ?>
    <p>Email valid.</p>
<?php else: ?>
    <p>Email tidak valid.</p>
<?php endif; ?>

<p>Harga:
    <?= formatRupiah(250000); ?>
</p>
```

**Penjelasan:**

Function `formatRupiah()` digunakan untuk mengubah angka menjadi format mata uang rupiah. Function `hitungDiskon()` digunakan untuk menghitung harga setelah diskon. Function `validasiEmail()` digunakan untuk memeriksa format email, sedangkan `ringkasTeks()` digunakan untuk membatasi panjang teks.

Keempat function diletakkan dalam satu file agar dapat digunakan kembali pada beberapa halaman tanpa harus menuliskan ulang kode.

**Kriteria Keberhasilan:**

- Setiap function mempunyai tujuan yang jelas.
- Parameter sesuai dengan kebutuhan function.
- Nilai return digunakan dengan benar.
- Function digunakan pada minimal dua halaman berbeda.

**Hasil yang Diharapkan:**

Library function berhasil dibuat dan dapat digunakan kembali pada dua halaman atau lebih. Hasil format rupiah, perhitungan diskon, validasi email, dan ringkasan teks dapat ditampilkan sesuai masukan.

**Bukti Screenshot:**
![screenshot 26](screenshot/26.png)
![screenshot 27](screenshot/27.png)

### 3. Latihan 3 – Router Aman

Pada latihan ketiga, dikembangkan sistem routing menggunakan file `index.php` dengan minimal lima rute. Selain itu, ditambahkan halaman 404 untuk menangani alamat yang tidak tersedia.

**Pengerjaan:**

Membuat daftar rute menggunakan array `$routes`.

**Kode Program:**

```php
<?php

$routes = [
    'dashboard' => __DIR__ . '/views/dashboard.php',
    'user/list' => __DIR__ . '/modules/user/list.php',
    'user/add' => __DIR__ . '/modules/user/add.php',
    'user/edit' => __DIR__ . '/modules/user/edit.php',
    'user/delete' => __DIR__ . '/modules/user/delete.php',
    '404' => __DIR__ . '/views/404.php'
];

$page = $_GET['page'] ?? 'dashboard';

if (
    !is_string($page) ||
    !array_key_exists($page, $routes)
) {
    http_response_code(404);
    $page = '404';
}

require_once __DIR__ . '/views/header.php';

require $routes[$page];

require_once __DIR__ . '/views/footer.php';
```

**Contoh halaman 404:**

```php
<h2>404 - Halaman Tidak Ditemukan</h2>

<p>Halaman yang diminta tidak tersedia.</p>

<a href="index.php?page=dashboard">
    Kembali ke Dashboard
</a>
```

**Pengujian Routing:**

| No. | Halaman | Parameter URL |
|---|---|---|
| 1 | Dashboard | `?page=dashboard` |
| 2 | Data User | `?page=user/list` |
| 3 | Tambah User | `?page=user/add` |
| 4 | Edit User | `?page=user/edit` |
| 5 | Hapus User | `?page=user/delete` |
| 6 | Halaman tidak tersedia | `?page=admin/rahasia` |

**Penjelasan:**

Routing digunakan untuk mengatur pemanggilan halaman melalui satu file utama. Penggunaan whitelist bertujuan membatasi halaman yang dapat diakses sehingga input URL tidak langsung digunakan sebagai path file.

**Kriteria Keberhasilan:**

- Minimal lima rute dapat diakses.
- Rute yang tidak dikenal menghasilkan halaman 404 dan status HTTP 404.
- Struktur kode mudah dibaca.
- Input URL tidak digunakan langsung sebagai path file.

**Hasil yang Diharapkan:**

Router berhasil mengatur pemanggilan halaman berdasarkan parameter URL. Halaman yang terdaftar dapat diakses, sedangkan halaman yang tidak terdaftar akan diarahkan ke halaman 404.

**Bukti Screenshot:**

![screenshot 23](screenshot/23.png)
![screenshot 28](screenshot/28.png)

### 4. Latihan 4 – Refactoring CRUD

Pada latihan keempat dilakukan refactoring atau penyusunan ulang aplikasi CRUD dari praktikum sebelumnya mengikuti struktur direktori modular.

Tujuan latihan ini adalah membuat aplikasi CRUD menjadi lebih terorganisasi dengan memisahkan konfigurasi database, template, helpers, dan modul pengelolaan data.

**Tahapan Pengerjaan:**

1. Menyalin project database atau CRUD dari praktikum sebelumnya sebagai project baru tanpa mengubah salinan asli.
2. Membuat direktori `config`, `views`, `helpers`, `modules`, dan `assets`.
3. Memindahkan konfigurasi koneksi database ke `config/database.php` dan memuatnya menggunakan `require_once`.
4. Memindahkan header, navigasi, dan footer ke `views/header.php` dan `views/footer.php`.
5. Memindahkan function umum, seperti validasi dan format tampilan, ke `helpers/functions.php`.
6. Mengelompokkan halaman CRUD pengguna ke dalam `modules/user/`.
7. Membuat `index.php` sebagai router dan mendaftarkan seluruh halaman yang boleh diakses.
8. Mengubah tautan navigasi dan tautan aksi agar menggunakan pola `index.php?page=...`.
9. Menguji setiap fitur CRUD dan memastikan tampilan konsisten pada seluruh halaman.

**Contoh konfigurasi database menggunakan PDO:**

```php
<?php

$host = 'localhost';
$db = 'db_latihan';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Terjadi kesalahan pada koneksi database.');
}
```

**Contoh daftar rute CRUD:**

```php
$routes = [
    'dashboard' => __DIR__ . '/views/dashboard.php',
    'user/list' => __DIR__ . '/modules/user/list.php',
    'user/add' => __DIR__ . '/modules/user/add.php',
    'user/edit' => __DIR__ . '/modules/user/edit.php',
    'user/delete' => __DIR__ . '/modules/user/delete.php'
];
```

**Penjelasan:**

Refactoring dilakukan dengan memisahkan bagian aplikasi berdasarkan fungsi dan tanggung jawabnya. Konfigurasi database hanya dikelola dalam satu file, tampilan menggunakan template bersama, function umum diletakkan dalam helpers, dan fitur CRUD dikelompokkan dalam modul pengguna.

Pada project Lab9Web, penerapan prinsip tersebut dilakukan menggunakan folder `config`, `includes`, dan `pages`, serta file `helpers.php` dan `index.php`.

**Kriteria Keberhasilan:**

- Operasi CRUD tetap berjalan.
- Koneksi database hanya dikelola pada satu file konfigurasi.
- Seluruh halaman menggunakan template bersama.
- Tautan antarhalaman menggunakan routing.

**Hasil yang Diharapkan:**

Aplikasi CRUD berhasil disusun ulang menjadi lebih modular. Proses menambah, menampilkan, mengubah, dan menghapus data tetap dapat berjalan melalui router, sedangkan koneksi database dan tampilan dikelola secara terpisah.

**Bukti Screenshot:**

![screenshot 30](screenshot/30.png)
![screenshot 29](screenshot/29.png)

### Kesimpulan Latihan Terstruktur

Berdasarkan keempat latihan terstruktur, dapat disimpulkan bahwa modularisasi PHP diterapkan melalui penggunaan template bersama, library function, routing dengan whitelist, serta pemisahan fitur CRUD berdasarkan tanggung jawabnya.

Keempat latihan tersebut membantu memahami bahwa sebuah aplikasi tidak hanya perlu berjalan dengan baik, tetapi juga harus memiliki susunan kode yang teratur, mudah digunakan kembali, dan mudah dikembangkan.

---

## H. HASIL PRAKTIKUM

Berdasarkan pengerjaan praktikum, aplikasi Lab9Web memiliki beberapa fungsi utama:

- **Modularisasi:** Program dipisahkan menjadi beberapa file berdasarkan fungsi dan tanggung jawab.
- **Function:** Program memiliki function untuk menjalankan proses tertentu dan dapat digunakan kembali.
- **Template:** Halaman aplikasi menggunakan header dan footer bersama.
- **Routing:** Navigasi halaman dikendalikan melalui file `index.php`.
- **Database:** Aplikasi terhubung dengan database MySQL menggunakan PDO.
- **CRUD:** Aplikasi dapat menambahkan, menampilkan, mengubah, dan menghapus data pengguna.
- **Flash Message:** Aplikasi dapat menampilkan pemberitahuan setelah proses pengelolaan data.
- **Login dan Logout:** Aplikasi dapat membatasi akses berdasarkan status login.
- **Active Navigation:** Menu aktif dapat ditandai sesuai halaman yang dibuka.
- **URL Rewrite:** Alamat halaman dapat dibuat lebih sederhana menggunakan `.htaccess`.

### Daftar Route Aplikasi

| No. | Halaman | URL |
|---|---|---|
| 1 | Dashboard | `/dashboard` |
| 2 | Data User | `/users` |
| 3 | Tambah User | `/create` |
| 4 | Edit User | `/edit?id=1` |
| 5 | Delete User | `/delete` |
| 6 | Login | `/login` |
| 7 | Logout | `/logout` |

Contoh alamat lengkap:

```text
http://localhost/Lab9Web/dashboard
http://localhost/Lab9Web/users
http://localhost/Lab9Web/create
http://localhost/Lab9Web/login
http://localhost/Lab9Web/edit?id=1
```

---

## I. DOKUMENTASI SCREENSHOT HASIL PRAKTIKUM

Dokumentasi berikut merupakan bukti pengerjaan Praktikum 9 mengenai PHP Modular. Setiap screenshot menunjukkan proses pengerjaan mulai dari pembuatan struktur direktori, penggunaan function, pembuatan template, routing, hingga penerapan CRUD dan tantangan mandiri.

### 1. Persiapan dan Struktur Folder

Pada tahap pertama dibuat folder project `Lab9Web` di dalam direktori `htdocs`. Seluruh file program dikelompokkan ke dalam folder sesuai fungsi masing-masing.

**Hasil yang Diperoleh:**

Struktur direktori project berhasil dibuat dan file program dapat dikelompokkan sesuai tanggung jawabnya.

**Bukti Screenshot:**

![screenshot 16](screenshot/16.png)

### 2. Penggunaan Include dan Require

Pada tahap kedua dilakukan pengujian pemanggilan file PHP menggunakan `include` dan `require`.

**Hasil yang Diperoleh:**

Pemanggilan file PHP dapat dilakukan melalui perintah include sehingga isi file yang dipanggil dapat ditampilkan pada halaman.

**Bukti Screenshot:**

![screenshot 01](screenshot/01.png)

### 3. Membuat Function PHP

Pada tahap ketiga dibuat beberapa function PHP untuk menjalankan proses tertentu, seperti menampilkan pesan, menyapa pengguna, menghitung luas persegi, melakukan konversi suhu, menentukan status nilai, dan menghitung total belanja.

**Hasil yang Diperoleh:**

Function berhasil dibuat dengan menggunakan parameter dan nilai kembalian sesuai kebutuhan proses masing-masing.

**Bukti Screenshot:**

![screenshot 11](screenshot/11.png)

### 4. Hasil Pengujian Function

Setelah function dibuat, dilakukan pengujian untuk memastikan setiap function dapat menjalankan proses perhitungan dengan benar.

**Hasil yang Diperoleh:**

Hasil pengujian function dapat ditampilkan sesuai masukan yang diberikan.

**Bukti Screenshot:**

![screenshot 12](screenshot/12.png)

### 5. Membuat Template Header dan Footer

Pada tahap kelima dibuat file header dan footer yang digunakan bersama oleh beberapa halaman.

**Hasil yang Diperoleh:**

Template berhasil dibuat dan dapat digunakan oleh halaman Home, About, dan Kontak sehingga tampilan halaman menjadi konsisten.

**Bukti Screenshot:**

![screenshot 03](screenshot/03.png)

### 6. Halaman Home

Halaman Home dibuat untuk menampilkan konten utama atau beranda. Halaman ini memanggil header dan footer yang telah dibuat sebelumnya.

**Hasil yang Diperoleh:**

Halaman Home berhasil ditampilkan menggunakan template bersama.

**Bukti Screenshot:**

![screenshot 03](screenshot/03.png)

### 7. Halaman About

Halaman About digunakan untuk menampilkan informasi mengenai aplikasi.

**Hasil yang Diperoleh:**

Halaman About berhasil ditampilkan dengan tampilan yang konsisten.

**Bukti Screenshot:**

![screenshot 04](screenshot/04.png)

### 8. Halaman Kontak

Halaman Kontak dibuat untuk menampilkan informasi kontak.

**Hasil yang Diperoleh:**

Halaman Kontak berhasil ditampilkan dan navigasi antarhalaman dapat digunakan.

**Bukti Screenshot:**

![screenshot 05](screenshot/05.png)

### 9. Membuat Helpers

Pada tahap ini dibuat file `helpers.php` yang berisi kumpulan function umum, termasuk function konversi suhu, penentuan status nilai, perhitungan total belanja, serta flash message.

**Hasil yang Diperoleh:**

File helpers berhasil dibuat dan function dapat dipanggil kembali oleh halaman yang membutuhkan.

**Bukti Screenshot:**

![screenshot 06](screenshot/06.png)

### 10. Konfigurasi Database

Pada tahap ini dibuat file `config/database.php` untuk mengatur koneksi antara aplikasi PHP dengan database MySQL.

**Hasil yang Diperoleh:**

Konfigurasi database berhasil dibuat menggunakan PDO dan dapat digunakan oleh halaman yang membutuhkan akses database.

**Bukti Screenshot:**

![screenshot 13](screenshot/13.png)

### 11. Pengujian Koneksi Database

Pengujian dilakukan untuk memastikan aplikasi dapat terhubung dengan database `db_lab9web`.

**Hasil yang Diperoleh:**

Koneksi database berhasil diuji sehingga aplikasi dapat melakukan operasi pengelolaan data pengguna.

**Bukti Screenshot:**

![screenshot 17](screenshot/17.png)

### 12. Membuat Routing

Pada tahap ini dibuat file `index.php` sebagai router utama aplikasi. Router menggunakan parameter `page` dan daftar rute yang telah ditentukan.

**Hasil yang Diperoleh:**

Routing berhasil diterapkan sehingga pengguna dapat berpindah halaman melalui parameter URL. Halaman yang tidak terdaftar diarahkan ke halaman 404.

**Bukti Screenshot:**

![screenshot 23](screenshot/23.png)

### 13. Halaman Dashboard

Halaman Dashboard digunakan sebagai halaman utama aplikasi yang menampilkan informasi awal dan navigasi menuju fitur lainnya.

**Hasil yang Diperoleh:**

Dashboard berhasil ditampilkan melalui router dengan menggunakan template header dan footer.

**Bukti Screenshot:**

![screenshot 22](screenshot/22.png)

### 14. Menampilkan Data User (Read)

Pada tahap ini dibuat halaman Data User untuk menampilkan seluruh data pengguna yang tersimpan di database.

**Hasil yang Diperoleh:**

Data pengguna berhasil ditampilkan dalam bentuk tabel yang berisi ID, nama, email, tanggal dibuat, dan aksi pengelolaan data.

**Bukti Screenshot:**

![screenshot 18.1](screenshot/18.1.png)

### 15. Menambahkan Data User (Create)

Pada tahap ini dibuat formulir untuk memasukkan nama dan email pengguna baru. Data yang dimasukkan akan divalidasi sebelum disimpan ke database.

**Hasil yang Diperoleh:**

Formulir tambah pengguna berhasil ditampilkan dan dapat digunakan untuk memasukkan data baru.

**Bukti Screenshot:**

![screenshot 18.2](screenshot/18.2.png)

### 16. Hasil Penambahan Data User

Setelah formulir diisi dengan data yang sesuai, sistem menjalankan perintah SQL `INSERT` untuk menyimpan data ke database.

**Hasil yang Diperoleh:**

Data pengguna berhasil ditambahkan dan ditampilkan pada halaman Data User.

**Bukti Screenshot:**

![screenshot 19](screenshot/19.png)

### 17. Mengubah Data User (Update)

Pada tahap ini dilakukan perubahan data pengguna berdasarkan ID. Data sebelumnya ditampilkan pada formulir sehingga pengguna dapat mengubah nama atau email.

**Hasil yang Diperoleh:**

Formulir Edit Data User berhasil menampilkan informasi pengguna yang dipilih.

**Bukti Screenshot:**

![screenshot 20](screenshot/20.png)

### 18. Hasil Perubahan Data User

Setelah informasi diperbarui, sistem menjalankan perintah SQL `UPDATE` untuk menyimpan perubahan ke database.

**Hasil yang Diperoleh:**

Data pengguna berhasil diperbarui dan informasi terbaru ditampilkan pada halaman Data User.

**Bukti Screenshot:**

![screenshot 21.1](screenshot/21.1.png)

### 19. Menghapus Data User (Delete)

Pada tahap ini dilakukan penghapusan data pengguna berdasarkan ID. Sistem menerima ID melalui metode POST dan menjalankan perintah SQL `DELETE`.

**Hasil yang Diperoleh:**

Data pengguna yang dipilih berhasil dihapus dari database.

**Bukti Screenshot:**

![screenshot 21.2](screenshot/21.2.png)

---

## J. JAWABAN PERTANYAAN PEMAHAMAN

### 1. Jelaskan pengertian modularisasi program dan minimal tiga manfaatnya.

Modularisasi program merupakan teknik membagi program menjadi beberapa bagian kecil berdasarkan fungsi atau tanggung jawab masing-masing. Setiap bagian dapat digunakan kembali oleh bagian aplikasi lainnya.

Manfaat modularisasi antara lain:

- **Mempermudah pemeliharaan:** Perbaikan dapat dilakukan pada file yang berkaitan tanpa harus mengubah seluruh program.
- **Mengurangi pengulangan kode:** Bagian program yang digunakan berulang dapat disimpan dalam satu file.
- **Mempermudah pengembangan:** Struktur program menjadi lebih teratur sehingga penambahan fitur dapat dilakukan dengan lebih mudah.
- **Mempermudah kerja tim:** Pengembangan aplikasi dapat dibagi berdasarkan modul yang berbeda.

### 2. Apa perbedaan include dan require ketika file yang dipanggil tidak ditemukan?

`include` dan `require` digunakan untuk memanggil file PHP lainnya. Perbedaannya terletak pada penanganan ketika file yang dipanggil tidak ditemukan.

`include` menghasilkan peringatan atau warning, tetapi proses program umumnya tetap dilanjutkan. Sementara itu, `require` menghasilkan error fatal sehingga proses program dihentikan.

Oleh karena itu, `require` lebih sesuai digunakan untuk file yang wajib tersedia agar aplikasi dapat berjalan.

### 3. Mengapa require_once sesuai digunakan untuk memuat konfigurasi database?

`require_once` sesuai digunakan untuk memuat konfigurasi database karena file tersebut merupakan bagian penting yang dibutuhkan oleh aplikasi.

Perintah ini memastikan file yang sama hanya dimuat satu kali sehingga dapat menghindari pemanggilan berulang yang berpotensi menyebabkan deklarasi atau pengaturan menjadi ganda.

Dengan demikian, koneksi database dapat dikelola melalui satu file konfigurasi yang digunakan oleh halaman lainnya.

### 4. Jelaskan perbedaan parameter, argumen, dan nilai return pada function.

Parameter merupakan variabel yang dituliskan dalam deklarasi function untuk menerima masukan. Argumen merupakan nilai yang diberikan ketika function dipanggil. Return merupakan nilai yang dikembalikan oleh function setelah proses selesai dilakukan.

Contoh:

```php
function hitungTotal($harga, $jumlah) {
    return $harga * $jumlah;
}

$total = hitungTotal(5000, 4);
```

Pada contoh tersebut, `$harga` dan `$jumlah` merupakan parameter, sedangkan `5000` dan `4` merupakan argumen. Hasil perkalian dikembalikan melalui `return` dan disimpan dalam variabel `$total`.

### 5. Mengapa header dan footer sebaiknya dipisahkan dari konten halaman?

Header dan footer sebaiknya dipisahkan karena kedua bagian tersebut digunakan bersama oleh beberapa halaman aplikasi.

Dengan memisahkannya ke dalam file tersendiri, kode tidak perlu ditulis ulang pada setiap halaman. Hal ini dapat mengurangi pengulangan kode dan menjaga tampilan aplikasi tetap konsisten.

Apabila terdapat perubahan pada navigasi atau bagian bawah halaman, pengembang cukup memperbarui satu file tanpa harus mengubah seluruh halaman.

### 6. Apa fungsi index.php pada pola routing yang dipraktikkan?

File `index.php` berfungsi sebagai titik masuk utama aplikasi sekaligus router yang mengatur pemanggilan halaman.

File ini membaca parameter `page` dari URL, memeriksa apakah halaman yang diminta termasuk dalam daftar rute yang telah ditentukan, kemudian memanggil file halaman yang sesuai.

Pada aplikasi Lab9Web, `index.php` mengatur pemanggilan Dashboard, Data User, Tambah User, Edit, Delete, Login, Logout, dan halaman 404.

### 7. Mengapa router sebaiknya menggunakan whitelist rute?

Router sebaiknya menggunakan whitelist agar hanya halaman yang telah didaftarkan dan diizinkan yang dapat diakses melalui aplikasi.

Dengan whitelist, sistem memeriksa apakah nilai parameter `page` sesuai dengan daftar rute sebelum memanggil file PHP.

Jika pengguna memasukkan nama halaman yang tidak terdaftar, sistem dapat mengarahkan permintaan ke halaman 404. Hal ini juga membantu mencegah pemanggilan file yang tidak seharusnya diakses melalui URL.

### 8. Apa risiko jika input page langsung digabungkan menjadi path file yang di-require?

Jika input `page` langsung digabungkan menjadi path file yang dipanggil menggunakan `require`, pengguna dapat mencoba memasukkan alamat atau nilai yang tidak sesuai untuk mengakses file di luar halaman yang telah ditentukan.

Risiko tersebut dapat menyebabkan pemanggilan file yang tidak seharusnya diakses, termasuk file konfigurasi atau file penting lainnya. Risiko ini berkaitan dengan path traversal dan pemanggilan file yang tidak diizinkan.

Oleh karena itu, input `page` harus diperiksa menggunakan whitelist rute. Sistem hanya boleh memanggil file yang sudah didaftarkan.

### 9. Apa fungsi aturan RewriteCond dan RewriteRule pada .htaccess?

`RewriteCond` digunakan untuk memberikan kondisi sebelum aturan URL Rewrite dijalankan.

Pada konfigurasi praktikum, kondisi tersebut memeriksa apakah permintaan bukan file fisik dan bukan direktori yang sudah tersedia.

Sementara itu, `RewriteRule` digunakan untuk menentukan pola URL yang akan diubah dan tujuan pengarahannya.

Contoh:

```apache
RewriteEngine On

RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d

RewriteRule ^([a-zA-Z0-9_-]+)/?$ index.php?page=$1 [QSA,L]
```

Jika alamat yang diminta bukan file atau direktori fisik, permintaan akan diteruskan ke `index.php` dengan nilai URL sebagai parameter `page`.

Dengan demikian, URL halaman dapat dibuat lebih ringkas tanpa harus menampilkan `index.php?page=`.

### 10. Sebutkan bagian aplikasi CRUD yang paling tepat dipindahkan ke config, views, helpers, dan modules.

Bagian aplikasi CRUD dapat dipisahkan berdasarkan tanggung jawab masing-masing.

- **Config:** Berisi konfigurasi aplikasi, terutama koneksi database seperti host, nama database, username, password, dan pengaturan koneksi PDO.
- **Views:** Berisi komponen tampilan aplikasi seperti header, footer, navigasi, dashboard, tabel data, dan formulir.
- **Helpers:** Berisi function umum yang dapat digunakan kembali seperti validasi input, format data, escaping output, dan flash message.
- **Modules:** Berisi kumpulan fitur aplikasi yang dikelompokkan berdasarkan fungsi, seperti proses menampilkan data, menambahkan data, mengedit data, dan menghapus data pengguna.

Pemisahan tersebut membuat aplikasi lebih terstruktur karena setiap bagian mempunyai tanggung jawab yang berbeda. Dengan demikian, proses pengembangan dan pemeliharaan aplikasi menjadi lebih mudah.

---

## K. KESIMPULAN

Berdasarkan pelaksanaan Praktikum 9 mengenai PHP Modular, dapat disimpulkan bahwa modularisasi merupakan teknik penting dalam pengembangan aplikasi berbasis PHP. Dengan membagi program menjadi beberapa file berdasarkan fungsi dan tanggung jawab masing-masing, struktur aplikasi menjadi lebih teratur, mudah dipahami, serta lebih mudah dikembangkan.

Melalui praktikum ini telah dipelajari penggunaan `include`, `require`, pembuatan function, penggunaan template header dan footer, pengelolaan helpers, serta penerapan routing menggunakan file `index.php`. Selain itu, aplikasi juga dikembangkan dengan integrasi database MySQL dan operasi CRUD yang meliputi penambahan, penampilan, perubahan, serta penghapusan data pengguna.

Penerapan tantangan mandiri berupa active navigation, flash message, pembatasan akses menggunakan login, dan URL Rewrite memberikan pemahaman mengenai pengembangan aplikasi yang lebih terstruktur dan mudah digunakan.

Dengan selesainya praktikum ini, mahasiswa diharapkan mampu memahami konsep modularisasi serta menerapkannya dalam pembuatan aplikasi web yang lebih terorganisasi, sistematis, dan mudah dipelihara.

---

**AKHIR LAPORAN PRAKTIKUM 9 – PHP MODULAR**
=======
# Lab9Web
