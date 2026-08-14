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

// Copy images
$mediaDir = 'd:\DATN\temp_aruba\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];
for ($i = 1; $i <= 2; $i++) {
    $sourceFile = "$mediaDir/image$i.jpeg";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/Aruba_1930_$i.jpeg";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/Aruba_1930_$i.jpeg";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Thiết bị chuyển mạch quản lý thông minh Layer 2+ (Smart-Managed Switch)
Thương hiệu: Aruba (Thuộc tập đoàn HPE - Mỹ)
Mã sản phẩm (SKU): JL680A
Cổng kết nối mạng: 8 cổng RJ-45 tốc độ 10/100/1000 Mbps
Cổng kết nối quang: 2 cổng SFP tốc độ 1 GbE (Dùng làm uplink kết nối khoảng cách xa)
Cấu hình phần cứng: CPU ARM Cortex-A9 @ 800 MHz, RAM 512 MB SDRAM, Flash 256 MB
Năng lực chuyển mạch: Băng thông (Switching Capacity): 20 Gbps | Tốc độ chuyển gói (Throughput): 14.88 Mpps
Tính năng Layer 2+: Hỗ trợ 256 VLAN (IEEE 802.1Q), Auto-voice VLAN, Static IPv4 routing (32 tuyến)
Bảo mật hệ thống: Xác thực qua RADIUS, mã hóa SSL, bảo mật cổng, chống tấn công từ chối dịch vụ (DoS)
Phương thức quản lý: Quản lý tập trung qua Cloud (Aruba Instant On Cloud), Ứng dụng di động (Mobile App) hoặc Web-browser
Điện năng tiêu thụ: Chạy không tải: 6.2W | Tối đa: 11W (Thiết kế tản nhiệt không quạt Fanless chạy cực êm)";

$productName = "Aruba Instant On 1930 8G 2SFP";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '' WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $product['Id']]);
    echo "Updated existing product Aruba 1930\n";
} else {
    // Insert (generate basic data)
    $categoryId = 23;
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, 9, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'JL680A',
        3580000,
        4496000,
        15,
        $categoryId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product Aruba 1930\n";
}
?>
