<?php

/*
 * Model: MemberModel
 * Peran (MVVM - Model): mengelola data anggota di tabel `members`.
 * Model hanya berurusan dengan database (SQL), tidak dengan HTML/tampilan.
 */
class MemberModel
{
    // Menyimpan koneksi PDO yang dikirim dari index.php.
    public function __construct(private PDO $db) {}

    // Mengambil semua data anggota dari database.
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, name, email, phone, joined_on FROM members ORDER BY id DESC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil satu anggota berdasarkan id (untuk form edit).
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, email, phone, joined_on FROM members WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // Menambah anggota baru ke database.
    public function create(string $name, string $email, string $phone, string $joinedOn): bool
    {
        $stmt = $this->db->prepare('INSERT INTO members (name, email, phone, joined_on) VALUES (:name, :email, :phone, :joined_on)');
        return $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':joined_on' => $joinedOn,
        ]);
    }

    // Mengubah data anggota yang sudah ada.
    public function update(int $id, string $name, string $email, string $phone, string $joinedOn): bool
    {
        $stmt = $this->db->prepare('UPDATE members SET name = :name, email = :email, phone = :phone, joined_on = :joined_on WHERE id = :id');
        return $stmt->execute([
            ':id' => $id,
            ':name' => $name,
            ':email' => $email,
            ':phone' => $phone,
            ':joined_on' => $joinedOn,
        ]);
    }

    // Menghapus anggota berdasarkan id.
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM members WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
