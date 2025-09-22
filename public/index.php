<?php
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/csrf.php';
require __DIR__ . '/../app/auth.php';
require __DIR__ . '/../app/theme.php';
auth_require_login();
$uid = auth_current_user_id();
$stmtUser = $pdo->prepare('SELECT display_name, email, avatar_path FROM users WHERE id = :id');
$stmtUser->execute([':id'=>$uid]);
$me = $stmtUser->fetch() ?: ['display_name'=>'','email'=>'','avatar_path'=>null];
$displayName = $me['display_name'] ?: (explode('@', (string)$me['email'])[0] ?? 'ผู้ใช้');

/* ====== FILTER INPUTS ======
 * ?start=YYYY-MM-DD&end=YYYY-MM-DD&cat=...
 */
$start = $_GET['start'] ?? '';
$end   = $_GET['end']   ?? '';
$cat   = trim($_GET['cat'] ?? '');
$q     = trim($_GET['q'] ?? '');

// Build WHERE and params (reuse for totals and rows)
$where = [];
$params = [];
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $start)) {
  $where[] = 'txn_date >= :start';
  $params[':start'] = $start;
}
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $end)) {
  $where[] = 'txn_date <= :end';
  $params[':end'] = $end;
}
if ($cat !== '') {
  $where[] = 'category = :cat';
  $params[':cat'] = $cat;
}
if ($q !== '') {
  $where[] = '(category LIKE :q OR note LIKE :q)';
  $params[':q'] = '%'.$q.'%';
}
$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

// Pagination
$perPageOptions = [10,20,50,100];
$perPageParam = (int)($_GET['pp'] ?? 20);
$perPage = in_array($perPageParam, $perPageOptions, true) ? $perPageParam : 20;
$page = (int)($_GET['page'] ?? 1);
if ($page < 1) $page = 1;

$sqlCount = "SELECT COUNT(*) FROM transactions $whereSql";
$stmtCount = $pdo->prepare($sqlCount);
$stmtCount->execute($params);
$total = (int)$stmtCount->fetchColumn();

$totalPages = max(1, (int)ceil($total / $perPage));
if ($page > $totalPages) $page = $totalPages;
$offset = ($page - 1) * $perPage;

// Totals
$sqlTotals = "
  SELECT 
    SUM(CASE WHEN type='income' THEN amount ELSE 0 END) AS total_income,
    SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) AS total_expense
  FROM transactions
  $whereSql
";
$stmtTotals = $pdo->prepare($sqlTotals);
$stmtTotals->execute($params);
$totals = $stmtTotals->fetch() ?: ['total_income' => 0, 'total_expense' => 0];
$balance = ($totals['total_income'] ?? 0) - ($totals['total_expense'] ?? 0);

// Rows
$sqlRows = "
  SELECT * FROM transactions
  $whereSql
  ORDER BY txn_date DESC, id DESC
  LIMIT :limit OFFSET :offset
";
$stmtRows = $pdo->prepare($sqlRows);
foreach ($params as $k => $v) { $stmtRows->bindValue($k, $v); }
$stmtRows->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmtRows->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmtRows->execute();
$rows = $stmtRows->fetchAll();

$from = $total ? ($offset + 1) : 0;
$to = $total ? min($total, $offset + count($rows)) : 0;

// Categories
$cats = $pdo->query("SELECT DISTINCT category FROM transactions ORDER BY category")->fetchAll();

