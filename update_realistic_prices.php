<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$products = Product::all();
$count = 0;

foreach ($products as $p) {
    $name = strtolower($p->Name);
    $price = 0;
    
    // Server & Storage
    if (strpos($name, 'máy chủ hpe') !== false || strpos($name, 'server hpe') !== false || strpos($name, 'dl380') !== false) {
        $price = 107290000;
    } elseif (strpos($name, 'server dell') !== false || strpos($name, 'máy chủ dell') !== false || strpos($name, 'poweredge') !== false) {
        $price = 85500000;
    } elseif (strpos($name, 'server') !== false || strpos($name, 'máy chủ') !== false) {
        $price = 75000000;
    } elseif (strpos($name, 'nas') !== false || strpos($name, 'synology') !== false) {
        $price = 16500000;
    } 
    // Networking
    elseif (strpos($name, 'cisco catalyst 2960') !== false || strpos($name, 'catalyst 2960') !== false) {
        $price = 18500000;
    } elseif (strpos($name, 'cisco catalyst 9200') !== false || strpos($name, 'catalyst 9200') !== false) {
        $price = 32000000;
    } elseif (strpos($name, 'cisco') !== false && strpos($name, 'switch') !== false) {
        $price = 25000000;
    } elseif (strpos($name, 'fortinet') !== false || strpos($name, 'firewall') !== false || strpos($name, 'fortigate') !== false) {
        $price = 32500000;
    } elseif (strpos($name, 'router') !== false || strpos($name, 'mikrotik') !== false || strpos($name, 'định tuyến') !== false) {
        $price = 4500000;
    } elseif (strpos($name, 'aruba') !== false || strpos($name, 'unifi') !== false || strpos($name, 'wifi') !== false || strpos($name, 'wi-fi') !== false || strpos($name, 'access point') !== false) {
        $price = 6800000;
    }
    // UPS
    elseif (strpos($name, 'ups apc 2200') !== false || strpos($name, '2200va') !== false) {
        $price = 22500000;
    } elseif (strpos($name, 'ups apc 3000') !== false || strpos($name, '3000va') !== false) {
        $price = 31000000;
    } elseif (strpos($name, 'ups') !== false || strpos($name, 'bộ lưu điện') !== false) {
        $price = 8500000;
    }
    // Camera
    elseif (strpos($name, 'camera') !== false && strpos($name, 'dahua') !== false) {
        $price = 3200000;
    } elseif (strpos($name, 'camera') !== false && strpos($name, 'hikvision') !== false) {
        $price = 2800000;
    } elseif (strpos($name, 'camera') !== false) {
        $price = 2500000;
    }
    // Keyboards & Peripherals
    elseif (strpos($name, 'akko 3098b') !== false) {
        $price = 1850000;
    } elseif (strpos($name, 'mx mechanical') !== false) {
        $price = 3790000;
    } elseif (strpos($name, 'keychron q1') !== false) {
        $price = 4200000;
    } elseif (strpos($name, 'keychron') !== false) {
        $price = 2500000;
    } elseif (strpos($name, 'bàn phím') !== false || strpos($name, 'ban phim') !== false) {
        $price = 1500000;
    } 
    // Laptops
    elseif (strpos($name, 'laptop') !== false || strpos($name, 'thinkpad') !== false || strpos($name, 'dell xps') !== false) {
        $price = 35000000;
    }
    // Combo / Giải pháp
    elseif (strpos($name, 'combo') !== false || strpos($name, 'giải pháp') !== false) {
        // Combo prices are usually custom or very high
        // The UI handles CategoryId 5 (combo) as "Liên hệ báo giá" so we can leave price = 0 or set it high
        $price = 150000000;
    } 
    // Generic fallback
    else {
        // Consistent pseudo-random price between 2M and 20M based on ID
        $price = 2000000 + (($p->Id * 12345) % 18000000);
        // Round to nearest 100k
        $price = round($price / 100000) * 100000;
    }

    // Generate Original Price with 5% - 20% discount
    // Some products (like expensive servers) might not have discount to look professional
    if ($price > 50000000) {
        $discountPercent = (($p->Id % 5) + 2) / 100; // Only 2% - 7% discount
    } else {
        $discountPercent = (($p->Id % 15) + 5) / 100; // 5% - 20% discount
    }
    
    $p->Price = $price;
    
    // 30% of items are not on sale (OriginalPrice = Price)
    if ($p->Id % 3 == 0) {
        $p->OriginalPrice = $price;
        $p->IsSale = false;
    } else {
        $p->OriginalPrice = round($price * (1 + $discountPercent) / 10000) * 10000;
        $p->IsSale = true;
    }

    $p->save();
    $count++;
}

echo "Successfully updated realistic market prices for $count products.\n";
