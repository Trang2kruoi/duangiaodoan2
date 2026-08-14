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

// Find or Create Brand 'Palo Alto Networks'
$brandName = 'Palo Alto Networks';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%Palo Alto%'");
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
$mediaDir = 'd:\DATN\temp_paloalto\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 3; $i++) {
    $sourceFile = "$mediaDir/image$i.png";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/PaloAlto_PA440_$i.png";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/PaloAlto_PA440_$i.png";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Tường lửa bảo mật cao cấp (Leader in Magic Quadrant)
Thương hiệu: Palo Alto Networks (Mỹ)
Mã sản phẩm: PA-440
Thông số hiệu năng: App-ID Throughput: 2.4 Gbps | Threat Prevention: 0.9 Gbps | IPsec VPN: 1.6 Gbps
Cổng kết nối: 8 cổng RJ45 Gigabit 10/100/1000 Mbps
Tính năng AI: Tích hợp ML-Powered NGFW (Học máy ngay trên thiết bị để phát hiện mối đe dọa mới)
Công nghệ lõi: App-ID (Nhận diện ứng dụng), User-ID (Nhận diện người dùng), Content-ID (Quét nội dung)";

$productName = "Palo Alto Networks PA-440";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product Palo Alto Networks PA-440\n";
} else {
    // Insert
    $categoryId = 26; // Firewall
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'PA-440',
        28000000,
        28000000,
        3,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Palo Alto Networks PA-440\n";
}
?>
