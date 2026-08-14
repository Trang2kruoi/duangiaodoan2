<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$products = Product::all();
$updated = 0;

$categoryImages = [
    1 => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=600&auto=format&fit=crop', // Networking
    2 => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=600&auto=format&fit=crop', // Server
    3 => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?q=80&w=600&auto=format&fit=crop', // Laptop
    4 => 'https://images.unsplash.com/photo-1528458909336-e7a0adfed0a5?q=80&w=600&auto=format&fit=crop', // Accessories
    5 => 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?q=80&w=600&auto=format&fit=crop', // Combos
];

foreach ($products as $p) {
    $url = $p->ImageUrl ?? '';
    
    // Check if it's empty, a placeholder, or a non-existent local file
    $needsUpdate = false;
    
    if (empty($url)) {
        $needsUpdate = true;
    } elseif (str_contains($url, 'placehold.co') || str_contains($url, 'via.placeholder.com') || str_contains($url, 'dummyimage')) {
        $needsUpdate = true;
    } elseif (!str_starts_with($url, 'http')) {
        $path = public_path(ltrim($url, '/'));
        if (!file_exists($path)) {
            $needsUpdate = true;
        }
    }
    
    if ($needsUpdate) {
        $p->ImageUrl = $categoryImages[$p->CategoryId] ?? 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=600&auto=format&fit=crop';
        $p->save();
        $updated++;
    }
}

echo "Replaced missing/invalid images for $updated products.\n";
