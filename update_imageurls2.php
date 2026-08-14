<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$updates = [
    'Dell OptiPlex' => 'images/products/real_dell_optiplex.png',
    'HP ProDesk' => 'images/products/real_hp_prodesk.png',
    'Logitech MX' => 'images/products/real_logitech_mx.png',
    'Sony MDR' => 'images/products/real_sony_headphones.png',
    'chuột không dây' => 'images/products/real_fuhlen_kb.png',
];

foreach ($updates as $nameMatch => $img) {
    $products = App\Models\Product::where('Name', 'LIKE', '%' . $nameMatch . '%')->get();
    foreach($products as $p) {
        $p->ImageUrl = $img;
        $p->save();
        echo "Updated '{$p->Name}' with image $img\n";
    }
}
echo "Done!\n";
