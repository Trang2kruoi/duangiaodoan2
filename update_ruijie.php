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

// Copy images
$mediaDir = 'd:\DATN\temp_ruijie\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];
for ($i = 1; $i <= 4; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Ruijie_NBS3100_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Ruijie_NBS3100_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Thiết bị chuyển mạch quản lý Layer 2 (Managed Switch)
Thương hiệu: Ruijie Reyee
Mã sản phẩm (SKU): RG-NBS3100-24GT4SFP
Cổng kết nối mạng: 24 cổng RJ45 tốc độ 10/100/1000 Mbps
Cổng kết nối quang: 4 cổng SFP tốc độ 1 Gbps (Dùng làm Uplink)
Năng lực chuyển mạch: Băng thông (Switching Capacity): 56 Gbps | Tốc độ chuyển gói: 41.66 Mpps
Bảng địa chỉ MAC: Dung lượng lưu trữ 8K địa chỉ
Tính năng nâng cao: Hỗ trợ chia VLAN (802.1Q), Bảo vệ chống sét 6KV, Loop Prevention (Chống vòng lặp mạng)
Phương thức quản lý: Quản lý tập trung từ xa qua Ruijie Cloud (App di động hoặc Web), hỗ trợ cấu hình tự động (SON)
Kích thước thiết bị: 440 mm x 165 mm x 44 mm (Chuẩn 1U lắp vừa tủ Rack)";

$productName = "Ruijie Reyee RG-NBS3100-24GT4SFP";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product Ruijie\n";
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
