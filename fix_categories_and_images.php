<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use App\Models\Category;

// 1. Fix Categories
$mapping = [
    'thiet-bi-phat-wifi' => 'wifi-access-point',
    'phu-kien-mang' => 'module-quang',
    'may-chu-server' => 'may-chu-luu-tru',
    'thiet-bi-luu-tru' => 'may-chu-luu-tru',
    'pc-workstation' => 'pc-dong-bo-may-tram',
    'phu-kien-it' => 'phu-kien-van-phong',
    'laptop' => 'laptop-doanh-nghiep'
];

foreach ($mapping as $badSlug => $goodSlug) {
    $badCat = Category::where('Slug', $badSlug)->first();
    $goodCat = Category::where('Slug', $goodSlug)->first();
    
    if ($badCat && $goodCat) {
        Product::where('CategoryId', $badCat->Id)->update(['CategoryId' => $goodCat->Id]);
        $badCat->delete();
        echo "Merged $badSlug into $goodSlug and deleted $badSlug\n";
    }
}

// 2. Fix Images
// Find products that don't use local ai images (the local images start with 'images/products/')
$products = Product::where('ImageUrl', 'LIKE', 'http%')->get();

$imageMap = [
    'switch' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=600&auto=format&fit=crop', // Rack/Switch
    'router' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=600&auto=format&fit=crop', // Router/Firewall
    'firewall' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=600&auto=format&fit=crop',
    'wifi-access-point' => 'https://images.unsplash.com/photo-1629853966567-c2579df20067?q=80&w=600&auto=format&fit=crop', // AP
    'module-quang' => 'https://images.unsplash.com/photo-1551710048-fb7c9cbbd53c?q=80&w=600&auto=format&fit=crop', // Cables/Fiber
    'may-chu-luu-tru' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=600&auto=format&fit=crop', // Server
    'pc-dong-bo-may-tram' => 'https://images.unsplash.com/photo-1547394765-185e1e68f34e?q=80&w=600&auto=format&fit=crop', // PC
    'phu-kien-van-phong' => 'https://images.unsplash.com/photo-1528458909336-e7a0adfed0a5?q=80&w=600&auto=format&fit=crop', // Keyboard
    'an-ninh-may-cham-cong' => 'https://images.unsplash.com/photo-1557800636-894a64c1696f?q=80&w=600&auto=format&fit=crop', // Camera
    'laptop-doanh-nghiep' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?q=80&w=600&auto=format&fit=crop', // Laptop
    'combo-giai-phap' => 'https://images.unsplash.com/photo-1573164713988-8665fc963095?q=80&w=600&auto=format&fit=crop' // Service/Solution
];

$count = 0;
foreach ($products as $p) {
    $catSlug = optional($p->category)->Slug;
    if (isset($imageMap[$catSlug])) {
        $p->ImageUrl = $imageMap[$catSlug];
        
        // Also fix the slider images if needed, but the slider uses lormflickr dynamically.
        // It's better to update details.blade.php as well, but for now we fix the main DB.
        $p->save();
        $count++;
    } else {
        // Fallback checks by Name
        if (strpos(strtolower($p->Name), 'camera') !== false) {
            $p->ImageUrl = $imageMap['an-ninh-may-cham-cong'];
            $p->save();
            $count++;
        } elseif (strpos(strtolower($p->Name), 'bàn phím') !== false) {
            $p->ImageUrl = $imageMap['phu-kien-van-phong'];
            $p->save();
            $count++;
        }
    }
}
echo "Fixed $count products' images to use specific category images!\n";
