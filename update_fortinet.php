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
$mediaDir = 'd:\DATN\temp_fortinet\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 4; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Fortinet_40F_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Fortinet_40F_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Tường lửa thế hệ mới (Next-Generation Firewall - NGFW)
Thương hiệu: Fortinet (Mỹ)
Mã sản phẩm (SKU): FG-40F
Chip xử lý: FortiASIC SOC4 (Tích hợp CPU và chip bảo mật chuyên dụng)
Thông số hiệu năng: Firewall Throughput: 5 Gbps | IPS Throughput: 1 Gbps | NGFW Throughput: 800 Mbps | Threat Protection: 600 Mbps
Khả năng kết nối: 5 cổng RJ45 10/100/1000 Mbps (1 WAN, 1 FortiLink, 3 LAN)
Tính năng bảo mật: Kiểm soát ứng dụng, IPS, Chống mã độc, Lọc Web, Giải mã SSL/TLS 1.3
VPN: IPsec VPN Throughput: 4.4 Gbps | Hỗ trợ 250 đường truyền VPN cùng lúc";

$productName = "Fortinet FortiGate 40F (FG-40F)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product Fortinet FG-40F\n";
} else {
    // Insert
    $categoryId = 26; // Firewall
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'FG-40F',
        11500000,
        11500000,
        5,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Fortinet FG-40F\n";
}
?>
