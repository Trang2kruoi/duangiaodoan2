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

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$specs = "Loại thiết bị: Máy chấm công nhận diện Khuôn mặt, Vân tay và Thẻ từ
Thương hiệu: Ronald Jack (Công nghệ chip Intel xử lý của Mỹ)
Màn hình hiển thị: Màn hình màu cảm ứng LCD 2.8 inch giao diện trực quan
Phương thức xác thực: Khuôn mặt, Vân tay, Thẻ cảm ứng (tùy chọn) và Mật khẩu
Dung lượng khuôn mặt: 1.500 khuôn mặt
Dung lượng vân tay: 2.000 dấu vân tay (Một người đăng ký tối đa 10 ngón)
Dung lượng thẻ từ: 2.000 Thẻ cảm ứng
Bộ nhớ sự kiện (Log): 100.000 lần chấm công IN/OUT
Tốc độ xác minh: Siêu nhanh dưới 1 giây (hoặc < 0.5 giây tùy điều kiện)
Cổng giao tiếp dữ liệu: TCP/IP, USB-Host, Hỗ trợ kết nối không dây Wi-Fi
Tích hợp kiểm soát cửa: Có hỗ trợ kết nối hệ thống khóa điện từ, kiểm soát ra vào cửa an ninh
Khả năng lưu trữ an toàn: Dữ liệu được bảo vệ nghiêm ngặt, không bị mất khi xảy ra sự cố mất điện
Tính năng camera: Tích hợp hệ thống Camera hồng ngoại kép nhận diện tốt trong môi trường thiếu sáng
Phần mềm tương thích: Hỗ trợ quản lý tự động từ xa qua ADMS, đồng bộ dữ liệu với WISE EYE, Ronald Jack Pro
Kích thước thiết bị: 167.5 (Dài) × 148.8 (Rộng) × 32.2 (Dày) mm";

$stmt = $pdo->prepare("UPDATE Products SET Specifications = ? WHERE Name = 'Máy Chấm Công Nhận Diện Khuôn Mặt Ronald Jack FA210'");
$stmt->execute([$specs]);

echo "Successfully updated FA210 Specifications in the database. Rows affected: " . $stmt->rowCount();
?>
