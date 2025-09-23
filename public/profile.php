<?php
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/auth.php';
require __DIR__ . '/../app/csrf.php';
require __DIR__ . '/../app/theme.php';
auth_require_login();

$uid = auth_current_user_id();
$err = '';
$ok  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check($_POST['_csrf'] ?? '')) { http_response_code(400); exit('Invalid CSRF token'); }
  $display = trim((string)($_POST['display_name'] ?? ''));
  $email   = trim((string)($_POST['email'] ?? ''));
  $theme   = in_array(($_POST['theme'] ?? 'system'), ['light','dark','system'], true) ? $_POST['theme'] : 'system';
  $currentPass = (string)($_POST['current_password'] ?? '');
  $pass    = (string)($_POST['password'] ?? '');
  $pass2   = (string)($_POST['password2'] ?? '');
  $avatar  = $_FILES['avatar'] ?? null;

  try {
    $pdo->beginTransaction();
    $avatarPath = null;
    if ($avatar && ($avatar['error']===UPLOAD_ERR_OK)) {
      $finfo = finfo_open(FILEINFO_MIME_TYPE);
      $mime = finfo_file($finfo, $avatar['tmp_name']);
      finfo_close($finfo);
      $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp'];
      if (!isset($allowed[$mime])) { throw new Exception('ไฟล์รูปไม่รองรับ'); }
      if ($avatar['size'] > 2*1024*1024) { throw new Exception('ไฟล์ใหญ่เกิน 2MB'); }
      $ext = $allowed[$mime];
      $name = 'avatar_'.$uid.'_'.time().'.'.$ext;
      $dest = __DIR__ . '/uploads/' . $name;
      if (!move_uploaded_file($avatar['tmp_name'], $dest)) { throw new Exception('อัปโหลดไฟล์ไม่สำเร็จ'); }
      $avatarPath = 'uploads/'.$name;
    }

    $sql = 'UPDATE users SET display_name=:d, email=:e, theme=:t'.($avatarPath? ', avatar_path=:a':'').' WHERE id=:id';
    $params = [':d'=>$display?:null, ':e'=>$email, ':t'=>$theme, ':id'=>$uid];
    if ($avatarPath) $params[':a'] = $avatarPath;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    // Check if user wants to change password
    if ($currentPass !== '' || $pass !== '' || $pass2 !== '') {
      // All password fields must be filled
      if (!$currentPass || !$pass || !$pass2) {
        throw new Exception('กรุณากรอกรหัสผ่านปัจจุบัน รหัสผ่านใหม่ และยืนยันรหัสผ่านให้ครบถ้วน');
      }
      
      // Verify current password
      $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = :id');
      $stmt->execute([':id' => $uid]);
      $user = $stmt->fetch();
      
      if (!$user || !password_verify($currentPass, $user['password_hash'])) {
        throw new Exception('รหัสผ่านปัจจุบันไม่ถูกต้อง');
      }
      
      // Check if new passwords match
      if ($pass !== $pass2) {
        throw new Exception('รหัสผ่านใหม่ไม่ตรงกัน');
      }
      
      // Check password strength (minimum 6 characters)
      if (strlen($pass) < 6) {
        throw new Exception('รหัสผ่านใหม่ต้องมีอย่างน้อย 6 ตัวอักษร');
      }
      
      // Update password
      $hash = password_hash($pass, PASSWORD_DEFAULT);
      $pdo->prepare('UPDATE users SET password_hash=:h WHERE id=:id')->execute([':h'=>$hash, ':id'=>$uid]);
    }
    $pdo->commit();
    $ok = 'บันทึกโปรไฟล์แล้ว';
  } catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    $err = $e->getMessage();
  }
}

