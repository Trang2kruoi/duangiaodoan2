<?php
$pdo = new PDO('mysql:host=103.200.23.142;dbname=protechs_webdatn;charset=utf8mb4', 'protechs_dangnhap', 'Trang28052006@', [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$stmt = $pdo->query('SELECT Id, Name FROM Categories');
print_r($stmt->fetchAll());
?>
