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

// Find or Create Brand 'CommScope'
$brandName = 'CommScope';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%CommScope%'");
$stmt->execute();
$brand = $stmt->fetch();
if ($brand) {
    $brandId = $brand['Id'];
} else {
    $insertBrand = $pdo->prepare("INSERT INTO Brands (Name) VALUES (?)");
    $insertBrand->execute([$brandName]);
    $brandId = $pdo->lastInsertId();
}

// Category 'Vật Tư & Phụ Kiện' ID is 31
$categoryId = 31;

// Copy images
$mediaDir = 'd:\DATN\temp_patchpanel\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 1; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/CommScope_PatchPanel_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/CommScope_PatchPanel_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Thanh quản lý và đấu nối cáp mạng (24 Ports)
Chuẩn chân cắm: RJ45 Cat6 Gold Plated (Mạ vàng chống oxy hóa)
Kích thước: Chuẩn 19 inch, chiều cao 1U
Vật liệu: Thép mạ tĩnh điện màu đen
Phụ kiện: Đi kèm thanh quản lý cáp phía sau và bộ ốc vít
Công dụng: Gom các đầu dây mạng trong tủ Rack giúp bảo trì dễ dàng";

$productName = "Patch Panel 24 Cổng Cat6 CommScope";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ?, CategoryId = ?, Price = 1850000, OriginalPrice = 1850000 WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $categoryId, $product['Id']]);
    echo "Updated existing product Patch Panel CommScope\n";
} else {
    // Insert
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, Slug, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'patch-panel-24-cong-cat6-commscope',
        'PATCH-24-CAT6',
        1850000,
        1850000,
        15,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Patch Panel CommScope\n";
}
?>
