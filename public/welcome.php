<?php
require __DIR__ . '/../app/lang.php';
$lang = get_language();
$t = get_texts($lang);
?>
<!doctype html>
<html lang="<?= $lang ?>">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($t['app_name']) ?></title>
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
        <?= get_language_switcher($lang) ?>
        <button id="themeToggle" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-white/60 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
          <span class="js-theme-label text-sm"><?= $t['dark_mode'] ?></span>
        </button>
        <a href="login.php" class="inline-flex items-center px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-white/60 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800"><?= htmlspecialchars($t['login']) ?></a>
      </div>
    </header>

    <!-- Hero -->
    <section class="mt-16 grid md:grid-cols-2 gap-10 items-center">
      <div>
        <h2 class="mt-3 text-3xl md:text-5xl leading-tight font-extrabold">
          <?= $t['welcome_title'] ?>
        </h2>
        <p class="mt-4 text-slate-600 dark:text-slate-400 max-w-prose"><?= htmlspecialchars($t['welcome_desc']) ?></p>

        <!-- Social proof -->
        <div class="mt-4 flex items-center gap-3 text-sm text-slate-600 dark:text-slate-400">
          <div class="inline-flex items-center gap-1">
            <span class="text-amber-500">★★★★★</span>
            <span><?= $lang==='th' ? 'ความพึงพอใจสูง' : 'High satisfaction' ?></span>
          </div>
          <span>•</span>
          <span><?= $lang==='th' ? 'บันทึกรายการได้ในไม่กี่คลิก' : 'Record in a few clicks' ?></span>
        </div>

        <!-- CTAs -->
        <div class="mt-6 flex flex-wrap gap-3">
          <a href="register.php" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-sky-600 to-emerald-600 text-white font-semibold shadow-lg shadow-sky-600/30 hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-sky-300 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-slate-900 transition">
            <?= htmlspecialchars($t['btn_start_free']) ?>
          </a>
          <a href="#preview" class="inline-flex items-center px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-white/70 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-300 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-slate-900 transition">
            <?= $lang==='th' ? 'ดูตัวอย่าง' : 'See Preview' ?>
          </a>
          <a href="login.php" class="inline-flex items-center px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-white/70 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-300 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-slate-900 transition">
            <?= htmlspecialchars($t['btn_have_account']) ?>
          </a>
        </div>
      </div>

      <!-- Feature card -->
      <div class="rounded-3xl border border-slate-200 dark:border-slate-700 bg-white/60 dark:bg-slate-800/60 shadow-xl backdrop-blur p-6 md:p-8">
        <ul class="grid grid-cols-1 gap-4 text-sm">
          <li class="flex items-start gap-3">
            <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:ring-emerald-800">✓</span>
            <div>
              <p class="font-semibold"><?= htmlspecialchars($t['feature1_title']) ?></p>
              <p class="text-slate-500 dark:text-slate-400"><?= htmlspecialchars($t['feature1_desc']) ?></p>
            </div>
          </li>
          <li class="flex items-start gap-3">
            <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-sky-100 text-sky-700 ring-1 ring-sky-200 dark:bg-sky-900/30 dark:text-sky-300 dark:ring-sky-800">✓</span>
            <div>
              <p class="font-semibold"><?= htmlspecialchars($t['feature2_title']) ?></p>
              <p class="text-slate-500 dark:text-slate-400"><?= htmlspecialchars($t['feature2_desc']) ?></p>
            </div>
          </li>
          <li class="flex items-start gap-3">
            <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 ring-1 ring-indigo-200 dark:bg-indigo-900/30 dark:text-indigo-300 dark:ring-indigo-800">✓</span>
            <div>
              <p class="font-semibold"><?= htmlspecialchars($t['feature3_title']) ?></p>
              <p class="text-slate-500 dark:text-slate-400"><?= htmlspecialchars($t['feature3_desc']) ?></p>
            </div>
          </li>
          <li class="flex items-start gap-3">
            <span class="mt-0.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-amber-100 text-amber-700 ring-1 ring-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:ring-amber-800">✓</span>
            <div>
              <p class="font-semibold"><?= htmlspecialchars($t['feature4_title']) ?></p>
              <p class="text-slate-500 dark:text-slate-400"><?= htmlspecialchars($t['feature4_desc']) ?></p>
            </div>
          </li>
        </ul>
      </div>
    </section>

    <!-- Preview -->
    <section id="preview" class="mt-20 rounded-3xl border border-slate-200 hover:border-sky-200 dark:border-slate-700 bg-white/70 dark:bg-slate-800/60 p-6 md:p-10 shadow-md hover:shadow-lg transition">
      <h3 class="text-xl font-bold mb-4"><?= $lang==='th' ? 'ตัวอย่างหน้าจอการใช้งาน' : 'Product Preview' ?></h3>
      <div class="grid md:grid-cols-2 gap-6 items-center">
        <div>
          <p class="text-slate-600 dark:text-slate-400 mb-3">
            <?= $lang==='th'
              ? 'ดูภาพรวมได้ทันทีด้วยกราฟรายเดือนและสรุปยอด บันทึกได้เร็วและค้นหาได้สะดวก'
              : 'See insights at a glance with monthly charts and quick summaries. Fast entry and effortless search.' ?>
          </p>
          <ul class="text-sm text-slate-600 dark:text-slate-400 list-disc pl-5 space-y-1">
            <li><?= $lang==='th' ? 'เพิ่ม/แก้ไข/ลบ ได้ทันที' : 'Add/Edit/Delete instantly' ?></li>
            <li><?= $lang==='th' ? 'ค้นหาด้วยคำค้นและช่วงวันที่' : 'Search by keyword and date range' ?></li>
            <li><?= $lang==='th' ? 'ส่งออก CSV ได้ทุกเวลา' : 'Export CSV anytime' ?></li>
          </ul>
        </div>
        <!-- Simple SVG mock preview -->
        <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-800 dark:to-slate-900 border border-slate-200 dark:border-slate-700 shadow-inner">
          <svg viewBox="0 0 600 360" class="w-full h-auto block">
            <rect x="0" y="0" width="600" height="360" fill="currentColor" class="text-white dark:text-slate-900"/>
            <rect x="20" y="20" width="560" height="60" rx="10" fill="#E2E8F0" class="dark:fill-slate-700"/>
            <rect x="20" y="100" width="260" height="220" rx="12" fill="#F1F5F9" class="dark:fill-slate-800"/>
            <rect x="320" y="100" width="260" height="100" rx="12" fill="#F1F5F9" class="dark:fill-slate-800"/>
            <rect x="320" y="220" width="260" height="100" rx="12" fill="#F1F5F9" class="dark:fill-slate-800"/>
            <!-- bars -->
            <g fill="#38BDF8">
              <rect x="40" y="270" width="20" height="40"/>
              <rect x="70" y="240" width="20" height="70"/>
              <rect x="100" y="210" width="20" height="100"/>
              <rect x="130" y="230" width="20" height="80"/>
              <rect x="160" y="190" width="20" height="120"/>
              <rect x="190" y="250" width="20" height="60"/>
              <rect x="220" y="220" width="20" height="90"/>
            </g>
            <!-- pie -->
            <g transform="translate(450 170)">
              <circle r="48" fill="#22C55E"/>
              <path d="M0 0 L48 0 A48 48 0 0 1 -41.6 23 Z" fill="#0EA5E9"/>
              <path d="M0 0 L-41.6 23 A48 48 0 0 1 0 -48 Z" fill="#F59E0B"/>
            </g>
          </svg>
        </div>
      </div>
    </section>

    <!-- Comparison -->
    <section class="mt-20 grid md:grid-cols-3 gap-6">
      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white/70 dark:bg-slate-800/60 p-6">
        <h3 class="font-semibold mb-2"><?= $lang==='th' ? 'เร็วกว่า Excel' : 'Faster than Excel' ?></h3>
        <p class="text-sm text-slate-600 dark:text-slate-400"><?= $lang==='th' ? 'ไม่ต้องจัดตารางเอง บันทึกเร็วในไม่กี่คลิก' : 'No manual tables. Record in a few clicks.' ?></p>
      </div>
      <div class="rounded-2xl border border-slate-200 hover:border-sky-200 dark:border-slate-700 bg-white/70 dark:bg-slate-800/60 p-6 shadow-sm hover:shadow-md transition">
        <h3 class="font-semibold mb-2"><?= $lang==='th' ? 'ใช้ง่ายกว่าแอปทั่วไป' : 'Easier than typical apps' ?></h3>
        <p class="text-sm text-slate-600 dark:text-slate-400"><?= $lang==='th' ? 'เน้นความเรียบง่าย ใช้ได้ทันที' : 'Focus on simplicity, works instantly.' ?></p>
      </div>
      <div class="rounded-2xl border border-slate-200 hover:border-sky-200 dark:border-slate-700 bg-white/70 dark:bg-slate-800/60 p-6 shadow-sm hover:shadow-md transition">
        <h3 class="font-semibold mb-2"><?= $lang==='th' ? 'ฟรีและส่งออกได้' : 'Free with Export' ?></h3>
        <p class="text-sm text-slate-600 dark:text-slate-400"><?= $lang==='th' ? 'ไม่มีค่าใช้จ่าย ส่งออก CSV ได้ตลอด' : 'No cost. Export CSV anytime.' ?></p>
      </div>
    </section>

    <!-- FAQ -->
    <section class="mt-16">
      <h3 class="text-xl font-bold mb-4"><?= $lang==='th' ? 'คำถามที่พบบ่อย' : 'Frequently Asked Questions' ?></h3>
      <div class="grid md:grid-cols-2 gap-4">
        <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white/70 dark:bg-slate-800/60 p-5">
          <p class="font-medium mb-1"><?= $lang==='th' ? 'ข้อมูลปลอดภัยไหม?' : 'Is my data safe?' ?></p>
          <p class="text-sm text-slate-600 dark:text-slate-400"><?= $lang==='th' ? 'เก็บบนฐานข้อมูลส่วนตัวของคุณ และส่งออกเก็บเองได้' : 'Stored in your own DB; export anytime.' ?></p>
        </div>
        <div class="rounded-2xl border border-slate-200 hover:border-sky-200 dark:border-slate-700 bg-white/70 dark:bg-slate-800/60 p-5 shadow-sm hover:shadow-md transition">
          <p class="font-medium mb-1"><?= $lang==='th' ? 'ใช้บนมือถือได้ไหม?' : 'Mobile friendly?' ?></p>
          <p class="text-sm text-slate-600 dark:text-slate-400"><?= $lang==='th' ? 'รองรับมือถือและแท็บเล็ตเต็มรูปแบบ' : 'Fully responsive for phones and tablets.' ?></p>
        </div>
        <div class="rounded-2xl border border-slate-200 hover:border-sky-200 dark:border-slate-700 bg-white/70 dark:bg-slate-800/60 p-5 shadow-sm hover:shadow-md transition">
          <p class="font-medium mb-1"><?= $lang==='th' ? 'ส่งออกได้ไหม?' : 'Can I export?' ?></p>
          <p class="text-sm text-slate-600 dark:text-slate-400"><?= $lang==='th' ? 'ส่งออก CSV ได้ และนำไปใช้กับ Excel/Sheets' : 'Export CSV for Excel/Sheets.' ?></p>
        </div>
        <div class="rounded-2xl border border-slate-200 hover:border-sky-200 dark:border-slate-700 bg-white/70 dark:bg-slate-800/60 p-5 shadow-sm hover:shadow-md transition">
          <p class="font-medium mb-1"><?= $lang==='th' ? 'รองรับหลายภาษาไหม?' : 'Multi-language support?' ?></p>
          <p class="text-sm text-slate-600 dark:text-slate-400"><?= $lang==='th' ? 'มีภาษาไทย/อังกฤษ และเพิ่มภาษาใหม่ได้ง่าย' : 'Thai/English available, easily extendable.' ?></p>
        </div>
      </div>
    </section>

    <!-- Bottom CTA -->
    <section class="mt-16">
      <div class="rounded-3xl p-6 md:p-10 bg-gradient-to-r from-sky-500/10 to-emerald-500/10 dark:from-sky-500/15 dark:to-emerald-500/15 border border-sky-200/30 dark:border-slate-700 text-center">
        <h3 class="text-2xl font-extrabold mb-2">
          <?= $lang==='th' ? 'พร้อมเริ่มใช้งานแล้วหรือยัง?' : 'Ready to get started?' ?>
        </h3>
        <p class="text-slate-600 dark:text-slate-400 mb-4">
          <?= $lang==='th' ? 'สมัครฟรี ใช้เวลาไม่ถึง 1 นาที และยกเลิกได้ทุกเมื่อ' : 'Sign up free in under a minute. Cancel anytime.' ?>
        </p>
        <div class="flex items-center justify-center gap-3">
          <a href="register.php" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-sky-600 to-emerald-600 text-white font-semibold shadow-lg shadow-sky-600/30 hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-sky-300 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-slate-900 transition">
            <?= htmlspecialchars($t['btn_start_free']) ?>
          </a>
          <a href="#preview" class="inline-flex items-center px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-white/70 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-300 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-slate-900 transition">
            <?= $lang==='th' ? 'ดูตัวอย่างก่อน' : 'Preview first' ?>
          </a>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="mt-20 border-t border-slate-200 dark:border-slate-800 pt-6 pb-10 text-sm text-slate-600 dark:text-slate-400">
      <div class="grid md:grid-cols-3 gap-6">
        <div>
          <div class="font-semibold mb-2">Expense Tracker</div>
          <p><?= $lang==='th' ? 'ตัวช่วยบันทึกและวิเคราะห์รายรับรายจ่ายของคุณ' : 'Track and analyze your spending with ease.' ?></p>
        </div>
        <div>
          <div class="font-semibold mb-2"><?= $lang==='th' ? 'ลิงก์' : 'Links' ?></div>
          <ul class="space-y-1">
            <li><a href="login.php" class="hover:underline"><?= $lang==='th' ? 'เข้าสู่ระบบ' : 'Login' ?></a></li>
            <li><a href="register.php" class="hover:underline"><?= $lang==='th' ? 'สมัครสมาชิก' : 'Register' ?></a></li>
            <li><a href="welcome.php" class="hover:underline"><?= $lang==='th' ? 'หน้าแรก' : 'Home' ?></a></li>
          </ul>
        </div>
        <div>
          <div class="font-semibold mb-2"><?= $lang==='th' ? 'ติดต่อ' : 'Contact' ?></div>
          <p>Email: support@example.com</p>
        </div>
      </div>
      <div class="mt-6 text-center text-xs">© <?= date('Y') ?> Expense Tracker</div>
    </footer>
  </main>

  <script>
    (function(){
      const btn=document.getElementById('themeToggle'); if(!btn) return;
      const label=btn.querySelector('.js-theme-label');
      const isDark = document.documentElement.classList.contains('dark');
      const lang = '<?= $lang ?>';
      const darkText = lang === 'th' ? '<?= $t['light_mode'] ?>' : 'Light Mode';
      const lightText = lang === 'th' ? '<?= $t['dark_mode'] ?>' : 'Dark Mode';
      
      const sync=()=>{const d=document.documentElement.classList.contains('dark'); if(label) label.textContent=d?darkText:lightText;};
      sync(); 
      btn.addEventListener('click',()=>{const d=document.documentElement.classList.toggle('dark'); localStorage.setItem('theme', d?'dark':'light'); sync();});
    })();
  </script>
</body>
</html>

