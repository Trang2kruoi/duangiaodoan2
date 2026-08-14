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

// Find or Create Brand 'OEM'
$brandName = 'OEM';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name = ?");
$stmt->execute([$brandName]);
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
$mediaDir = 'd:\DATN\temp_cablemgmt\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 3; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/CableMgmt_1U_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/CableMgmt_1U_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Thanh lược quản lý dây nhảy (Patch Cord)
Thiết kế: Có nắp đậy rời, thân có các khe lược chia dây
Vật liệu: Thép sơn tĩnh điện bền đẹp
Công dụng: Che giấu phần dây thừa, giúp mặt trước tủ Rack gọn gàng";

$productName = "Thanh quản lý cáp ngang 1U (Cable Management)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ?, CategoryId = ?, Price = 150000, OriginalPrice = 150000 WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $categoryId, $product['Id']]);
    echo "Updated existing product Cable Mgmt 1U\n";
} else {
    // Insert
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, Slug, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'thanh-quan-ly-cap-ngang-1u',
        'CABLE-MGMT-1U',
        150000,
        150000,
        50,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Cable Mgmt 1U\n";
}
?>
