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
$mediaDir = 'd:\DATN\temp_turack6u\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 2; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/TuRack_6U_D400_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/TuRack_6U_D400_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Tủ mạng treo tường (Wallmount Rack)
Kích thước: Cao 320mm x Rộng 550mm x Sâu 400mm
Vật liệu: Thép tấm dày 1.0mm, sơn tĩnh điện chống gỉ
Cửa trước: Cửa lưới hoặc cửa Mica (tùy chọn)
Phụ kiện: 01 Quạt tản nhiệt, 01 ổ cắm nguồn 3 chấu
Ứng dụng: Phù hợp văn phòng nhỏ, chứa Switch và đầu ghi Camera";

$productName = "Tủ Rack 6U D400 (Treo tường)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ?, CategoryId = ?, Price = 650000, OriginalPrice = 650000 WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $categoryId, $product['Id']]);
    echo "Updated existing product Tu Rack 6U D400\n";
} else {
    // Insert
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, Slug, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'tu-rack-6u-d400-treo-tuong',
        'RACK-6U-D400',
        650000,
        650000,
        30,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Tu Rack 6U D400\n";
}
?>
