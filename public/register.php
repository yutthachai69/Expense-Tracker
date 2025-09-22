<?php
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/csrf.php';
require __DIR__ . '/../app/auth.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(400); exit('Invalid CSRF token'); }
  $email = trim((string)($_POST['email'] ?? ''));
  $pass  = (string)($_POST['password'] ?? '');
  $pass2 = (string)($_POST['password2'] ?? '');
  if (!$email || !$pass) { $err = 'กรอกอีเมลและรหัสผ่าน'; }
  else if ($pass !== $pass2) { $err = 'รหัสผ่านไม่ตรงกัน'; }
  else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $err = 'อีเมลไม่ถูกต้อง'; }
  else if (!auth_register($pdo, $email, $pass)) { $err = 'สมัครไม่สำเร็จ (อีเมลอาจถูกใช้แล้ว)'; }
  else { auth_login($pdo, $email, $pass); header('Location: index.php'); exit; }
}
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>สมัครสมาชิก | Expense Tracker</title>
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
        <h1 class="text-3xl font-extrabold tracking-tight bg-gradient-to-r from-sky-600 to-emerald-600 bg-clip-text text-transparent">สมัครสมาชิก</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">เริ่มใช้งานตัวช่วยติดตามค่าใช้จ่ายของคุณ</p>
      </div>

      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white/80 dark:bg-slate-800/80 shadow-xl backdrop-blur p-6">
        <?php if ($err): ?><div class="mb-3 text-sm text-rose-700 bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800 rounded-lg px-3 py-2"><?= htmlspecialchars($err) ?></div><?php endif; ?>
        <form method="post" class="grid gap-4">
          <input type="hidden" name="_csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
          <div>
            <label class="block text-sm font-medium mb-1">อีเมล</label>
            <input type="email" name="email" placeholder="you@example.com"
                   class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900/40 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500" required>
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">รหัสผ่าน</label>
            <input type="password" name="password" placeholder="••••••••"
                   class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900/40 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500" required>
          </div>
          <div>
            <label class="block text-sm font-medium mb-1">ยืนยันรหัสผ่าน</label>
            <input type="password" name="password2" placeholder="••••••••"
                   class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900/40 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500" required>
          </div>
          <button class="rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 font-semibold shadow">สมัครสมาชิก</button>
          <div class="flex items-center justify-between text-sm">
            <a href="welcome.php" class="text-slate-600 dark:text-slate-300 hover:underline">← กลับหน้าแรก</a>
            <a href="login.php" class="text-sky-700 dark:text-sky-400 hover:underline">มีบัญชีแล้ว? เข้าสู่ระบบ</a>
          </div>
        </form>
      </div>

      <div class="mt-6 text-center">
        <button id="themeToggle" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
          <span class="js-theme-label">โหมดมืด</span>
        </button>
      </div>
    </div>
  </main>

  <script>
    (function(){
      const btn=document.getElementById('themeToggle'); if(!btn) return;
      const label=btn.querySelector('.js-theme-label');
      const sync=()=>{const d=document.documentElement.classList.contains('dark'); if(label) label.textContent=d?'โหมดสว่าง':'โหมดมืด';};
      sync(); btn.addEventListener('click',()=>{const d=document.documentElement.classList.toggle('dark'); localStorage.setItem('theme', d?'dark':'light'); sync();});
    })();
  </script>
</body>
</html>

