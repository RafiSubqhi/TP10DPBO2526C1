# TUGAS PRAKTIKUM 10 DPBO C1

# JANJI
Saya Rafi Subqhi Nuraziz dengan NIM 2408678 mengerjakan Tugas Praktikum 10 dalam mata kuliah Desain Pemrograman Berorientasi Objek untuk keberkahan-Nya maka saya tidak akan melakukan kecurangan seperti yang telah di spesifikasikan. Aamiin.

---

## Deskripsi Program
Aplikasi web berbasis **PHP Native** untuk mengelola data **Manajemen Turnamen Esports** (`esports_db`) menggunakan pola arsitektur **Model-View-ViewModel (MVVM)** dengan konsep **Pure HTML View**. Seluruh antarmuka dipisahkan ke dalam berkas template `.html` murni tanpa tag PHP (`<?php ... ?>`), sementara pengambilan data, sanitasi keamanan, dan *data binding* ditangani sepenuhnya oleh lapisan **ViewModel**.

---

## Fitur Utama
* **Manajemen Data Tim (`tim`):** Menampilkan daftar tim esports, menambah tim baru, mengubah data tim, dan menghapus data tim.
* **Manajemen Cabang Game (`game`):** Menampilkan daftar cabang game yang dipertandingkan, menambah game baru, mengubah data game, dan menghapus data game.
* **Manajemen Data Pemain (`pemain`):** Menampilkan daftar pemain beserta asal timnya (relasi ke tabel `tim`), menambah pemain dengan pilihan dropdown tim, mengubah data pemain, dan menghapus data pemain.
* **Manajemen Jadwal & Skor Pertandingan (`pertandingan`):** Menampilkan catatan pertandingan beserta nama tim dan cabang gamenya (relasi ke tabel `tim` dan `game`), menambah jadwal/hasil pertandingan, mengubah data pertandingan, dan menghapus data pertandingan.

---

## Desain Basis Data
Basis data MySQL (`esports_db`) terdiri dari **4 tabel** dan **3 relasi Primary Key – Foreign Key** (`ON DELETE CASCADE ON UPDATE CASCADE`).

### 1. Tabel `tim` (Master)
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT(11)` | Primary Key, Auto Increment |
| `nama_tim` | `VARCHAR(100)` | Nama tim esports |
| `kota_asal` | `VARCHAR(100)` | Kota asal tim |

### 2. Tabel `game` (Master)
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT(11)` | Primary Key, Auto Increment |
| `nama_game` | `VARCHAR(100)` | Nama cabang game |
| `genre` | `VARCHAR(50)` | Kategori/genre game |

### 3. Tabel `pemain` (Relasi)
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT(11)` | Primary Key, Auto Increment |
| `id_tim` | `INT(11)` | Foreign Key mengacu ke `tim(id)` |
| `nickname` | `VARCHAR(100)` | Nama panggilan pemain di dalam game |
| `role` | `VARCHAR(50)` | Peran/posisi pemain di dalam tim |

### 4. Tabel `pertandingan` (Relasi)
| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT(11)` | Primary Key, Auto Increment |
| `id_tim` | `INT(11)` | Foreign Key mengacu ke `tim(id)` |
| `id_game` | `INT(11)` | Foreign Key mengacu ke `game(id)` |
| `tanggal_tanding` | `DATE` | Tanggal pelaksanaan pertandingan |
| `skor` | `INT(11)` | Perolehan skor tim pada pertandingan |

### Relasi Antar Tabel
* `pemain.id_tim` $\rightarrow$ `tim.id` (One-to-Many: satu tim dapat memiliki banyak pemain).
* `pertandingan.id_tim` $\rightarrow$ `tim.id` (One-to-Many: satu tim dapat mengikuti banyak pertandingan).
* `pertandingan.id_game` $\rightarrow$ `game.id` (One-to-Many: satu cabang game dapat dimainkan dalam banyak pertandingan).

---

## Alur Kerja Program
1. **Routing Permintaan (`index.php`):** Pengguna mengakses `project/index.php` dengan parameter URL `entity` (`tim`, `pemain`, `game`, `pertandingan`) dan `action` (`list`, `add`, `edit`, `store`, `update`, `delete`). `index.php` menginisialisasi koneksi PDO (`config/database.php`), membuat objek **Model**, dan meneruskannya ke **ViewModel** yang sesuai.
2. **Akses Basis Data (`Models/`):** Lapisan Model menjalankan kueri CRUD (`SELECT` dengan `INNER JOIN`, `INSERT`, `UPDATE`, `DELETE`) menggunakan *prepared statement* PDO untuk menjaga keamanan dari *SQL Injection*.
3. **Data Binding & Sanitasi (`ViewModels/`):**
   * Pada aksi `list`, `add`, dan `edit`, ViewModel mengambil data dari Model (termasuk data `tim` dan `game` untuk opsi `<select>` pada form relasi), menyaring nilai output dengan `htmlspecialchars()`, membaca template `.html` menggunakan `file_get_contents()`, mengganti *placeholder* `{{...}}` via `str_replace()`, lalu membungkusnya ke dalam `Views/layout.html`.
   * Pada aksi `store`, `update`, dan `delete`, ViewModel meneruskan input `$_POST` atau parameter `id` ke Model untuk memperbarui database, kemudian mengarahkan ulang (*redirect*) halaman kembali ke daftar entitas terkait.
4. **Antarmuka Pengguna (`Views/`):** Browser merender hasil akhir HTML murni yang sudah terisi data tanpa ada eksekusi logika PHP di dalam berkas tampilan.

---

## Dokumentasi Program

Rekaman demonstrasi berjalannya seluruh fitur CRUD tersedia pada berkas berikut:
* [Video Dokumentasi Screen Record](dokumentasi/dokumentasi.mp4)