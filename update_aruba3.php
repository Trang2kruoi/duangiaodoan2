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

// Find or Create Brand 'Aruba'
$brandName = 'Aruba';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%Aruba%'");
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
$mediaDir = 'd:\DATN\temp_aruba3\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 3; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Aruba_AP11_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Aruba_AP11_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Bộ phát Wi-Fi chuyên dụng Indoor (Indoor Access Point)
Thương hiệu: Aruba (HPE - Mỹ)
Mã sản phẩm (SKU): AP11 (R2W96A)
Chuẩn Wi-Fi: Wi-Fi 5 (802.11ac Wave 2)
Tốc độ truyền tải: 1167 Mbps (300 Mbps/2.4GHz và 867 Mbps/5GHz)
Khả năng chịu tải: 50 thiết bị kết nối đồng thời
Tính năng nổi bật: Hỗ trợ công nghệ Smart Mesh, quản lý Cloud/App miễn phí trọn đời
Cổng kết nối: 1 cổng RJ45 10/100/1000 Mbps (Hỗ trợ PoE 802.3af)";

$productName = "Aruba Instant On AP11 (R2W96A)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product Aruba AP11\n";
} else {
    // Insert
    $categoryId = 25; // Wi-Fi Access Point
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'AP11 (R2W96A)',
        1850000,
        2150000,
        50,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Aruba AP11\n";
}
?>
