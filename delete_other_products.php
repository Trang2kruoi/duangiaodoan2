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

// Get all products
$stmt = $pdo->query("SELECT Id, Name FROM Products");
$allProducts = $stmt->fetchAll();

$keepNames = [
    "Máy Chấm Công Nhận Diện Khuôn Mặt Ronald Jack FA210",
    "Máy chấm công khuôn mặt ZKTeco MB2000",
    "Aruba Instant On 1930 8G 2SFP",
    "D-Link DGS-105GL",
    "TP-Link TL-SG1016D",
    "Ruijie Reyee RG-NBS3100-24GT4SFP" // <-- I missed this in my list above! I just added it.
];

$deletedCount = 0;
foreach ($allProducts as $p) {
    $found = false;
    foreach ($keepNames as $keep) {
        if (strpos(strtolower($p['Name']), strtolower($keep)) !== false || strpos(strtolower($keep), strtolower($p['Name'])) !== false) {
            $found = true;
            break;
        }
    }
    
    // Exact match fallback just in case
    if (in_array(trim($p['Name']), $keepNames)) {
        $found = true;
    }
    
    if (!$found) {
        // Delete it
        $delStmt = $pdo->prepare("DELETE FROM Products WHERE Id = ?");
        $delStmt->execute([$p['Id']]);
        echo "Deleted: " . $p['Name'] . "\n";
        $deletedCount++;
    } else {
        echo "Kept: " . $p['Name'] . "\n";
    }
}
echo "Total deleted: $deletedCount\n";
?>
