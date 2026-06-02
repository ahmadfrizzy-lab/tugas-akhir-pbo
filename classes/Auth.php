<?php
// Class Auth mengatur login, logout, session, dan role user.

require_once __DIR__ . '/Database.php';

class Auth {
    private PDO $db; // Koneksi database

    public function __construct() {
        // Constructor otomatis menyiapkan koneksi saat object dibuat.
        $this->db = (new Database())->connect();
    }

    public function login(string $username, string $password): bool {
        // Mencari user berdasarkan username.
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Password dicek dengan hash SHA-256.
        if ($user && hash('sha256', $password) === $user['password']) {
            $_SESSION['user_id'] = $user['id']; // Menyimpan ID user
            $_SESSION['fullname'] = $user['fullname']; // Menyimpan nama user
            $_SESSION['role'] = $user['role']; // Menyimpan role admin/kasir
            return true;
        }
        return false;
    }

    public static function checkLogin(): void {
        // Jika belum login, arahkan ke login.
        if (!isset($_SESSION['user_id'])) {
            header("Location: " . BASE_URL . "/login.php");
            exit;
        }
    }

    public static function onlyAdmin(): void {
        // Memastikan user login dan role-nya admin.
        self::checkLogin();
        if ($_SESSION['role'] !== 'admin') {
            header("Location: " . BASE_URL . "/cashier/dashboard.php");
            exit;
        }
    }

    public static function logout(): void {
        // Menghapus semua session login.
        session_unset();
        session_destroy();
    }
}
?>
