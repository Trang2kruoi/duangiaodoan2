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

// Find or Create Brand 'Cisco'
$brandName = 'Cisco';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%Cisco%'");
$stmt->execute();
$brand = $stmt->fetch();
if ($brand) {
    $brandId = $brand['Id'];
} else {
    $insertBrand = $pdo->prepare("INSERT INTO Brands (Name) VALUES (?)");
    $insertBrand->execute([$brandName]);
    $brandId = $pdo->lastInsertId();
}

// Find Category 'Module Quang'
$categoryName = 'Module Quang';
$stmt = $pdo->prepare("SELECT Id FROM Categories WHERE Name LIKE '%Module Quang%'");
$stmt->execute();
$category = $stmt->fetch();
if ($category) {
    $categoryId = $category['Id'];
} else {
    $insertCat = $pdo->prepare("INSERT INTO Categories (Name, Slug, Description) VALUES (?, ?, ?)");
    $insertCat->execute([$categoryName, 'module-quang', '']);
    $categoryId = $pdo->lastInsertId();
}

// Copy images
$mediaDir = 'd:\DATN\temp_cisco5\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 1; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Cisco_SFP_10G_SR_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Cisco_SFP_10G_SR_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Module quang SFP+ tốc độ cao
Thương hiệu: Cisco
Mã sản phẩm (SKU): SFP-10G-SR
Tốc độ truyền dữ liệu: 10 Gbps
Loại sợi quang hỗ trợ: Đa mốt (Multi-mode Fiber - MMF)
Bước sóng / Khoảng cách: 850 nm | Tối đa 300 m (OM3) hoặc 400 m (OM4)
Đầu kết nối: LC Duplex Connector";

$productName = "Cisco 10GBASE-SR SFP+ (SFP-10G-SR)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ?, CategoryId = ?, Price = 950000, OriginalPrice = 950000 WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $categoryId, $product['Id']]);
    echo "Updated existing product Cisco SFP-10G-SR\n";
} else {
    // Insert
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, Slug, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'cisco-10gbase-sr-sfp-sfp-10g-sr',
        'SFP-10G-SR',
        950000,
        950000,
        50,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Cisco SFP-10G-SR\n";
}
?>
