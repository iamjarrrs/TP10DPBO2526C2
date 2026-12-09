# TP10DPBO2526C2

# Janji
Saya Afit Fajar dengan NIM 2501826 mengerjakan Tugas Praktikum 10 pada Mata Kuliah Desain dan Pemrograman Berorientasi Objek (DPBO) untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

# Panduan MVVM — Ruang Baca

Aplikasi ini adalah sistem pengelolaan perpustakaan dengan PHP Native dan database MySQL/MariaDB. Pola **MVVM** memisahkan tanggung jawab data, tampilan, dan penghubung keduanya.

## Struktur file

```text
TP10DPBO2526C2/
├── README.md                     # Janji tugas dan panduan aplikasi/MVVM
└── project/
    ├── index.php                 # Entry point dan router
    ├── config/
    │   └── database.php          # Koneksi PDO
    ├── database/
    │   └── perpustakaan.sql      # Skema, relasi, dan data contoh
    ├── Models/
    │   ├── AuthorModel.php
    │   ├── BookModel.php
    │   ├── CategoryModel.php
    │   ├── LoanModel.php
    │   └── MemberModel.php
    ├── ViewModels/
    │   ├── AuthorViewModel.php
    │   ├── BookViewModel.php
    │   ├── CategoryViewModel.php
    │   ├── LoanViewModel.php
    │   └── MemberViewModel.php
    ├── Views/
    │   ├── author_form.html
    │   ├── author_list.html
    │   ├── book_form.html
    │   ├── book_list.html
    │   ├── category_form.html
    │   ├── category_list.html
    │   ├── layout.html
    │   ├── loan_form.html
    │   ├── loan_list.html
    │   ├── member_form.html
    │   ├── member_list.html
    │   └── README.md             # Penjelasan fungsi View
    └── assets/
        └── style.css             # Gaya/tampilan aplikasi
```

## Database dan relasi data

Skema database berada di [`project/database/perpustakaan.sql`](project/database/perpustakaan.sql). File tersebut membuat database `perpustakaan_mvvm` dengan charset `utf8mb4`, membuat tabel, mendefinisikan relasi, lalu memasukkan beberapa data contoh. Koneksi aplikasinya dibuat di [`project/config/database.php`](project/config/database.php) menggunakan PDO dan dipakai oleh Model untuk menjalankan query.

| Tabel | Isi dan kolom penting |
| --- | --- |
| `authors` | Data penulis: `id`, `name`, `email`, `bio`, dan `created_at`. Email harus unik; bio boleh kosong. |
| `categories` | Data kategori: `id`, `name`, dan `description`. Nama kategori harus unik. |
| `books` | Data buku: `id`, `title`, `isbn`, `published_year`, `stock`, `author_id`, dan `category_id`. ISBN harus unik. |
| `members` | Data anggota: `id`, `name`, `email`, `phone`, dan `joined_on`. Email harus unik. |
| `loans` | Data peminjaman: `id`, `member_id`, `book_id`, `borrowed_on`, `due_on`, dan `returned_on`. `returned_on` boleh kosong jika buku belum tercatat dikembalikan. |

Relasi antar tabel memakai foreign key:

- Satu penulis dapat memiliki banyak buku; setiap buku merujuk ke satu penulis lewat `books.author_id`.
- Satu kategori dapat digunakan oleh banyak buku; setiap buku merujuk ke satu kategori lewat `books.category_id`.
- Satu anggota dapat memiliki banyak catatan peminjaman; setiap peminjaman merujuk ke anggota lewat `loans.member_id`.
- Satu buku dapat tercatat di banyak peminjaman; setiap peminjaman merujuk ke buku lewat `loans.book_id`.

Foreign key mengizinkan perubahan ID induk diteruskan ke data terkait (`ON UPDATE CASCADE`), tetapi mencegah penghapusan penulis, kategori, anggota, atau buku yang masih direferensikan (`ON DELETE RESTRICT`). Semua tabel memakai ID otomatis sebagai primary key. SQL juga menyertakan data contoh penulis, kategori, buku, anggota, dan peminjaman agar aplikasi dapat langsung dicoba.

