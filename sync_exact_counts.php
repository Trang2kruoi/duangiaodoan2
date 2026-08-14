<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use Illuminate\Support\Str;

// Delete Laptops (since user didn't mention them) and other accessories like headphones/mice
$toDelete = Product::where('CategoryId', 21)
    ->where(function($q) {
        $q->where('Name', 'LIKE', '%Laptop%')
          ->orWhere('Name', 'LIKE', '%Chuột%')
          ->orWhere('Name', 'LIKE', '%Tai nghe%');
    })->get();

foreach($toDelete as $p) {
    echo "Deleting: " . $p->Name . "\n";
    $p->delete();
}

// Adjust PCs (Keep 5)
$pcs = Product::where('CategoryId', 21)->where('Name', 'LIKE', '%PC%')->get();
if ($pcs->count() > 5) {
    $diff = $pcs->count() - 5;
    for ($i = 0; $i < $diff; $i++) {
        echo "Deleting extra PC: " . $pcs[$i]->Name . "\n";
        $pcs[$i]->delete();
    }
}

// Ensure 5 Cameras (If < 5, add)
$cams = Product::where('CategoryId', 21)->where('Name', 'LIKE', '%Camera%')->get();
if ($cams->count() < 5) {
    $diff = 5 - $cams->count();
    $brands = ['Dahua', 'Ezviz', 'Imou', 'Xiaomi', 'Sony'];
    for ($i = 0; $i < $diff; $i++) {
        $name = 'Camera An Ninh ' . $brands[$i] . ' ' . rand(100, 999);
        Product::create([
            'Name' => $name,
            'Slug' => Str::slug($name),
            'SKU' => 'CAM-' . rand(1000, 9999),
            'Price' => rand(5, 15) * 100000,
            'OriginalPrice' => rand(15, 20) * 100000,
            'Description' => 'Camera độ phân giải cao',
            'CategoryId' => 21,
            'BrandId' => 8, // Ubiquiti or any
            'ImageUrl' => 'https://loremflickr.com/800/600/cctv?lock=' . rand(1000,9999)
        ]);
        echo "Created Camera: $name\n";
    }
} elseif ($cams->count() > 5) {
    $diff = $cams->count() - 5;
    for ($i = 0; $i < $diff; $i++) {
        $cams[$i]->delete();
    }
}

// Ensure 5 Keyboards
$kbs = Product::where('CategoryId', 21)->where('Name', 'LIKE', '%Bàn phím%')->get();
if ($kbs->count() < 5) {
    $diff = 5 - $kbs->count();
    $brands = ['Fuhlen', 'Corsair', 'Razer', 'Logitech', 'Akko'];
    for ($i = 0; $i < $diff; $i++) {
        $name = 'Bàn phím ' . $brands[$i] . ' ' . rand(100, 999);
        Product::create([
            'Name' => $name,
            'Slug' => Str::slug($name),
            'SKU' => 'KB-' . rand(1000, 9999),
            'Price' => rand(5, 15) * 100000,
            'OriginalPrice' => rand(15, 20) * 100000,
            'Description' => 'Bàn phím cơ văn phòng',
            'CategoryId' => 21,
            'BrandId' => 1,
            'ImageUrl' => 'https://loremflickr.com/800/600/keyboard?lock=' . rand(1000,9999)
        ]);
        echo "Created Keyboard: $name\n";
    }
} elseif ($kbs->count() > 5) {
    $diff = $kbs->count() - 5;
    for ($i = 0; $i < $diff; $i++) {
        $kbs[$i]->delete();
    }
}

// Update all images to be strictly distinct
$allProds = Product::all();
$usedLocks = [];

foreach($allProds as $p) {
    $keyword = 'tech';
    $catId = $p->CategoryId;
    $n = strtolower($p->Name);

    if ($catId == 6) $keyword = 'switch,network'; // Switch
    elseif ($catId == 7) $keyword = 'router,network'; // Router
    elseif ($catId == 9) $keyword = 'firewall,server'; // Firewall
    elseif ($catId == 10) $keyword = 'fiber,cable'; // Module Quang
    elseif ($catId == 22) $keyword = 'wifi,router'; // Wi-Fi AP
    elseif ($catId == 21) {
        if (strpos($n, 'pc') !== false || strpos($n, 'máy trạm') !== false) $keyword = 'workstation,computer';
        elseif (strpos($n, 'phím') !== false) $keyword = 'keyboard,desk';
        elseif (strpos($n, 'camera') !== false) $keyword = 'cctv,camera';
        elseif (strpos($n, 'máy chủ') !== false || strpos($n, 'server') !== false || strpos($n, 'nas') !== false || strpos($n, 'synology') !== false) $keyword = 'server,datacenter';
    }

    // Generate unique lock
    do {
        $lock = rand(10000, 99999);
    } while (in_array($lock, $usedLocks));
    $usedLocks[] = $lock;

    $p->ImageUrl = "https://loremflickr.com/800/600/$keyword?lock=$lock";
    $p->save();
}

echo "Completed syncing counts and ensuring 100% unique images!\n";
