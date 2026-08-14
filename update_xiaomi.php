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

// Find or Create Brand 'Xiaomi'
$brandName = 'Xiaomi';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%Xiaomi%'");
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
$mediaDir = 'd:\DATN\temp_xiaomi\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];
for ($i = 1; $i <= 1; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Xiaomi_AX3000_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Xiaomi_AX3000_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Router Wi-Fi 6 Băng tần kép (Dual-Band Wi-Fi 6 Router)
Thương hiệu: Xiaomi
Mã sản phẩm: AX3000 NE
Tốc độ Wi-Fi: 3000 Mbps (574 Mbps ở 2.4GHz và 2402 Mbps ở 5GHz)
Cổng kết nối: 4 cổng RJ45 10/100/1000 Mbps (Tự động thích ứng WAN/LAN)
Tính năng chính: Hỗ trợ Mesh Wi-Fi, công nghệ OFDMA, bảo mật WPA3
Quản lý: Ứng dụng Mi Home / Xiaomi Home";

$productName = "Xiaomi AX3000 NE";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product Xiaomi\n";
} else {
    // Insert
    $categoryId = 24; // Router
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'AX3000 NE',
        890000,
        1150000,
        40,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Xiaomi\n";
}
?>
