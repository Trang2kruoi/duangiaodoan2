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
$mediaDir = 'd:\DATN\temp_mb2000\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];
for ($i = 1; $i <= 3; $i++) {
    $sourceFile = "$mediaDir/image$i.png";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/ZKTeco_MB2000_$i.png";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/ZKTeco_MB2000_$i.png";
    }
}
$imageUrl = implode(',', $images);

// Specifications text
$specs = "Loại thiết bị: Máy chấm công và Kiểm soát truy cập ra vào cửa (Access Control Terminal)
Màn hình hiển thị: Màn hình màu TFT LCD 2.8 inch hoặc 4.3 inch (tùy phiên bản nâng cấp phần cứng)
Phương thức xác thực: Khuôn mặt, Vân tay, Thẻ cảm ứng (RFID), Mật khẩu
Dung lượng khuôn mặt: 2.000 khuôn mặt
Dung lượng vân tay: 3.000 dấu vân tay (Sử dụng đầu đọc BioID thế em mới nhận diện tốt vân tay ướt/thô)
Dung lượng thẻ từ: 3.000 Thẻ
Bộ nhớ sự kiện (Log): 100.000 lần chấm công
Tốc độ nhận diện: Siêu nhanh dưới 1 giây (≤ 1 giây)
Cổng giao tiếp dữ liệu: TCP/IP, USB-Host, Wi-Fi (Tùy chọn)
Tích hợp kiểm soát cửa: Hỗ trợ kết nối với Khóa điện tử bên thứ 3, Nút Exit, Chuông báo
Tính năng nâng cao: Nhận diện khuôn mặt trong bóng tối qua hệ thống hồng ngoại, ngăn chặn ảnh khuôn mặt giả
Nguồn điện hoạt động: DC 12V - 1.5A
Pin lưu điện tích hợp: Hỗ trợ pin dự phòng 2000mAh, giúp duy trì hoạt động liên tục từ 2 - 8 tiếng khi mất điện
Kích thước thiết bị: 167.5 × 148.8 × 32.2 mm hoặc 180 x 154 x 34.2 mm";

$productName = "Máy chấm công khuôn mặt ZKTeco MB2000";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '' WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $product['Id']]);
    echo "Updated existing product ZKTeco MB2000\n";
} else {
    // Insert (generate basic data)
    $categoryId = 6; // Assuming "Thiết Bị IT và Văn Phòng" or similar. Let's find the category for Ronald Jack FA210 to match.
    $catStmt = $pdo->prepare("SELECT CategoryId FROM Products WHERE Name LIKE '%FA210%'");
    $catStmt->execute();
    $cat = $catStmt->fetch();
    if ($cat) {
        $categoryId = $cat['CategoryId'];
    }
    
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'ZKTECO-MB2000',
        3800000,
        4500000,
        20,
        $categoryId,
        null, // BrandId (maybe update later if Brand ZKTeco exists)
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product ZKTeco MB2000\n";
}
?>
