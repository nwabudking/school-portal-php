<?php
session_start();
$config = require __DIR__ . '/../config/config.php';
require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/Auth.php';
$db = new Database($config);
$auth = new Auth($db->pdo());
$role = $_SESSION['role'] ?? 'guest';
?>
<!doctype html><html><head><meta charset="utf-8"><title>School Portal</title></head><body>
<h1>School Portal</h1>
<?php if ($role==='guest'): ?><p><a href="/login.php">Login</a></p><?php else: ?><p>Welcome, role: <strong><?php echo htmlspecialchars($role); ?></strong>. <a href="/logout.php">Logout</a></p><?php endif; ?>
</body></html>
