<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_login();
$pdo = db();
$stats = [
  'users' => (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
  'exams' => (int)$pdo->query('SELECT COUNT(*) FROM exams')->fetchColumn(),
  'questions' => (int)$pdo->query('SELECT COUNT(*) FROM questions')->fetchColumn(),
];
?>
<div class="card">
  <h2>Dashboard</h2>
  <div class="flex between">
    <div>Total Users: <span class="badge"><?php echo $stats['users']; ?></span></div>
    <div>Total Exams: <span class="badge"><?php echo $stats['exams']; ?></span></div>
    <div>Total Questions: <span class="badge"><?php echo $stats['questions']; ?></span></div>
  </div>
</div>
