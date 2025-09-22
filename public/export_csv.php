<?php
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/auth.php';

// รับพารามิเตอร์ตัวกรองเหมือนหน้า index
$start = $_GET['start'] ?? '';
$end   = $_GET['end']   ?? '';
$cat   = trim($_GET['cat'] ?? '');
$q     = trim($_GET['q'] ?? '');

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

// ดึงข้อมูลทั้งหมดตามตัวกรอง
$uid = auth_current_user_id();
$sql = "
  SELECT id, txn_date, type, category, amount, note, created_at
  FROM transactions
  $whereSql
  AND user_id = :uid
  ORDER BY txn_date DESC, id DESC
";
$stmt = $pdo->prepare($sql);
$params[':uid'] = $uid;
$stmt->execute($params);
$rows = $stmt->fetchAll();

// ตั้งชื่อไฟล์ (แนบช่วงวันที่/หมวดถ้ามี)
$parts = ['expenses'];
if ($start) $parts[] = "from_" . $start;
if ($end)   $parts[] = "to_" . $end;
if ($cat)   $parts[] = "cat_" . preg_replace('/[^A-Za-z0-9_\-ก-ฮ]+/u', '_', $cat);
$filename = implode('_', $parts) . '.csv';

// Header สำหรับดาวน์โหลดไฟล์ CSV + ใส่ BOM ให้ Excel อ่านไทยถูก
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="'.$filename.'"');

// UTF-8 BOM
echo "\xEF\xBB\xBF";

// เปิดสตรีมออกหน้าจอ
$fp = fopen('php://output', 'w');

// หัวตาราง
$header = ['ID', 'วันที่', 'ประเภท', 'หมวดหมู่', 'จำนวนเงิน', 'โน้ต', 'สร้างเมื่อ'];
fputcsv($fp, $header);

// เขียนข้อมูล
foreach ($rows as $r) {
  fputcsv($fp, [
    $r['id'],
    $r['txn_date'],
    $r['type'] === 'income' ? 'รายรับ' : 'รายจ่าย',
    $r['category'],
    number_format((float)$r['amount'], 2, '.', ''),
    $r['note'],
    $r['created_at'],
  ]);
}

fclose($fp);
exit;

