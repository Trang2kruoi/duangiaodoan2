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

$description = '
<div class="product-description-content">
    <h4 class="mb-3">Thông số kỹ thuật chi tiết</h4>
    <table class="table table-bordered table-striped table-hover">
        <tbody>
            <tr><th style="width:35%">Loại thiết bị</th><td>Máy chấm công nhận diện Khuôn mặt, Vân tay và Thẻ từ</td></tr>
            <tr><th>Thương hiệu</th><td>Ronald Jack (Công nghệ chip Intel xử lý của Mỹ)</td></tr>
            <tr><th>Màn hình hiển thị</th><td>Màn hình màu cảm ứng LCD 2.8 inch giao diện trực quan</td></tr>
            <tr><th>Phương thức xác thực</th><td>Khuôn mặt, Vân tay, Thẻ cảm ứng (tùy chọn) và Mật khẩu</td></tr>
            <tr><th>Dung lượng khuôn mặt</th><td>1.500 khuôn mặt</td></tr>
            <tr><th>Dung lượng vân tay</th><td>2.000 dấu vân tay (Một người đăng ký tối đa 10 ngón)</td></tr>
            <tr><th>Dung lượng thẻ từ</th><td>2.000 Thẻ cảm ứng</td></tr>
            <tr><th>Bộ nhớ sự kiện (Log)</th><td>100.000 lần chấm công IN/OUT</td></tr>
            <tr><th>Tốc độ xác minh</th><td>Siêu nhanh dưới 1 giây (hoặc < 0.5 giây tùy điều kiện)</td></tr>
            <tr><th>Cổng giao tiếp dữ liệu</th><td>TCP/IP, USB-Host, Hỗ trợ kết nối không dây Wi-Fi</td></tr>
            <tr><th>Tích hợp kiểm soát cửa</th><td>Có hỗ trợ kết nối hệ thống khóa điện từ, kiểm soát ra vào cửa an ninh</td></tr>
            <tr><th>Khả năng lưu trữ an toàn</th><td>Dữ liệu được bảo vệ nghiêm ngặt, không bị mất khi xảy ra sự cố mất điện</td></tr>
            <tr><th>Tính năng camera</th><td>Tích hợp hệ thống Camera hồng ngoại kép nhận diện tốt trong môi trường thiếu sáng</td></tr>
            <tr><th>Phần mềm tương thích</th><td>Hỗ trợ quản lý tự động từ xa qua ADMS, đồng bộ dữ liệu với WISE EYE, Ronald Jack Pro</td></tr>
            <tr><th>Kích thước thiết bị</th><td>167.5 (Dài) × 148.8 (Rộng) × 32.2 (Dày) mm</td></tr>
        </tbody>
    </table>
    <div class="mt-4 text-center">
        <img src="/images/products/FA210_1.png" class="img-fluid rounded shadow-sm mb-3" style="max-width:100%; height:auto;" alt="Ronald Jack FA210 - Hình 1">
        <br>
        <img src="/images/products/FA210_2.png" class="img-fluid rounded shadow-sm" style="max-width:100%; height:auto;" alt="Ronald Jack FA210 - Hình 2">
    </div>
</div>
';

$imageUrl = '/images/products/FA210_1.png';

$stmt = $pdo->prepare("UPDATE Products SET Description = ?, ImageUrl = ? WHERE Name = 'Máy Chấm Công Nhận Diện Khuôn Mặt Ronald Jack FA210'");
$stmt->execute([$description, $imageUrl]);

echo "Successfully updated FA210 product in the database. Rows affected: " . $stmt->rowCount();
?>
