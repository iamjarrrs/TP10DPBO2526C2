<?php

/*
 * ViewModel: BookViewModel
 * Peran (MVVM - ViewModel): penghubung antara BookModel (data) dan View (HTML).
 * Catatan: butuh AuthorModel & CategoryModel juga untuk mengisi dropdown relasi.
 */
class BookViewModel
{
    // Menerima model buku + model relasi (penulis/kategori) dari index.php.
    public function __construct(
        private BookModel $bookModel,
        private AuthorModel $authorModel,
        private CategoryModel $categoryModel
    ) {}

    // Menyiapkan halaman daftar buku.
    public function renderList(string $viewPath, bool $deleteFailed = false): string
    {
        // Ambil data buku dari Model (sudah JOIN nama penulis & kategori).
        $books = $this->bookModel->getAll();
        $rowsHtml = '';

        // Ubah tiap data buku menjadi baris tabel HTML.
        foreach ($books as $item) {
            $id = (int) $item['id'];
            $title = $this->escape((string) $item['title']);
            $isbn = $this->escape((string) $item['isbn']);
            $publishedYear = (int) $item['published_year'];
            $stock = (int) $item['stock'];
            $author = $this->escape((string) $item['author_name']);
            $category = $this->escape((string) $item['category_name']);

            $rowsHtml .= "<tr>
                <td>{$title}</td>
                <td>{$isbn}</td>
                <td>{$publishedYear}</td>
                <td>{$stock}</td>
                <td>{$author}</td>
                <td>{$category}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=books&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=books&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus buku ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Buku';

        // Isi template list.
        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{delete_message}}' => $deleteFailed
                ? '<p class="notice notice-error" role="alert">Buku tidak dapat dihapus. Buku mungkin masih memiliki riwayat peminjaman, atau data buku sudah tidak tersedia.</p>'
                : '',
            '{{book_rows}}' => $rowsHtml ?: '<tr><td colspan="7">Data kosong</td></tr>',
        ]);
    }

    // Menyiapkan halaman form tambah/edit buku.
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        // Ambil data buku lama jika mode edit.
        $book = $id !== null ? $this->bookModel->getById($id) : null;
        $isEdit = $book !== null;

        // Id relasi yang dipilih (untuk menandai option "selected").
        $selectedAuthorId = $isEdit ? (int) $book['author_id'] : null;
        $selectedCategoryId = $isEdit ? (int) $book['category_id'] : null;

        // Bangun <option> penulis dari data AuthorModel.
        $authorOptions = '';
        foreach ($this->authorModel->getAll() as $author) {
            $authorId = (int) $author['id'];
            $selected = $authorId === $selectedAuthorId ? ' selected' : '';
            $label = $this->escape((string) $author['name']);
            $authorOptions .= "<option value=\"{$authorId}\"{$selected}>{$label}</option>";
        }

        // Bangun <option> kategori dari data CategoryModel.
        $categoryOptions = '';
        foreach ($this->categoryModel->getAll() as $category) {
            $categoryId = (int) $category['id'];
            $selected = $categoryId === $selectedCategoryId ? ' selected' : '';
            $label = $this->escape((string) $category['name']);
            $categoryOptions .= "<option value=\"{$categoryId}\"{$selected}>{$label}</option>";
        }

        $formTitle = $isEdit ? 'Edit Buku' : 'Tambah Buku';
        $formAction = $isEdit
            ? 'index.php?entity=books&action=update&id=' . (int) $book['id']
            : 'index.php?entity=books&action=save';

        // Isi template form.
        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{title}}' => $isEdit ? $this->escape((string) $book['title']) : '',
            '{{isbn}}' => $isEdit ? $this->escape((string) $book['isbn']) : '',
            '{{published_year}}' => $isEdit ? $this->escape((string) $book['published_year']) : '',
            '{{stock}}' => $isEdit ? $this->escape((string) $book['stock']) : '0',
            '{{author_options}}' => $authorOptions,
            '{{category_options}}' => $categoryOptions,
        ]);
    }

    // Teruskan aksi tambah ke Model.
    public function addBook(string $title, string $isbn, int $publishedYear, int $stock, int $authorId, int $categoryId): bool
    {
        return $this->bookModel->create($title, $isbn, $publishedYear, $stock, $authorId, $categoryId);
    }

    // Teruskan aksi ubah ke Model.
    public function updateBook(int $id, string $title, string $isbn, int $publishedYear, int $stock, int $authorId, int $categoryId): bool
    {
        return $this->bookModel->update($id, $title, $isbn, $publishedYear, $stock, $authorId, $categoryId);
    }

    // Teruskan aksi hapus ke Model.
    public function deleteBook(int $id): bool
    {
        return $this->bookModel->delete($id);
    }

    // Render template view + layout dengan placeholder.
    private function renderView(string $viewPath, string $pageTitle, array $bindings): string
    {
        $content = str_replace(array_keys($bindings), array_values($bindings), (string) file_get_contents($viewPath));
        $layoutPath = dirname($viewPath) . '/layout.html';

        return str_replace(
            ['{{page_title}}', '{{content}}'],
            [$this->escape($pageTitle), $content],
            (string) file_get_contents($layoutPath)
        );
    }

    // Amankan teks agar tidak dieksekusi sebagai HTML/script.
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
