<?php

/*
 * ViewModel: CategoryViewModel
 * Peran (MVVM - ViewModel): penghubung antara CategoryModel (data) dan View (HTML).
 */
class CategoryViewModel
{
    // Menerima CategoryModel dari index.php.
    public function __construct(private CategoryModel $model) {}

    // Menyiapkan halaman daftar kategori.
    public function renderList(string $viewPath): string
    {
        // Ambil data kategori dari Model.
        $categories = $this->model->getAll();
        $rowsHtml = '';

        // Ubah tiap data menjadi baris tabel HTML.
        foreach ($categories as $item) {
            $id = (int) $item['id'];
            $name = $this->escape((string) $item['name']);
            $description = $this->escape((string) ($item['description'] ?? ''));

            $rowsHtml .= "<tr>
                <td>{$name}</td>
                <td>" . ($description !== '' ? $description : '-') . "</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=categories&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=categories&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus kategori ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Kategori';

        // Isi template list dengan data yang sudah disiapkan.
        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{category_rows}}' => $rowsHtml ?: '<tr><td colspan="3">Data kosong</td></tr>',
        ]);
    }

    // Menyiapkan halaman form tambah/edit kategori.
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        // Ambil data lama jika mode edit.
        $category = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $category !== null;

        $formTitle = $isEdit ? 'Edit Kategori' : 'Tambah Kategori';
        $formAction = $isEdit
            ? 'index.php?entity=categories&action=update&id=' . (int) $category['id']
            : 'index.php?entity=categories&action=save';
        $name = $isEdit ? $this->escape((string) $category['name']) : '';
        $description = $isEdit ? $this->escape((string) ($category['description'] ?? '')) : '';

        // Isi template form.
        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{name}}' => $name,
            '{{description}}' => $description,
        ]);
    }

    // Teruskan aksi tambah ke Model.
    public function addCategory(string $name, string $description): bool
    {
        return $this->model->create($name, $description);
    }

    // Teruskan aksi ubah ke Model.
    public function updateCategory(int $id, string $name, string $description): bool
    {
        return $this->model->update($id, $name, $description);
    }

    // Teruskan aksi hapus ke Model.
    public function deleteCategory(int $id): bool
    {
        return $this->model->delete($id);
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
