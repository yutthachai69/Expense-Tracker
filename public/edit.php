<?php
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/csrf.php';
require __DIR__ . '/../app/auth.php';
auth_require_login();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id AND user_id = :uid");
$stmt->execute([':id' => $id, ':uid' => auth_current_user_id()]);
$row = $stmt->fetch();
if (!$row) { echo "ไม่พบรายการที่ต้องการแก้ไข"; exit; }
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>แก้ไขรายการ #<?= (int)$row['id'] ?> | Expense Tracker</title>

  <!-- Google Fonts (Noto Sans Thai) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Theme pre-load -->
  <script>
    (function(){
      try {
        const stored = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (stored === 'dark' || (!stored && prefersDark)) {
          document.documentElement.classList.add('dark');
        } else {
          document.documentElement.classList.remove('dark');
        }
      } catch(e) {}
    })();
  </script>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { darkMode: 'class', theme: { extend: { container: { center: true, padding: '1rem' }}}}
  </script>
  <style>
    :root { --font-ui: 'Noto Sans Thai', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans', sans-serif; }
    body { font-family: var(--font-ui); }
  </style>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-900 dark:text-slate-100">
  <main class="container max-w-3xl py-6">
    <div class="mb-4 flex items-center justify-between">
      <a href="index.php" class="inline-flex items-center gap-2 text-sky-700 hover:text-sky-900 font-medium dark:text-sky-300 dark:hover:text-sky-200">← กลับหน้าแรก</a>
      <button id="themeToggle" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
        <span class="js-theme-label">โหมดมืด</span>
      </button>
    </div>

    <header class="mb-4">
      <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight bg-gradient-to-r from-sky-600 to-emerald-600 bg-clip-text text-transparent">แก้ไขรายการ #<?= (int)$row['id'] ?></h1>
      <p class="text-sm text-slate-600 mt-1">
        สร้างเมื่อ: <span class="font-medium"><?= htmlspecialchars($row['created_at'] ?? '') ?></span>
      </p>
    </header>

    <section class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow p-4 md:p-6">
      <form method="post" action="update.php" class="grid grid-cols-1 md:grid-cols-6 gap-4">
        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(csrf_token()) ?>">

        <!-- ประเภท -->
        <div class="md:col-span-2">
          <label class="block text-sm font-medium mb-1">ประเภท</label>
          <select name="type" required
                  class="w-full rounded-lg border border-slate-300 px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
            <option value="income"  <?= $row['type']==='income'  ? 'selected' : '' ?>>รายรับ</option>
            <option value="expense" <?= $row['type']==='expense' ? 'selected' : '' ?>>รายจ่าย</option>
          </select>
        </div>

        <!-- หมวดหมู่ -->
        <div class="md:col-span-2">
          <label class="block text-sm font-medium mb-1">หมวดหมู่</label>
          <input type="text" name="category" required maxlength="100"
                 value="<?= htmlspecialchars($row['category']) ?>"
                 class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">
        </div>

        <!-- จำนวนเงิน -->
        <div class="md:col-span-1">
          <label class="block text-sm font-medium mb-1">จำนวนเงิน</label>
          <input type="number" name="amount" step="0.01" min="0.01" max="9999999999.99" required
                 value="<?= htmlspecialchars($row['amount']) ?>"
                 class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">
        </div>

        <!-- วันที่ -->
        <div class="md:col-span-1">
          <label class="block text-sm font-medium mb-1">วันที่</label>
          <input type="date" name="txn_date" required
                 value="<?= htmlspecialchars($row['txn_date']) ?>"
                 class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">
        </div>

        <!-- โน้ต -->
        <div class="md:col-span-6">
          <label class="block text-sm font-medium mb-1">โน้ต</label>
          <input type="text" name="note" maxlength="255"
                 value="<?= htmlspecialchars($row['note'] ?? '') ?>"
                 class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">
        </div>

        <!-- ปุ่ม -->
        <div class="md:col-span-6 flex flex-col md:flex-row gap-3 md:justify-end pt-2">
          <a href="index.php"
             class="inline-flex items-center px-4 py-2 rounded-lg border border-sky-200 text-sky-700 hover:bg-sky-50 dark:border-sky-700 dark:text-sky-300 dark:hover:bg-sky-800/30">
            ยกเลิก
          </a>
          <button type="submit"
                  class="inline-flex items-center px-4 py-2 rounded-lg bg-sky-600 text-white font-semibold shadow-sm hover:bg-sky-700">
            บันทึกการแก้ไข
          </button>
        </div>
      </form>
    </section>
  </main>
  <script>
    // Toggle theme
    (function(){
      const btn = document.getElementById('themeToggle');
      if (!btn) return;
      const label = btn.querySelector('.js-theme-label');
      const syncLabel = () => {
        const isDark = document.documentElement.classList.contains('dark');
        if (label) label.textContent = isDark ? 'โหมดสว่าง' : 'โหมดมืด';
      };
      syncLabel();
      btn.addEventListener('click', () => {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        syncLabel();
      });
    })();
  </script>
</body>
</html>

