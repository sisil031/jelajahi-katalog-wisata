<div align="center">

# 🏝️ JELAJAHI

### ✨ Katalog Destinasi Wisata Indonesia ✨

[![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.6.5-EF4223?style=for-the-badge&logo=codeigniter&logoColor=white)](https://codeigniter.com/)
[![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-MIT-10b981?style=for-the-badge)](LICENSE)

<br/>

**Aplikasi web katalog destinasi wisata Indonesia berbasis CRUD dengan antarmuka modern dark-mode,
efek visual 3D, animasi partikel, dan manajemen multimedia terintegrasi.**

<br/>

*Ujian Praktikum Sistem Multimedia — Universitas Gunadarma — TA 2025/2026*

---

</div>

## 📋 Daftar Isi

- [Tentang Proyek](#-tentang-proyek)
- [Fitur Utama](#-fitur-utama)
- [Tech Stack](#-tech-stack)
- [Arsitektur MVC](#-arsitektur-mvc)
- [Struktur Proyek](#-struktur-proyek)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Instalasi & Setup](#-instalasi--setup)
- [Penggunaan](#-penggunaan)
- [Struktur Database](#-struktur-database)
- [Dokumentasi](#-dokumentasi)

---

## 🌏 Tentang Proyek

**JELAJAHI** adalah aplikasi web katalog destinasi wisata Indonesia yang dibangun menggunakan framework **CodeIgniter 4** dengan arsitektur **MVC (Model-View-Controller)**. Aplikasi ini dikembangkan sebagai proyek Ujian Praktikum mata kuliah **Sistem Multimedia** di Program Studi Sistem Informasi, Universitas Gunadarma.

Aplikasi ini menampilkan destinasi wisata secara visual dan informatif dengan menggabungkan elemen multimedia berupa foto destinasi, deskripsi detail, kategorisasi wisata, serta lokasi geografis — dikemas dalam antarmuka dark-mode yang modern dan interaktif.

---

## 🚀 Fitur Utama

<table>
<tr>
<td width="50%">

### 🎨 Antarmuka & Visual
- 🌙 **Dark Mode** dengan aksen emerald
- ✨ **Animasi Partikel** di background
- 🎴 **3D Tilt Cards** dengan hover effect
- 📜 **Scroll Reveal** animation
- 🎬 **Loading Screen** animasi cinematic
- 📱 **Fully Responsive** — Desktop, Tablet, Mobile

</td>
<td width="50%">

### ⚙️ Fungsional
- ➕ **Create** — Tambah destinasi + upload gambar
- 👁️ **Read** — Halaman index + detail destinasi
- ✏️ **Update** — Edit data + ganti gambar
- 🗑️ **Delete** — Hapus data + file gambar otomatis
- 🖼️ **Drag & Drop** upload dengan preview
- ✅ **Validasi** server-side & client-side

</td>
</tr>
</table>

| Fitur Spesial | Deskripsi |
|:---|:---|
| 🏆 **Karya Unggulan** | Banner showcase 3 destinasi teratas dengan overlay gradient |
| 🔍 **Detail Destinasi** | Halaman detail dengan foto besar, info lengkap & destinasi serupa |
| 📂 **File Management** | Upload otomatis, replace saat edit, cleanup saat hapus |
| 📄 **Manual Book** | Dokumentasi lengkap tersedia dalam format HTML, PDF & DOCX |

---

## 🛠️ Tech Stack

<div align="center">

| Layer | Teknologi | Versi |
|:---:|:---|:---:|
| 🔧 **Backend** | PHP + CodeIgniter 4 | 8.1+ / 4.6.5 |
| 🗄️ **Database** | MySQL | 8.0+ |
| 🎨 **Frontend** | HTML5 + CSS3 + JavaScript | - |
| 📦 **CSS Framework** | Bootstrap 5 (CDN) | 5.3.3 |
| 🖥️ **Web Server** | Apache (XAMPP) | 8.1+ |

</div>

---

## 🏗️ Arsitektur MVC

```
┌─────────────────────────────────────────────────────────┐
│                      BROWSER                            │
│                   (User Request)                        │
└────────────────────────┬────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────┐
│                    ROUTES.PHP                           │
│              (URL → Controller Mapping)                 │
└────────────────────────┬────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────┐
│               CONTROLLER (Gallery.php)                  │
│         index() │ show() │ create() │ store()           │
│         edit()  │ update() │ delete()                   │
└──────┬─────────────────────────────────┬────────────────┘
       │                                 │
       ▼                                 ▼
┌──────────────────┐          ┌──────────────────────────┐
│      MODEL       │          │         VIEWS            │
│ GalleryModel.php │          │  gallery/index.php       │
│                  │          │  gallery/create.php      │
│  • findAll()     │          │  gallery/edit.php        │
│  • find($id)     │          │                          │
│  • insert()      │          │  Komponen:               │
│  • update()      │          │  • Dark Mode UI          │
│  • delete()      │          │  • 3D Cards              │
└────────┬─────────┘          │  • Particle Background   │
         │                    │  • Scroll Reveal         │
         ▼                    └──────────────────────────┘
┌──────────────────┐
│     DATABASE     │
│    db_sismul     │
│  Table: galleries│
└──────────────────┘
```

---

## 📂 Struktur Proyek

```
sismul_project/
│
├── 📄 .env                          # Konfigurasi environment
├── 📄 README.md                     # Dokumentasi proyek (file ini)
├── 📄 MANUAL_BOOK.html              # Manual book (versi web)
├── 📄 MANUAL_BOOK.pdf               # Manual book (versi cetak PDF)
├── 📄 export_docx.js                # Script export DOCX
│
├── 📁 app/                          # Source code aplikasi
│   ├── 📁 Config/
│   │   └── Routes.php               # Konfigurasi routing URL
│   ├── 📁 Controllers/
│   │   └── Gallery.php              # Controller utama (CRUD logic)
│   ├── 📁 Models/
│   │   └── GalleryModel.php         # Model database
│   └── 📁 Views/
│       └── 📁 gallery/
│           ├── index.php            # Halaman utama katalog
│           ├── create.php           # Form tambah destinasi
│           └── edit.php             # Form edit destinasi
│
├── 📁 database/
│   └── db_sismul.sql                # SQL schema + sample data
│
└── 📁 travel/                       # CodeIgniter 4 framework
    ├── composer.json
    ├── spark                        # CLI tool CI4
    ├── 📁 public/
    │   └── 📁 uploads/              # Folder penyimpanan gambar
    └── 📁 vendor/                   # Dependencies (auto-generated)
```

---

## 💻 Persyaratan Sistem

### Perangkat Lunak

| Software | Versi Minimum | Keterangan |
|:---|:---:|:---|
| XAMPP | 8.1+ | Apache + MySQL + PHP |
| PHP | 8.1+ | Dengan extension: `intl`, `mbstring`, `json`, `mysqlnd`, `curl` |
| MySQL | 8.0+ | Atau MariaDB 10.4+ |
| Composer | 2.x | PHP dependency manager |
| Browser | Modern | Chrome / Firefox / Edge |

### Perangkat Keras

| Komponen | Minimum |
|:---|:---|
| Processor | Intel Core i3 / AMD Ryzen 3 |
| RAM | 4 GB |
| Storage | 500 MB |
| Monitor | 1366 × 768 |

---

## ⚡ Instalasi & Setup

### 1️⃣ Clone Repository

```bash
git clone https://github.com/sisil031/jelajahi-katalog-wisata.git
cd jelajahi-katalog-wisata
```

### 2️⃣ Install Dependencies

```bash
cd travel
composer install
```

### 3️⃣ Setup Database

```
1. Buka phpMyAdmin → http://localhost/phpmyadmin
2. Buat database baru: db_sismul
3. Import file: database/db_sismul.sql
```

### 4️⃣ Konfigurasi Environment

Edit file `.env` di folder root (atau `travel/.env`) dan sesuaikan:

```env
database.default.hostname = localhost
database.default.database = db_sismul
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

### 5️⃣ Buat Folder Upload

```bash
mkdir -p travel/public/uploads
```

### 6️⃣ Jalankan Aplikasi

```bash
cd travel
php spark serve
```

### 7️⃣ Buka di Browser

```
🌐 http://localhost:8080
```

---

## 📖 Penggunaan

### Halaman Utama
Menampilkan **Karya Unggulan** (3 banner destinasi teratas) dan **grid katalog** seluruh destinasi dengan efek 3D card dan particle background.

### Tambah Destinasi
Klik tombol **"+ Tambah Destinasi Baru"** → Isi form → Upload gambar (klik atau drag & drop) → Submit.

### Lihat Detail
Klik **card destinasi** untuk melihat halaman detail lengkap dengan foto besar, deskripsi, info lokasi, dan rekomendasi destinasi serupa.

### Edit Destinasi
Di halaman detail, klik tombol **Edit** → Ubah data → Gambar bisa diganti atau tetap menggunakan yang lama → Submit.

### Hapus Destinasi
Di halaman detail, klik tombol **Hapus** → Konfirmasi → Data dan file gambar terhapus otomatis dari server.

---

## 🗄️ Struktur Database

### Database: `db_sismul`

### Tabel: `galleries`

| Kolom | Tipe Data | Keterangan |
|:---|:---|:---|
| `id` | INT(11) AUTO_INCREMENT | Primary Key |
| `judul` | VARCHAR(255) | Nama destinasi wisata |
| `deskripsi` | TEXT | Deskripsi lengkap destinasi |
| `kategori` | VARCHAR(100) | Kategori wisata |
| `fotografer` | VARCHAR(100) | Lokasi / Provinsi |
| `gambar` | VARCHAR(255) | Nama file gambar |
| `created_at` | DATETIME | Timestamp pembuatan |
| `updated_at` | DATETIME | Timestamp pembaruan |

---

## 📚 Dokumentasi

Manual Book tersedia dalam 3 format:

| Format | File | Keterangan |
|:---:|:---|:---|
| 🌐 **HTML** | `MANUAL_BOOK.html` | Buka di browser, bisa export ke DOCX |
| 📕 **PDF** | `MANUAL_BOOK.pdf` | Siap cetak |
| 📘 **DOCX** | Klik tombol di HTML | Generate via tombol "Cetak DOCX" |

---

<div align="center">

## 📝 Lisensi

Proyek ini dikembangkan untuk keperluan akademik — Ujian Praktikum **Sistem Multimedia**
Program Studi Sistem Informasi, **Universitas Gunadarma** — TA 2025/2026

---

**Made with ❤️ and ☕ for Sistem Multimedia**

</div>
