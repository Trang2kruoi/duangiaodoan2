<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use Illuminate\Support\Str;

$newProducts = [
    // Category 1: Mạng & Bảo Mật
    [
        'Name' => 'Router Chuyên Dụng Mikrotik CCR1009',
        'Description' => 'Công dụng: Điều hướng luồng dữ liệu mạng, cân bằng tải đa đường truyền, phù hợp cho doanh nghiệp vừa và lớn.',
        'CategoryId' => 1, 'Price' => 12500000, 'OriginalPrice' => 13500000
    ],
    [
        'Name' => 'Tường Lửa Fortinet FortiGate 60F',
        'Description' => 'Công dụng: Ngăn chặn mã độc, kiểm soát truy cập internet, tạo kết nối VPN bảo mật cho nhân viên làm việc từ xa.',
        'CategoryId' => 1, 'Price' => 18000000, 'OriginalPrice' => 19500000
    ],
    [
        'Name' => 'Core Switch Cisco Catalyst 3850',
        'Description' => 'Công dụng: Xử lý toàn bộ lưu lượng dữ liệu nội bộ với tốc độ cao, đóng vai trò trung tâm của hệ thống mạng LAN.',
        'CategoryId' => 1, 'Price' => 45000000, 'OriginalPrice' => 48000000
    ],
    [
        'Name' => 'Access Switch Cisco Catalyst 2960 (PoE)',
        'Description' => 'Công dụng: Chia mạng đến từng phòng ban, cấp nguồn (PoE) trực tiếp cho Camera và bộ phát Wi-Fi.',
        'CategoryId' => 1, 'Price' => 15000000, 'OriginalPrice' => 16000000
    ],
    [
        'Name' => 'Bộ Phát Wi-Fi Ubiquiti UniFi U6 Pro',
        'Description' => 'Công dụng: Cung cấp sóng Wi-Fi chuẩn 6 chịu tải cao, hỗ trợ Roaming mượt mà không rớt mạng khi di chuyển.',
        'CategoryId' => 1, 'Price' => 4200000, 'OriginalPrice' => 4500000
    ],
    
    // Category 2: Máy Chủ & Lưu Trữ
    [
        'Name' => 'Máy Chủ Vật Lý Dell PowerEdge R750',
        'Description' => 'Công dụng: Chạy các phần mềm cốt lõi (ERP, Kế toán), quản lý domain và ảo hóa hạ tầng máy chủ nội bộ.',
        'CategoryId' => 2, 'Price' => 85000000, 'OriginalPrice' => 90000000
    ],
    [
        'Name' => 'Thiết Bị Lưu Trữ NAS Synology DS923+',
        'Description' => 'Công dụng: Lưu trữ dữ liệu tập trung, chia sẻ file an toàn và tự động sao lưu (backup) dữ liệu hàng ngày.',
        'CategoryId' => 2, 'Price' => 14500000, 'OriginalPrice' => 15500000
    ],

    // Category 4: Vật Tư Phụ Kiện (Physical Infrastructure)
    [
        'Name' => 'Tủ Mạng Rack Cabinet 42U D800',
        'Description' => 'Công dụng: Chứa và bảo vệ toàn bộ Switch, Router, Server. Giúp quản lý dây cáp gọn gàng và tản nhiệt hệ thống.',
        'CategoryId' => 4, 'Price' => 5500000, 'OriginalPrice' => 6000000
    ],
    [
        'Name' => 'Bộ Lưu Điện UPS APC Smart 2200VA',
        'Description' => 'Công dụng: Cung cấp điện dự phòng, giữ cho hệ thống mạng và Server không bị tắt đột ngột khi cúp điện.',
        'CategoryId' => 4, 'Price' => 12500000, 'OriginalPrice' => 13000000
    ],
    [
        'Name' => 'Thùng Cáp Mạng CommScope Cat6A',
        'Description' => 'Công dụng: Truyền tải dữ liệu tốc độ Gigabit ổn định giữa các thiết bị mạng trong tòa nhà.',
        'CategoryId' => 4, 'Price' => 3200000, 'OriginalPrice' => 3500000
    ],

    // Category 3: Thiết Bị Văn Phòng & Liên Lạc
    [
        'Name' => 'Tổng Đài IP Grandstream UCM6302',
        'Description' => 'Công dụng: Quản lý hệ thống điện thoại nội bộ, gọi miễn phí giữa các phòng ban và tích hợp lời chào tự động.',
        'CategoryId' => 3, 'Price' => 9500000, 'OriginalPrice' => 10500000
    ],
    [
        'Name' => 'Hệ Thống Họp Trực Tuyến Logitech Rally',
        'Description' => 'Công dụng: Cung cấp hình ảnh 4K và âm thanh rõ ràng cho các phòng họp trực tuyến chuyên nghiệp.',
        'CategoryId' => 3, 'Price' => 55000000, 'OriginalPrice' => 58000000
    ],
    [
        'Name' => 'Camera Giám Sát IP Hikvision 4MP',
        'Description' => 'Công dụng: Theo dõi và ghi hình an ninh sắc nét 24/7 cho các khu vực làm việc và phòng Server.',
        'CategoryId' => 3, 'Price' => 1500000, 'OriginalPrice' => 1800000
    ],
    [
        'Name' => 'Máy Chấm Công & Kiểm Soát Cửa Ronald Jack',
        'Description' => 'Công dụng: Kiểm soát người ra vào bằng vân tay/khuôn mặt kết hợp khóa từ để bảo vệ phòng ban trọng yếu.',
        'CategoryId' => 3, 'Price' => 3500000, 'OriginalPrice' => 4000000
    ]
];

