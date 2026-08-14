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

// Find or Create Brand 'TP-Link'
$brandName = 'TP-Link';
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

// Copy images
$mediaDir = 'd:\DATN\temp_tplink\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];
for ($i = 1; $i <= 4; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/TPLink_1016D_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/TPLink_1016D_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Thiết bị chia mạng không quản lý (Unmanaged Switch)
Thương hiệu: TP-Link
Mã sản phẩm (SKU): TL-SG1016D
Cổng kết nối mạng: 16 cổng RJ45 tốc độ 10/100/1000 Mbps
Tính năng cổng mạng: Tự động đàm phán (Auto-Negotiation), tự động đảo mạch (Auto MDI/MDIX)
Chuẩn và Giao thức: IEEE 802.3i, IEEE 802.3u, IEEE 802.3ab, IEEE 802.3x (Điều khiển luồng dữ liệu)
Năng lực chuyển mạch: Băng thông (Switching Capacity): 32 Gbps | Tốc độ chuyển gói: 23.8 Mpps
Bảng địa chỉ MAC: Dung lượng lưu trữ 8K địa chỉ
Khung Jumbo (Jumbo Frame): 10 KB (Tăng tốc khả năng truyền tải dữ liệu kích thước lớn trong mạng nội bộ)
Phương thức chuyển dữ liệu: Lưu trữ và chuyển tiếp (Store and Forward)
Công nghệ Xanh: Tích hợp Công nghệ Green Ethernet giúp tự động giảm tiêu thụ điện dựa trên trạng thái liên kết và chiều dài cáp.
Điện năng tiêu thụ: Tối đa: 9.26W (220V/50Hz)
Kích thước thiết bị: 294 × 180 × 44 mm (Thiết kế vỏ thép bền bỉ, hỗ trợ lắp tủ Rack hoặc để bàn).";

$productName = "TP-Link TL-SG1016D";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product TP-Link\n";
} else {
    // Insert
    $categoryId = 23; // Switch
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'TL-SG1016D',
        1240000,
        1380000,
        30,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product TP-Link\n";
}
?>
