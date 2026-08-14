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
$mediaDir = 'd:\DATN\temp_aruba4\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 4; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Aruba_AP22_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Aruba_AP22_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Bộ phát Wi-Fi 6 doanh nghiệp chuẩn quốc tế
Thương hiệu: Aruba (HPE)
Mã sản phẩm (SKU): AP22 (R4W02A)
Chuẩn Wi-Fi: Wi-Fi Certified 6 (802.11ax)
Tốc độ truyền tải: 1200 Mbps (5GHz) + 574 Mbps (2.4GHz)
Khả năng chịu tải: 75 thiết bị kết nối đồng thời
Bảo mật: Tích hợp sẵn tường lửa, WPA2/WPA3, lọc nội dung web
Nguồn cấp: Hỗ trợ PoE 802.3af hoặc Adapter DC 12V";

$productName = "Aruba Instant On AP22 (R4W02A)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product Aruba AP22\n";
} else {
    // Insert
    $categoryId = 25; // Wi-Fi Access Point
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'AP22 (R4W02A)',
        3750000,
        3750000,
        15,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Aruba AP22\n";
}
?>
