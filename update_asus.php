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

// Find or Create Brand 'ASUS'
$brandName = 'ASUS';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%ASUS%'");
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
$mediaDir = 'd:\DATN\temp_asus\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

// Manually map the extensions since they are mixed
$files = [
    'image1.jpeg' => 'ASUS_RTAX52_1.jpeg',
    'image2.png' => 'ASUS_RTAX52_2.png',
    'image3.jpeg' => 'ASUS_RTAX52_3.jpeg',
];

foreach ($files as $source => $dest) {
    $sourceFile = "$mediaDir/$source";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/$dest";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/$dest";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Router Wi-Fi 6 Chuẩn AX1800
Thương hiệu: ASUS
Mã sản phẩm: RT-AX52
Tốc độ Wi-Fi: 1800 Mbps (Băng tần kép)
Tính năng Gaming: Chế độ tăng tốc Game (Game Boost), Open NAT giúp tối ưu kết nối server
Bảo mật: AiProtection Classic (Bảo mật miễn phí trọn đời từ Trend Micro)
Hỗ trợ Mesh: Công nghệ ASUS AiMesh kết nối nhiều Router ASUS";

$productName = "ASUS RT-AX52";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product ASUS\n";
} else {
    // Insert
    $categoryId = 24; // Router
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'RT-AX52',
        1250000,
        1490000,
        25,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product ASUS\n";
}
?>
