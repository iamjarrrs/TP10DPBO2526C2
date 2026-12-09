# Folder `Views/` (View)

Folder ini berisi **View** (tampilan) dalam bentuk template HTML.

## Perannya di MVVM
- **View** bertugas menampilkan UI ke pengguna.
- File View hanya berisi struktur HTML dan placeholder seperti `{{page_title}}`, `{{book_rows}}`, dll.
- View **tidak** berisi query database dan **tidak** berisi logika bisnis.
- ViewModel yang mengisi placeholder tersebut dengan data dari Model.
- `layout.html` adalah kerangka halaman utama (header, navigasi, footer) yang membungkus konten dari view lain.

Contoh alur: `BookViewModel` membaca `book_list.html`, mengganti `{{book_rows}}` dengan baris data buku, lalu memasukkannya ke `layout.html`.
