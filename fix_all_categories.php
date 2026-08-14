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

// Mappings from duplicate root category to correct subcategory under "Thiết Bị Mạng"
$mappings = [
    6 => 23, // Switch
    7 => 24, // Router
    8 => 25, // Wi-Fi Access Point
    9 => 26, // Firewall
    10 => 27 // Module Quang
];

$totalFixed = 0;
foreach ($mappings as $wrongId => $correctId) {
    $stmt = $pdo->prepare("UPDATE Products SET CategoryId = ? WHERE CategoryId = ?");
    $stmt->execute([$correctId, $wrongId]);
    $fixed = $stmt->rowCount();
    $totalFixed += $fixed;
    echo "Fixed $fixed products from category $wrongId to $correctId\n";
}

echo "Total products fixed: $totalFixed\n";

// Optional: Delete the duplicate root categories to prevent future errors
$deleteStmt = $pdo->prepare("DELETE FROM Categories WHERE Id IN (6, 7, 8, 9, 10)");
$deleteStmt->execute();
echo "Deleted duplicate root categories.\n";

?>
