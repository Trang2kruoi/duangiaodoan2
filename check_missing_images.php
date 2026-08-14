<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$missing = [];

foreach (App\Models\Product::all() as $p) {
    if (!file_exists(public_path($p->ImageUrl))) {
        $missing[] = "Product {$p->Id}: " . $p->ImageUrl;
    }
}

foreach (App\Models\Article::all() as $a) {
    if (!str_starts_with($a->ImageUrl, 'http') && !file_exists(public_path($a->ImageUrl))) {
        $missing[] = "Article {$a->Id}: " . $a->ImageUrl;
    }
}

if (empty($missing)) {
    echo "NO MISSING IMAGES FOUND!\n";
} else {
    echo "MISSING IMAGES:\n";
    print_r($missing);
}
