<?php

/*
 * Model: LoanModel
 * Peran (MVVM - Model): mengelola data peminjaman di tabel `loans`.
 * Model hanya berurusan dengan database (SQL), tidak dengan HTML/tampilan.
 */
class LoanModel
{
    // Menyimpan koneksi PDO yang dikirim dari index.php.
    public function __construct(private PDO $db) {}

    // Mengambil semua peminjaman beserta nama anggota & judul buku (JOIN relasi).
    public function getAll(): array
    {
        // JOIN dipakai untuk menampilkan nama anggota/buku, bukan hanya id-nya.
        $query = 'SELECT l.id, l.member_id, l.book_id, l.borrowed_on, l.due_on, l.returned_on,
                         m.name AS member_name, b.title AS book_title
                  FROM loans l
                  JOIN members m ON l.member_id = m.id
                  JOIN books b ON l.book_id = b.id
                  ORDER BY l.id DESC';
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu peminjaman berdasarkan id (untuk form edit).
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, member_id, book_id, borrowed_on, due_on, returned_on FROM loans WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // Menambah data peminjaman baru.
    public function create(int $memberId, int $bookId, string $borrowedOn, string $dueOn, string $returnedOn): bool
    {
        $stmt = $this->db->prepare('INSERT INTO loans (member_id, book_id, borrowed_on, due_on, returned_on) VALUES (:member_id, :book_id, :borrowed_on, :due_on, :returned_on)');
        return $stmt->execute([
            ':member_id' => $memberId,
            ':book_id' => $bookId,
            ':borrowed_on' => $borrowedOn,
            ':due_on' => $dueOn,
            // Tanggal kembali boleh kosong, disimpan sebagai NULL.
            ':returned_on' => $returnedOn !== '' ? $returnedOn : null,
        ]);
    }

    // Mengubah data peminjaman yang sudah ada.
    public function update(int $id, int $memberId, int $bookId, string $borrowedOn, string $dueOn, string $returnedOn): bool
    {
        $stmt = $this->db->prepare('UPDATE loans SET member_id = :member_id, book_id = :book_id, borrowed_on = :borrowed_on, due_on = :due_on, returned_on = :returned_on WHERE id = :id');
        return $stmt->execute([
            ':id' => $id,
            ':member_id' => $memberId,
            ':book_id' => $bookId,
            ':borrowed_on' => $borrowedOn,
            ':due_on' => $dueOn,
            ':returned_on' => $returnedOn !== '' ? $returnedOn : null,
        ]);
    }

    // Menghapus data peminjaman berdasarkan id.
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM loans WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
