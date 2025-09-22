<?php
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/auth.php';
header('Content-Type: application/json; charset=utf-8');

$start = $_GET['start'] ?? '';
$end   = $_GET['end']   ?? '';
$cat   = trim($_GET['cat'] ?? ''); // not used directly but kept for symmetry
$q     = trim($_GET['q'] ?? '');

$where = [];
$params = [];
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $start)) { $where[] = 'txn_date >= :start'; $params[':start']=$start; }
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $end))   { $where[] = 'txn_date <= :end';   $params[':end']=$end; }
if ($q !== '') { $where[] = '(category LIKE :q OR note LIKE :q)'; $params[':q'] = '%'.$q.'%'; }

$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$uid = auth_current_user_id();
$sql = "
  SELECT category,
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

$labels = [];
$income = [];
$expense = [];
foreach ($rows as $r) {
  $labels[] = $r['category'];
  $income[] = (float)$r['income_sum'];
  $expense[] = (float)$r['expense_sum'];
}

echo json_encode([
  'labels' => $labels,
  'income' => $income,
  'expense' => $expense,
]);
?>

