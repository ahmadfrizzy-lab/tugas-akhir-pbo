<?php
// Class Menu mengatur CRUD menu restoran.

require_once __DIR__ . '/Database.php';

class Menu {
    private PDO $db;

    public function __construct() {
        // Membuat koneksi database.
        $this->db = (new Database())->connect();
    }

    public function getAll(): array {
        // Mengambil semua menu beserta nama kategori.
        $sql = "SELECT menus.*, categories.name AS category_name
                FROM menus
                LEFT JOIN categories ON menus.category_id=categories.id
                ORDER BY menus.id DESC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAvailable(): array {
        // Mengambil menu yang statusnya Available untuk landing page.
        $sql = "SELECT menus.*, categories.name AS category_name
                FROM menus
                LEFT JOIN categories ON menus.category_id=categories.id
                WHERE menus.status='Available'
                ORDER BY menus.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        // Mengambil satu menu berdasarkan ID.
        $stmt = $this->db->prepare("SELECT * FROM menus WHERE id=?");
        $stmt->execute([$id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ?: null;
    }

    public function create(int $categoryId, string $name, int $price, string $description, string $imageSource, string $imagePath, string $status): bool {
        // Menambah menu baru.
        $stmt = $this->db->prepare("INSERT INTO menus(category_id,name,price,description,image_source,image_path,status) VALUES(?,?,?,?,?,?,?)");
        return $stmt->execute([$categoryId,$name,$price,$description,$imageSource,$imagePath,$status]);
    }

    public function update(int $id, int $categoryId, string $name, int $price, string $description, string $imageSource, string $imagePath, string $status): bool {
        // Mengubah data menu berdasarkan ID.
        $stmt = $this->db->prepare("UPDATE menus SET category_id=?, name=?, price=?, description=?, image_source=?, image_path=?, status=? WHERE id=?");
        return $stmt->execute([$categoryId,$name,$price,$description,$imageSource,$imagePath,$status,$id]);
    }

    public function delete(int $id): bool {
        // Menghapus menu berdasarkan ID.
        $stmt = $this->db->prepare("DELETE FROM menus WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>
