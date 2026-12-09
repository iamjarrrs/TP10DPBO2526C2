<?php

/*
 * Model: CategoryModel
 * Peran (MVVM - Model): mengelola data kategori di tabel `categories`.
 * Model hanya berurusan dengan database (SQL), tidak dengan HTML/tampilan.
 */
class CategoryModel
{
    // Menyimpan koneksi PDO yang dikirim dari index.php.
    public function __construct(private PDO $db) {}

    // Mengambil semua data kategori dari database.
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, name, description FROM categories ORDER BY id DESC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu kategori berdasarkan id (untuk form edit).
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, description FROM categories WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // Menambah kategori baru ke database.
    public function create(string $name, string $description): bool
    {
        $stmt = $this->db->prepare('INSERT INTO categories (name, description) VALUES (:name, :description)');
        return $stmt->execute([
            ':name' => $name,
            ':description' => $description,
        ]);
    }

    // Mengubah data kategori yang sudah ada.
    public function update(int $id, string $name, string $description): bool
    {
        $stmt = $this->db->prepare('UPDATE categories SET name = :name, description = :description WHERE id = :id');
        return $stmt->execute([
            ':id' => $id,
            ':name' => $name,
            ':description' => $description,
        ]);
    }

    // Menghapus kategori berdasarkan id.
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