$stmt = $pdo->prepare('SELECT email, display_name, theme, avatar_path FROM users WHERE id = :id');
$stmt->execute([':id'=>$uid]);
$user = $stmt->fetch() ?: ['email'=>'','display_name'=>'','theme'=>'system','avatar_path'=>null];
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>โปรไฟล์ | Expense Tracker</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
  <?php theme_preload($pdo); ?>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config={darkMode:'class'}</script>
  <style>:root{--font-ui:'Noto Sans Thai',ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial,'Noto Sans',sans-serif}body{font-family:var(--font-ui)}</style>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100">
  <main class="container max-w-3xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight bg-gradient-to-r from-sky-600 to-emerald-600 bg-clip-text text-transparent">โปรไฟล์</h1>
      <a href="index.php" class="text-sky-700 hover:underline">← กลับหน้าหลัก</a>
    </div>

    <?php if ($err): ?><div class="mb-3 text-sm text-rose-700 bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800 rounded-lg px-3 py-2"><?= htmlspecialchars($err) ?></div><?php endif; ?>
    <?php if ($ok): ?><div class="mb-3 text-sm text-emerald-700 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 rounded-lg px-3 py-2"><?= htmlspecialchars($ok) ?></div><?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl p-6">
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars(csrf_token()) ?>">

      <div class="md:col-span-2 flex items-center gap-4">
        <img id="avatarPreview" src="<?= htmlspecialchars($user['avatar_path'] ?: 'https://api.dicebear.com/7.x/initials/svg?seed='.urlencode($user['display_name'] ?: $user['email'])) ?>" alt="avatar" class="h-16 w-16 rounded-full ring-2 ring-slate-200 dark:ring-slate-700 object-cover">
        <div>
          <input type="file" name="avatar" accept="image/*" id="avatarInput" class="hidden">
          <button type="button" id="avatarButton" class="text-sm text-sky-600 dark:text-sky-400 hover:text-sky-700 dark:hover:text-sky-300 hover:underline">
            <?= $user['avatar_path'] ? 'เปลี่ยนรูป' : 'เพิ่มรูป' ?>
          </button>
        </div>
      </div>

      <div class="md:col-span-1">
        <label class="block text-sm font-medium mb-1">ชื่อแสดงผล</label>
        <input name="display_name" value="<?= htmlspecialchars($user['display_name'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900/40 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">
      </div>
      <div class="md:col-span-1">
        <label class="block text-sm font-medium mb-1">อีเมล</label>
        <input name="email" type="email" required value="<?= htmlspecialchars($user['email'] ?? '') ?>" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900/40 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">
      </div>

      <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-1">ธีมของเว็บไซต์</label>
        <select name="theme" class="w-full md:w-auto rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900/40 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">
          <option value="system" <?= ($user['theme']==='system'?'selected':'') ?>>ตามระบบ (System)</option>
          <option value="light" <?= ($user['theme']==='light'?'selected':'') ?>>โหมดสว่าง (Light)</option>
          <option value="dark" <?= ($user['theme']==='dark'?'selected':'') ?>>โหมดมืด (Dark)</option>
        </select>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">เมื่อบันทึก ระบบจะจดจำธีมและใช้กับทั้งเว็บไซต์โดยอัตโนมัติ</p>
      </div>

      <div class="md:col-span-2">
        <div class="border-t border-slate-200 dark:border-slate-700 pt-4">
          <div class="flex items-center justify-between mb-3">
            <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">ความปลอดภัย</h3>
            <button type="button" id="togglePasswordChange" class="text-sm text-sky-600 dark:text-sky-400 hover:text-sky-700 dark:hover:text-sky-300 hover:underline">
              เปลี่ยนรหัสผ่าน
            </button>
          </div>
          
          <div id="passwordChangeForm" class="hidden">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="block text-sm font-medium mb-1">รหัสผ่านปัจจุบัน</label>
                <input name="current_password" type="password" placeholder="กรอกรหัสผ่านปัจจุบัน" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900/40 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">
              </div>
              <div>
                <label class="block text-sm font-medium mb-1">รหัสผ่านใหม่</label>
                <input name="password" type="password" placeholder="รหัสผ่านใหม่" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900/40 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">
              </div>
              <div>
                <label class="block text-sm font-medium mb-1">ยืนยันรหัสผ่านใหม่</label>
                <input name="password2" type="password" placeholder="ยืนยันรหัสผ่านใหม่" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900/40 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">
              </div>
            </div>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-2">กรอกครบทั้ง 3 ช่องเพื่อเปลี่ยนรหัสผ่าน</p>
          </div>
        </div>
      </div>

      <div class="md:col-span-2 flex items-center justify-between gap-3">
        <a href="logout.php" class="inline-flex items-center px-4 py-2 rounded-lg border border-rose-300 text-rose-700 hover:bg-rose-50">ออกจากระบบ</a>
        <div class="flex items-center gap-3">
          <a href="index.php" class="inline-flex items-center px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50">ยกเลิก</a>
          <button class="inline-flex items-center px-4 py-2 rounded-lg bg-sky-600 hover:bg-sky-700 text-white font-semibold shadow">บันทึก</button>
        </div>
      </div>
    </form>
  </main>

  <script>
    // Avatar preview functionality
    const avatarInput = document.getElementById('avatarInput');
    const avatarButton = document.getElementById('avatarButton');
    const preview = document.getElementById('avatarPreview');
    
    // Button click to trigger file input
    avatarButton.addEventListener('click', function() {
      avatarInput.click();
    });
    
    // File input change
    avatarInput.addEventListener('change', function(e) {
      const file = e.target.files[0];
      
      if (file) {
        // Check file size (2MB limit)
        if (file.size > 2 * 1024 * 1024) {
          alert('ไฟล์ใหญ่เกิน 2MB');
          e.target.value = '';
          return;
        }
        
        // Check file type
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
          alert('ไฟล์รูปไม่รองรับ');
          e.target.value = '';
          return;
        }
        
        // Show preview
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.src = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    });
    
    // Password change form toggle
    const toggleButton = document.getElementById('togglePasswordChange');
    const passwordForm = document.getElementById('passwordChangeForm');
    
    toggleButton.addEventListener('click', function() {
      if (passwordForm.classList.contains('hidden')) {
        passwordForm.classList.remove('hidden');
        toggleButton.textContent = 'ยกเลิก';
      } else {
        passwordForm.classList.add('hidden');
        toggleButton.textContent = 'เปลี่ยนรหัสผ่าน';
        // Clear password fields when hiding
        const passwordInputs = passwordForm.querySelectorAll('input[type="password"]');
        passwordInputs.forEach(input => input.value = '');
      }
    });
  </script>
</body>
</html>

