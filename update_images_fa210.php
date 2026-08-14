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

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$imageUrl = '/images/products/FA210_1.png,/images/products/FA210_2.png';

$stmt = $pdo->prepare("UPDATE Products SET ImageUrl = ?, Description = '' WHERE Name = 'Máy Chấm Công Nhận Diện Khuôn Mặt Ronald Jack FA210'");
$stmt->execute([$imageUrl]);

echo "Successfully updated FA210 Images in the database. Rows affected: " . $stmt->rowCount();
?>
