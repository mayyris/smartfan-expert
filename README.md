# SMARTFAN EXPERT
## Sistem Pakar Diagnosis Kerusakan Kipas Angin Menggunakan Metode Forward Chaining

---

## 1. Deskripsi Sistem

SmartFan Expert merupakan aplikasi sistem pakar berbasis web yang dirancang untuk membantu pengguna mengetahui kemungkinan kerusakan pada kipas angin berdasarkan gejala yang dialami.

Aplikasi ini menggunakan metode **Forward Chaining**, yaitu metode penalaran yang bekerja dengan mencocokkan fakta atau gejala yang dipilih pengguna dengan aturan yang terdapat dalam basis pengetahuan untuk menghasilkan suatu kesimpulan.

Selain memberikan hasil diagnosis, SmartFan Expert juga menyediakan informasi solusi perbaikan dan panduan pembersihan kipas angin.

## 2. Tujuan Pengembangan

Tujuan pengembangan aplikasi SmartFan Expert adalah:

1. Membantu pengguna mengidentifikasi kemungkinan kerusakan kipas angin.
2. Menerapkan metode Forward Chaining dalam proses diagnosis.
3. Menyediakan informasi solusi berdasarkan hasil diagnosis.
4. Memberikan panduan pembersihan kipas angin.
5. Memudahkan admin dalam mengelola data pengetahuan sistem.

## 3. Teknologi yang Digunakan

Teknologi yang digunakan dalam pengembangan aplikasi ini meliputi:

| Teknologi | Kegunaan |
|---|---|
| PHP | Bahasa pemrograman sisi server |
| MySQL | Pengelolaan basis data |
| HTML | Struktur halaman web |
| CSS | Mengatur tampilan aplikasi |
| JavaScript | Menambahkan interaksi pada halaman |
| XAMPP | Server lokal untuk menjalankan aplikasi |
| Visual Studio Code | Editor kode program |
| phpMyAdmin | Mengelola database MySQL |

## 4. Fitur Aplikasi

SmartFan Expert memiliki beberapa fitur utama, yaitu:

### 4.1 Halaman Pengguna
- Beranda SmartFan Expert.
- Konsultasi diagnosis kerusakan kipas angin.
- Pemilihan gejala berdasarkan bagian kipas.
- Hasil diagnosis kerusakan.
- Penjelasan proses Forward Chaining.
- Solusi perbaikan.
- Panduan pembersihan kipas angin.

### 4.2 Halaman Admin
- Login dan logout admin.
- Dashboard admin.
- Pengelolaan data gejala.
- Pengelolaan data kerusakan.
- Pengelolaan data aturan.
- Pengelolaan data solusi.

## 5. Metode Forward Chaining

Forward Chaining merupakan metode penalaran yang dimulai dari fakta atau gejala yang diketahui, kemudian mencocokkannya dengan aturan untuk memperoleh kesimpulan.

Pada aplikasi SmartFan Expert, proses diagnosis dilakukan dengan langkah berikut:

1. Pengguna memilih gejala kerusakan kipas angin.
2. Sistem menerima gejala yang dipilih.
3. Sistem mencocokkan gejala dengan aturan pada basis pengetahuan.
4. Jika seluruh kondisi dalam suatu aturan terpenuhi, aturan tersebut dijalankan.
5. Sistem menampilkan hasil diagnosis beserta solusi yang sesuai.

### Contoh Proses Diagnosis

Jika pengguna memilih:

- G02: Kipas berputar lambat.
- G08: Motor berdengung tetapi baling-baling tidak berputar.

Maka aturan yang digunakan adalah:

**R01**

IF G02 AND G08 THEN K01

Kesimpulan:

K01 – Kapasitor bermasalah.

## 6. Basis Pengetahuan

Basis pengetahuan merupakan kumpulan data gejala, data kerusakan, dan aturan diagnosis yang digunakan oleh sistem.

### 6.1 Data Gejala

| Kode | Nama Gejala |
|---|---|
| G01 | Kipas tidak menyala |
| G02 | Kipas berputar lambat |
| G03 | Kipas mengeluarkan suara berisik |
| G04 | Kipas tidak bisa berputar otomatis |
| G05 | Kipas cepat panas |
| G06 | Kipas mati tiba-tiba |
| G07 | Kecepatan kipas tidak bisa diatur |
| G08 | Motor berdengung tetapi baling-baling tidak berputar |

### 6.2 Data Kerusakan

| Kode | Nama Kerusakan |
|---|---|
| K01 | Kapasitor bermasalah |
| K02 | Bearing bermasalah |
| K03 | Mekanisme osilasi bermasalah |
| K04 | Sambungan listrik bermasalah |
| K05 | Motor listrik bermasalah |
| K06 | Pengatur kecepatan bermasalah |

### 6.3 Aturan Diagnosis

