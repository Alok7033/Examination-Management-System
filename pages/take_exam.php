<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_login();
$pdo = db();
$exam_id = (int)($_GET['exam_id'] ?? 0);
$exam = $pdo->prepare('SELECT * FROM exams WHERE id = ?');
$exam->execute([$exam_id]);
$exam = $exam->fetch();
if (!$exam) { echo '<div class="card">Exam not found.</div>'; return; }
$questions = $pdo->prepare('SELECT * FROM questions WHERE exam_id = ? ORDER BY id ASC');
$questions->execute([$exam_id]);
$questions = $questions->fetchAll();
if (!$questions) { echo '<div class="card">No questions yet.</div>'; return; }
?>
<div class="card">
  <h2><?php echo htmlspecialchars($exam['title']); ?></h2>
  <form method="post" action="index.php?page=submit_exam&exam_id=<?php echo (int)$exam['id']; ?>">
    <ol>
      <?php foreach ($questions as $q): ?>
        <li style="margin-bottom:12px;">
          <div><?php echo htmlspecialchars($q['text']); ?></div>
          <?php foreach (['A','B','C','D'] as $opt): $field = 'option_' . strtolower($opt); ?>
            <label style="display:block">
              <input type="radio" name="q_<?php echo (int)$q['id']; ?>" value="<?php echo $opt; ?>" required />
              <?php echo $opt; ?>) <?php echo htmlspecialchars($q[$field]); ?>
            </label>
          <?php endforeach; ?>
        </li>
      <?php endforeach; ?>
    </ol>
    <button class="button" type="submit">Submit</button>
  </form>
</div>
