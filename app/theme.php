<?php
// Preload theme class on <html> based on user preference
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

function theme_preload(PDO $pdo) {
  $class = '';
  $pref = 'system';
  if (!empty($_SESSION['uid'])) {
    $stmt = $pdo->prepare('SELECT theme FROM users WHERE id = :id');
    $stmt->execute([':id'=>(int)$_SESSION['uid']]);
    $pref = $stmt->fetchColumn() ?: 'system';
  }

  echo "<script>(function(){try{var pref='" . htmlspecialchars($pref, ENT_QUOTES, 'UTF-8') . "';var d=window.matchMedia('(prefers-color-scheme: dark)').matches;var dark = pref==='dark' || (pref==='system' && d);if(dark){document.documentElement.classList.add('dark');}else{document.documentElement.classList.remove('dark');}}catch(e){}})();</script>";
}
?>

