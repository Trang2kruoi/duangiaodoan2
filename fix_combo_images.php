<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$combos = [
    'Combo Setup Văn Phòng (Mạng & PC)' => 'images/products/combo-setup-van-phong.png',
    'Combo Trung Tâm Dữ Liệu (Server & Lưu Trữ)' => 'images/products/combo-nang-cap-server.png',
    'Combo An Ninh Thông Minh (Camera & Khóa Từ)' => 'images/products/camera-ai-nhan-dien-khuon-mat-dahua_burned.png',
    'Combo Tổng Đài CSKH (VoIP & Tai Nghe)' => 'images/products/tong-dai-ip-grandstream-ucm6302.png',
];

foreach ($combos as $name => $image) {
    $product = Product::where('Name', $name)->first();
    if ($product) {
        $product->ImageUrl = $image;
        $product->save();
        echo "Updated image for: $name\n";
    }
}

$allProducts = Product::all();
$updated = 0;
foreach($allProducts as $p) {
    if (str_contains($p->ImageUrl, 'unsplash.com') || str_contains($p->ImageUrl, 'placehold')) {
        $p->ImageUrl = 'images/products/combo-setup-van-phong.png';
        $p->save();
        $updated++;
    }
}
echo "Replaced $updated other missing/placeholder images.\n";
