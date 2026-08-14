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
$mediaDir = 'd:\DATN\temp_ubiquiti3\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 3; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Ubiquiti_U6Lite_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Ubiquiti_U6Lite_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Bộ phát Wi-Fi 6 hiệu năng cao nhỏ gọn
Thương hiệu: Ubiquiti (Mỹ)
Mã sản phẩm (SKU): U6-Lite
Chuẩn Wi-Fi: Wi-Fi 6 (802.11ax)
Tốc độ truyền tải: 1.5 Gbps (Băng tần kép)
Khả năng chịu tải: 300+ kết nối lý thuyết (Thực tế 60-80 user)
Anten: 2x2 MIMO (Cả hai băng tần)
Quản lý: Phần mềm UniFi Network Controller (Giao diện cực đẹp)";

$productName = "Ubiquiti UniFi6 Lite (U6-Lite)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product Ubiquiti U6-Lite\n";
} else {
    // Insert
    $categoryId = 25; // Wi-Fi Access Point
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'U6-Lite',
        2850000,
        2850000,
        20,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Ubiquiti U6-Lite\n";
}
?>
