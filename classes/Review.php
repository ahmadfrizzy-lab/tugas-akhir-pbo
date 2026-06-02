<?php
// Class Review digunakan untuk mengelola ulasan pelanggan.
// Pelanggan dapat mengisi review dari landing page.
// Admin dapat melihat, edit, hapus, dan mengatur status review.

require_once __DIR__ . '/Database.php';

class Review {
    private PDO $db;

    public function __construct() {
        // Membuat koneksi database.
        $this->db = (new Database())->connect();
    }

    public function getAll(): array {
        // Mengambil semua review untuk halaman admin.
        $stmt = $this->db->query("SELECT * FROM reviews ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getVisible(): array {
        // Mengambil review yang statusnya Show untuk landing page.
        $stmt = $this->db->prepare("SELECT * FROM reviews WHERE status='Show' ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        // Mengambil satu review berdasarkan ID.
        $stmt = $this->db->prepare("SELECT * FROM reviews WHERE id=?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ?: null;
    }

    public function create(string $name, int $rating, string $message): bool {
        // Menambah review baru dari pelanggan.
        $stmt = $this->db->prepare("INSERT INTO reviews(customer_name,rating,message,status) VALUES(?,?,?,'Show')");
        return $stmt->execute([$name,$rating,$message]);
    }

    public function update(int $id, string $name, int $rating, string $message, string $status): bool {
        // Mengubah data review dari halaman admin.
        $stmt = $this->db->prepare("UPDATE reviews SET customer_name=?, rating=?, message=?, status=? WHERE id=?");
        return $stmt->execute([$name,$rating,$message,$status,$id]);
    }

    public function delete(int $id): bool {
        // Menghapus review.
        $stmt = $this->db->prepare("DELETE FROM reviews WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>
