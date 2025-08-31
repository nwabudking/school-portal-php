<?php
class Auth {
  private $db;
  public function __construct(PDO $pdo) { $this->db = $pdo; }
  public function login($email, $password) {
    $stmt = $this->db->prepare("SELECT id, password, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $u = $stmt->fetch();
    if (!$u || !password_verify($password, $u['password'])) return [false, "Invalid credentials"];
    $_SESSION['user_id'] = $u['id']; $_SESSION['role'] = $u['role']; return [true, "OK"];
  }
}
