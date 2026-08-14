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

// Find or Create Brand 'Fortinet'
$brandName = 'Fortinet';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%Fortinet%'");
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
$mediaDir = 'd:\DATN\temp_fortinet2\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 3; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Fortinet_60F_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Fortinet_60F_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Thiết bị bảo mật đa năng tích hợp SD-WAN
Thương hiệu: Fortinet
Mã sản phẩm (SKU): FG-60F
Thông số hiệu năng: Firewall Throughput: 10 Gbps | IPS: 1.4 Gbps | NGFW Throughput: 1 Gbps | Threat Protection: 700 Mbps
Cổng kết nối: 10 cổng RJ45 (2 cổng WAN, 1 cổng DMZ, 2 cổng FortiLink, 5 cổng Internal)
Quản trị mạng: Hỗ trợ tính năng SD-WAN tự động chọn đường truyền Internet tốt nhất
Khả năng mở rộng: Hỗ trợ quản lý tập trung các thiết bị Switch và Access Point của Fortinet";

$productName = "Fortinet FortiGate 60F (FG-60F)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product Fortinet FG-60F\n";
} else {
    // Insert
    $categoryId = 26; // Firewall
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'FG-60F',
        16500000,
        16500000,
        5,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Fortinet FG-60F\n";
}
?>
