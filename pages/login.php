<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';

if (current_user()) {
    header('Location: index.php?page=dashboard');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    try {
        $pdo = db();
        $stmt = $pdo->prepare('SELECT id, username, password_hash, role FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            login_user($user);
            header('Location: index.php?page=dashboard');
            exit;
        } else {
            $error = 'Invalid credentials';
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<div class="card" style="max-width:420px;margin:40px auto;">
  <h2>Login</h2>
  <?php if ($error): ?><div class="badge" style="background:#fee2e2;color:#b91c1c;"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
  <form method="post" class="col" style="gap:10px;">
    <input class="input" name="username" placeholder="Username" required />
    <input class="input" name="password" type="password" placeholder="Password" required />
    <button class="button" type="submit">Login</button>
    <p>First time? Run <a href="index.php?page=install">Install</a></p>
  </form>
</div>
