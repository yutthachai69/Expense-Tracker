<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>Expense Tracker</title>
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
<body class="relative min-h-screen bg-gradient-to-b from-sky-50 via-white to-emerald-50 dark:from-slate-950 dark:via-slate-900 dark:to-slate-950 text-slate-900 dark:text-slate-100">
  <!-- Decorative gradients -->
  <div class="pointer-events-none absolute inset-0 overflow-hidden">
    <div class="absolute -top-24 -left-24 h-72 w-72 rounded-full bg-sky-400/30 blur-3xl dark:bg-sky-600/30"></div>
    <div class="absolute -bottom-24 -right-24 h-72 w-72 rounded-full bg-emerald-400/30 blur-3xl dark:bg-emerald-600/30"></div>
  </div>

  <main class="relative container max-w-6xl mx-auto px-4 py-10 md:py-16">
    <!-- Nav -->
    <header class="flex items-center justify-between">
      <div class="flex items-center gap-3">
        <div class="h-9 w-9 rounded-xl bg-gradient-to-br from-sky-500 to-emerald-500 text-white flex items-center justify-center font-extrabold shadow ring-1 ring-black/5">ET</div>
        <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight bg-gradient-to-r from-sky-600 to-emerald-600 bg-clip-text text-transparent">Expense Tracker</h1>
      </div>
      <div class="flex items-center gap-3">
        <button id="themeToggle" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-white/60 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
          <span class="js-theme-label text-sm">โหมดมืด</span>
        </button>
        <a href="login.php" class="inline-flex items-center px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-white/60 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">เข้าสู่ระบบ</a>
      </div>
    </header>

    <!-- Hero -->
    <section class="mt-10 grid md:grid-cols-2 gap-10 items-center">
      <div>
        <span class="inline-flex items-center gap-2 rounded-full border border-sky-200 dark:border-sky-700 bg-sky-50/70 dark:bg-sky-900/20 text-sky-700 dark:text-sky-300 px-3 py-1 text-xs font-medium">ใหม่! รองรับโหมดมืดและกรองคำค้น</span>
        <h2 class="mt-3 text-3xl md:text-5xl leading-tight font-extrabold">
          ติดตามรายรับรายจ่าย ง่าย ครบ <span class="bg-gradient-to-r from-sky-600 to-emerald-600 bg-clip-text text-transparent">จบในที่เดียว</span>
        </h2>
        <p class="mt-4 text-slate-600 dark:text-slate-400 max-w-prose">บันทึกได้รวดเร็ว ดูสรุปยอดและกราฟสวยๆ จัดหมวดหมู่ได้ง่าย มีโหมดมืด และส่งออก CSV พร้อมใช้งาน.</p>
        <div class="mt-6 flex flex-wrap gap-3">
          <a href="register.php" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-600 to-emerald-600 text-white font-semibold shadow hover:opacity-95">เริ่มต้นใช้งานฟรี</a>
          <a href="login.php" class="inline-flex items-center px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-white/70 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">ฉันมีบัญชีแล้ว</a>
        </div>
      </div>

      <!-- Feature card -->
      <div class="rounded-3xl border border-slate-200 dark:border-slate-700 bg-white/60 dark:bg-slate-800/60 shadow-xl backdrop-blur p-6 md:p-8">
        <ul class="grid grid-cols-1 gap-4 text-sm">
          <li class="flex items-start gap-3">
            <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:ring-emerald-800">✓</span>
            <div>
              <p class="font-semibold">เพิ่ม/แก้ไข/ลบ รายการได้ทันที</p>
              <p class="text-slate-500 dark:text-slate-400">อินเทอร์เฟซใช้งานง่าย ไม่ซับซ้อน</p>
            </div>
          </li>
          <li class="flex items-start gap-3">
            <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-sky-100 text-sky-700 ring-1 ring-sky-200 dark:bg-sky-900/30 dark:text-sky-300 dark:ring-sky-800">✓</span>
            <div>
              <p class="font-semibold">กรองตามวันที่ หมวด และคำค้น</p>
              <p class="text-slate-500 dark:text-slate-400">ค้นหาได้ตรงใจ เห็นข้อมูลที่ต้องการเร็วขึ้น</p>
            </div>
          </li>
          <li class="flex items-start gap-3">
            <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 ring-1 ring-indigo-200 dark:bg-indigo-900/30 dark:text-indigo-300 dark:ring-indigo-800">✓</span>
            <div>
              <p class="font-semibold">กราฟสรุป 12 เดือน และสัดส่วนตามหมวด</p>
              <p class="text-slate-500 dark:text-slate-400">มองภาพรวมได้ทันที ตัดสินใจได้ง่าย</p>
            </div>
          </li>
          <li class="flex items-start gap-3">
            <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-amber-100 text-amber-700 ring-1 ring-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:ring-amber-800">✓</span>
            <div>
              <p class="font-semibold">ส่งออก CSV</p>
              <p class="text-slate-500 dark:text-slate-400">นำไปใช้ต่อใน Excel/Sheets ได้</p>
            </div>
          </li>
        </ul>
      </div>
    </section>

    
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

