<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$cats = App\Models\Category::all();
foreach($cats as $c) {
    $count = App\Models\Product::where('CategoryId', $c->Id)->count();
    echo "Category: " . $c->Name . " - " . $count . " products\n";
}
