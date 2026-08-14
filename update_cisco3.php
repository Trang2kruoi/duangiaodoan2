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

// Find or Create Brand 'Cisco'
$brandName = 'Cisco';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%Cisco%'");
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
$mediaDir = 'd:\DATN\temp_cisco3\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

for ($i = 1; $i <= 1; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Cisco_FPR1010_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Cisco_FPR1010_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Tường lửa bảo mật Enterprise cho doanh nghiệp nhỏ
Thương hiệu: Cisco (Mỹ)
Phần mềm quản lý: Cisco Firepower Threat Defense (FTD) hoặc Cisco ASA
Thông số hiệu năng: NGFW Throughput: 650 Mbps | IPS Throughput: 650 Mbps | IPsec VPN: 300 Mbps
Cổng kết nối: 8 cổng RJ45 10/100/1000 Mbps (Hỗ trợ cấp nguồn PoE+ trên 2 cổng)
Tính năng an ninh: Cisco Talos Intelligence (Cập nhật cơ sở dữ liệu đe dọa lớn nhất thế giới), Malware Defense
Tính năng đặc biệt: Thiết kế không quạt (Fanless), độ ổn định chuẩn công nghiệp";

$productName = "Cisco Firepower 1010 (FPR1010-NGFW-K9)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product Cisco Firepower 1010\n";
} else {
    // Insert
    $categoryId = 26; // Firewall
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'FPR1010-NGFW-K9',
        19500000,
        19500000,
        5,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Cisco Firepower 1010\n";
}
?>
