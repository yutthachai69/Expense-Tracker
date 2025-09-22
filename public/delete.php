<?php
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/csrf.php';
require __DIR__ . '/../app/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $uid = auth_current_user_id();
  if (!$uid) { header('Location: login.php'); exit; }
  if (!csrf_check($_POST['_csrf'] ?? '')) {
    http_response_code(400);
    exit('Invalid CSRF token');
  }
  $id = (int)($_POST['id'] ?? 0);
  if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = :id AND user_id = :uid");
    $stmt->execute([':id' => $id, ':uid' => $uid]);
  }
}
header('Location: index.php?ok=deleted');
exit;

