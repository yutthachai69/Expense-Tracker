<?php
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/csrf.php';
require __DIR__ . '/../app/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.php'); exit;
}

if (!csrf_check($_POST['_csrf'] ?? '')) {
  http_response_code(400);
  exit('Invalid CSRF token');
}

$id       = (int)($_POST['id'] ?? 0);
$type     = $_POST['type'] ?? '';
$category = trim((string)($_POST['category'] ?? ''));
$amountRaw= (string)($_POST['amount'] ?? '0');
$amount   = is_numeric($amountRaw) ? (float)$amountRaw : 0.0;
$txn_date = (string)($_POST['txn_date'] ?? '');
$note     = trim((string)($_POST['note'] ?? ''));

$strlen = function($s) { return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s); };
$isValidDate = function($s) {
  if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $s)) return false;
  [$y,$m,$d] = array_map('intval', explode('-', $s));
  return checkdate($m,$d,$y);
};
$hasMax2Decimals = function($n) { return abs($n - round($n, 2)) < 0.000001; };

if ($id <= 0) { http_response_code(400); exit('รหัสรายการไม่ถูกต้อง'); }
if (!in_array($type, ['income','expense'], true)) { http_response_code(400); exit('ประเภทไม่ถูกต้อง'); }
if ($category === '') { http_response_code(400); exit('กรุณากรอกหมวดหมู่'); }
if ($strlen($category) > 100) { http_response_code(400); exit('หมวดหมู่ยาวเกิน 100 ตัวอักษร'); }
if ($amount <= 0) { http_response_code(400); exit('จำนวนเงินต้องมากกว่า 0'); }
if (!$hasMax2Decimals($amount)) { http_response_code(400); exit('จำนวนเงินต้องไม่เกิน 2 ตำแหน่งทศนิยม'); }
if ($amount > 9999999999.99) { http_response_code(400); exit('จำนวนเงินเกินขนาดที่รองรับ'); }
if (!$isValidDate($txn_date)) { http_response_code(400); exit('รูปแบบวันที่ไม่ถูกต้อง'); }
if ($note !== '' && $strlen($note) > 255) { http_response_code(400); exit('โน้ตยาวเกิน 255 ตัวอักษร'); }

$uid = auth_current_user_id();
if (!$uid) { header('Location: login.php'); exit; }

$stmt = $pdo->prepare("
  UPDATE transactions
     SET type = :type,
         category = :category,
         amount = :amount,
         txn_date = :txn_date,
         note = :note
   WHERE id = :id AND user_id = :uid
");
$stmt->execute([
  ':type'     => $type,
  ':category' => $category,
  ':amount'   => $amount,
  ':txn_date' => $txn_date,
  ':note'     => $note ?: null,
  ':id'       => $id,
  ':uid'      => $uid
]);

header('Location: index.php?ok=updated');
exit;

