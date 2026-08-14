<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;
use App\Models\Product;

// 1. Rename categories to Vietnamese with accents
$cats = Category::all();
foreach($cats as $c) {
    if($c->Slug == 'switch') { $c->Name = 'Switch Chia Mạng'; }
    elseif($c->Slug == 'router') { $c->Name = 'Router Định Tuyến'; }
    elseif($c->Slug == 'wifi-access-point') { $c->Name = 'Thiết Bị Phát Wi-Fi'; }
    elseif($c->Slug == 'firewall') { $c->Name = 'Tường Lửa (Firewall)'; }
    elseif($c->Slug == 'module-quang') { $c->Name = 'Module Quang & Phụ Kiện'; }
    $c->save();
}

// 2. Update images to be DIFFERENT using LoremFlickr with correct keywords
$keywordMap = [
    'switch' => 'switch,network',
    'router' => 'router,network',
    'firewall' => 'firewall,server',
    'wifi-access-point' => 'wifi,router',
    'module-quang' => 'fiber,cable',
    'may-chu-luu-tru' => 'server,datacenter',
    'pc-dong-bo-may-tram' => 'workstation,computer',
    'phu-kien-van-phong' => 'keyboard,mouse',
    'an-ninh-may-cham-cong' => 'cctv,camera',
    'laptop-doanh-nghiep' => 'laptop,business',
    'combo-giai-phap' => 'server,rack'
];

$products = Product::where('ImageUrl', 'LIKE', 'http%')->get();
$count = 0;

foreach ($products as $p) {
    $catSlug = optional($p->category)->Slug;
    if (isset($keywordMap[$catSlug])) {
        $keyword = $keywordMap[$catSlug];
        $lockId = rand(1, 9999);
        $p->ImageUrl = "https://loremflickr.com/800/600/".$keyword."?lock=".$lockId;
        $p->save();
        $count++;
    } else {
        // Fallback for edge cases
        if (strpos(strtolower($p->Name), 'camera') !== false) {
            $p->ImageUrl = "https://loremflickr.com/800/600/cctv,camera?lock=".rand(1, 9999);
            $p->save();
            $count++;
        } elseif (strpos(strtolower($p->Name), 'bàn phím') !== false) {
            $p->ImageUrl = "https://loremflickr.com/800/600/keyboard,mouse?lock=".rand(1, 9999);
            $p->save();
            $count++;
        }
    }
}
echo "Updated Categories and $count product images to be distinct and contextually correct.\n";
