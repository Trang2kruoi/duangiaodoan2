<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;
use App\Models\Product;

// 1. Rename existing categories back to English/Short format as requested
$cats = Category::all();
foreach($cats as $c) {
    if($c->Slug == 'switch') { $c->Name = 'Switch'; }
    elseif($c->Slug == 'router') { $c->Name = 'Router'; }
    elseif($c->Slug == 'wifi-access-point') { $c->Name = 'Wi-Fi Access Point'; }
    elseif($c->Slug == 'firewall') { $c->Name = 'Firewall'; }
    elseif($c->Slug == 'module-quang') { $c->Name = 'Module Quang'; }
    $c->save();
}

// 2. Create or find "Thiết bị văn phòng" category
$officeCat = Category::firstOrCreate(
    ['Slug' => 'thiet-bi-van-phong'],
    ['Name' => 'Thiết bị văn phòng', 'Description' => 'Các thiết bị IT và phụ kiện văn phòng']
);

// 3. Merge Laptops, PCs, Accessories, Cameras into "Thiết bị văn phòng"
$mergeSlugs = [
    'laptop-doanh-nghiep',
    'pc-dong-bo-may-tram',
    'phu-kien-van-phong',
    'an-ninh-may-cham-cong'
];

$officeCatId = $officeCat->Id ?? $officeCat->id;

foreach($mergeSlugs as $slug) {
    $catToMerge = Category::where('Slug', $slug)->first();
    if($catToMerge) {
        Product::where('CategoryId', $catToMerge->Id ?? $catToMerge->id)->update(['CategoryId' => $officeCatId]);
        $catToMerge->delete();
        echo "Merged $slug into thiet-bi-van-phong and deleted it.\n";
    }
}

echo "Successfully updated categories to match the user's specific short list!\n";
