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
$mediaDir = 'd:\DATN\temp_sophos\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 3; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Sophos_XGS87_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Sophos_XGS87_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Tường lửa bảo mật với kiến trúc xử lý kép (Dual-Processor)
Thương hiệu: Sophos (Anh Quốc)
Kiến trúc phần cứng: Xstream Architecture (Kết hợp CPU đa nhân và bộ xử lý mạng Xstream)
Thông số hiệu năng: Firewall Throughput: 3.7 Gbps | IPS: 1.01 Gbps | Threat Protection: 240 Mbps
Cổng kết nối: 4 cổng GbE Copper (RJ45), 1 cổng SFP Fiber (Quang học)
Tính năng nổi bật: Chống xâm nhập thông minh (Intrusion Prevention), SD-WAN tích hợp, Kiểm tra lưu lượng mã hóa sâu
Dung lượng lưu trữ: Tích hợp sẵn ổ cứng SSD bên trong để lưu trữ log và báo cáo";

$productName = "Sophos XGS 87 (XGS87T1CH)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product Sophos XGS 87\n";
} else {
    // Insert
    $categoryId = 26; // Firewall
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'XGS87T1CH',
        12800000,
        12800000,
        5,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Sophos XGS 87\n";
}
?>
