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
$mediaDir = 'd:\DATN\temp_odf24\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 3; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/ODF_24_Core_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/ODF_24_Core_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Hộp phối quang lắp Rack (Optical Distribution Frame)
Dung lượng: 24 Sợi (24 Cores)
Phụ kiện đi kèm: 24 Adapter LC/SC, 24 Dây hàn quang, 24 Ống co nhiệt
Vật liệu: Vỏ thép dày 1.2mm, sơn tĩnh điện trắng/đen
Ứng dụng: Đấu nối và bảo vệ các mối hàn cáp quang trong tủ mạng";

$productName = "Bộ ODF Quang 24 Cổng (Full phụ kiện)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ?, CategoryId = ?, Price = 1250000, OriginalPrice = 1250000 WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $categoryId, $product['Id']]);
    echo "Updated existing product ODF 24 Core\n";
} else {
    // Insert
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, Slug, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'bo-odf-quang-24-cong-full-phu-kien',
        'ODF-24C-RACK',
        1250000,
        1250000,
        10,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product ODF 24 Core\n";
}
?>
