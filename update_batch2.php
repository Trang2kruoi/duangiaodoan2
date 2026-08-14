<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$updates = [
    'LAT7440-I7' => 'prod_dell_lat7440',
    '6D86B5CA' => 'prod_dell_lat3420',
    '08548766' => 'prod_dell_lat5430',
    '0F2CE276' => 'prod_dell_lat7330',
    'DF1B3160' => 'prod_hp_probook440',
    'C1AA4941' => 'prod_hp_elitebook840',
    '3A97A46D' => 'prod_lenovo_e14',
    'AE50E270' => 'prod_lenovo_t14',
    '8DBE02F8' => 'prod_dell_vostro3510',
    '687D3187' => 'prod_hp_zbook',
    'CF831484' => 'prod_dell_xps15',
    '544F3731' => 'prod_hp_elitedesk',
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
echo "Done DB update batch 2!\n";
