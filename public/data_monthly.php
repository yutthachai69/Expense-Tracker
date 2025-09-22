<?php
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/auth.php';
header('Content-Type: application/json; charset=utf-8');

 $uid = auth_current_user_id();
 $sql = "
SELECT DATE_FORMAT(txn_date, '%Y-%m') AS ym,
       SUM(CASE WHEN type='income' THEN amount ELSE 0 END) AS income_sum,
       SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) AS expense_sum
FROM transactions
WHERE txn_date >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 11 MONTH), '%Y-%m-01') AND user_id = :uid
GROUP BY ym
ORDER BY ym
";
 $stmt = $pdo->prepare($sql);
 $stmt->execute([':uid'=>$uid]);
 $data = $stmt->fetchAll();

$map = [];
foreach ($data as $d) {
  $map[$d['ym']] = $d;
}

$labels = [];
$income = [];
$expense = [];
$balance = [];

$start = new DateTime(date('Y-m-01', strtotime('-11 months')));
for ($i=0; $i<12; $i++) {
  $ym = $start->format('Y-m');
  $labels[] = $ym;
  $inc = isset($map[$ym]) ? (float)$map[$ym]['income_sum'] : 0;
  $exp = isset($map[$ym]) ? (float)$map[$ym]['expense_sum'] : 0;
  $income[] = $inc;
  $expense[] = $exp;
  $balance[] = $inc - $exp;
  $start->modify('+1 month');
}

echo json_encode([
  'labels' => $labels,
  'income' => $income,
  'expense' => $expense,
  'balance' => $balance
]);

