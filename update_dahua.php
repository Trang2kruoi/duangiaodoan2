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

// Find or Create Brand 'Dahua'
$brandName = 'Dahua';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%Dahua%'");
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
$mediaDir = 'd:\DATN\temp_dahua\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];
for ($i = 1; $i <= 3; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Dahua_PFS3010_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Dahua_PFS3010_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Switch cấp nguồn chuyên dụng cho hệ thống Camera IP (PoE Switch)
Thương hiệu: Dahua
Mã sản phẩm (SKU): DH-PFS3010-8ET-96-V2
Cổng kết nối: 8 cổng PoE 10/100 Mbps + 2 cổng Uplink RJ45 tốc độ Gigabit
Công suất nguồn: Tổng công suất nguồn PoE đạt 96W (Hỗ trợ PoE/PoE+)
Tính năng đặc biệt: Hỗ trợ tính năng truyền dữ liệu và cấp nguồn ở khoảng cách xa lên đến 250 mét";

$productName = "Dahua DH-PFS3010-8ET-96-V2";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product Dahua\n";
} else {
    // Insert
    $categoryId = 23; // Switch
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'DH-PFS3010-8ET-96-V2',
        1150000,
        1150000,
        35,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Dahua\n";
}
?>
