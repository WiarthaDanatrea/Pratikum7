# Laporan Praktikum 7 — Executor Computer (PHP + MySQL/SQLyog + PDO) & Kuis

Dokumentasi hasil kerja **Praktikum 7: Database MySQL dan PDO** untuk aplikasi web toko komputer **Executor Computer**, disusun berdasarkan tahapan perancangan database di **SQLyog**, implementasi **5 Point kode PHP + PDO**, pengujian koneksi dan fitur website pada browser, serta penyelesaian evaluasi kuis Pertemuan 7.

- **Nama:** I Gede Wiartha Danatrea
- **NIM:** 2501020042
- **Kelas:** B
- **Mata Kuliah:** Web Programming (Praktikum 7)
- **Studi Kasus:** Toko Komputer **Executor Computer**

---

## 1. Struktur Folder Proyek

```text
praktikum7/
├── screenshots/                   # Folder penyimpanan screenshot hasil kerja (.png/.jpg)
│   ├── 01-sqlyog-database.png     # Screenshot database executor_computer & tabel produk di SQLyog
│   ├── 02-koneksi-berhasil.png    # Screenshot uji koneksi PDO berhasil (koneksi.php)
│   ├── 03-web-katalog.png         # Screenshot halaman utama website Executor Computer (index.php)
│   ├── 04-web-pencarian.png       # Screenshot fitur pencarian produk (Prepared Statement)
│   ├── 05-web-sukses-insert.png   # Screenshot produk baru berhasil tersimpan ke web & SQLyog
│   ├── 06-web-tambah-produk.png   # Screenshot form tambah produk (tambah.php)
│   ├── 07-kuis-bagian1.png        # Screenshot jawaban kuis web (Soal 1–5)
│   ├── 08-kuis-bagian2.png        # Screenshot jawaban kuis web (Soal 6–10)
│   └── 09-kuis-skor-akhir.png     # Screenshot skor akhir 10/10 kuis web
├── includes/
│   └── helper.php                 # Point 3: Fungsi keamanan e() anti-XSS & format Rupiah
├── database.sql                   # Point 1: Skema database & tabel produk (SQLyog)
├── koneksi.php                    # Point 2: Koneksi PHP ke MySQL menggunakan PDO
├── index.php                      # Point 4: Menampilkan daftar produk + pencarian aman
├── tambah.php                     # Point 5: Form tambah produk + Prepared Statement + PRG
├── style.css                      # Tampilan antarmuka Executor Computer
└── README.md                      # Laporan lengkap hasil kerja, screenshot & jawaban kuis
```

---

## 2. Tahapan Pengerjaan & Implementasi

### Langkah 1: Menyiapkan Server Lokal (XAMPP) & Struktur Proyek
1. Menjalankan modul **Apache** (port `80`, `443`) dan **MySQL** (port `3306`) melalui **XAMPP Control Panel** hingga berstatus *Running*.
2. Membuat folder proyek `praktikum7` di dalam direktori `C:\xampp\htdocs\`.
3. Membuat dua subfolder di dalam `praktikum7/`, yaitu `includes/` untuk menyimpan file helper dan `screenshots/` untuk dokumentasi gambar.

---

### Langkah 2: Membuat Database & Tabel di SQLyog (Point 1)
1. Membuka aplikasi **SQLyog** dan membuat koneksi ke MySQL lokal (`Host: localhost`, `User: root`, `Password: kosong`, `Port: 3306`).
2. Menyimpan skema ke file `database.sql` dan mengeksekusi query berikut melalui tab **Query** SQLyog (`F9`):

```sql
CREATE DATABASE IF NOT EXISTS executor_computer
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE executor_computer;

DROP TABLE IF EXISTS produk;