$fontPath = __DIR__ . '/Roboto-Bold.ttf';
$baseImages = [
    1 => 'C:\Users\Lenovo\.gemini\antigravity-ide\brain\7ceb974b-dad3-41ee-b4a4-69733bb47fa7\base_smartphone_1783106649479.png',
    2 => 'C:\Users\Lenovo\.gemini\antigravity-ide\brain\7ceb974b-dad3-41ee-b4a4-69733bb47fa7\base_cpu_1783106689549.png', 
    3 => 'C:\Users\Lenovo\.gemini\antigravity-ide\brain\7ceb974b-dad3-41ee-b4a4-69733bb47fa7\base_laptop_1783106659221.png', 
    4 => 'C:\Users\Lenovo\.gemini\antigravity-ide\brain\7ceb974b-dad3-41ee-b4a4-69733bb47fa7\base_printer_1783106697667.png'
];

foreach ($newProducts as $item) {
    $item['Slug'] = Str::slug($item['Name']);
    $item['SKU'] = 'INFRA-' . strtoupper(Str::random(5));
    $item['Specifications'] = 'Hàng chính hãng, bảo hành 12-36 tháng.';
    $item['ImageUrl'] = '';
    $item['IsFeatured'] = 0;
    $item['IsSale'] = 0;
    $item['IsBestSeller'] = 0; // Not putting all on homepage, let user browse categories
    $item['Stock'] = 10;
    $item['BrandId'] = 1;

    $existing = Product::where('Slug', $item['Slug'])->first();
    if (!$existing) {
        $p = Product::create($item);
        
        $baseImagePath = $baseImages[$p->CategoryId] ?? $baseImages[3];
        if (file_exists($baseImagePath)) {
            $img = imagecreatefromstring(file_get_contents($baseImagePath));
            if ($img) {
                $width = imagesx($img);
                $height = imagesy($img);

                $bannerHeight = 160;
                $bannerY = $height - $bannerHeight;
                $bannerColor = imagecolorallocatealpha($img, 0, 0, 0, 50); 
                imagefilledrectangle($img, 0, $bannerY, $width, $height, $bannerColor);

                $textColor = imagecolorallocate($img, 255, 255, 255);
                $fontSize = 32;
                $text = $p->Name;
                
                $words = explode(" ", $text);
                $lines = [];
                $currentLine = "";
                foreach($words as $word) {
                    $testLine = $currentLine . $word . " ";
                    $bbox = imagettfbbox($fontSize, 0, $fontPath, $testLine);
                    $w = $bbox[2] - $bbox[0];
                    if ($w > $width - 80) {
                        $lines[] = $currentLine;
                        $currentLine = $word . " ";
                    } else {
                        $currentLine = $testLine;
                    }
                }
                $lines[] = $currentLine;

                $y = $bannerY + 60;
                foreach($lines as $line) {
                    $bbox = imagettfbbox($fontSize, 0, $fontPath, $line);
                    $w = $bbox[2] - $bbox[0];
                    $x = ($width - $w) / 2;
                    imagettftext($img, $fontSize, 0, $x, $y, $textColor, $fontPath, trim($line));
                    $y += 50;
                }

                $finalImageName = $p->Slug . '.png';
                $finalImagePath = __DIR__ . '/public/images/products/' . $finalImageName;
                
                imagepng($img, $finalImagePath);
                imagedestroy($img);

                $p->ImageUrl = 'images/products/' . $finalImageName;
                $p->save();
                echo "Generated image for: {$p->Name}\n";
            }
        }
    }
}
echo "Seeded infrastructure products!\n";
