<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$laptops = App\Models\Product::whereHas('category', function($q) { 
    $q->where('Slug', 'laptop'); 
})->get();

$count = 0;
foreach($laptops->slice(5) as $l) { 
    $l->delete(); 
    $count++;
}
echo "Deleted $count laptops. Remaining: 5.\n";
