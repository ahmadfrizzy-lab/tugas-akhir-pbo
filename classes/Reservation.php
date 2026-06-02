<?php
// Class Reservation mengatur data reservasi pelanggan.

require_once __DIR__ . '/Database.php';

class Reservation {
    private PDO $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    public function getAll(): array {
        // Mengambil semua reservasi terbaru.
        return $this->db->query("SELECT * FROM reservations ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(string $name,string $email,string $phone,int $guest,string $date,string $time,string $message): bool {
        // Menyimpan reservasi dari landing page.
        $stmt = $this->db->prepare("INSERT INTO reservations(customer_name,email,phone,guest_count,reservation_date,reservation_time,message) VALUES(?,?,?,?,?,?,?)");
        return $stmt->execute([$name,$email,$phone,$guest,$date,$time,$message]);
    }

    public function updateStatus(int $id, string $status): bool {
        // Mengubah status reservasi.
        $stmt = $this->db->prepare("UPDATE reservations SET status=? WHERE id=?");
        return $stmt->execute([$status,$id]);
    }

    public function delete(int $id): bool {
        // Menghapus reservasi.
        $stmt = $this->db->prepare("DELETE FROM reservations WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function searchByNameOrPhone(string $keyword): array {
        // Method ini digunakan pelanggan untuk mengecek status reservasi.
        // Pencarian bisa berdasarkan nama pelanggan atau nomor HP.
        $keyword = '%' . $keyword . '%';

        $stmt = $this->db->prepare(
            "SELECT * FROM reservations
             WHERE customer_name LIKE ? OR phone LIKE ?
             ORDER BY id DESC"
        );

        $stmt->execute([$keyword, $keyword]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
