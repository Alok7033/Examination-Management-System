<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$page = $_GET['page'] ?? (current_user() ? 'dashboard' : 'login');
$allowed = [
  'login','logout','dashboard','exams','questions','take_exam','submit_exam','results','install'
];
if (!in_array($page, $allowed, true)) {
  $page = 'login';
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/pages/' . $page . '.php';
include __DIR__ . '/includes/footer.php';
