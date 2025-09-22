<?php
require __DIR__ . '/../app/db.php';

$stmt = $pdo->query("SELECT * FROM transactions LIMIT 5");
$rows = $stmt->fetchAll();

echo "<pre>";
print_r($rows);

