<?php

/*
 * Model: BookModel
 * Peran (MVVM - Model): mengelola data buku di tabel `books`.
 * Model hanya berurusan dengan database (SQL), tidak dengan HTML/tampilan.
 */
class BookModel
{
    // Menyimpan koneksi PDO yang dikirim dari index.php.
    public function __construct(private PDO $db) {}

    // Mengambil semua buku beserta nama penulis & kategori (JOIN relasi).
    public function getAll(): array
    {
        // JOIN dipakai karena tabel books menyimpan author_id/category_id (foreign key).
        $query = 'SELECT b.id, b.title, b.isbn, b.published_year, b.stock, b.author_id, b.category_id,
                         a.name AS author_name, c.name AS category_name
                  FROM books b
                  JOIN authors a ON b.author_id = a.id
                  JOIN categories c ON b.category_id = c.id
                  ORDER BY b.id DESC';
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu buku berdasarkan id (untuk form edit).
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, title, isbn, published_year, stock, author_id, category_id FROM books WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // Menambah buku baru ke database.
    public function create(string $title, string $isbn, int $publishedYear, int $stock, int $authorId, int $categoryId): bool
    {
        $stmt = $this->db->prepare('INSERT INTO books (title, isbn, published_year, stock, author_id, category_id) VALUES (:title, :isbn, :published_year, :stock, :author_id, :category_id)');
        return $stmt->execute([
            ':title' => $title,
            ':isbn' => $isbn,
            ':published_year' => $publishedYear,
            ':stock' => $stock,
            ':author_id' => $authorId,
            ':category_id' => $categoryId,
        ]);
    }

    // Mengubah data buku yang sudah ada.
    public function update(int $id, string $title, string $isbn, int $publishedYear, int $stock, int $authorId, int $categoryId): bool
    {
        $stmt = $this->db->prepare('UPDATE books SET title = :title, isbn = :isbn, published_year = :published_year, stock = :stock, author_id = :author_id, category_id = :category_id WHERE id = :id');
        return $stmt->execute([
            ':id' => $id,
            ':title' => $title,
            ':isbn' => $isbn,
            ':published_year' => $publishedYear,
            ':stock' => $stock,
            ':author_id' => $authorId,
            ':category_id' => $categoryId,
        ]);
    }

    // Hapus buku hanya jika tidak ada riwayat peminjaman yang merujuk kepadanya.
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM books
             WHERE id = :id
               AND NOT EXISTS (SELECT 1 FROM loans WHERE book_id = :loan_book_id)'
        );

        try {
            $stmt->execute([
                ':id' => $id,
                ':loan_book_id' => $id,
            ]);
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23000') {
                throw $exception;
            }

            return false;
        }

        return $stmt->rowCount() > 0;
    }
}
