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

// Find or Create Brand 'TP-Link'
$brandName = 'TP-Link';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%TP-Link%'");
$stmt->execute();
$brand = $stmt->fetch();
if ($brand) {
    $brandId = $brand['Id'];
} else {
    $insertBrand = $pdo->prepare("INSERT INTO Brands (Name) VALUES (?)");
    $insertBrand->execute([$brandName]);
    $brandId = $pdo->lastInsertId();
}

// Copy images
$mediaDir = 'd:\DATN\temp_tplink2\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];
for ($i = 1; $i <= 3; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/TPLink_SG108_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/TPLink_SG108_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Switch Multi-Gigabit 8 cổng không quản lý
Thương hiệu: TP-Link
Mã sản phẩm (SKU): TL-SG108-M2
Cổng kết nối mạng: 8 cổng mạng RJ45 tốc độ cao 2.5 Gbps
Băng thông: 40 Gbps tổng công suất chuyển mạch
Ứng dụng thực tế: Kết nối lý tưởng với hệ thống lưu trữ mạng NAS, Wi-Fi 6 hoặc PC chơi game";

$productName = "TP-Link TL-SG108-M2";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product TP-Link SG108\n";
} else {
    // Insert
    $categoryId = 23; // Switch
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'TL-SG108-M2',
        3990000,
        7700000,
        15,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product TP-Link SG108\n";
}
?>
