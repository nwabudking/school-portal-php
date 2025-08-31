<?php
session_start();
$config = require __DIR__ . '/../config/config.php';
require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/Auth.php';
$db = new Database($config);
$auth = new Auth($db->pdo());
$msg = "";
if ($_SERVER['REQUEST_METHOD']==='POST') { [$ok, $msg] = $auth->login($_POST['email']??'', $_POST['password']??''); if ($ok) header("Location: /"); }
?>
<!doctype html><html><head><meta charset="utf-8"><title>Login</title></head><body>
<h1>Login</h1>
<?php if ($msg): ?><p><?php echo htmlspecialchars($msg); ?></p><?php endif; ?>
<form method="post"><label>Email<input name="email" type="email" required></label><label>Password<input name="password" type="password" required></label><button>Login</button></form>
</body></html>
