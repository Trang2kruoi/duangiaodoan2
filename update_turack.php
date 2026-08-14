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

// Find or Create Brand 'VietRack'
$brandName = 'VietRack';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%VietRack%'");
$stmt->execute();
$brand = $stmt->fetch();
if ($brand) {
    $brandId = $brand['Id'];
} else {
    $insertBrand = $pdo->prepare("INSERT INTO Brands (Name) VALUES (?)");
    $insertBrand->execute([$brandName]);
    $brandId = $pdo->lastInsertId();
}

// Category 'Tủ Mạng / Tủ Rack' ID is 29
$categoryId = 29;

// Copy images
$mediaDir = 'd:\DATN\temp_turack\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 4; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/TuRack_10U_D600_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/TuRack_10U_D600_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Tủ mạng chuyên dụng (Network Rack)
Kích thước (U): 10U (Chiều cao khoảng 550mm)
Chiều sâu (Depth): 600 mm (Phù hợp lắp Switch, Router, và khay đầu ghi)
Vật liệu: Thép tấm dày 1.2mm - 1.5mm, sơn tĩnh điện chống gỉ
Thiết kế cửa: Cửa trước lưới (tăng cường tản nhiệt) hoặc cửa mica (dễ quan sát)
Phụ kiện đi kèm: 01 quạt tản nhiệt, 01 ổ cắm nguồn 6 chấu, bộ ốc vít cài
Đặc điểm: Hỗ trợ bánh xe di chuyển hoặc chân đế cố định";

$productName = "Tủ Rack 10U-D600 (VietRack)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ?, CategoryId = ?, Price = 1850000, OriginalPrice = 2100000 WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $categoryId, $product['Id']]);
    echo "Updated existing product Tu Rack 10U-D600\n";
} else {
    // Insert
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, Slug, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'tu-rack-10u-d600-vietrack',
        'RACK-10U-D600',
        1850000,
        2100000,
        20,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Tu Rack 10U-D600\n";
}
?>
