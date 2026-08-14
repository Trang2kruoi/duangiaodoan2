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

// Find or Create Brand 'MikroTik'
$brandName = 'MikroTik';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%MikroTik%'");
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
$mediaDir = 'd:\DATN\temp_mikrotik3\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

$files = [
    'image1.png' => 'MikroTik_CCR2004_1.png',
    'image2.jpeg' => 'MikroTik_CCR2004_2.jpeg',
    'image3.jpeg' => 'MikroTik_CCR2004_3.jpeg',
];

foreach ($files as $source => $dest) {
    $sourceFile = "$mediaDir/$source";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/$dest";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/$dest";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Cloud Core Router (Dòng chuyên nghiệp)
Thương hiệu: MikroTik
Mã sản phẩm: CCR2004-16G-2S+PC
Cấu hình: CPU 4 nhân 64-bit kiến trúc ARM, RAM 4GB
Cổng kết nối: 16 cổng Gigabit Ethernet, 2 cổng 10G SFP+
Ưu điểm: Hệ thống tản nhiệt thụ động không dùng quạt, cực kỳ yên tĩnh";

$productName = "MikroTik CCR2004-16G-2S+PC";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product MikroTik CCR2004\n";
} else {
    // Insert
    $categoryId = 24; // Router
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'CCR2004-16G-2S+PC',
        9200000,
        9200000,
        10,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product MikroTik CCR2004\n";
}
?>
