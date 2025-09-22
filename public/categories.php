<?php
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/csrf.php';
require __DIR__ . '/../app/auth.php';
require __DIR__ . '/../app/theme.php';
auth_require_login();

$start = $_GET['start'] ?? '';
$end   = $_GET['end']   ?? '';
$q     = trim($_GET['q'] ?? '');

$where = [];
$params = [];
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $start)) { $where[] = 'txn_date >= :start'; $params[':start']=$start; }
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $end))   { $where[] = 'txn_date <= :end';   $params[':end']=$end; }
if ($q !== '') { $where[] = '(category LIKE :q OR note LIKE :q)'; $params[':q']='%'.$q.'%'; }
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$uid = auth_current_user_id();
$sql = "
 SELECT category,
        COUNT(*) as count_all,
        SUM(CASE WHEN type='income' THEN amount ELSE 0 END) AS income_sum,
        SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) AS expense_sum
   FROM transactions
   $whereSql AND user_id = :uid
  GROUP BY category
  ORDER BY category
";
$stmt = $pdo->prepare($sql);
$params[':uid'] = $uid;
$stmt->execute($params);
$rows = $stmt->fetchAll();

?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>จัดการหมวดหมู่ | Expense Tracker</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
  <?php theme_preload($pdo); ?>
  <script src="https://cdn.tailwindcss.com"></script>
  <script> tailwind.config={darkMode:'class',theme:{extend:{container:{center:true,padding:'1rem'}}}} </script>
  <style>
    :root { --font-ui: 'Noto Sans Thai', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans', sans-serif; }
    body { font-family: var(--font-ui); }
  </style>
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-900 dark:text-slate-100">
  <main class="container max-w-5xl py-6">
    <div class="mb-4 flex items-center justify-between">
      <a href="index.php" class="inline-flex items-center px-3 py-1.5 rounded-lg border border-sky-200 text-sky-700 hover:bg-sky-50 dark:border-sky-700 dark:text-sky-300 dark:hover:bg-sky-800/30">⬅ กลับหน้าแรก</a>
      <nav class="flex items-center gap-3 text-sm">
        <a href="profile.php" class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">โปรไฟล์</a>
        <a href="logout.php" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-600 text-white hover:bg-rose-700">ออกจากระบบ</a>
      </nav>
    </div>

    <section class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow p-4 md:p-6">
      <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight bg-gradient-to-r from-sky-600 to-emerald-600 bg-clip-text text-transparent">🏷️ หมวดหมู่</h2>

      <form method="get" class="mt-4 grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
        <div>
          <label class="block text-sm font-medium mb-1">วันที่เริ่ม</label>
          <input type="date" name="start" value="<?= htmlspecialchars($start) ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">วันที่สิ้นสุด</label>
          <input type="date" name="end" value="<?= htmlspecialchars($end) ?>" class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">ค้นหา</label>
          <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="คำค้นในหมวด/โน้ต" class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div class="flex gap-2 md:col-span-1">
          <button class="inline-flex items-center px-4 py-2 rounded-lg bg-slate-900 text-white font-medium hover:bg-slate-800">กรอง</button>
          <a href="categories.php" class="inline-flex items-center px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50">ล้าง</a>
        </div>
      </form>

      <div class="mt-4 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
          <thead class="bg-slate-50">
            <tr>
              <th class="px-3 py-2 text-left text-sm font-semibold text-slate-700">หมวดหมู่</th>
              <th class="px-3 py-2 text-right text-sm font-semibold text-slate-700">จำนวนรายการ</th>
              <th class="px-3 py-2 text-right text-sm font-semibold text-slate-700">รายรับรวม</th>
              <th class="px-3 py-2 text-right text-sm font-semibold text-slate-700">รายจ่ายรวม</th>
              <th class="px-3 py-2 text-right text-sm font-semibold text-slate-700">ดำเนินการ</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <?php foreach ($rows as $r): $c=$r['category']; ?>
              <tr class="hover:bg-slate-50">
                <td class="px-3 py-2 text-sm"><span class="inline-flex items-center rounded-full bg-slate-100 text-slate-700 border border-slate-200 px-2 py-0.5 text-xs font-medium"><?= htmlspecialchars($c) ?></span></td>
                <td class="px-3 py-2 text-sm text-right"><?= number_format((int)$r['count_all']) ?></td>
                <td class="px-3 py-2 text-sm text-right text-emerald-700 font-semibold"><?= number_format((float)$r['income_sum'],2) ?></td>
                <td class="px-3 py-2 text-sm text-right text-rose-700 font-semibold"><?= number_format((float)$r['expense_sum'],2) ?></td>
                <td class="px-3 py-2 text-right">
                  <form method="post" action="cat_rename.php" class="inline-flex items-center gap-2">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                    <input type="hidden" name="from" value="<?= htmlspecialchars($c) ?>">
                    <input type="text" name="to" placeholder="เปลี่ยนชื่อ/รวม"
                           class="rounded-lg border border-slate-300 px-2 py-1 text-sm w-40">
                    <button class="px-3 py-1.5 rounded-lg bg-sky-600 text-white text-sm font-semibold hover:bg-sky-700">บันทึก</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($rows)): ?>
              <tr><td colspan="5" class="px-3 py-6 text-center text-slate-500 text-sm">ไม่พบข้อมูล</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>

  <script>
    (function(){
      const btn=document.getElementById('themeToggle'); if(!btn) return;
      const label=btn.querySelector('.js-theme-label');
      const sync=()=>{const d=document.documentElement.classList.contains('dark'); if(label) label.textContent=d?'โหมดสว่าง':'โหมดมืด';};
      sync(); btn.addEventListener('click',()=>{const d=document.documentElement.classList.toggle('dark'); localStorage.setItem('theme',d?'dark':'light'); sync();});
    })();
  </script>
</body>
</html>

