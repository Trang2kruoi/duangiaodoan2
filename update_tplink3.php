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
$mediaDir = 'd:\DATN\temp_tplink3\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 3; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/TPLink_EAP610_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/TPLink_EAP610_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: AX1800 Ceiling Mount Wi-Fi 6 Access Point
Thương hiệu: TP-Link
Mã sản phẩm (SKU): EAP610
Tốc độ truyền tải: 574 Mbps (2.4 GHz) + 1201 Mbps (5 GHz)
Tính năng Omada Mesh: Kết nối không dây giữa các AP để mở rộng vùng phủ sóng
Seamless Roaming: Chuyển vùng tự động khi di chuyển giữa các khu vực
Quản trị tập trung: Cloud SDN Omada giúp quản lý hàng nghìn thiết bị từ xa";

$productName = "TP-Link Omada EAP610";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product TP-Link EAP610\n";
} else {
    // Insert
    $categoryId = 25; // Wi-Fi Access Point
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'EAP610',
        2490000,
        2490000,
        30,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product TP-Link EAP610\n";
}
?>
