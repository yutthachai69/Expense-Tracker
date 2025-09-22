<?php require __DIR__ . '/../app/db.php'; require __DIR__ . '/../app/auth.php'; require __DIR__ . '/../app/theme.php'; auth_require_login(); ?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>รายงานตามหมวดหมู่ | Expense Tracker</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">
  <?php theme_preload($pdo); ?>
  <script src="https://cdn.tailwindcss.com"></script>
  <script> tailwind.config={darkMode:'class',theme:{extend:{container:{center:true,padding:'1rem'}}}} </script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
      <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight bg-gradient-to-r from-sky-600 to-emerald-600 bg-clip-text text-transparent">🧭 สัดส่วนตามหมวดหมู่</h2>
      <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div><h3 class="text-sm font-semibold mb-2 text-emerald-700">รายรับ</h3><canvas id="pieIncome" height="160"></canvas></div>
        <div><h3 class="text-sm font-semibold mb-2 text-rose-700">รายจ่าย</h3><canvas id="pieExpense" height="160"></canvas></div>
      </div>
    </section>
  </main>

  <script>
    async function loadCat() {
      const params = new URLSearchParams(window.location.search);
      const res = await fetch('data_category.php?' + params.toString());
      const json = await res.json();
      const labels = json.labels;
      const inc = json.income;
      const exp = json.expense;

      const mkPie = (id, data, color) => {
        new Chart(document.getElementById(id).getContext('2d'), {
          type: 'pie',
          data: { labels, datasets: [{ data, backgroundColor: labels.map((_,i)=> color(i)) }] },
          options: { responsive:true, plugins:{ legend:{ position:'bottom' } } }
        });
      };

      const colorInc = i => `hsl(${(140 + i*30)%360} 70% 45%)`;
      const colorExp = i => `hsl(${(350 + i*30)%360} 70% 50%)`;

      mkPie('pieIncome', inc, colorInc);
      mkPie('pieExpense', exp, colorExp);
    }
    loadCat();

    
  </script>
</body>
</html>

