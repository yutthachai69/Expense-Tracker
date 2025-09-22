<?php require __DIR__ . '/../app/db.php'; require __DIR__ . '/../app/auth.php'; require __DIR__ . '/../app/theme.php'; auth_require_login(); ?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>รายงานกราฟ | Expense Tracker</title>
  
  <!-- Google Fonts (Noto Sans Thai) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&display=swap" rel="stylesheet">

  <?php theme_preload($pdo); ?>

  <!-- Tailwind for quick styling -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { darkMode: 'class', theme: { extend: { container: { center: true, padding: '1rem' }}}}
  </script>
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
      <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight bg-gradient-to-r from-sky-600 to-emerald-600 bg-clip-text text-transparent">📈 กราฟสรุป 12 เดือนล่าสุด</h2>
      <div class="mt-4">
        <canvas id="chart" height="120"></canvas>
      </div>
    </section>
  </main>

  <script>
    async function load() {
      const res = await fetch('data_monthly.php');
      const json = await res.json();
      const ctx = document.getElementById('chart').getContext('2d');
      new Chart(ctx, {
        type: 'line',
        data: {
          labels: json.labels,
          datasets: [
            { label: 'รายรับ', data: json.income, borderColor:'#059669', backgroundColor:'rgba(16,185,129,0.15)', tension:0.35, fill:true },
            { label: 'รายจ่าย', data: json.expense, borderColor:'#e11d48', backgroundColor:'rgba(244,63,94,0.15)', tension:0.35, fill:true },
            { label: 'คงเหลือ', data: json.balance, borderColor:'#0284c7', backgroundColor:'rgba(56,189,248,0.15)', tension:0.35, fill:true }
          ]
        },
        options: {
          responsive: true,
          interaction: { mode: 'index', intersect: false },
          scales: {
            y: { ticks: { callback: v => v.toLocaleString(), color: document.documentElement.classList.contains('dark') ? '#cbd5e1' : '#334155' } },
            x: { ticks: { color: document.documentElement.classList.contains('dark') ? '#cbd5e1' : '#334155' } }
          }
        }
      });
    }
    load();
  </script>
  
</body>
</html>

