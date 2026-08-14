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

// Find or Create Brand 'Sophos'
$brandName = 'Sophos';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%Sophos%'");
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
$mediaDir = 'd:\DATN\temp_sophos2\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 2; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Sophos_XGS107_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Sophos_XGS107_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Tường lửa thế hệ mới tích hợp lưu trữ nhật ký nâng cao
Thương hiệu: Sophos
Thông số hiệu năng: Firewall Throughput: 7 Gbps | IPS: 1.4 Gbps | Threat Protection: 330 Mbps
Cổng kết nối: 8 cổng RJ45 Gigabit, 1 cổng SFP quang
Công nghệ kiểm tra: Xstream Deep Packet Inspection (DPI) cho phép quét toàn bộ mã độc ẩn trong HTTPS
Kết nối từ xa: Hỗ trợ ZTNA (Zero Trust Network Access) cho nhân viên làm việc tại nhà
Phần cứng: CPU đa lõi tốc độ cao, RAM 4GB";

$productName = "Sophos XGS 107 (XGS107T1CH)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product Sophos XGS 107\n";
} else {
    // Insert
    $categoryId = 26; // Firewall
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'XGS107T1CH',
        18200000,
        18200000,
        5,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Sophos XGS 107\n";
}
?>
