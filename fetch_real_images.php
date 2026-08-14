<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

function fetchImageUrls($query) {
    $url = "https://duckduckgo.com/?q=" . urlencode($query) . "&t=h_&iax=images&ia=images";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/114.0.0.0');
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $html = curl_exec($ch);
    
    if (preg_match('/vqd=([\'"]?)(.*?)\1/', $html, $matches)) {
        $vqd = $matches[2];
        $apiUrl = "https://duckduckgo.com/i.js?q=" . urlencode($query) . "&o=json&vqd=" . urlencode($vqd);
        
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        $json = curl_exec($ch);
        curl_close($ch);
        
        $data = json_decode($json, true);
        if (isset($data['results'])) {
            return array_column($data['results'], 'image');
        }
    }
    curl_close($ch);
    return [];
}

$products = Product::all();
$total = count($products);
$count = 1;

foreach ($products as $product) {
    echo "[$count/$total] Fetching real image for: " . $product->Name . "...\n";
    
    $searchQuery = $product->Name;
    if ($product->CategoryId == 4) $searchQuery .= " tai nghe chuột bàn phím";
    if ($product->CategoryId == 5) $searchQuery .= " pc component";
    if ($product->CategoryId == 6) $searchQuery .= " printer";
    
    $urls = fetchImageUrls($searchQuery);
    
    $success = false;
    foreach ($urls as $imgUrl) {
        // Try to download
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $imgUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/114.0.0.0');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $imgData = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode == 200 && $imgData) {
            // Validate if it's an image
            $imageInfo = @getimagesizefromstring($imgData);
            if ($imageInfo !== false) {
                // Save it
                $slug = $product->Slug;
                $ext = 'jpg';
                if ($imageInfo['mime'] == 'image/png') $ext = 'png';
                if ($imageInfo['mime'] == 'image/webp') $ext = 'webp';
                
                $fileName = $slug . '.' . $ext;
                $filePath = __DIR__ . '/public/images/products/' . $fileName;
                
                file_put_contents($filePath, $imgData);
                
                $product->ImageUrl = 'images/products/' . $fileName;
                $product->save();
                
                echo " -> Success: Downloaded from " . substr($imgUrl, 0, 50) . "...\n";
                $success = true;
                break; // move to next product
            }
        }
    }
    
    if (!$success) {
        echo " -> Failed to download any valid real image for this product.\n";
    }
    
    // Sleep to avoid DDG rate limits
    usleep(500000); // 0.5s
    $count++;
}

echo "FINISHED ALL PRODUCTS!\n";
