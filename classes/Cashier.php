<?php
// Class Cashier digunakan admin untuk mengatur data kasir.
// Fitur yang tersedia: lihat, tambah, edit, dan hapus kasir.

require_once __DIR__ . '/Database.php';

class Cashier {
    private PDO $db;

    public function __construct() {
        // Membuat koneksi database.
        $this->db = (new Database())->connect();
    }

    public function getAll(): array {
        // Mengambil semua user dengan role kasir.
        $stmt = $this->db->prepare("SELECT * FROM users WHERE role='kasir' ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        // Mengambil satu kasir berdasarkan ID.
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id=? AND role='kasir'");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ?: null;
    }

    public function create(string $username, string $fullname, string $password): bool {
        // Password diubah menjadi hash agar tidak tersimpan sebagai teks biasa.
        $hash = hash('sha256', $password);

        // Menambah user baru dengan role kasir.
        $stmt = $this->db->prepare("INSERT INTO users(username,password,fullname,role) VALUES(?,?,?,'kasir')");
        return $stmt->execute([$username, $hash, $fullname]);
    }

    public function update(int $id, string $username, string $fullname, ?string $password = null): bool {
        // Jika password baru diisi, password ikut diubah.
        if ($password !== null && trim($password) !== '') {
            $hash = hash('sha256', $password);
            $stmt = $this->db->prepare("UPDATE users SET username=?, fullname=?, password=? WHERE id=? AND role='kasir'");
            return $stmt->execute([$username, $fullname, $hash, $id]);
        }

        // Jika password kosong, hanya username dan fullname yang diubah.
        $stmt = $this->db->prepare("UPDATE users SET username=?, fullname=? WHERE id=? AND role='kasir'");
        return $stmt->execute([$username, $fullname, $id]);
    }

    public function delete(int $id): bool {
        // Menghapus kasir berdasarkan ID.
        $stmt = $this->db->prepare("DELETE FROM users WHERE id=? AND role='kasir'");
        return $stmt->execute([$id]);
    }
}
?>
