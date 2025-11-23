<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';
$u = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Examination Management System</title>
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
  <header class="topbar">
    <div class="container flex between">
      <div class="brand">EMS</div>
      <nav class="nav">
        <?php if ($u): ?>
          <a href="index.php?page=dashboard">Dashboard</a>
          <a href="index.php?page=exams">Exams</a>
          <?php if (is_admin()): ?>
            <a href="index.php?page=exams&action=create">Create Exam</a>
          <?php endif; ?>
          <a href="index.php?page=results">Results</a>
          <a href="index.php?page=logout">Logout (<?php echo htmlspecialchars($u['username']); ?>)</a>
        <?php else: ?>
          <a href="index.php?page=login">Login</a>
          <a href="index.php?page=install">Install</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main class="container">
