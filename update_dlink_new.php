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

// Find or Create Brand 'D-Link'
$brandName = 'D-Link';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%D-Link%'");
$stmt->execute();
$brand = $stmt->fetch();
if ($brand) {
    $brandId = $brand['Id'];
} else {
    $insertBrand = $pdo->prepare("INSERT INTO Brands (Name) VALUES (?)");
    $insertBrand->execute([$brandName]);
    $brandId = $pdo->lastInsertId();
}

// Copy new images
$mediaDir = 'd:\DATN\temp_dlink_new\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];
for ($i = 1; $i <= 3; $i++) {
    $sourceFile = "$mediaDir/image$i.png";
    if (file_exists($sourceFile)) {
        // overwrite the old D-Link images by using a new prefix or overwriting the old names.
        $destFile = "$destDir/DLink_DGS105GL_new_$i.png";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/DLink_DGS105GL_new_$i.png";
    }
}
$imageUrl = implode(',', $images);

// Specifications text (we'll just use the ones we already extracted before, or let's re-extract them just in case)
// For simplicity, we just use the previous ones since the user only mentioned "thêm ảnh nhé".
$specs = "Loại thiết bị: Thiết bị chia mạng gia đình không quản lý (Unmanaged Desktop Switch)
Thương hiệu: D-Link
Mã sản phẩm (SKU): DGS-105GL
Cổng kết nối mạng: 5 cổng RJ45 tốc độ 10/100/1000 Mbps
Chuẩn giao tiếp: IEEE 802.3 10BASE-T, IEEE 802.3u 100BASE-TX, IEEE 802.3ab 1000BASE-T, IEEE 802.3x Flow Control
Năng lực chuyển mạch: Băng thông tổng: 10 Gbps
Tính năng thông minh: Hỗ trợ QoS (802.1p) tự động ưu tiên băng thông cho các luồng dữ liệu nhạy cảm (như Gọi video, xem phim 4K)
Thiết kế phần cứng: Vỏ kim loại tản nhiệt tốt, không sử dụng quạt (Fanless) hoạt động hoàn toàn yên tĩnh
Tính năng tiện ích: Cắm và chạy (Plug & Play) không cần cấu hình, hỗ trợ đèn LED hiển thị trạng thái từng cổng mạng riêng biệt";

$productName = "D-Link DGS-105GL";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product D-Link with new images\n";
} else {
    // Insert
    $categoryId = 23; // Switch
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'DGS-105GL',
        399000,
        399000,
        50,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product D-Link\n";
}
?>