CREATE TABLE produk (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode_produk VARCHAR(20) NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    kategori    ENUM('Laptop', 'Komponen PC', 'Monitor', 'Aksesoris', 'Networking') NOT NULL,
    merek       VARCHAR(60) NOT NULL,
    harga       DECIMAL(12,2) NOT NULL,
    stok        INT UNSIGNED NOT NULL DEFAULT 0,
    dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_kode_produk (kode_produk)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO produk (kode_produk, nama_produk, kategori, merek, harga, stok) VALUES
('EXC-001', 'ASUS ROG Strix G16 RTX 4060', 'Laptop', 'ASUS', 22500000.00, 5),
('EXC-002', 'AMD Ryzen 7 7800X3D', 'Komponen PC', 'AMD', 6350000.00, 8),
('EXC-003', 'NVIDIA GeForce RTX 4070 Super 12GB', 'Komponen PC', 'MSI', 10450000.00, 3),
('EXC-004', 'LG UltraGear 27GS75Q 27 Inch 180Hz', 'Monitor', 'LG', 4200000.00, 6),
('EXC-005', 'Logitech G Pro X Superlight 2', 'Aksesoris', 'Logitech', 2150000.00, 10),
('EXC-006', 'TP-Link Archer AX55 Wi-Fi 6 Router', 'Networking', 'TP-Link', 1150000.00, 0),
('EXC-007', 'Samsung 990 PRO 1TB NVMe M.2 SSD', 'Komponen PC', 'Samsung', 1850000.00, 2);
```

3. Melakukan refresh pada *Object Browser* (`F5`) dan memverifikasi 7 data produk awal pada tab *Table Data*.

---

### Langkah 3: Membuat & Menguji Koneksi Database dengan PDO (Point 2)
1. Membuat file `koneksi.php` di dalam folder `praktikum7/`.
2. Mengonfigurasi koneksi PDO menggunakan DSN (`charset=utf8mb4`), tiga opsi utama (`ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `EMULATE_PREPARES => false`), serta blok `try...catch`:

```php
<?php
$host     = "localhost";
$database = "executor_computer";
$username = "root";
$password = "";

$dsn = "mysql:host=$host;dbname=$database;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    if (basename($_SERVER["SCRIPT_FILENAME"] ?? "") === "koneksi.php") {
        echo "Berhasil terkoneksi ke database Executor Computer!";
    }
} catch (PDOException $e) {
    error_log("Koneksi database gagal: " . $e->getMessage());
    exit("Maaf, sistem tidak dapat terhubung ke database Executor Computer.");
}
```

3. Menguji koneksi melalui `http://localhost/praktikum7/koneksi.php` hingga muncul pesan **"Berhasil terkoneksi ke database Executor Computer!"**.

---

### Langkah 4: Membuat Helper Keamanan Anti-XSS & Format Rupiah (Point 3)
1. Membuat file `helper.php` di dalam subfolder `includes/`.
2. Mengimplementasikan fungsi `e()` untuk meng-escape output HTML agar aman dari serangan XSS, serta fungsi `rupiah()` untuk memformat harga produk:

```php
<?php
function e(?string $teks): string
{
    return htmlspecialchars($teks ?? "", ENT_QUOTES, "UTF-8");
}

function rupiah(float|string $angka): string
{
    return "Rp " . number_format((float) $angka, 0, ",", ".");
}
```

---

### Langkah 5: Membuat Halaman Katalog, Pencarian Aman & Styling (Point 4)
1. Membuat file `style.css` untuk mengatur tata letak kartu statistik, tabel produk, badge stok, dan form.
2. Membuat file `index.php` di dalam folder `praktikum7/` untuk:
   - Memanggil `koneksi.php` dan `includes/helper.php` dengan `require_once`.
   - Mengambil seluruh data produk menggunakan `$pdo->query()->fetchAll()`, serta `$pdo->prepare()` + `execute()` saat kata kunci pencarian `$_GET["cari"]` diisi.
   - Menghitung total jenis produk, total unit stok, dan produk stok habis menggunakan `fetchColumn()`.
   - Menampilkan data ke dalam tabel HTML dengan perulangan `foreach` dan membungkus setiap nilai teks menggunakan `e()`.
3. Mengakses `http://localhost/praktikum7/` di browser serta menguji fitur pencarian dengan kata kunci seperti `ASUS` atau `RTX`.

---

