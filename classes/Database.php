<?php
// Class Database bertugas menghubungkan PHP dengan MySQL.
// Konsep PBO: class, property, method, dan encapsulation.

require_once __DIR__ . '/../config/config.php';

class Database {
    private string $host = DB_HOST; // Host database
    private string $db = DB_NAME; // Nama database
    private string $user = DB_USER; // Username database
    private string $pass = DB_PASS; // Password database
    private ?PDO $conn = null; // Menyimpan koneksi PDO

    public function connect(): PDO {
        // Jika koneksi belum dibuat, maka buat koneksi baru.
        if ($this->conn === null) {
            $dsn = "mysql:host={$this->host};dbname={$this->db};charset=utf8mb4";
            $this->conn = new PDO($dsn, $this->user, $this->pass);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }

        // Mengembalikan koneksi agar dipakai class lain.
        return $this->conn;
    }
}
?>
