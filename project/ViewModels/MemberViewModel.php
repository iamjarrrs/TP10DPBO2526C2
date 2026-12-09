<?php

/*
 * ViewModel: MemberViewModel
 * Peran (MVVM - ViewModel): penghubung antara MemberModel (data) dan View (HTML).
 */
class MemberViewModel
{
    // Menerima MemberModel dari index.php.
    public function __construct(private MemberModel $model) {}

    // Menyiapkan halaman daftar anggota.
    public function renderList(string $viewPath): string
    {
        // Ambil data anggota dari Model.
        $members = $this->model->getAll();
        $rowsHtml = '';

        // Ubah tiap data menjadi baris tabel HTML.
        foreach ($members as $item) {
            $id = (int) $item['id'];
            $name = $this->escape((string) $item['name']);
            $email = $this->escape((string) $item['email']);
            $phone = $this->escape((string) $item['phone']);
            $joinedOn = $this->escape((string) $item['joined_on']);

            $rowsHtml .= "<tr>
                <td>{$name}</td>
                <td>{$email}</td>
                <td>{$phone}</td>
                <td>{$joinedOn}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=members&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=members&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus anggota ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Anggota';

        // Isi template list.
        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{member_rows}}' => $rowsHtml ?: '<tr><td colspan="5">Data kosong</td></tr>',
        ]);
    }

    // Menyiapkan halaman form tambah/edit anggota.
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        // Ambil data lama jika mode edit.
        $member = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $member !== null;

        $formTitle = $isEdit ? 'Edit Anggota' : 'Tambah Anggota';
        $formAction = $isEdit
            ? 'index.php?entity=members&action=update&id=' . (int) $member['id']
            : 'index.php?entity=members&action=save';
        $name = $isEdit ? $this->escape((string) $member['name']) : '';
        $email = $isEdit ? $this->escape((string) $member['email']) : '';
        $phone = $isEdit ? $this->escape((string) $member['phone']) : '';
        $joinedOn = $isEdit ? $this->escape((string) $member['joined_on']) : '';

        // Isi template form.
        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{name}}' => $name,
            '{{email}}' => $email,
            '{{phone}}' => $phone,
            '{{joined_on}}' => $joinedOn,
        ]);
    }

    // Teruskan aksi tambah ke Model.
    public function addMember(string $name, string $email, string $phone, string $joinedOn): bool
    {
        return $this->model->create($name, $email, $phone, $joinedOn);
    }

    // Teruskan aksi ubah ke Model.
    public function updateMember(int $id, string $name, string $email, string $phone, string $joinedOn): bool
    {
        return $this->model->update($id, $name, $email, $phone, $joinedOn);
    }

    // Teruskan aksi hapus ke Model.
    public function deleteMember(int $id): bool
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