### Langkah 6: Membuat Form Tambah Produk + Prepared Statement + PRG (Point 5)
1. Membuat file `tambah.php` di dalam folder `praktikum7/` dengan pola **ambil -> validasi -> proses (`INSERT`)**:
   - Mengambil dan membersihkan input `$_POST` menggunakan `trim()`.
   - Memvalidasi setiap field (`kode_produk`, `nama_produk`, `kategori`, `merek`, `harga`, `stok`).
   - Menyimpan data ke MySQL menggunakan `$pdo->prepare("INSERT INTO produk ... VALUES (:kode_produk, ...)")` dan `$st->execute([...])`.
   - Menerapkan pola **PRG (Post-Redirect-Get)** (`header("Location: index.php?sukses=1"); exit;`) agar refresh halaman (`F5`) tidak menyebabkan duplikasi data.
2. Menguji penambahan produk baru melalui `http://localhost/praktikum7/tambah.php` dengan data uji:
   - **Kode Produk:** `EXC-008`
   - **Kategori:** `Komponen PC`
   - **Nama Produk:** `Kingston Fury Beast 32GB DDR5`
   - **Merek:** `Kingston`
   - **Harga (Rp):** `1750000`
   - **Stok Awal:** `12`
3. Memastikan notifikasi sukses muncul di `index.php` dan data `EXC-008` tersimpan di tabel `produk` pada SQLyog.

---

### Langkah 7: Mengerjakan Evaluasi Kuis (`Pertemuan-07-MySQL-dan-PDO.html`)
1. Membuka file materi `Pertemuan-07-MySQL-dan-PDO.html` di browser dan menuju **Bagian 14: Kuis**.
2. Menjawab seluruh 10 soal pilihan ganda hingga memperoleh skor **`Skor 10 dari 10. Sangat baik.`**

---

## 3. Hasil Screenshot Website & Koneksi Database SQLyog

### 3.1. Database & Tabel `produk` di SQLyog
Database `executor_computer` berhasil dibuat di SQLyog dan terisi 7 data produk awal toko komputer.

![Tampilan Database executor_computer di SQLyog](screenshots/01-sqlyog-database.png)

### 3.2. Uji Koneksi PHP–MySQL dengan PDO (`koneksi.php`)
Koneksi dari PHP ke database `executor_computer` berhasil terhubung melalui `http://localhost/praktikum7/koneksi.php`.

![Hasil Koneksi PDO Berhasil](screenshots/02-koneksi-berhasil.png)

### 3.3. Halaman Utama Website Executor Computer (`index.php`)
Website berhasil menampilkan seluruh data produk dari database beserta ringkasan statistik stok.

![Halaman Utama Katalog Executor Computer](screenshots/03-web-katalog.png)

### 3.4. Fitur Pencarian Produk (`index.php?cari=...`)
Pencarian produk berjalan menggunakan *Prepared Statement* (`LIKE :kata`) sehingga aman dari celah SQL Injection.

![Hasil Pencarian Produk Executor Computer](screenshots/04-web-pencarian.png)

### 3.5. Form Tambah Produk (`tambah.php`)
Form input produk baru dengan validasi sisi server di PHP.

![Form Tambah Produk Executor Computer](screenshots/06-web-tambah-produk.png)

### 3.6. Produk Baru Berhasil Tersimpan ke Database (PRG)
Setelah klik simpan, data tersimpan permanen di tabel `produk` pada SQLyog dan halaman melakukan redirect PRG (`index.php?sukses=1`).

![Produk Baru Berhasil Ditambahkan](screenshots/05-web-sukses-insert.png)

---

## 4. Hasil Screenshot Jawaban Kuis

Kuis **Pertemuan 7: Database MySQL dan PDO** (Bagian 14) telah diselesaikan seluruhnya dengan skor **10 dari 10**.

### 4.1. Jawaban Kuis Soal 1–5
![Screenshot Jawaban Kuis Soal 1-5](screenshots/07-kuis-bagian1.png)

### 4.2. Jawaban Kuis Soal 6–10
![Screenshot Jawaban Kuis Soal 6-10](screenshots/08-kuis-bagian2.png)

### 4.3. Skor Akhir Kuis (`10 dari 10`)
![Screenshot Skor Akhir Kuis Web](screenshots/09-kuis-skor-akhir.png)
