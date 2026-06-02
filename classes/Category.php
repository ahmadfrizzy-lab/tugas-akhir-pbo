<?php
// Class Category mengatur CRUD kategori menu.

require_once __DIR__ . '/Database.php';

class Category {
    private PDO $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    public function getAll(): array {
        // Mengambil semua kategori.
        return $this->db->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        // Mengambil kategori berdasarkan ID.
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id=?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ?: null;
    }

    public function create(string $name, string $description): bool {
        // Menambah kategori.
        $stmt = $this->db->prepare("INSERT INTO categories(name,description) VALUES(?,?)");
        return $stmt->execute([$name,$description]);
    }

    public function update(int $id, string $name, string $description): bool {
        // Mengubah kategori.
        $stmt = $this->db->prepare("UPDATE categories SET name=?, description=? WHERE id=?");
        return $stmt->execute([$name,$description,$id]);
    }

    public function delete(int $id): bool {
        // Menghapus kategori.
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>
