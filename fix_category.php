<?php
$host = '103.200.23.142';
$db   = 'protechs_webdatn';
$user = 'protechs_dangnhap';
$pass = 'Trang28052006@';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
$pdo = new PDO($dsn, $user, $pass, $options);

// ID 27 is the correct 'Module Quang' under 'Thiết Bị Mạng'
$correctCategoryId = 27;

$stmt = $pdo->prepare("UPDATE Products SET CategoryId = ? WHERE Name LIKE '%SFP%' AND (CategoryId = 10 OR CategoryId = 27)");
$stmt->execute([$correctCategoryId]);

echo "Fixed category for " . $stmt->rowCount() . " products.\n";
?>
