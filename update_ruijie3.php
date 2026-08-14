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

// Find or Create Brand 'Ruijie'
$brandName = 'Ruijie';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%Ruijie%'");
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
$mediaDir = 'd:\DATN\temp_ruijie3\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 4; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Ruijie_RAP2260_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Ruijie_RAP2260_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Bộ phát Wi-Fi 6 gắn trần (Ceiling Mount Access Point)
Thương hiệu: Ruijie Reyee
Mã sản phẩm (SKU): RG-RAP2260(G)
Chuẩn Wi-Fi: Wi-Fi 6 (802.11ax)
Tốc độ truyền tải: 1775 Mbps (574 Mbps/2.4GHz và 1201 Mbps/5GHz)
Khả năng chịu tải: 100+ thiết bị (Khuyến nghị 50-60 user mượt mà)
Công nghệ tích hợp: MU-MIMO, OFDMA, Reyee Mesh, Roaming liền mạch
Cổng kết nối: 2 cổng Gigabit Ethernet (1 cổng hỗ trợ PoE 802.3at)";

$productName = "Ruijie Reyee RG-RAP2260(G)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product Ruijie RAP2260\n";
} else {
    // Insert
    $categoryId = 25; // Wi-Fi Access Point
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'RG-RAP2260(G)',
        2650000,
        3100000,
        30,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Ruijie RAP2260\n";
}
?>
