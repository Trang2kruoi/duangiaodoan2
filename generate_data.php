<?php
$files = scandir(__DIR__ . '/public/images/products');
$cats = [
    'Switch' => ['kw' => 'switch', 'id' => 6, 'brand' => 3, 'max' => 10],
    'Router' => ['kw' => 'router', 'id' => 7, 'brand' => 3, 'max' => 10],
    'WiFi' => ['kw' => 'wifi', 'id' => 8, 'brand' => 3, 'max' => 10],
    'Firewall' => ['kw' => 'firewall', 'id' => 9, 'brand' => 2, 'max' => 10],
    'Module' => ['kw' => 'module', 'id' => 10, 'brand' => 3, 'max' => 10],
    'Server' => ['kw' => 'server', 'id' => 2, 'brand' => 4, 'max' => 10],
    'PC' => ['kw' => 'pc', 'id' => 11, 'brand' => 4, 'max' => 5],
    'Keyboard' => ['kw' => 'ban-phim', 'id' => 12, 'brand' => 14, 'max' => 5],
    'Camera' => ['kw' => 'camera', 'id' => 13, 'brand' => 12, 'max' => 5]
];

$counts = array_fill_keys(array_keys($cats), 0);
$out = [];

// Try to use the best images (e.g. prioritize PNGs without _burned if possible, or whatever)
foreach($files as $f) {
    if(strpos($f, '.jpg')===false && strpos($f, '.png')===false) continue;
    
    foreach($cats as $catName => $c) {
        if($counts[$catName] < $c['max'] && strpos($f, $c['kw']) !== false) {
            $name = ucwords(str_replace('-', ' ', explode('.', str_replace('_burned', '', $f))[0]));
            // Clean up name
            $name = str_replace('Prod ', '', $name);
            
            $out[] = ['Name' => $name, 'Cat' => $c['id'], 'Brand' => $c['brand'], 'Img' => 'images/products/'.$f];
            $counts[$catName]++;
            break;
        }
    }
}
file_put_contents('generated_products.json', json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Done! Counts:\n";
print_r($counts);
