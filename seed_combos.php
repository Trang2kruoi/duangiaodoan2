<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

Product::where('CategoryId', 5)->delete();

$combos = [
    [
        'Name' => 'Combo Setup Văn Phòng (Mạng & PC)',
        'SKU' => 'CMB-OFFICE-01',
        'Price' => 0,
        'OriginalPrice' => 0,
        'IsSale' => 0,
        'CategoryId' => 5,
        'BrandId' => 1, // Cisco or whatever
        'Stock' => 99,
        'ImageUrl' => 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?q=80&w=800&auto=format&fit=crop',
        'Description' => '<h3>Giải pháp trọn gói cho văn phòng mới</h3><p>Hệ thống mạng không dây tốc độ cao kết hợp cùng dàn PC cấu hình mạnh mẽ, giúp doanh nghiệp sẵn sàng hoạt động ngay lập tức mà không phải loay hoay tìm kiếm từng nhà cung cấp riêng lẻ.</p>',
        'Specifications' => "Quy mô: 20-50 nhân sự\nThời gian triển khai: 3-5 ngày\nGồm: cáp mạng, tủ rack, router, switch poe, ap, laptop, máy in\nKèm: Khảo sát tận nơi, Lắp đặt thiết bị, Đi dây cáp mạng thẩm mỹ, Cấu hình Wi-Fi chuyên dụng"
    ],
    [
        'Name' => 'Combo Server & Lưu Trữ (Data Center Mini)',
        'SKU' => 'CMB-SERVER-02',
        'Price' => 0,
        'OriginalPrice' => 0,
        'IsSale' => 0,
        'CategoryId' => 5,
        'BrandId' => 4, // HPE
        'Stock' => 99,
        'ImageUrl' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=800&auto=format&fit=crop',
        'Description' => '<h3>Hệ thống máy chủ trung tâm mạnh mẽ</h3><p>Giải pháp xây dựng phòng máy chủ (Server Room) thu nhỏ, cung cấp khả năng lưu trữ tập trung, ảo hóa hệ thống và chạy các phần mềm kế toán, ERP mượt mà với độ an toàn dữ liệu 100%.</p>',
        'Specifications' => "Quy mô: 50-200 nhân sự\nThời gian triển khai: 7-10 ngày\nGồm: máy chủ vật lý, nas, tủ rack, ups, switch, firewall\nKèm: Cài đặt Windows Server, Cấu hình ảo hóa ESXi, Phân quyền thư mục NAS, Đào tạo quản trị hệ thống"
    ],
    [
        'Name' => 'Combo An Ninh & Chấm Công AI Thông Minh',
        'SKU' => 'CMB-SECURITY-03',
        'Price' => 0,
        'OriginalPrice' => 0,
        'IsSale' => 0,
        'CategoryId' => 5,
        'BrandId' => 2, // Fortinet or Generic
        'Stock' => 99,
        'ImageUrl' => 'https://images.unsplash.com/photo-1557597774-9d273605dfa9?q=80&w=800&auto=format&fit=crop',
        'Description' => '<h3>Bảo vệ tài sản và tự động hóa nhân sự</h3><p>Sự kết hợp hoàn hảo giữa Camera giám sát AI độ nét cao và hệ thống kiểm soát cửa (Access Control). Tự động nhận diện khuôn mặt nhân viên để mở cửa và chấm công với độ chính xác tuyệt đối.</p>',
        'Specifications' => "Quy mô: Mọi doanh nghiệp\nThời gian triển khai: 2-4 ngày\nGồm: camera ip, switch poe, cáp mạng, ups\nKèm: Lắp đặt camera, Lập trình nhận diện khuôn mặt, Tích hợp phần mềm tính lương, Cấu hình báo động đột nhập"
    ],
    [
        'Name' => 'Combo Tổng Đài IP & Họp Trực Tuyến',
        'SKU' => 'CMB-VOIP-04',
        'Price' => 0,
        'OriginalPrice' => 0,
        'IsSale' => 0,
        'CategoryId' => 5,
        'BrandId' => 1,
        'Stock' => 99,
        'ImageUrl' => 'https://images.unsplash.com/photo-1593508512255-86ab42a8e620?q=80&w=800&auto=format&fit=crop',
        'Description' => '<h3>Giao tiếp nội bộ không biên giới</h3><p>Hệ thống tổng đài điện thoại VoIP và hội nghị truyền hình giúp các chi nhánh liên lạc với nhau hoàn toàn miễn phí. Hỗ trợ ghi âm cuộc gọi và cài đặt lời chào tự động (IVR) chuyên nghiệp.</p>',
        'Specifications' => "Quy mô: Doanh nghiệp đa chi nhánh\nThời gian triển khai: 3-5 ngày\nGồm: ip phone yealink, switch poe, router, máy chủ vật lý\nKèm: Lắp đặt điện thoại IP, Ghi âm lời chào IVR, Cấu hình phân nhánh, Tích hợp CRM"
    ]
];

foreach ($combos as $c) {
    $c['Slug'] = \Illuminate\Support\Str::slug($c['Name']);
    $product = new Product();
    $product->fill($c);
    $product->Slug = $c['Slug'];
    $product->save();
}

echo "Created 4 new combos with correct specifications.\n";
