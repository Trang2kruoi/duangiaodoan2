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

// Find or Create Brand 'Ubiquiti'
$brandName = 'Ubiquiti';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%Ubiquiti%'");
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
$mediaDir = 'd:\DATN\temp_ubiquiti2\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 4; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Ubiquiti_UDMPro_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Ubiquiti_UDMPro_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Router doanh nghiệp tích hợp Controller và Đầu ghi
Thương hiệu: Ubiquiti
Mã sản phẩm: UDM-Pro
Cổng kết nối: 1 cổng WAN 10G SFP+, 1 cổng LAN 10G SFP+, 8 cổng LAN 1G
Tính năng tích hợp: Chạy sẵn UniFi Network, Protect (Camera), Talk và Access
Lưu trữ: 1 khay ổ HDD 3.5\" để lưu trữ dữ liệu camera an ninh";

$productName = "Ubiquiti UniFi Dream Machine Pro (UDM-Pro)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product Ubiquiti UDM-Pro\n";
} else {
    // Insert
    $categoryId = 24; // Router
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'UDM-Pro',
        10800000,
        10800000,
        10,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Ubiquiti UDM-Pro\n";
}
?>
