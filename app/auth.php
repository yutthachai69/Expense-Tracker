<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

function auth_current_user_id() {
  return isset($_SESSION['uid']) ? (int)$_SESSION['uid'] : 0;
}

function auth_require_login() {
  if (!auth_current_user_id()) {
    header('Location: /php-expenses/public/login.php');
    exit;
  }
}

function auth_login(PDO $pdo, string $email, string $password): bool {
  $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = :email OR display_name = :email');
  $stmt->execute([':email'=>$email]);
  $u = $stmt->fetch();
  if (!$u) return false;
  if (!password_verify($password, $u['password_hash'])) return false;
  $_SESSION['uid'] = (int)$u['id'];
  return true;
}

function auth_register(PDO $pdo, string $email, string $password): bool {
  $hash = password_hash($password, PASSWORD_DEFAULT);
  try {
    $stmt = $pdo->prepare('INSERT INTO users (email, password_hash) VALUES (:email, :hash)');
    $stmt->execute([':email'=>$email, ':hash'=>$hash]);
    return true;
  } catch (PDOException $e) {
    return false;
  }
}

function auth_logout() {
  $_SESSION = [];
  if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
  }
  session_destroy();
}
?>

