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

$stmt = $pdo->prepare("SELECT Id, Name, ParentId FROM Categories");
$stmt->execute();
$categories = $stmt->fetchAll();
foreach ($categories as $cat) {
    echo "ID: " . $cat['Id'] . " - Name: " . $cat['Name'] . " - Parent: " . $cat['ParentId'] . "\n";
}
?>
