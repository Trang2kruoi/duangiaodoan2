<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use Illuminate\Support\Facades\DB;

// MikroTik RB4011
$p1 = Product::where('SKU', 'RB4011')->first();
if ($p1) {
    $p1->port_count = 10;
    $p1->has_poe = 0; // doesn't output POE broadly
    $p1->datasheet_url = 'https://mikrotik.com/download/share/rb4011.pdf';
    $p1->save();
}

// Fortigate 60F
$p2 = Product::where('SKU', 'FG-60F')->first();
if ($p2) {
    $p2->port_count = 10;
    $p2->has_poe = 0;
    $p2->datasheet_url = 'https://www.fortinet.com/content/dam/fortinet/assets/data-sheets/fortigate-fortiwifi-60f-series.pdf';
    $p2->save();
}

// Cisco 2960X
$p3 = Product::where('SKU', 'WS-C2960X-24')->first();
if ($p3) {
    $p3->port_count = 24;
    $p3->has_poe = 1; // Assuming PoE model for demo
    $p3->datasheet_url = 'https://www.cisco.com/c/en/us/products/collateral/switches/catalyst-2960-x-series-switches/datasheet_c78-728232.pdf';
    $p3->save();
}

// Ubiquiti U6 Pro
$p4 = Product::where('SKU', 'U6-PRO')->first();
if ($p4) {
    $p4->has_poe = 1; // Supports PoE input
    $p4->datasheet_url = 'https://dl.ui.com/ds/u6-pro_ds.pdf';
    $p4->save();
}

// Ensure Juniper, HPE, Aruba, Fortinet are in Brands
$brands = [
    ['Name' => 'Juniper', 'Description' => 'Juniper Networks'],
    ['Name' => 'HPE', 'Description' => 'Hewlett Packard Enterprise'],
    ['Name' => 'Aruba', 'Description' => 'Aruba Networks'],
];

foreach ($brands as $b) {
    if (!DB::table('Brands')->where('Name', $b['Name'])->exists()) {
        DB::table('Brands')->insert($b);
    }
}

echo "Successfully updated B2B fields for products and added new brands!\n";