| Kode Aturan | Kondisi Gejala | Kesimpulan |
|---|---|---|
| R01 | G02 AND G08 | K01 |
| R02 | G03 | K02 |
| R03 | G04 | K03 |
| R04 | G01 AND G06 | K04 |
| R05 | G05 AND G06 | K05 |
| R06 | G07 | K06 |

## 7. Struktur Database

Aplikasi SmartFan Expert menggunakan database dengan nama:

`db_sistem_pakar_kipas`

Database terdiri dari enam tabel utama:

| No. | Nama Tabel | Keterangan |
|---|---|---|
| 1 | admin | Menyimpan data akun admin |
| 2 | gejala | Menyimpan data gejala kerusakan |
| 3 | kerusakan | Menyimpan data jenis kerusakan |
| 4 | aturan | Menyimpan aturan diagnosis |
| 5 | detail_aturan | Menghubungkan aturan dengan gejala |
| 6 | solusi | Menyimpan solusi dan panduan pembersihan |

## 8. Struktur Folder Aplikasi

Struktur folder utama aplikasi SmartFan Expert:

```text
sistem-pakar-kipas/
│
├── config/
│   └── koneksi.php
│
├── assets/
│   ├── css/
│   └── images/
│
├── index.php
├── konsultasi.php
├── proses_diagnosis.php
├── panduan_pembersihan.php
│
├── login.php
├── logout.php
├── dashboard_admin.php
│
├── data_gejala.php
├── data_kerusakan.php
├── data_aturan.php
├── data_solusi.php
│
└── README.md
```

## 9. Cara Instalasi dan Menjalankan Aplikasi

Berikut langkah-langkah menjalankan aplikasi SmartFan Expert pada komputer lokal:

1. Instal aplikasi XAMPP.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Salin folder `sistem-pakar-kipas` ke dalam direktori `C:\xampp\htdocs\`.
4. Buka browser dan akses phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Buat database baru dengan nama `db_sistem_pakar_kipas`.
6. Pilih database tersebut, kemudian import file database SQL yang digunakan oleh aplikasi.
7. Pastikan file `config/koneksi.php` memiliki konfigurasi database yang sesuai.
8. Buka browser dan akses alamat berikut:

   `http://localhost/sistem-pakar-kipas/`

9. Aplikasi SmartFan Expert siap digunakan.

## 10. Pengujian Sistem

Pengujian dilakukan menggunakan metode **Black Box Testing** untuk memastikan fitur aplikasi berjalan sesuai dengan fungsi yang diharapkan.

### 10.1 Tabel Pengujian Diagnosis

| No. | Skenario Pengujian | Hasil yang Diharapkan | Status |
|---|---|---|---|
| 1 | Memilih G02 dan G08 | K01 – Kapasitor bermasalah | Berhasil |
| 2 | Memilih G03 | K02 – Bearing bermasalah | Berhasil |
| 3 | Memilih G04 | K03 – Mekanisme osilasi bermasalah | Berhasil |
| 4 | Memilih G01 dan G06 | K04 – Sambungan listrik bermasalah | Berhasil |
| 5 | Memilih G05 dan G06 | K05 – Motor listrik bermasalah | Berhasil |
| 6 | Memilih G07 | K06 – Pengatur kecepatan bermasalah | Berhasil |
| 7 | Tidak memilih gejala | Sistem menampilkan peringatan | Belum diuji |
| 8 | Memilih G05 dan G08 | Diagnosis tidak ditemukan | Belum diuji |
| 9 | Memilih G02 dan G08 | Penjelasan aturan R01 ditampilkan | Berhasil |

**Keterangan:**
- Berhasil: Fitur berjalan sesuai hasil yang diharapkan.
- Belum diuji: Pengujian belum dilakukan atau belum dikonfirmasi.

## 11. Kesimpulan

SmartFan Expert merupakan aplikasi sistem pakar berbasis web yang menerapkan metode Forward Chaining untuk membantu mendiagnosis kemungkinan kerusakan kipas angin.

Aplikasi ini menyediakan fitur konsultasi, hasil diagnosis, penjelasan proses penalaran, solusi perbaikan, panduan pembersihan, serta pengelolaan basis pengetahuan oleh admin.

Dengan adanya aplikasi ini, pengguna diharapkan dapat memperoleh informasi awal mengenai kemungkinan kerusakan kipas angin dengan lebih mudah.

## 12. Identitas Pengembang

| Keterangan | Identitas |
|---|---|
| Nama | Risma Yanti |
| NIM | 241011401593 |
| Program Studi |Reknik Informatika|
| Universitas | Universitas Pamulang |
| Mata Kuliah | Kecerdasan Bautan |

---

**SmartFan Expert – Sistem Pakar Diagnosis Kerusakan Kipas Angin Menggunakan Metode Forward Chaining.**