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
$mediaDir = 'd:\DATN\temp_mikrotik2\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 5; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/MikroTik_RB4011_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/MikroTik_RB4011_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Router Core hiệu năng cao (Lắp tủ rack)
Thương hiệu: MikroTik
Mã sản phẩm: RB4011iGS+RM
Cấu hình phần cứng: CPU Quad-core 1.4GHz, RAM 1GB
Cổng kết nối: 10 cổng Gigabit Ethernet, 1 cổng SFP+ tốc độ 10Gbps
Khả năng chịu tải: 300 - 400 thiết bị
Hệ điều hành: RouterOS (Cung cấp mọi tính năng định tuyến phức tạp nhất)";

$productName = "MikroTik RB4011iGS+RM";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product MikroTik RB4011\n";
} else {
    // Insert
    $categoryId = 24; // Router
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'RB4011iGS+RM',
        4950000,
        4950000,
        15,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product MikroTik RB4011\n";
}
?>
