<?php
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/csrf.php';
require __DIR__ . '/../app/auth.php';
require __DIR__ . '/../app/lang.php';
$lang = get_language();
$t = get_texts($lang);

$err = '';
$success = '';
$step = $_GET['step'] ?? '1'; // 1 = email/username, 2 = password

// Check for registration success message
if (isset($_GET['registered']) && $_GET['registered'] === '1') {
  $success = $t['msg_registered'];
}

// Step 1: Email/Username verification
if ($step === '1' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(400); exit('Invalid CSRF token'); }
  $email = trim((string)($_POST['email'] ?? ''));
  if (!$email) { 
    $err = $t['msg_user_not_found']; 
  } else {
    // Check if email/username exists
    $stmt = $pdo->prepare('SELECT id, email, display_name FROM users WHERE email = :email OR display_name = :email');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();
    
    if ($user) {
      // Store user info in session for step 2
      session_start();
      $_SESSION['login_user_id'] = $user['id'];
      $_SESSION['login_user_email'] = $user['email'];
      $_SESSION['login_user_display'] = $user['display_name'];
      header('Location: login.php?step=2');
      exit;
    } else {
      $err = $t['msg_user_not_found'];
    }
  }
}

// Step 2: Password verification
if ($step === '2' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(400); exit('Invalid CSRF token'); }
  
  session_start();
  if (!isset($_SESSION['login_user_id'])) {
    header('Location: login.php?step=1');
    exit;
  }
  
  $pass = (string)($_POST['password'] ?? '');
  if (!$pass) { 
    $err = $t['msg_invalid_credentials']; 
  } else {
    // Get user data and verify password
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
    $stmt->execute([':id' => $_SESSION['login_user_id']]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($pass, $user['password_hash'])) {
      // Login successful - use same session keys as auth.php
      $_SESSION['uid'] = (int)$user['id'];
      $_SESSION['user_email'] = $user['email'];
      $_SESSION['user_display_name'] = $user['display_name'];
      
      // Clear login session data
      unset($_SESSION['login_user_id'], $_SESSION['login_user_email'], $_SESSION['login_user_display']);
      
      header('Location: index.php');
      exit;
    } else {
      $err = $t['msg_invalid_credentials'];
    }
  }
}

