<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_login();
$pdo = db();
$action = $_GET['action'] ?? 'list';

if ($action === 'create') {
    if (!is_admin()) {
        header('Location: index.php?page=exams');
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        if ($title !== '') {
            $stmt = $pdo->prepare('INSERT INTO exams (title, description, created_by) VALUES (?,?,?)');
            $stmt->execute([$title, $description, current_user()['id']]);
            header('Location: index.php?page=exams');
            exit;
        }
    }
    ?>
    <div class="card">
      <h2>Create Exam</h2>
      <form method="post" class="col" style="gap:10px;">
        <input class="input" name="title" placeholder="Title" required />
        <textarea class="input" name="description" placeholder="Description"></textarea>
        <button class="button" type="submit">Create</button>
      </form>
    </div>
    <?php
    return;
}

$exams = $pdo->query('SELECT e.*, u.username AS owner FROM exams e JOIN users u ON u.id = e.created_by ORDER BY e.id DESC')->fetchAll();
?>
<div class="card">
  <h2>Exams</h2>
  <?php if (is_admin()): ?>
    <p><a class="button" href="index.php?page=exams&action=create">New Exam</a></p>
  <?php endif; ?>
  <table class="table">
    <thead><tr><th>ID</th><th>Title</th><th>Owner</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($exams as $ex): ?>
        <tr>
          <td><?php echo (int)$ex['id']; ?></td>
          <td><?php echo htmlspecialchars($ex['title']); ?></td>
          <td><?php echo htmlspecialchars($ex['owner']); ?></td>
          <td>
            <?php if (is_admin()): ?>
              <a class="button secondary" href="index.php?page=questions&exam_id=<?php echo (int)$ex['id']; ?>">Manage Questions</a>
            <?php endif; ?>
            <a class="button" href="index.php?page=take_exam&exam_id=<?php echo (int)$ex['id']; ?>">Take Exam</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