// CSV query string
$qsArr = [];
if ($start) $qsArr['start'] = $start;
if ($end)   $qsArr['end']   = $end;
if ($cat)   $qsArr['cat']   = $cat;
$qsArr['q'] = $q; // include even if empty for form convenience
$qsArr['pp'] = $perPage;
$qs = http_build_query($qsArr);
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Expense Tracker</title>

  <!-- Google Fonts (Noto Sans Thai) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">

  <?php theme_preload($pdo); ?>

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { darkMode: 'class', theme: { extend: { container: { center: true, padding: '1rem' }}}}
  </script>
  <style>
    :root { --font-ui: 'Noto Sans Thai', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans', sans-serif; }
    body { font-family: var(--font-ui); }
    thead.sticky th { position: sticky; top: 0; background: #f8fafc; }
  </style>
</head>

<body class="bg-slate-50 text-slate-900 dark:bg-slate-900 dark:text-slate-100">
  <main class="container max-w-5xl py-6">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight bg-gradient-to-r from-sky-600 to-emerald-600 bg-clip-text text-transparent">📒 Expense Tracker</h1>
      <nav class="flex items-center gap-3 text-sm">
        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white/70 dark:bg-slate-800/50 text-slate-700 dark:text-slate-200">
          <img src="<?= htmlspecialchars($me['avatar_path'] ?: 'https://api.dicebear.com/7.x/initials/svg?seed='.urlencode($displayName)) ?>" class="h-6 w-6 rounded-full object-cover" alt="avatar">
          <span>สวัสดี, <?= htmlspecialchars($displayName) ?></span>
        </span>
        <a href="profile.php" class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">โปรไฟล์</a>
        <a href="logout.php" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-600 text-white hover:bg-rose-700">ออกจากระบบ</a>
      </nav>
    </div>

    <!-- Filters -->
    <section class="mt-4 bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow p-4 md:p-6">
      <h3 class="text-lg font-semibold mb-3">ตัวกรอง</h3>

      <form method="get" class="grid grid-cols-1 md:grid-cols-6 gap-3 items-end">
        <div>
          <label class="block text-sm font-medium mb-1">วันที่เริ่ม</label>
          <input type="date" name="start" value="<?= htmlspecialchars($start) ?>"
                 class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">วันที่สิ้นสุด</label>
          <input type="date" name="end" value="<?= htmlspecialchars($end) ?>"
                 class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">หมวดหมู่</label>
          <select name="cat"
                  class="w-full rounded-lg border border-slate-300 px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
            <option value="">— ทั้งหมด —</option>
            <?php foreach ($cats as $c): $cv = $c['category']; ?>
              <option value="<?= htmlspecialchars($cv) ?>" <?= ($cv === $cat ? 'selected' : '') ?>>
                <?= htmlspecialchars($cv) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">ค้นหา</label>
          <input type="text" name="q" placeholder="คำค้นในหมวด/โน้ต" value="<?= htmlspecialchars($q) ?>"
                 class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">
        </div>
        <div>
          <label class="block text-sm font-medium mb-1">จำนวนต่อหน้า</label>
          <select name="pp" class="w-full rounded-lg border border-slate-300 px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
            <?php foreach ($perPageOptions as $opt): ?>
              <option value="<?= $opt ?>" <?= $opt===$perPage ? 'selected' : '' ?>><?= $opt ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="flex gap-2 md:col-span-6">
          <button type="submit"
                  class="inline-flex items-center px-4 py-2 rounded-lg bg-slate-900 text-white font-medium hover:bg-slate-800">
            กรอง
          </button>
          <a href="index.php"
             class="inline-flex items-center px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50">
            ล้างตัวกรอง
          </a>
        </div>
      </form>

      <?php if ($start || $end || $cat): ?>
        <div class="mt-3 text-sm text-slate-600">
          เงื่อนไขปัจจุบัน:
          <?php if($start): ?>เริ่ม <span class="font-medium"><?= htmlspecialchars($start) ?></span><?php endif; ?>
          <?php if($end): ?> ถึง <span class="font-medium"><?= htmlspecialchars($end) ?></span><?php endif; ?>
          <?php if($cat): ?> • หมวดหมู่ <span class="font-medium"><?= htmlspecialchars($cat) ?></span><?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="mt-4">
        <a class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-emerald-600 text-white font-medium hover:bg-emerald-700"
           href="export_csv.php<?= $qs ? ('?' . htmlspecialchars($qs, ENT_QUOTES, 'UTF-8')) : '' ?>">
          ⬇ ดาวน์โหลด CSV (ตามตัวกรอง)
        </a>
      </div>

      <?php if ($total > 0): ?>
        <div class="mt-3 text-sm text-slate-600">
          แสดง <?= number_format($from) ?> - <?= number_format($to) ?> จากทั้งหมด <?= number_format($total) ?> รายการ
        </div>
      <?php endif; ?>
    </section>

    <!-- Summary -->
    <section class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow p-4 md:p-6">
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-4">
          <div class="text-sm text-emerald-700 font-medium">รายรับรวม</div>
          <div class="text-2xl font-bold text-emerald-800">
            <?= number_format($totals['total_income'] ?? 0, 2) ?>
          </div>
        </div>
        <div class="rounded-lg bg-rose-50 border border-rose-200 p-4">
          <div class="text-sm text-rose-700 font-medium">รายจ่ายรวม</div>
          <div class="text-2xl font-bold text-rose-800">
            <?= number_format($totals['total_expense'] ?? 0, 2) ?>
          </div>
        </div>
        <div class="rounded-lg bg-sky-50 border border-sky-200 p-4">
          <div class="text-sm text-sky-700 font-medium">คงเหลือ</div>
          <div class="text-2xl font-bold text-sky-800">
            <?= number_format($balance, 2) ?>
          </div>
        </div>
      </div>
    </section>

    <!-- Add form -->
    <section class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 shadow p-4 md:p-6">
      <h3 class="text-lg font-semibold mb-3">เพิ่มรายการ</h3>
      <form method="post" action="save.php" class="grid grid-cols-1 md:grid-cols-6 gap-3">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
        <select name="type" required
                class="col-span-1 rounded-lg border border-slate-300 px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-sky-500">
          <option value="income">รายรับ</option>
          <option value="expense">รายจ่าย</option>
        </select>

        <input type="text" name="category" placeholder="หมวดหมู่ เช่น อาหาร เงินเดือน" required maxlength="100"
               class="col-span-2 rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">

        <input type="number" name="amount" step="0.01" min="0.01" max="9999999999.99" placeholder="จำนวนเงิน" required
               class="col-span-1 rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">

        <input type="date" name="txn_date" value="<?= date('Y-m-d') ?>" required
               class="col-span-1 rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">

        <input type="text" name="note" placeholder="โน้ต (ถ้ามี)" maxlength="255"
               class="col-span-1 rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-500">

        <div class="col-span-1 flex md:justify-end">
          <button type="submit"
                  class="inline-flex items-center px-4 py-2 rounded-lg bg-sky-600 text-white font-semibold shadow-sm hover:bg-sky-700">
            บันทึก
          </button>
        </div>
      </form>
    </section>

    <!-- Table -->
    <section class="bg-white rounded-xl border border-slate-200 shadow p-2 md:p-4">
      <div class="flex items-center justify-between px-2 md:px-0">
        <h3 class="text-lg font-semibold">รายการล่าสุด</h3>
        <div class="flex items-center gap-3">
          <a href="report.php" class="text-sky-700 hover:text-sky-900 font-medium">ดูรายงานกราฟ 📈</a>
          <?php $linkQs = $qs ? ('?'.htmlspecialchars($qs, ENT_QUOTES, 'UTF-8')) : ''; ?>
          <a href="report_category.php<?= $linkQs ?>" class="text-emerald-700 hover:text-emerald-900 font-medium">สัดส่วนตามหมวด 🧭</a>
          <a href="categories.php<?= $linkQs ?>" class="text-slate-700 hover:text-slate-900 font-medium">จัดการหมวดหมู่ 🏷️</a>
        </div>
      </div>

      <div class="mt-3 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
          <thead class="bg-slate-50 sticky">
            <tr>
              <th class="px-3 py-2 text-left text-sm font-semibold text-slate-700">วันที่</th>
              <th class="px-3 py-2 text-left text-sm font-semibold text-slate-700">ประเภท</th>
              <th class="px-3 py-2 text-left text-sm font-semibold text-slate-700">หมวดหมู่</th>
              <th class="px-3 py-2 text-left text-sm font-semibold text-slate-700">จำนวนเงิน</th>
              <th class="px-3 py-2 text-left text-sm font-semibold text-slate-700">โน้ต</th>
              <th class="px-3 py-2 text-left text-sm font-semibold text-slate-700">แก้ไข</th>
              <th class="px-3 py-2 text-left text-sm font-semibold text-slate-700">ลบ</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <?php foreach ($rows as $r): ?>
              <tr class="hover:bg-slate-50 odd:bg-white even:bg-slate-50/60">
                <td class="px-3 py-2 text-sm"><?= htmlspecialchars($r['txn_date']) ?></td>
                <td class="px-3 py-2 text-sm">
                  <?php if ($r['type'] === 'income'): ?>
                    <span class="inline-flex items-center rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 text-xs font-medium">รายรับ</span>
                  <?php else: ?>
                    <span class="inline-flex items-center rounded-full bg-rose-50 text-rose-700 border border-rose-200 px-2 py-0.5 text-xs font-medium">รายจ่าย</span>
                  <?php endif; ?>
                </td>
                <td class="px-3 py-2 text-sm">
                  <span class="inline-flex items-center rounded-full bg-slate-100 text-slate-700 border border-slate-200 px-2 py-0.5 text-xs font-medium">
                    <?= htmlspecialchars($r['category']) ?>
                  </span>
                </td>
                <td class="px-3 py-2 text-sm text-right">
                  <span class="font-semibold <?= $r['type']==='income' ? 'text-emerald-700' : 'text-rose-700' ?>">
                    <?= number_format($r['amount'], 2) ?>
                  </span>
                </td>
                <td class="px-3 py-2 text-sm"><?= htmlspecialchars($r['note']) ?></td>
                <td class="px-3 py-2">
                  <a href="edit.php?id=<?= (int)$r['id'] ?>"
                     class="inline-flex items-center px-3 py-1.5 rounded-lg bg-sky-600 text-white text-sm font-semibold shadow-sm hover:bg-sky-700">
                    แก้ไข
                  </a>
                </td>
                <td class="px-3 py-2">
                  <form method="post" action="delete.php" class="js-delete">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
                    <button type="submit"
                            class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-600 text-white text-sm font-semibold shadow-sm hover:bg-rose-700">
                      ลบ
                    </button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($rows)): ?>
              <tr>
                <td colspan="7" class="px-3 py-6 text-center text-slate-500 text-sm">ไม่พบรายการตามตัวกรอง</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <?php if ($totalPages > 1):
        $qsArrFirst = $qsArr; $qsArrFirst['page'] = 1; $firstQs = http_build_query($qsArrFirst);
        $qsArrPrev  = $qsArr; $qsArrPrev['page']  = max(1, $page - 1); $prevQs  = http_build_query($qsArrPrev);
        $qsArrNext  = $qsArr; $qsArrNext['page']  = min($totalPages, $page + 1); $nextQs  = http_build_query($qsArrNext);
        $qsArrLast  = $qsArr; $qsArrLast['page']  = $totalPages; $lastQs  = http_build_query($qsArrLast);
      ?>
        <div class="mt-4 flex items-center justify-between gap-2">
          <div class="flex items-center gap-2">
            <a href="index.php?<?= htmlspecialchars($firstQs, ENT_QUOTES, 'UTF-8') ?>"
               class="inline-flex items-center px-3 py-1.5 rounded-lg border border-sky-200 text-sky-700 hover:bg-sky-50 <?= $page<=1 ? 'pointer-events-none opacity-50' : '' ?>">« หน้าแรก</a>
            <a href="index.php?<?= htmlspecialchars($prevQs, ENT_QUOTES, 'UTF-8') ?>"
               class="inline-flex items-center px-3 py-1.5 rounded-lg border border-sky-200 text-sky-700 hover:bg-sky-50 <?= $page<=1 ? 'pointer-events-none opacity-50' : '' ?>">← ก่อนหน้า</a>
          </div>
          <div class="text-sm text-slate-600">หน้า <?= $page ?> / <?= $totalPages ?></div>
          <div class="flex items-center gap-2">
            <a href="index.php?<?= htmlspecialchars($nextQs, ENT_QUOTES, 'UTF-8') ?>"
               class="inline-flex items-center px-3 py-1.5 rounded-lg border border-sky-200 text-sky-700 hover:bg-sky-50 <?= $page>=$totalPages ? 'pointer-events-none opacity-50' : '' ?>">ถัดไป →</a>
            <a href="index.php?<?= htmlspecialchars($lastQs, ENT_QUOTES, 'UTF-8') ?>"
               class="inline-flex items-center px-3 py-1.5 rounded-lg border border-sky-200 text-sky-700 hover:bg-sky-50 <?= $page>=$totalPages ? 'pointer-events-none opacity-50' : '' ?>">หน้าสุดท้าย »</a>
          </div>
        </div>
      <?php endif; ?>
    </section>
  </main>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
  document.addEventListener('DOMContentLoaded', () => {
    // Toggle theme
    const btn = document.getElementById('themeToggle');
    if (btn) {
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
    }

    // Delete confirm
    document.querySelectorAll('form.js-delete').forEach(form => {
      form.addEventListener('submit', (e) => {
        e.preventDefault();
        Swal.fire({
          title: 'ลบรายการนี้?',
          text: 'เมื่อลบแล้วจะไม่สามารถกู้คืนได้',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'ลบ',
          cancelButtonText: 'ยกเลิก',
          confirmButtonColor: '#e11d48'
        }).then((res) => {
          if (res.isConfirmed) form.submit();
        });
      });
    });

    // Success toast
    const ok = "<?= htmlspecialchars($_GET['ok'] ?? '') ?>";
    if (ok) {
      const msg = ok==='added'   ? 'บันทึกสำเร็จ'
               : ok==='updated' ? 'แก้ไขสำเร็จ'
               : ok==='deleted' ? 'ลบสำเร็จ'
               : 'ทำรายการสำเร็จ';
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: msg,
        showConfirmButton: false,
        timer: 1800,
        timerProgressBar: true
      });
    }
  });
  </script>
</body>
</html>


