<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$cats = App\Models\Category::whereNull('ParentId')->with('children')->get();
foreach($cats as $c) {
    $ids = $c->children->pluck('Id')->push($c->Id)->toArray();
    $count = App\Models\Product::whereIn('CategoryId', $ids)->count();
    echo $c->Name . ': ' . $count . "\n";
}
