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

$stmt = $pdo->prepare("SELECT Specifications FROM Products WHERE Name = 'Máy Chấm Công Nhận Diện Khuôn Mặt Ronald Jack FA210'");
$stmt->execute();
$row = $stmt->fetch();
echo "--- SPECS ---\n";
var_dump($row['Specifications']);
echo "--- HEX ---\n";
echo bin2hex($row['Specifications']);
?>
