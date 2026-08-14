<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

// 1. Get Categories
// Let's print out all categories to know their IDs
$categories = Category::all();
foreach ($categories as $cat) {
    echo "Category: {$cat->Id} - {$cat->Name} - {$cat->Slug}\n";
}

$pcCategoryId = 3; // laptop-thiet-bi-van-phong
$accessoryCategoryId = 4; // vat-tu-phu-kien (accessories)

$newProducts = [
    [
        'Name' => 'PC Văn Phòng Dell OptiPlex 3090',
        'Slug' => Str::slug('PC Văn Phòng Dell OptiPlex 3090'),
        'SKU' => 'PC-DELL-3090',
        'Price' => 12500000,
        'OriginalPrice' => 13500000,
        'Description' => 'PC Dell OptiPlex 3090 hiệu năng cao, tối ưu cho công việc văn phòng, bền bỉ và ổn định.',
        'Specifications' => 'CPU: Core i5-10505, RAM: 8GB, SSD: 256GB, OS: Ubuntu',
        'ImageUrl' => '',
        'IsFeatured' => 0,
        'IsSale' => 1,
        'IsBestSeller' => 1,
        'Stock' => 50,
        'CategoryId' => $pcCategoryId,
        'BrandId' => 1 // Dell
    ],
    [
        'Name' => 'PC Văn Phòng HP ProDesk 400 G7',
        'Slug' => Str::slug('PC Văn Phòng HP ProDesk 400 G7'),
        'SKU' => 'PC-HP-400G7',
        'Price' => 11800000,
        'OriginalPrice' => 12500000,
        'Description' => 'HP ProDesk 400 G7 thiết kế nhỏ gọn, phù hợp mọi không gian làm việc.',
        'Specifications' => 'CPU: Core i3-10100, RAM: 8GB, SSD: 256GB, OS: Windows 10',
        'ImageUrl' => '',
        'IsFeatured' => 0,
        'IsSale' => 0,
        'IsBestSeller' => 1,
        'Stock' => 30,
        'CategoryId' => $pcCategoryId,
        'BrandId' => 2 // HP
    ],
    [
        'Name' => 'Bàn Phím Cơ Không Dây Logitech MX Mechanical',
        'Slug' => Str::slug('Ban Phim Co Khong Day Logitech MX Mechanical'),
        'SKU' => 'KB-LOGI-MX',
        'Price' => 3200000,
        'OriginalPrice' => 3500000,
        'Description' => 'Bàn phím cơ gõ êm, pin dùng lâu, phù hợp coder và dân văn phòng.',
        'Specifications' => 'Kết nối: Wireless/Bluetooth, Switch: Tactile Quiet',
        'ImageUrl' => '',
        'IsFeatured' => 0,
        'IsSale' => 1,
        'IsBestSeller' => 1,
        'Stock' => 100,
        'CategoryId' => $accessoryCategoryId,
        'BrandId' => 3 // Logitech
    ],
    [
        'Name' => 'Bộ Bàn Phím Chuột Fuhlen A120G',
        'Slug' => Str::slug('Bo Ban Phim Chuot Fuhlen A120G'),
        'SKU' => 'KB-FUH-A120',
        'Price' => 350000,
        'OriginalPrice' => 450000,
        'Description' => 'Combo phím chuột không dây bền bỉ cho văn phòng giá rẻ.',
        'Specifications' => 'Kết nối: Wireless 2.4GHz, Pin: 12 tháng',
        'ImageUrl' => '',
        'IsFeatured' => 0,
        'IsSale' => 1,
        'IsBestSeller' => 1,
        'Stock' => 200,
        'CategoryId' => $accessoryCategoryId,
        'BrandId' => 4 // Fuhlen
    ],
    [
        'Name' => 'Tai Nghe Chụp Tai Sony MDR-ZX110AP',
        'Slug' => Str::slug('Tai Nghe Chup Tai Sony MDR ZX110AP'),
        'SKU' => 'HP-SONY-ZX110',
        'Price' => 590000,
        'OriginalPrice' => 690000,
        'Description' => 'Tai nghe có mic thoại rõ ràng, cách âm tốt cho các cuộc họp trực tuyến.',
        'Specifications' => 'Loại: Over-ear, Kết nối: Jack 3.5mm',
        'ImageUrl' => '',
        'IsFeatured' => 0,
        'IsSale' => 0,
        'IsBestSeller' => 1,
        'Stock' => 150,
        'CategoryId' => $accessoryCategoryId,
        'BrandId' => 5 // Sony
    ],
    [
        'Name' => 'Tai Nghe Bluetooth Jabra Evolve 65',
        'Slug' => Str::slug('Tai Nghe Bluetooth Jabra Evolve 65'),
        'SKU' => 'HP-JABRA-E65',
        'Price' => 4500000,
        'OriginalPrice' => 4800000,
        'Description' => 'Tai nghe chuyên dụng cho call center và họp trực tuyến chuyên nghiệp.',
        'Specifications' => 'Kết nối: Bluetooth, Chống ồn: Có',
        'ImageUrl' => '',
        'IsFeatured' => 1,
        'IsSale' => 1,
        'IsBestSeller' => 1,
        'Stock' => 20,
        'CategoryId' => $accessoryCategoryId,
        'BrandId' => 6 // Jabra
    ],
];

// Helper to generate perfect image for a single product
$fontUrl = 'https://github.com/googlefonts/roboto/raw/main/src/hinted/Roboto-Bold.ttf';
$fontPath = __DIR__ . '/Roboto-Bold.ttf';
if (!file_exists($fontPath)) {
    file_put_contents($fontPath, file_get_contents($fontUrl));
}

$baseImages = [
    $pcCategoryId => 'C:\Users\Lenovo\.gemini\antigravity-ide\brain\7ceb974b-dad3-41ee-b4a4-69733bb47fa7\base_cpu_1783106689549.png', // Use CPU base for PC
    $accessoryCategoryId => 'C:\Users\Lenovo\.gemini\antigravity-ide\brain\7ceb974b-dad3-41ee-b4a4-69733bb47fa7\base_headphone_1783106681165.png', // Use headphone base
];

foreach ($newProducts as $pData) {
    // Check if exists
    $existing = Product::where('Slug', $pData['Slug'])->first();
    if (!$existing) {
        $p = Product::create($pData);
        echo "Created product: {$p->Name}\n";
        
        // Generate image
        $baseImagePath = $baseImages[$p->CategoryId] ?? 'C:\Users\Lenovo\.gemini\antigravity-ide\brain\7ceb974b-dad3-41ee-b4a4-69733bb47fa7\base_laptop_1783106659221.png';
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
                $fontSize = 42;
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
                    $y += 60;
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
    } else {
        echo "Product already exists: {$existing->Name}\n";
    }
}
echo "Done!\n";
