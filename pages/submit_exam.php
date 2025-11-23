<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_login();
$pdo = db();
$exam_id = (int)($_GET['exam_id'] ?? 0);
$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('INSERT INTO attempts (exam_id, user_id) VALUES (?, ?)');
    $stmt->execute([$exam_id, current_user()['id']]);
    $attempt_id = (int)$pdo->lastInsertId();

    $questions = $pdo->prepare('SELECT id, correct_option FROM questions WHERE exam_id = ?');
    $questions->execute([$exam_id]);
    $score = 0;
    foreach ($questions as $q) {
        $qid = (int)$q['id'];
        $selected = $_POST['q_' . $qid] ?? null;
        if (!$selected) continue;
        $is_correct = ($selected === $q['correct_option']) ? 1 : 0;
        if ($is_correct) { $score++; }
        $ins = $pdo->prepare('INSERT INTO answers (attempt_id, question_id, selected_option, is_correct) VALUES (?,?,?,?)');
        $ins->execute([$attempt_id, $qid, $selected, $is_correct]);
    }
    $upd = $pdo->prepare('UPDATE attempts SET score = ?, completed_at = NOW() WHERE id = ?');
    $upd->execute([$score, $attempt_id]);
    $pdo->commit();
    header('Location: index.php?page=results&attempt_id=' . $attempt_id);
    exit;
} catch (Throwable $e) {
    $pdo->rollBack();
    echo '<div class="card">' . htmlspecialchars($e->getMessage()) . '</div>';
}
