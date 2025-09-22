<?php
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: categories.php'); exit;
}

if (!csrf_check($_POST['_csrf'] ?? '')) {
  http_response_code(400); exit('Invalid CSRF token');
}

$from = trim((string)($_POST['from'] ?? ''));
$to   = trim((string)($_POST['to'] ?? ''));

if ($from === '' || $to === '') { header('Location: categories.php'); exit; }

// Merge/rename: set all rows with category=$from to $to
$stmt = $pdo->prepare("UPDATE transactions SET category = :to WHERE category = :from");
$stmt->execute([':to'=>$to, ':from'=>$from]);

header('Location: categories.php');
exit;

