<?php
// Language detection and text management
function get_language() {
  $lang = $_GET['lang'] ?? $_SESSION['language'] ?? 'th';
  if (!in_array($lang, ['th', 'en'])) $lang = 'th';
  
  // Save language preference in session
  if (session_status() === PHP_SESSION_ACTIVE) {
    $_SESSION['language'] = $lang;
  }
  
  return $lang;
}

function get_texts($lang = null) {
  if ($lang === null) $lang = get_language();
  
  $texts = [
    'th' => [
      // Common
      'app_name' => 'Expense Tracker',
      'login' => 'เข้าสู่ระบบ',
      'register' => 'สมัครสมาชิก',
      'logout' => 'ออกจากระบบ',
      'profile' => 'โปรไฟล์',
      'save' => 'บันทึก',
      'cancel' => 'ยกเลิก',
      'delete' => 'ลบ',
      'edit' => 'แก้ไข',
      'add' => 'เพิ่ม',
      'search' => 'ค้นหา',
      'filter' => 'กรอง',
      'export' => 'ส่งออก',
      'dark_mode' => 'โหมดมืด',
      'light_mode' => 'โหมดสว่าง',
      'back_home' => '← กลับหน้าแรก',
      'back_main' => '← กลับหน้าหลัก',
      
      // Welcome page
      'welcome_title' => 'ติดตามรายรับรายจ่าย ง่าย ครบ <span class="bg-gradient-to-r from-sky-600 to-emerald-600 bg-clip-text text-transparent">จบในที่เดียว</span>',
      'welcome_desc' => 'บันทึกได้รวดเร็ว ดูสรุปยอดและกราฟสวยๆ จัดหมวดหมู่ได้ง่าย มีโหมดมืด และส่งออก CSV พร้อมใช้งาน.',
      'btn_start_free' => 'เริ่มต้นใช้งานฟรี',
      'btn_have_account' => 'ฉันมีบัญชีแล้ว',
      'feature1_title' => 'เพิ่ม/แก้ไข/ลบ รายการได้ทันที',
      'feature1_desc' => 'อินเทอร์เฟซใช้งานง่าย ไม่ซับซ้อน',
      'feature2_title' => 'กรองตามวันที่ หมวด และคำค้น',
      'feature2_desc' => 'ค้นหาได้ตรงใจ เห็นข้อมูลที่ต้องการเร็วขึ้น',
      'feature3_title' => 'กราฟสรุป 12 เดือน และสัดส่วนตามหมวด',
      'feature3_desc' => 'มองภาพรวมได้ทันที ตัดสินใจได้ง่าย',
      'feature4_title' => 'ส่งออก CSV',
      'feature4_desc' => 'นำไปใช้ต่อใน Excel/Sheets ได้',
      
      // Login page
      'login_title' => 'เข้าสู่ระบบ',
      'login_subtitle' => 'จัดการรายรับรายจ่ายของคุณอย่างสบายใจ',
      'login_step1' => 'อีเมล/ชื่อผู้ใช้',
      'login_step2' => 'รหัสผ่าน',
      'login_email_placeholder' => 'you@example.com หรือ ชื่อผู้ใช้',
      'login_email_help' => 'กรอกอีเมลหรือชื่อผู้ใช้ที่ใช้สมัครสมาชิก',
      'login_password_placeholder' => '••••••••',
      'login_verify' => 'ตรวจสอบ',
      'login_submit' => 'เข้าสู่ระบบ',
      'login_change_account' => '← เปลี่ยนบัญชี',
      'login_register_link' => 'สมัครสมาชิก',
      'login_logging_as' => 'กำลังเข้าสู่ระบบในนาม:',
      
      // Register page
      'register_title' => 'สมัครสมาชิก',
      'register_subtitle' => 'เริ่มใช้งานตัวช่วยติดตามค่าใช้จ่ายของคุณ',
      'register_email' => 'อีเมล',
      'register_password' => 'รหัสผ่าน',
      'register_password2' => 'ยืนยันรหัสผ่าน',
      'register_submit' => 'สมัครสมาชิก',
      'register_have_account' => 'มีบัญชีแล้ว? เข้าสู่ระบบ',
      
      // Dashboard
      'dashboard_title' => 'แดชบอร์ด',
      'dashboard_summary' => 'สรุปยอด',
      'dashboard_income' => 'รายรับ',
      'dashboard_expense' => 'รายจ่าย',
      'dashboard_balance' => 'ยอดคงเหลือ',
      'dashboard_add_transaction' => 'เพิ่มรายการ',
      'dashboard_type' => 'ประเภท',
      'dashboard_category' => 'หมวดหมู่',
      'dashboard_amount' => 'จำนวนเงิน',
      'dashboard_date' => 'วันที่',
      'dashboard_note' => 'โน้ต (ถ้ามี)',
      'dashboard_income_type' => 'รายรับ',
      'dashboard_expense_type' => 'รายจ่าย',
      'dashboard_filter_date' => 'กรองตามวันที่',
      'dashboard_filter_category' => 'กรองตามหมวดหมู่',
      'dashboard_search' => 'ค้นหาคำสำคัญ',
      'dashboard_items_per_page' => 'รายการต่อหน้า',
      'dashboard_first_page' => 'หน้าแรก',
      'dashboard_last_page' => 'หน้าสุดท้าย',
      'dashboard_export_csv' => 'ส่งออก CSV',
      'dashboard_no_data' => 'ไม่มีข้อมูล',
      'dashboard_showing' => 'แสดง',
      'dashboard_of' => 'จาก',
      'dashboard_total' => 'ทั้งหมด',
      
      // Profile
      'profile_title' => 'โปรไฟล์',
      'profile_avatar' => 'รูปโปรไฟล์',
      'profile_add_avatar' => 'เพิ่มรูป',
      'profile_change_avatar' => 'เปลี่ยนรูป',
      'profile_display_name' => 'ชื่อแสดงผล',
      'profile_email' => 'อีเมล',
      'profile_theme' => 'ธีมของเว็บไซต์',
      'profile_theme_system' => 'ตามระบบ (System)',
      'profile_theme_light' => 'โหมดสว่าง (Light)',
      'profile_theme_dark' => 'โหมดมืด (Dark)',
      'profile_theme_help' => 'เมื่อบันทึก ระบบจะจดจำธีมและใช้กับทั้งเว็บไซต์โดยอัตโนมัติ',
      'profile_security' => 'ความปลอดภัย',
      'profile_change_password' => 'เปลี่ยนรหัสผ่าน',
      'profile_current_password' => 'รหัสผ่านปัจจุบัน',
      'profile_new_password' => 'รหัสผ่านใหม่',
      'profile_confirm_password' => 'ยืนยันรหัสผ่านใหม่',
      'profile_password_help' => 'กรอกครบทั้ง 3 ช่องเพื่อเปลี่ยนรหัสผ่าน',
      'profile_cancel' => 'ยกเลิก',
      
      // Reports
      'reports_title' => 'รายงาน',
      'reports_monthly' => 'รายงานรายเดือน',
      'reports_category' => 'รายงานตามหมวดหมู่',
      'reports_income_chart' => 'กราฟรายรับ',
      'reports_expense_chart' => 'กราฟรายจ่าย',
      'reports_balance_chart' => 'กราฟยอดคงเหลือ',
      'reports_income_pie' => 'สัดส่วนรายรับ',
      'reports_expense_pie' => 'สัดส่วนรายจ่าย',
      
      // Categories
      'categories_title' => 'จัดการหมวดหมู่',
      'categories_rename' => 'เปลี่ยนชื่อหมวดหมู่',
      'categories_merge' => 'รวมหมวดหมู่',
      'categories_count' => 'จำนวนรายการ',
      'categories_total' => 'ยอดรวม',
      
      // Messages
      'msg_success' => 'สำเร็จ',
      'msg_error' => 'เกิดข้อผิดพลาด',
      'msg_saved' => 'บันทึกแล้ว',
      'msg_deleted' => 'ลบแล้ว',
      'msg_updated' => 'อัปเดตแล้ว',
      'msg_added' => 'เพิ่มแล้ว',
      'msg_registered' => 'สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบด้วยอีเมลและรหัสผ่านที่สมัครไว้',
      'msg_login_success' => 'เข้าสู่ระบบสำเร็จ',
      'msg_logout_success' => 'ออกจากระบบแล้ว',
      'msg_invalid_credentials' => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง',
      'msg_user_not_found' => 'ไม่พบอีเมลหรือชื่อผู้ใช้นี้ในระบบ',
      'msg_password_mismatch' => 'รหัสผ่านไม่ตรงกัน',
      'msg_file_too_large' => 'ไฟล์ใหญ่เกิน 2MB',
      'msg_invalid_file_type' => 'ไฟล์รูปไม่รองรับ',
      'msg_current_password_required' => 'กรุณากรอกรหัสผ่านปัจจุบัน รหัสผ่านใหม่ และยืนยันรหัสผ่านให้ครบถ้วน',
      'msg_current_password_incorrect' => 'รหัสผ่านปัจจุบันไม่ถูกต้อง',
      'msg_password_too_short' => 'รหัสผ่านใหม่ต้องมีอย่างน้อย 6 ตัวอักษร',
    ],
    
    'en' => [
      // Common
      'app_name' => 'Expense Tracker',
      'login' => 'Login',
      'register' => 'Register',
      'logout' => 'Logout',
      'profile' => 'Profile',
      'save' => 'Save',
      'cancel' => 'Cancel',
      'delete' => 'Delete',
      'edit' => 'Edit',
      'add' => 'Add',
      'search' => 'Search',
      'filter' => 'Filter',
      'export' => 'Export',
      'dark_mode' => 'Dark Mode',
      'light_mode' => 'Light Mode',
      'back_home' => '← Back to Home',
      'back_main' => '← Back to Main',
      
      // Welcome page
      'welcome_title' => 'Track Income & Expenses <span class="bg-gradient-to-r from-sky-600 to-emerald-600 bg-clip-text text-transparent">All in One</span>',
      'welcome_desc' => 'Quick recording, beautiful charts, easy categorization, dark mode, and CSV export ready to use.',
      'btn_start_free' => 'Get Started Free',
      'btn_have_account' => 'I have an account',
      'feature1_title' => 'Add/Edit/Delete transactions instantly',
      'feature1_desc' => 'Simple interface, easy to use',
      'feature2_title' => 'Filter by date, category, and keywords',
      'feature2_desc' => 'Find what you need quickly and accurately',
      'feature3_title' => '12-month charts and category breakdown',
      'feature3_desc' => 'See the big picture, make decisions easily',
      'feature4_title' => 'CSV Export',
      'feature4_desc' => 'Use with Excel/Sheets seamlessly',
      
      // Login page
      'login_title' => 'Login',
      'login_subtitle' => 'Manage your income and expenses comfortably',
      'login_step1' => 'Email/Username',
      'login_step2' => 'Password',
      'login_email_placeholder' => 'you@example.com or Username',
      'login_email_help' => 'Enter email or username used for registration',
      'login_password_placeholder' => '••••••••',
      'login_verify' => 'Verify',
      'login_submit' => 'Login',
      'login_change_account' => '← Change Account',
      'login_register_link' => 'Register',
      'login_logging_as' => 'Logging in as:',
      
      // Register page
      'register_title' => 'Register',
      'register_subtitle' => 'Start using your expense tracking assistant',
      'register_email' => 'Email',
      'register_password' => 'Password',
      'register_password2' => 'Confirm Password',
      'register_submit' => 'Register',
      'register_have_account' => 'Have an account? Login',
      
      // Dashboard
      'dashboard_title' => 'Dashboard',
      'dashboard_summary' => 'Summary',
      'dashboard_income' => 'Income',
      'dashboard_expense' => 'Expense',
      'dashboard_balance' => 'Balance',
      'dashboard_add_transaction' => 'Add Transaction',
      'dashboard_type' => 'Type',
      'dashboard_category' => 'Category',
      'dashboard_amount' => 'Amount',
      'dashboard_date' => 'Date',
      'dashboard_note' => 'Note (optional)',
      'dashboard_income_type' => 'Income',
      'dashboard_expense_type' => 'Expense',
      'dashboard_filter_date' => 'Filter by Date',
      'dashboard_filter_category' => 'Filter by Category',
      'dashboard_search' => 'Search Keywords',
      'dashboard_items_per_page' => 'Items per page',
      'dashboard_first_page' => 'First',
      'dashboard_last_page' => 'Last',
      'dashboard_export_csv' => 'Export CSV',
      'dashboard_no_data' => 'No data',
      'dashboard_showing' => 'Showing',
      'dashboard_of' => 'of',
      'dashboard_total' => 'total',
      
      // Profile
      'profile_title' => 'Profile',
      'profile_avatar' => 'Profile Picture',
      'profile_add_avatar' => 'Add Photo',
      'profile_change_avatar' => 'Change Photo',
      'profile_display_name' => 'Display Name',
      'profile_email' => 'Email',
      'profile_theme' => 'Website Theme',
      'profile_theme_system' => 'System Default',
      'profile_theme_light' => 'Light Mode',
      'profile_theme_dark' => 'Dark Mode',
      'profile_theme_help' => 'When saved, the system will remember the theme and apply it to the entire website automatically',
      'profile_security' => 'Security',
      'profile_change_password' => 'Change Password',
      'profile_current_password' => 'Current Password',
      'profile_new_password' => 'New Password',
      'profile_confirm_password' => 'Confirm New Password',
      'profile_password_help' => 'Fill all 3 fields to change password',
      'profile_cancel' => 'Cancel',
      
      // Reports
      'reports_title' => 'Reports',
      'reports_monthly' => 'Monthly Report',
      'reports_category' => 'Category Report',
      'reports_income_chart' => 'Income Chart',
      'reports_expense_chart' => 'Expense Chart',
      'reports_balance_chart' => 'Balance Chart',
      'reports_income_pie' => 'Income Breakdown',
      'reports_expense_pie' => 'Expense Breakdown',
      
      // Categories
      'categories_title' => 'Manage Categories',
      'categories_rename' => 'Rename Category',
      'categories_merge' => 'Merge Category',
      'categories_count' => 'Count',
      'categories_total' => 'Total',
      
      // Messages
      'msg_success' => 'Success',
      'msg_error' => 'Error',
      'msg_saved' => 'Saved',
      'msg_deleted' => 'Deleted',
      'msg_updated' => 'Updated',
      'msg_added' => 'Added',
      'msg_registered' => 'Registration successful! Please login with your email and password',
      'msg_login_success' => 'Login successful',
      'msg_logout_success' => 'Logged out',
      'msg_invalid_credentials' => 'Invalid email or password',
      'msg_user_not_found' => 'Email or username not found',
      'msg_password_mismatch' => 'Passwords do not match',
      'msg_file_too_large' => 'File too large (max 2MB)',
      'msg_invalid_file_type' => 'Invalid file type',
      'msg_current_password_required' => 'Please fill current password, new password, and confirm password',
      'msg_current_password_incorrect' => 'Current password is incorrect',
      'msg_password_too_short' => 'New password must be at least 6 characters',
    ]
  ];
  
  return $texts[$lang] ?? $texts['th'];
}

function t($key, $lang = null) {
  $texts = get_texts($lang);
  return $texts[$key] ?? $key;
}

function get_language_switcher($current_lang = null) {
  if ($current_lang === null) $current_lang = get_language();
  
  $current_url = $_SERVER['REQUEST_URI'];
  $current_url = preg_replace('/[?&]lang=[^&]*/', '', $current_url);
  $separator = strpos($current_url, '?') !== false ? '&' : '?';
  
  return '
    <div class="flex items-center gap-1 rounded-lg border border-slate-300 dark:border-slate-700 overflow-hidden">
      <a href="' . $current_url . $separator . 'lang=th" class="px-3 py-1.5 text-sm ' . ($current_lang === 'th' ? 'bg-sky-600 text-white' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800') . '">ไทย</a>
      <a href="' . $current_url . $separator . 'lang=en" class="px-3 py-1.5 text-sm ' . ($current_lang === 'en' ? 'bg-sky-600 text-white' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800') . '">EN</a>
    </div>
  ';
}
?>
