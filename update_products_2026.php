<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use Illuminate\Support\Str;

$updates = [
    'PC-DELL-3090' => [
        'Name' => 'PC Văn Phòng Dell OptiPlex 7020 (Core Ultra)',
        'Price' => 15500000,
        'OriginalPrice' => 16500000,
        'SKU' => 'PC-DELL-7020'
    ],
    'PC-HP-400G7' => [
        'Name' => 'PC Văn Phòng HP ProDesk 400 G9',
        'Price' => 14500000,
        'OriginalPrice' => 15000000,
        'SKU' => 'PC-HP-400G9'
    ],
    'U6-PRO' => [
        'Name' => 'Bộ Phát Wi-Fi 7 Ubiquiti UniFi U7 Pro',
        'Price' => 6200000,
        'OriginalPrice' => 6500000,
        'SKU' => 'U7-PRO'
    ],
    'INFRA-GOQQE' => [
        'Name' => 'Bộ Phát Wi-Fi 7 Ubiquiti UniFi U7 Pro',
        'Price' => 6200000,
        'OriginalPrice' => 6500000,
        'SKU' => 'INFRA-U7PRO'
    ],
    'FG-60F' => [
        'Name' => 'Firewall Fortinet FortiGate 70F',
        'Price' => 22000000,
        'OriginalPrice' => 24000000,
        'SKU' => 'FG-70F'
    ],
    'INFRA-SCZPX' => [
        'Name' => 'Tường Lửa Fortinet FortiGate 70F',
        'Price' => 22000000,
        'OriginalPrice' => 24000000,
        'SKU' => 'INFRA-FG70F'
    ],
    'LAT5440' => [
        'Name' => 'Laptop Dell Latitude 5470 (Intel Core Ultra)',
        'Price' => 28900000,
        'OriginalPrice' => 30000000,
        'SKU' => 'LAT5470'
    ],
    'R750' => [
        'Name' => 'Máy Chủ Dell PowerEdge R760',
        'Price' => 145000000,
        'OriginalPrice' => 150000000,
        'SKU' => 'R760'
    ],
    'INFRA-RCK9G' => [
        'Name' => 'Máy Chủ Vật Lý Dell PowerEdge R760',
        'Price' => 145000000,
        'OriginalPrice' => 150000000,
        'SKU' => 'INFRA-R760'
    ],
    'DS923+' => [
        'Name' => 'Thiết Bị Lưu Trữ NAS Synology DS926+',
        'Price' => 18500000,
        'OriginalPrice' => 19500000,
        'SKU' => 'DS926+'
    ],
    'INFRA-NNCBH' => [
        'Name' => 'Thiết Bị Lưu Trữ NAS Synology DS926+',
        'Price' => 18500000,
        'OriginalPrice' => 19500000,
        'SKU' => 'INFRA-DS926'
    ],
    'CB-VP01' => [
        'Price' => 95000000,
        'OriginalPrice' => 105000000
    ],
    'CB-SV02' => [
        'Price' => 185000000,
        'OriginalPrice' => 200000000
    ],
    'CB-CS03' => [
        'Price' => 55000000,
        'OriginalPrice' => 60000000
    ]
];

$count = 0;
foreach ($updates as $oldSku => $data) {
    $product = Product::where('SKU', $oldSku)->first();
    if ($product) {
        foreach ($data as $key => $value) {
            $product->{$key} = $value;
        }
        
        // Also update slug if name changed
        if (isset($data['Name'])) {
            $product->Slug = Str::slug($data['Name']);
        }

        $product->save();
        echo "Updated: " . ($data['Name'] ?? $oldSku) . "\n";
        $count++;
    } else {
        echo "Product not found: {$oldSku}\n";
    }
}

echo "Total updated products: {$count}\n";
