<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$updates = [
    'WS-C3850-24S-S' => 'prod_cisco_3850',
    'WS-C2960X-48LPS-L' => 'prod_cisco_2960x',
    'CBS250-24P-4G' => 'prod_cisco_cbs250',
    'FG-60F' => 'prod_fortigate_60f',
    'FG-100F' => 'prod_fortigate_100f',
    'TZ400' => 'prod_sonicwall_tz400',
    'CCR1009' => 'prod_mikrotik_ccr1009',
    'RB4011' => 'prod_mikrotik_rb4011',
    'AP-515' => 'prod_aruba_ap515',
    'U6-PRO' => 'prod_unifi_u6pro',
    'RG-AP820' => 'prod_ruijie_ap820',
    'R750' => 'prod_dell_r750',
    'DS923+' => 'prod_synology_ds923',
];

$brainDir = 'C:\Users\Lenovo\.gemini\antigravity-ide\brain\bf3a4c5b-c751-4478-8b6c-3ece8f7dbc84\\';
$publicDir = __DIR__ . '/public/images/products/';

foreach ($updates as $sku => $basename) {
    // find the file in brain dir matching $basename_*.png
    $files = glob($brainDir . $basename . '_*.png');
    if (!empty($files)) {
        $source = $files[0];
        $destName = $basename . '.png';
        $dest = $publicDir . $destName;
        copy($source, $dest);
        
        // update DB
        $p = App\Models\Product::where('SKU', $sku)->first();
        if ($p) {
            $p->ImageUrl = 'images/products/' . $destName;
            $p->save();
            echo "Updated $sku with image images/products/$destName\n";
        }
    }
}
echo "Done DB update!\n";
