<?php
require_once __DIR__ . '/Database.php';
class User {
    private PDO $db;
    public function __construct(){ $database = new Database(); $this->db = $database->connect(); }
    public function login(string $username,string $password): bool { $stmt=$this->db->prepare('SELECT * FROM admins WHERE username=?'); $stmt->execute([$username]); $admin=$stmt->fetch(PDO::FETCH_ASSOC); if($admin && hash('sha256',$password)===$admin['password']){ $_SESSION['admin_id']=$admin['id']; $_SESSION['admin_name']=$admin['fullname']; return true; } return false; }
    public static function checkLogin(): void { if(!isset($_SESSION['admin_id'])){ header('Location: ' . BASE_URL . '/login.php'); exit; } }
    public static function logout(): void { session_unset(); session_destroy(); }
}
?>
