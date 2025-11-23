<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_login();
$pdo = db();
$attempt_id = (int)($_GET['attempt_id'] ?? 0);

if ($attempt_id > 0) {
    $stmt = $pdo->prepare('SELECT a.*, e.title, u.username FROM attempts a JOIN exams e ON e.id = a.exam_id JOIN users u ON u.id = a.user_id WHERE a.id = ?');
    $stmt->execute([$attempt_id]);
    $row = $stmt->fetch();
    if (!$row) { echo '<div class="card">Attempt not found.</div>'; return; }
    ?>
    <div class="card">
      <h2>Result: <?php echo htmlspecialchars($row['title']); ?></h2>
      <div>User: <?php echo htmlspecialchars($row['username']); ?></div>
      <div>Score: <span class="badge"><?php echo (int)$row['score']; ?></span></div>
    </div>
    <?php
    return;
}

if (is_admin()) {
    $rows = $pdo->query('SELECT a.*, e.title, u.username FROM attempts a JOIN exams e ON e.id = a.exam_id JOIN users u ON u.id = a.user_id ORDER BY a.id DESC')->fetchAll();
} else {
    $stmt = $pdo->prepare('SELECT a.*, e.title, u.username FROM attempts a JOIN exams e ON e.id = a.exam_id JOIN users u ON u.id = a.user_id WHERE a.user_id = ? ORDER BY a.id DESC');
    $stmt->execute([current_user()['id']]);
    $rows = $stmt->fetchAll();
}
?>
<div class="card">
  <h2>Results</h2>
  <table class="table">
    <thead><tr><th>ID</th><th>User</th><th>Exam</th><th>Score</th><th>When</th><th>View</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?php echo (int)$r['id']; ?></td>
          <td><?php echo htmlspecialchars($r['username']); ?></td>
          <td><?php echo htmlspecialchars($r['title']); ?></td>
          <td><?php echo (int)$r['score']; ?></td>
          <td><?php echo htmlspecialchars($r['completed_at'] ?? $r['started_at']); ?></td>
          <td><a class="button" href="index.php?page=results&attempt_id=<?php echo (int)$r['id']; ?>">Open</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
