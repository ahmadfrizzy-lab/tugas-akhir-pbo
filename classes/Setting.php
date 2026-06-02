<?php
// Class Setting digunakan untuk mengambil dan mengubah informasi restoran.
// Contohnya alamat, nomor WhatsApp, Instagram, Google Maps, dan jam buka.

require_once __DIR__ . '/Database.php';

class Setting {
    private PDO $db;

    public function __construct() {
        // Membuat koneksi database.
        $this->db = (new Database())->connect();
    }

    public function getAll(): array {
        // Mengambil semua setting lalu mengubahnya menjadi array key => value.
        $stmt = $this->db->query("SELECT * FROM settings");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }

        return $settings;
    }

    public function updateMany(array $data): bool {
        // Mengupdate banyak pengaturan sekaligus.
        $stmt = $this->db->prepare("UPDATE settings SET setting_value=? WHERE setting_key=?");

        foreach ($data as $key => $value) {
            $stmt->execute([$value, $key]);
        }

        return true;
    }
}
?>
