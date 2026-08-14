<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$updates = [
    'PC-DELL-3090' => 'images/products/real_dell_optiplex.png',
    'PC-HP-400G7' => 'images/products/real_hp_prodesk.png',
    'KB-LOGI-MX' => 'images/products/real_logitech_mx.png',
    'KB-FUH-A120' => 'images/products/real_fuhlen_kb.png',
    'HP-SONY-ZX110' => 'images/products/real_sony_headphones.png',
];

foreach ($updates as $sku => $img) {
    $p = App\Models\Product::where('SKU', $sku)->first();
    if ($p) {
        $p->ImageUrl = $img;
        $p->save();
        echo "Updated $sku with image $img\n";
    }
}
echo "Done!\n";
