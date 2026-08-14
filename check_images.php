<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$products = App\Models\Product::take(15)->get();
foreach($products as $p) {
    echo $p->Name . " -> " . $p->ImageUrl . "\n";
}
