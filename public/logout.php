<?php
require __DIR__ . '/../app/auth.php';
auth_logout();
header('Location: welcome.php');
exit;

