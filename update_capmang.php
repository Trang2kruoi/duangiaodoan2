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

// Find or Create Brand 'CommScope'
$brandName = 'CommScope';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%CommScope%'");
$stmt->execute();
$brand = $stmt->fetch();
if ($brand) {
    $brandId = $brand['Id'];
} else {
    $insertBrand = $pdo->prepare("INSERT INTO Brands (Name) VALUES (?)");
    $insertBrand->execute([$brandName]);
    $brandId = $pdo->lastInsertId();
}

// Category 'Cáp Mạng & Cáp Quang' ID is 30
$categoryId = 30;

// Copy images
$mediaDir = 'd:\DATN\temp_capmang\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 1; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/CommScope_Cat6_UTP_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/CommScope_Cat6_UTP_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Cáp mạng xoắn đôi Category 6 (Cat6)
Chất liệu lõi: 100% Đồng nguyên chất (Solid Pure Copper)
Tiết diện: 23 AWG (Đường kính lõi 0.57mm)
Tốc độ: 1000 Mbps (Gigabit Ethernet), hỗ trợ 10G ở khoảng cách ngắn
Vỏ bọc: Nhựa PVC màu xanh, chống cháy và bền bỉ
Ứng dụng: Đi dây trục chính cho văn phòng và phòng máy chủ";

$productName = "Cáp mạng CommScope (AMP) Cat6 UTP (Mã 1427254-6)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ?, CategoryId = ?, Price = 3250000, OriginalPrice = 3250000 WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $categoryId, $product['Id']]);
    echo "Updated existing product Cap Mang CommScope\n";
} else {
    // Insert
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, Slug, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'cap-mang-commscope-amp-cat6-utp-ma-1427254-6',
        '1427254-6',
        3250000,
        3250000,
        20,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Cap Mang CommScope\n";
}
?>
