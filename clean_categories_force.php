<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;
use App\Models\Product;

$desired = [
    'Switch' => ['switch', 'switch chia mạng'],
    'Wi-Fi Access Point' => ['wifi-access-point', 'thiết bị phát wi-fi', 'thiet bi phat wifi', 'wifi access point'],
    'Router' => ['router', 'router định tuyến'],
    'Firewall' => ['firewall', 'tường lửa (firewall)'],
    'Module Quang' => ['module-quang', 'module quang', 'module quang & phụ kiện', 'phu kien mang'],
    'Thiết bị văn phòng' => ['thiết bị văn phòng', 'thiet-bi-van-phong', 'máy chủ & lưu trữ', 'may chu server', 'thiet bi luu tru', 'laptop doanh nghiệp', 'laptop', 'pc đồng bộ & máy trạm', 'pc workstation', 'phụ kiện văn phòng', 'phu kien it', 'an ninh & máy chấm công', 'camera', 'may-chu-luu-tru', 'laptop-doanh-nghiep', 'pc-dong-bo-may-tram', 'phu-kien-van-phong', 'an-ninh-may-cham-cong']
];

$validIds = [5]; // Keep combo

foreach ($desired as $finalName => $aliases) {
    // Check if final category exists
    $finalCat = Category::where('Name', $finalName)->first();
    if (!$finalCat) {
        $finalCat = Category::create([
            'Name' => $finalName,
            'Slug' => \Illuminate\Support\Str::slug($finalName),
            'Description' => ''
        ]);
        // re-fetch to get id
        $finalCat = Category::where('Name', $finalName)->first();
    }
    
    $finalId = $finalCat->Id ?? $finalCat->id;
    $validIds[] = $finalId;
    
    // Find aliases and move products
    foreach ($aliases as $alias) {
        $aliasCats = Category::where('Slug', \Illuminate\Support\Str::slug($alias))
                             ->orWhere('Name', 'LIKE', $alias)
                             ->get();
                             
        foreach ($aliasCats as $ac) {
            $acId = $ac->Id ?? $ac->id;
            if ($acId != $finalId && $acId != 5) {
                Product::where('CategoryId', $acId)->update(['CategoryId' => $finalId]);
                $ac->delete();
                echo "Merged " . $ac->Name . " into " . $finalName . "\n";
            }
        }
    }
}

// Clean up any remaining empty categories that are not in validIds
$remainingCats = Category::whereNotIn('Id', $validIds)->get();
foreach ($remainingCats as $rc) {
    $rcId = $rc->Id ?? $rc->id;
    // Move stray products to Thiết bị văn phòng (id = the last finalId created)
    Product::where('CategoryId', $rcId)->update(['CategoryId' => $finalId]);
    $rc->delete();
    echo "Deleted stray category: " . $rc->Name . "\n";
}

echo "Database categories cleaned and matched strictly to user request!\n";
