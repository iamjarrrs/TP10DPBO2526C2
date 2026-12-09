<?php

/*
 * ViewModel: LoanViewModel
 * Peran (MVVM - ViewModel): penghubung antara LoanModel (data) dan View (HTML).
 * Catatan: butuh MemberModel & BookModel untuk mengisi dropdown relasi.
 */
class LoanViewModel
{
    // Menerima model peminjaman + model relasi (anggota/buku) dari index.php.
    public function __construct(
        private LoanModel $loanModel,
        private MemberModel $memberModel,
        private BookModel $bookModel
    ) {}

    // Menyiapkan halaman daftar peminjaman.
    public function renderList(string $viewPath): string
    {
        // Ambil data peminjaman dari Model (sudah JOIN nama anggota & judul buku).
        $loans = $this->loanModel->getAll();
        $rowsHtml = '';

        // Ubah tiap data peminjaman menjadi baris tabel HTML.
        foreach ($loans as $item) {
            $id = (int) $item['id'];
            $member = $this->escape((string) $item['member_name']);
            $book = $this->escape((string) $item['book_title']);
            $borrowedOn = $this->escape((string) $item['borrowed_on']);
            $dueOn = $this->escape((string) $item['due_on']);
            $returnedOn = $this->escape((string) ($item['returned_on'] ?? ''));

            $rowsHtml .= "<tr>
                <td>{$member}</td>
                <td>{$book}</td>
                <td>{$borrowedOn}</td>
                <td>{$dueOn}</td>
                <td>" . ($returnedOn !== '' ? $returnedOn : '-') . "</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=loans&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=loans&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus peminjaman ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Peminjaman';

        // Isi template list.
        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{loan_rows}}' => $rowsHtml ?: '<tr><td colspan="6">Data kosong</td></tr>',
        ]);
    }

    // Menyiapkan halaman form tambah/edit peminjaman.
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        // Ambil data peminjaman lama jika mode edit.
        $loan = $id !== null ? $this->loanModel->getById($id) : null;
        $isEdit = $loan !== null;

        // Id relasi yang dipilih (untuk option "selected").
        $selectedMemberId = $isEdit ? (int) $loan['member_id'] : null;
        $selectedBookId = $isEdit ? (int) $loan['book_id'] : null;

        // Bangun <option> anggota dari data MemberModel.
        $memberOptions = '';
        foreach ($this->memberModel->getAll() as $member) {
            $memberId = (int) $member['id'];
            $selected = $memberId === $selectedMemberId ? ' selected' : '';
            $label = $this->escape((string) $member['name']);
            $memberOptions .= "<option value=\"{$memberId}\"{$selected}>{$label}</option>";
        }

        // Bangun <option> buku dari data BookModel.
        $bookOptions = '';
        foreach ($this->bookModel->getAll() as $book) {
            $bookId = (int) $book['id'];
            $selected = $bookId === $selectedBookId ? ' selected' : '';
            $label = $this->escape((string) $book['title']);
            $bookOptions .= "<option value=\"{$bookId}\"{$selected}>{$label}</option>";
        }

        $formTitle = $isEdit ? 'Edit Peminjaman' : 'Tambah Peminjaman';
        $formAction = $isEdit
            ? 'index.php?entity=loans&action=update&id=' . (int) $loan['id']
            : 'index.php?entity=loans&action=save';

        // Isi template form.
        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{member_options}}' => $memberOptions,
            '{{book_options}}' => $bookOptions,
            '{{borrowed_on}}' => $isEdit ? $this->escape((string) $loan['borrowed_on']) : '',
            '{{due_on}}' => $isEdit ? $this->escape((string) $loan['due_on']) : '',
            '{{returned_on}}' => $isEdit ? $this->escape((string) ($loan['returned_on'] ?? '')) : '',
        ]);
    }

    // Teruskan aksi tambah ke Model.
    public function addLoan(int $memberId, int $bookId, string $borrowedOn, string $dueOn, string $returnedOn): bool
    {
        return $this->loanModel->create($memberId, $bookId, $borrowedOn, $dueOn, $returnedOn);
    }

    // Teruskan aksi ubah ke Model.
    public function updateLoan(int $id, int $memberId, int $bookId, string $borrowedOn, string $dueOn, string $returnedOn): bool
    {
        return $this->loanModel->update($id, $memberId, $bookId, $borrowedOn, $dueOn, $returnedOn);
    }

    // Teruskan aksi hapus ke Model.
    public function deleteLoan(int $id): bool
    {
        return $this->loanModel->delete($id);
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
