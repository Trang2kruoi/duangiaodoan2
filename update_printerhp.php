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

// Find or Create Brand 'HP'
$brandName = 'HP';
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

// Category 'Máy In' ID is 34
$categoryId = 34;

// Copy images
$mediaDir = 'd:\DATN\temp_printerhp\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 5; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/HP_M404dn_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/HP_M404dn_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại máy: Máy in Laser trắng đen đơn năng
Thương hiệu: HP (Mỹ)
Tính năng nổi bật: In đảo mặt tự động (Duplex), In qua mạng LAN (Ethernet)
Tốc độ in: 38 trang/phút (Khổ A4)
Độ phân giải: 1200 x 1200 dpi
Bộ nhớ (RAM): 256 MB
Khả năng chịu tải: Tối đa 80.000 trang/tháng";

$productName = "Máy in HP LaserJet Pro M404dn";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ?, CategoryId = ?, Price = 6450000, OriginalPrice = 6450000 WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $categoryId, $product['Id']]);
    echo "Updated existing product HP M404dn\n";
} else {
    // Insert
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, Slug, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'may-in-hp-laserjet-pro-m404dn',
        'HP-M404DN',
        6450000,
        6450000,
        25,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product HP M404dn\n";
}
?>
