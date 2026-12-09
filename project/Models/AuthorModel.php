<?php

/*
 * Model: AuthorModel
 * Peran (MVVM - Model): mengelola data penulis di tabel `authors`.
 * Model hanya berurusan dengan database (SQL), tidak dengan HTML/tampilan.
 */
class AuthorModel
{
    // Menyimpan koneksi PDO yang dikirim dari index.php.
    public function __construct(private PDO $db) {}

    // Mengambil semua data penulis dari database.
    public function getAll(): array
    {
        // Query SELECT untuk mengambil seluruh baris penulis.
        $stmt = $this->db->query('SELECT id, name, email, bio FROM authors ORDER BY id DESC');
        // Mengembalikan hasil sebagai array asosiatif.
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu penulis berdasarkan id (dipakai saat form edit).
    public function getById(int $id): ?array
    {
        // Prepared statement agar aman dari SQL injection.
        $stmt = $this->db->prepare('SELECT id, name, email, bio FROM authors WHERE id = :id');
        // Menjalankan query dengan parameter id.
        $stmt->execute([':id' => $id]);
        // Ambil satu baris hasil.
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Jika data ditemukan kembalikan array, jika tidak kembalikan null.
        return $row !== false ? $row : null;
    }

    // Menambah data penulis baru ke database.
    public function create(string $name, string $email, string $bio): bool
    {
        // Query INSERT dengan named parameter.
        $stmt = $this->db->prepare('INSERT INTO authors (name, email, bio) VALUES (:name, :email, :bio)');
        // Eksekusi query; bio kosong disimpan sebagai null.
        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':bio' => $bio !== '' ? $bio : null,
        ]);
    }

    // Mengubah data penulis yang sudah ada.
    public function update(int $id, string $name, string $email, string $bio): bool
    {
        // Query UPDATE berdasarkan id.
        $stmt = $this->db->prepare('UPDATE authors SET name = :name, email = :email, bio = :bio WHERE id = :id');
        // Eksekusi query dengan data baru.
        return $stmt->execute([
            ':id' => $id,
            ':name' => $name,
            ':email' => $email,
            ':bio' => $bio !== '' ? $bio : null,
        ]);
    }

    // Menghapus data penulis berdasarkan id.
    public function delete(int $id): bool
    {
        // Query DELETE berdasarkan id.
        $stmt = $this->db->prepare('DELETE FROM authors WHERE id = :id');
        // Eksekusi penghapusan.
        return $stmt->execute([':id' => $id]);
    }
}
