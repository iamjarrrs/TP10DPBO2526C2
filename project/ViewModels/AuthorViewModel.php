<?php

/*
 * ViewModel: AuthorViewModel
 * Peran (MVVM - ViewModel): penghubung antara AuthorModel (data) dan View (HTML).
 * - Mengambil data dari Model.
 * - Menyiapkan HTML (mengisi placeholder template).
 * - Meneruskan aksi tambah/ubah/hapus ke Model.
 */
class AuthorViewModel
{
    // Menerima AuthorModel lewat constructor (dependency injection).
    // Jadi ViewModel tidak membuat koneksi DB sendiri, tapi memakai Model.
    public function __construct(private AuthorModel $model) {}

    // Menyiapkan halaman daftar penulis.
    public function renderList(string $viewPath): string
    {
        // 1) Minta data ke Model.
        $authors = $this->model->getAll();
        $rowsHtml = '';

        // 2) Olah data menjadi baris-baris HTML tabel.
        foreach ($authors as $item) {
            $id = (int) $item['id'];
            // escape() dipakai agar teks aman ditampilkan di HTML.
            $name = $this->escape((string) $item['name']);
            $email = $this->escape((string) $item['email']);
            $bio = $this->escape((string) ($item['bio'] ?? ''));

            // Buat satu baris <tr> untuk satu data penulis.
            $rowsHtml .= "<tr>
                <td>{$name}</td>
                <td>{$email}</td>
                <td>" . ($bio !== '' ? $bio : '-') . "</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=authors&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=authors&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus penulis ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Penulis';

        // 3) Kirim data ke template View (placeholder diganti nilai asli).
        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{author_rows}}' => $rowsHtml ?: '<tr><td colspan="4">Data kosong</td></tr>',
        ]);
    }

    // Menyiapkan halaman form tambah/edit penulis.
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        // Jika ada id, ambil data lama dari Model (mode edit).
        $author = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $author !== null;

        // Tentukan judul form dan action URL.
        $formTitle = $isEdit ? 'Edit Penulis' : 'Tambah Penulis';
        $formAction = $isEdit
            ? 'index.php?entity=authors&action=update&id=' . (int) $author['id']
            : 'index.php?entity=authors&action=save';
        // Isi field form: kalau edit pakai data lama, kalau tambah kosong.
        $name = $isEdit ? $this->escape((string) $author['name']) : '';
        $email = $isEdit ? $this->escape((string) $author['email']) : '';
        $bio = $isEdit ? $this->escape((string) ($author['bio'] ?? '')) : '';

        // Isi placeholder template form.
        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{name}}' => $name,
            '{{email}}' => $email,
            '{{bio}}' => $bio,
        ]);
    }

    // Aksi tambah: diteruskan ke Model.
    public function addAuthor(string $name, string $email, string $bio): bool
    {
        return $this->model->create($name, $email, $bio);
    }

    // Aksi ubah: diteruskan ke Model.
    public function updateAuthor(int $id, string $name, string $email, string $bio): bool
    {
        return $this->model->update($id, $name, $email, $bio);
    }

    // Aksi hapus: diteruskan ke Model.
    public function deleteAuthor(int $id): bool
    {
        return $this->model->delete($id);
    }

    // Helper untuk me-render View: baca template, ganti placeholder, lalu masukkan ke layout.
    private function renderView(string $viewPath, string $pageTitle, array $bindings): string
    {
        // Baca file template view dan ganti placeholder {{...}} dengan data.
        $content = str_replace(array_keys($bindings), array_values($bindings), (string) file_get_contents($viewPath));
        // Layout berada di folder Views yang sama.
        $layoutPath = dirname($viewPath) . '/layout.html';

        // Masukkan konten ke layout utama, lalu kembalikan HTML lengkap.
        return str_replace(
            ['{{page_title}}', '{{content}}'],
            [$this->escape($pageTitle), $content],
            (string) file_get_contents($layoutPath)
        );
    }

    // Helper untuk mengamankan teks sebelum ditampilkan ke HTML (anti XSS).
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