// If step 2 but no session data, redirect to step 1
if ($step === '2') {
  if (!isset($_SESSION['login_user_id'])) {
    header('Location: login.php?step=1');
    exit;
  }
}
?>
<!doctype html>
<html lang="<?= $lang ?>">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($t['login_title']) ?> | <?= htmlspecialchars($t['app_name']) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script>
    (function(){ try{ const s=localStorage.getItem('theme'); const d=window.matchMedia('(prefers-color-scheme: dark)').matches; if(s==='dark'||(!s&&d)){document.documentElement.classList.add('dark');} else {document.documentElement.classList.remove('dark');} }catch(e){} })();
  </script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script> tailwind.config={darkMode:'class'} </script>
  <style>
    :root { --font-ui: 'Noto Sans Thai', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans', sans-serif; }
    body { font-family: var(--font-ui); }
    .bg-pattern { background-image: radial-gradient(ellipse at 20% 10%, rgba(14,165,233,.15), transparent 40%), radial-gradient(ellipse at 80% 0%, rgba(16,185,129,.12), transparent 45%); }
  </style>
</head>
<body class="min-h-screen bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 bg-pattern">
  <main class="container mx-auto px-4 py-10">
    <div class="max-w-md mx-auto">
      <div class="text-center mb-6">
        <h1 class="text-3xl font-extrabold tracking-tight bg-gradient-to-r from-sky-600 to-emerald-600 bg-clip-text text-transparent"><?= htmlspecialchars($t['login_title']) ?></h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1"><?= htmlspecialchars($t['login_subtitle']) ?></p>
        
        <!-- Progress indicator -->
        <div class="flex items-center justify-center gap-2 mt-4">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-semibold <?= $step === '1' ? 'bg-sky-600 text-white' : 'bg-sky-100 text-sky-600 dark:bg-sky-900 dark:text-sky-300' ?>">1</div>
            <span class="text-xs text-slate-500 dark:text-slate-400"><?= htmlspecialchars($t['login_step1']) ?></span>
          </div>
          <div class="w-8 h-px bg-slate-300 dark:bg-slate-600"></div>
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-semibold <?= $step === '2' ? 'bg-sky-600 text-white' : 'bg-slate-200 text-slate-500 dark:bg-slate-700 dark:text-slate-400' ?>">2</div>
            <span class="text-xs text-slate-500 dark:text-slate-400"><?= htmlspecialchars($t['login_step2']) ?></span>
          </div>
        </div>
      </div>

      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white/80 dark:bg-slate-800/80 shadow-xl backdrop-blur p-6">
        <?php if ($err): ?><div class="mb-3 text-sm text-rose-700 bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800 rounded-lg px-3 py-2"><?= htmlspecialchars($err) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="mb-3 text-sm text-emerald-700 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 rounded-lg px-3 py-2"><?= htmlspecialchars($success) ?></div><?php endif; ?>
        
        <?php if ($step === '1'): ?>
        <!-- Step 1: Email/Username -->
        <form method="post" class="grid gap-4">
          <input type="hidden" name="_csrf" value="<?= htmlspecialchars(csrf_token()) ?>">

          <div>
            <label class="block text-sm font-medium mb-1"><?= htmlspecialchars($t['login_step1']) ?></label>
            <input type="text" name="email" placeholder="<?= htmlspecialchars($t['login_email_placeholder']) ?>"
                   class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900/40 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500" required>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1"><?= htmlspecialchars($t['login_email_help']) ?></p>
          </div>

          <button class="rounded-lg bg-sky-600 hover:bg-sky-700 text-white px-4 py-2 font-semibold shadow"><?= htmlspecialchars($t['login_verify']) ?></button>
          <div class="flex items-center justify-between text-sm">
            <a href="welcome.php" class="text-slate-600 dark:text-slate-300 hover:underline"><?= htmlspecialchars($t['back_home']) ?></a>
            <a href="register.php" class="text-sky-700 dark:text-sky-400 hover:underline"><?= htmlspecialchars($t['register']) ?></a>
          </div>
        </form>
        
        <?php elseif ($step === '2'): ?>
        <!-- Step 2: Password -->
        <?php 
        $userEmail = $_SESSION['login_user_email'] ?? '';
        $userDisplay = $_SESSION['login_user_display'] ?? '';
        ?>
        <div class="mb-4 p-3 bg-sky-50 dark:bg-sky-900/30 border border-sky-200 dark:border-sky-800 rounded-lg">
          <p class="text-sm text-sky-700 dark:text-sky-300">
            <span class="font-medium"><?= htmlspecialchars($t['login_logging_as']) ?></span><br>
            <?= htmlspecialchars($userDisplay ?: $userEmail) ?>
          </p>
        </div>
        
        <form method="post" class="grid gap-4">
          <input type="hidden" name="_csrf" value="<?= htmlspecialchars(csrf_token()) ?>">

          <div>
            <label class="block text-sm font-medium mb-1"><?= htmlspecialchars($t['login_step2']) ?></label>
            <input type="password" name="password" placeholder="<?= htmlspecialchars($t['login_password_placeholder']) ?>"
                   class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900/40 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500" required autofocus>
          </div>

          <button class="rounded-lg bg-sky-600 hover:bg-sky-700 text-white px-4 py-2 font-semibold shadow"><?= htmlspecialchars($t['login_submit']) ?></button>
          <div class="flex items-center justify-between text-sm">
            <a href="login.php?step=1" class="text-slate-600 dark:text-slate-300 hover:underline"><?= htmlspecialchars($t['login_change_account']) ?></a>
            <a href="register.php" class="text-sky-700 dark:text-sky-400 hover:underline"><?= htmlspecialchars($t['register']) ?></a>
          </div>
        </form>
        <?php endif; ?>
      </div>

      <div class="mt-6 text-center">
        <?= get_language_switcher($lang) ?>
        <button id="themeToggle" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
          <span class="js-theme-label"><?= htmlspecialchars($t['dark_mode']) ?></span>
        </button>
      </div>
    </div>
  </main>

  <script>
    (function(){
      const btn=document.getElementById('themeToggle'); if(!btn) return;
      const label=btn.querySelector('.js-theme-label');
      const lang = '<?= $lang ?>';
      const darkText = lang === 'th' ? '<?= $t['light_mode'] ?>' : 'Light Mode';
      const lightText = lang === 'th' ? '<?= $t['dark_mode'] ?>' : 'Dark Mode';
      const sync=()=>{const d=document.documentElement.classList.contains('dark'); if(label) label.textContent=d?darkText:lightText;};
      sync(); btn.addEventListener('click',()=>{const d=document.documentElement.classList.toggle('dark'); localStorage.setItem('theme', d?'dark':'light'); sync();});
    })();
  </script>
</body>
</html>

