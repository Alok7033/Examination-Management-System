<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_login();
if (!is_admin()) { header('Location: index.php?page=exams'); exit; }
$pdo = db();
$exam_id = (int)($_GET['exam_id'] ?? 0);
$exam = $pdo->prepare('SELECT * FROM exams WHERE id = ?');
$exam->execute([$exam_id]);
$exam = $exam->fetch();
if (!$exam) { echo '<div class="card">Exam not found.</div>'; return; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = trim($_POST['text'] ?? '');
    $oa = trim($_POST['option_a'] ?? '');
    $ob = trim($_POST['option_b'] ?? '');
    $oc = trim($_POST['option_c'] ?? '');
    $od = trim($_POST['option_d'] ?? '');
    $correct = $_POST['correct_option'] ?? '';
    if ($text && $oa && $ob && $oc && $od && in_array($correct, ['A','B','C','D'], true)) {
        $stmt = $pdo->prepare('INSERT INTO questions (exam_id, text, option_a, option_b, option_c, option_d, correct_option) VALUES (?,?,?,?,?,?,?)');
        $stmt->execute([$exam_id, $text, $oa, $ob, $oc, $od, $correct]);
    }
}

$questions = $pdo->prepare('SELECT * FROM questions WHERE exam_id = ? ORDER BY id ASC');
$questions->execute([$exam_id]);
$questions = $questions->fetchAll();
?>
<div class="card">
  <h2>Manage Questions: <?php echo htmlspecialchars($exam['title']); ?></h2>
  <form method="post" class="col" style="gap:8px;">
    <input class="input" name="text" placeholder="Question text" required />
    <div class="flex between" style="gap:8px;">
      <input class="input" name="option_a" placeholder="Option A" required />
      <input class="input" name="option_b" placeholder="Option B" required />
    </div>
    <div class="flex between" style="gap:8px;">
      <input class="input" name="option_c" placeholder="Option C" required />
      <input class="input" name="option_d" placeholder="Option D" required />
    </div>
    <div>
      Correct: 
      <label><input type="radio" name="correct_option" value="A" required /> A</label>
      <label><input type="radio" name="correct_option" value="B" /> B</label>
      <label><input type="radio" name="correct_option" value="C" /> C</label>
      <label><input type="radio" name="correct_option" value="D" /> D</label>
    </div>
    <button class="button" type="submit">Add Question</button>
  </form>
</div>
<div class="card">
  <h3>Questions</h3>
  <ol>
    <?php foreach ($questions as $q): ?>
      <li>
        <?php echo htmlspecialchars($q['text']); ?>
        <div>A) <?php echo htmlspecialchars($q['option_a']); ?></div>
        <div>B) <?php echo htmlspecialchars($q['option_b']); ?></div>
        <div>C) <?php echo htmlspecialchars($q['option_c']); ?></div>
        <div>D) <?php echo htmlspecialchars($q['option_d']); ?></div>
        <div>Correct: <span class="badge"><?php echo htmlspecialchars($q['correct_option']); ?></span></div>
      </li>
    <?php endforeach; ?>
  </ol>
</div>