## Apa itu MVVM di aplikasi ini?

- **Model** mengakses database. Model membaca atau mengubah data, tetapi tidak membuat HTML.
- **View** adalah template HTML untuk halaman. View menampilkan struktur dan placeholder, tetapi tidak mengambil data dari database.
- **ViewModel** menjadi penghubung Model dan View. ViewModel meminta data dari Model, menyiapkannya untuk tampilan, mengisi placeholder, dan meneruskan operasi data ke Model.
- **`index.php`** mengatur permintaan masuk dan memilih Model serta ViewModel yang akan digunakan. File ini adalah router/entry point, bukan bagian inti dari tiga komponen MVVM.

Penerapan di sini menggunakan PHP server-side. ViewModel membaca file HTML, mengganti placeholder seperti `{{author_rows}}` dengan `str_replace()`, lalu mengembalikan HTML. Jadi, aplikasi ini tidak menggunakan data-binding otomatis seperti sebagian framework MVVM.

## Alur program

### Contoh: membuka daftar penulis

1. Pengguna membuka `index.php?entity=authors&action=list`.
2. `index.php` membaca `entity` dan `action`, membuat `AuthorModel` dan `AuthorViewModel`, lalu memilih template daftar penulis.
3. Router memanggil `AuthorViewModel::renderList()`.
4. ViewModel meminta daftar data kepada `AuthorModel::getAll()`.
5. Model menggunakan koneksi PDO untuk menjalankan query dan mengembalikan data kepada ViewModel.
6. ViewModel menyusun baris HTML tabel, mengamankan nilai teks dengan `htmlspecialchars()`, lalu mengganti placeholder di `author_list.html`.
7. ViewModel memasukkan isi halaman ke `layout.html` dan mengembalikan HTML lengkap.
8. `index.php` mengirimkan HTML tersebut ke browser.

### Contoh: menambah atau mengubah data

1. Pengguna membuka form tambah, atau memilih ubah pada salah satu baris data.
2. Router meminta ViewModel menampilkan form. Untuk proses ubah, ViewModel meminta data lama berdasarkan ID kepada Model agar field form terisi.
3. Ketika form dikirim, `index.php` membaca nilai `$_POST`.
4. Router memanggil fungsi tambah atau ubah pada ViewModel.
5. ViewModel meneruskan data ke fungsi `create()` atau `update()` pada Model.
6. Model menjalankan query database. Setelah operasi selesai, router mengarahkan pengguna kembali ke halaman daftar.

### Contoh: menghapus data

1. Pengguna memilih tautan hapus yang membawa jenis aksi dan ID data.
2. `index.php` memanggil fungsi hapus pada ViewModel yang sesuai.
3. ViewModel meneruskan ID kepada fungsi `delete()` pada Model.
4. Setelah operasi selesai, router mengarahkan pengguna kembali ke daftar.

## Penjelasan file aplikasi

### File utama dan konfigurasi

| File | Kegunaan |
| --- | --- |
| [`project/index.php`](project/index.php) | Entry point dan router. Memuat koneksi, Model, dan ViewModel; membaca `entity`/`action`; memanggil fungsi yang sesuai; menampilkan HTML atau mengarahkan kembali setelah operasi data. |
| [`project/config/database.php`](project/config/database.php) | Membuat koneksi PDO `$pdo` ke MySQL/MariaDB. Koneksi ini diberikan kepada Model saat Model dibuat. |
| [`project/database/perpustakaan.sql`](project/database/perpustakaan.sql) | Membuat database, tabel, relasi antartabel, dan data contoh yang dipakai aplikasi. |
| [`project/assets/style.css`](project/assets/style.css) | Mengatur tampilan visual, seperti warna, tata letak, tabel, tombol, dan form. |

### Model — folder `Models/`

Setiap Model menerima koneksi PDO dan berisi fungsi untuk mengakses data:

- `getAll()` mengambil semua data untuk daftar.
- `getById()` mengambil satu data berdasarkan ID, misalnya untuk mengisi form edit.
- `create()` menambah data.
- `update()` mengubah data.
- `delete()` menghapus data.

