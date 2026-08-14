<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$products = Product::all();
$count = 0;

foreach ($products as $product) {
    if (strpos($product->Specifications, '<table') !== false) {
        $html = $product->Specifications;
        $text = "";
        preg_match_all('/<tr[^>]*>.*?<th[^>]*>(.*?)<\/th>.*?<td[^>]*>(.*?)<\/td>.*?<\/tr>/is', $html, $matches, PREG_SET_ORDER);
        foreach ($matches as $match) {
            $label = strip_tags(trim($match[1]));
            $value = strip_tags(trim($match[2]));
            $text .= $label . ": " . $value . "\n";
        }
        if (!empty($text)) {
            $product->Specifications = trim($text);
            $product->save();
            $count++;
        }
    }
}
echo "Cleaned specs for $count products.\n";
