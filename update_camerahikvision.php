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

// Find or Create Brand 'Hikvision'
$brandName = 'Hikvision';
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

// Category 'An Ninh' ID is 37
$categoryId = 37;

// Copy images
$mediaDir = 'd:\DATN\temp_camerahikvision\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 1; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Hikvision_DS_2CD2143G0_I_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Hikvision_DS_2CD2143G0_I_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Camera IP Dome (Bán cầu) lắp trong nhà/ngoài trời
Độ phân giải: 4.0 Megapixel (2688 × 1520 @30fps)
Tầm xa hồng ngoại: 30 mét (Quan sát ban đêm rõ nét)
Tiêu chuẩn bảo vệ: IP67 (Chống nước/bụi), IK10 (Chống va đập/phá hoại)
Tính năng thông minh: Phát hiện vượt hàng rào ảo, phát hiện xâm nhập
Nguồn cấp: Hỗ trợ PoE (Cấp nguồn qua dây mạng)";

$productName = "Camera IP Hikvision 4MP (DS-2CD2143G0-I)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ?, CategoryId = ?, Price = 1950000, OriginalPrice = 1950000 WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $categoryId, $product['Id']]);
    echo "Updated existing product Hikvision Camera\n";
} else {
    // Insert
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, Slug, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'camera-ip-hikvision-4mp-ds-2cd2143g0-i',
        'DS-2CD2143G0-I',
        1950000,
        1950000,
        40,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Hikvision Camera\n";
}
?>