| File | Data yang dikelola |
| --- | --- |
| [`project/Models/AuthorModel.php`](project/Models/AuthorModel.php) | Data penulis. |
| [`project/Models/CategoryModel.php`](project/Models/CategoryModel.php) | Data kategori buku. |
| [`project/Models/BookModel.php`](project/Models/BookModel.php) | Data buku, termasuk relasi penulis dan kategori. |
| [`project/Models/MemberModel.php`](project/Models/MemberModel.php) | Data anggota perpustakaan. |
| [`project/Models/LoanModel.php`](project/Models/LoanModel.php) | Data peminjaman, termasuk relasi anggota dan buku. |

Model tidak menentukan cara data ditampilkan dan tidak menghasilkan HTML. Dengan begitu, urusan database tetap terpisah dari tampilan.

### ViewModel — folder `ViewModels/`

Setiap ViewModel mengatur komunikasi antara Model dan View untuk satu jenis data. Fungsi `renderList()` menyiapkan halaman daftar, `renderForm()` menyiapkan form tambah/edit, sedangkan fungsi tambah, ubah, dan hapus meneruskan operasi kepada Model. Fungsi bantu di dalam ViewModel mengisi template dan mengamankan teks untuk HTML.

| File | Kegunaan |
| --- | --- |
| [`project/ViewModels/AuthorViewModel.php`](project/ViewModels/AuthorViewModel.php) | Menyiapkan daftar dan form penulis, serta meneruskan operasi tambah/ubah/hapus penulis. |
| [`project/ViewModels/CategoryViewModel.php`](project/ViewModels/CategoryViewModel.php) | Menyiapkan daftar dan form kategori, serta meneruskan operasi tambah/ubah/hapus kategori. |
| [`project/ViewModels/BookViewModel.php`](project/ViewModels/BookViewModel.php) | Menyiapkan daftar dan form buku, termasuk pilihan penulis dan kategori, serta meneruskan operasi data buku. |
| [`project/ViewModels/MemberViewModel.php`](project/ViewModels/MemberViewModel.php) | Menyiapkan daftar dan form anggota, serta meneruskan operasi tambah/ubah/hapus anggota. |
| [`project/ViewModels/LoanViewModel.php`](project/ViewModels/LoanViewModel.php) | Menyiapkan daftar dan form peminjaman, termasuk data anggota dan buku, serta meneruskan operasi data peminjaman. |

### View — folder `Views/`

View hanya berisi struktur HTML dan placeholder. ViewModel mengisi placeholder sebelum hasilnya dikirim ke browser. File `*_list.html` adalah template daftar, file `*_form.html` adalah template form, dan `layout.html` membungkus konten dengan kerangka halaman bersama.

| File | Kegunaan |
| --- | --- |
| [`project/Views/layout.html`](project/Views/layout.html) | Kerangka HTML bersama, termasuk navigasi dan placeholder judul serta isi halaman. |
| [`project/Views/author_list.html`](project/Views/author_list.html) | Template tabel daftar penulis. |
| [`project/Views/author_form.html`](project/Views/author_form.html) | Template form tambah/ubah penulis. |
| [`project/Views/category_list.html`](project/Views/category_list.html) | Template tabel daftar kategori. |
| [`project/Views/category_form.html`](project/Views/category_form.html) | Template form tambah/ubah kategori. |
| [`project/Views/book_list.html`](project/Views/book_list.html) | Template tabel daftar buku. |
| [`project/Views/book_form.html`](project/Views/book_form.html) | Template form tambah/ubah buku. |
| [`project/Views/member_list.html`](project/Views/member_list.html) | Template tabel daftar anggota. |
| [`project/Views/member_form.html`](project/Views/member_form.html) | Template form tambah/ubah anggota. |
| [`project/Views/loan_list.html`](project/Views/loan_list.html) | Template tabel daftar peminjaman. |
| [`project/Views/loan_form.html`](project/Views/loan_form.html) | Template form tambah/ubah peminjaman. |

# Dokumentasi

https://github.com/user-attachments/assets/69c70650-eda6-4988-8c25-34d2ccb99359
