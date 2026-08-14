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

// Find or Create Brand 'Ruijie'
$brandName = 'Ruijie';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%Ruijie%'");
$stmt->execute();
$brand = $stmt->fetch();
if ($brand) {
    $brandId = $brand['Id'];
} else {
    $insertBrand = $pdo->prepare("INSERT INTO Brands (Name) VALUES (?)");
    $insertBrand->execute([$brandName]);
    $brandId = $pdo->lastInsertId();
}

// Copy new images
$mediaDir = 'd:\DATN\temp_ruijie_new\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];
for ($i = 1; $i <= 3; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        // overwrite the old Ruijie images by using a new prefix or overwriting the old names.
        $destFile = "$destDir/Ruijie_NBS3100_new_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Ruijie_NBS3100_new_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Thiết bị chuyển mạch quản lý Layer 2 (Managed Switch)
Thương hiệu: Ruijie Reyee
Mã sản phẩm (SKU): RG-NBS3100-24GT4SFP
Cổng kết nối mạng: 24 cổng RJ45 tốc độ 10/100/1000 Mbps
Cổng kết nối quang: 4 cổng SFP tốc độ 1 Gbps cố định
Khả năng bảo vệ: Tích hợp tính năng chống sét lan truyền cường độ cao lên tới 6KV";

$productName = "Ruijie Reyee RG-NBS3100-24GT4SFP";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product Ruijie with new images\n";
} else {
    // Insert
    $categoryId = 23; // Switch
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'RG-NBS3100-24GT4SFP',
        4450000,
        5200000,
        20,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Ruijie\n";
}
?>
