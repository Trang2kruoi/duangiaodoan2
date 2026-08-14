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

// Find or Create Brand 'Aruba'
$brandName = 'Aruba';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%Aruba%'");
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
$mediaDir = 'd:\DATN\temp_aruba2\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];
for ($i = 1; $i <= 2; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Aruba2_1930_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Aruba2_1930_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Thiết bị chuyển mạch quản lý thông minh Layer 2+ (Smart-Managed Switch)
Thương hiệu: Aruba (HPE - Mỹ)
Mã sản phẩm (SKU): JL680A
Cổng kết nối mạng: 8 cổng RJ45 tốc độ 10/100/1000 Mbps
Cổng kết nối quang: 2 cổng SFP tốc độ 1 Gbps làm đường truyền cao tốc Uplink
Phương thức quản lý: Quản lý tập trung đám mây (Aruba Instant On Cloud) hoàn toàn miễn phí trọn đời";

$productName = "Aruba Instant On 1930 8G 2SFP (JL680A)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product Aruba2\n";
} else {
    // Insert
    $categoryId = 23; // Switch
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'JL680A',
        3580000,
        4496000,
        15,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Aruba2\n";
}
?>
