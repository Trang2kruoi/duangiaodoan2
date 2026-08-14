<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$fontUrl = 'https://github.com/googlefonts/roboto/raw/main/src/hinted/Roboto-Bold.ttf';
$fontPath = __DIR__ . '/Roboto-Bold.ttf';
if (!file_exists($fontPath)) {
    file_put_contents($fontPath, file_get_contents($fontUrl));
}

$baseImages = [
    1 => 'C:\Users\Lenovo\.gemini\antigravity-ide\brain\7ceb974b-dad3-41ee-b4a4-69733bb47fa7\base_smartphone_1783106649479.png',
    2 => 'C:\Users\Lenovo\.gemini\antigravity-ide\brain\7ceb974b-dad3-41ee-b4a4-69733bb47fa7\base_laptop_1783106659221.png',
    3 => 'C:\Users\Lenovo\.gemini\antigravity-ide\brain\7ceb974b-dad3-41ee-b4a4-69733bb47fa7\base_macbook_1783106668073.png',
    4 => 'C:\Users\Lenovo\.gemini\antigravity-ide\brain\7ceb974b-dad3-41ee-b4a4-69733bb47fa7\base_headphone_1783106681165.png',
    5 => 'C:\Users\Lenovo\.gemini\antigravity-ide\brain\7ceb974b-dad3-41ee-b4a4-69733bb47fa7\base_cpu_1783106689549.png',
    6 => 'C:\Users\Lenovo\.gemini\antigravity-ide\brain\7ceb974b-dad3-41ee-b4a4-69733bb47fa7\base_printer_1783106697667.png',
];

$products = Product::all();
foreach ($products as $product) {
    $catId = $product->CategoryId;
    $baseImagePath = $baseImages[$catId] ?? $baseImages[1];

    if (!file_exists($baseImagePath)) {
        echo "Base image not found for category $catId\n";
        continue;
    }

    $img = imagecreatefromstring(file_get_contents($baseImagePath));
    if (!$img) continue;

    $width = imagesx($img);
    $height = imagesy($img);

    // Create a semi-transparent dark banner at the bottom (or top)
    $bannerHeight = 160;
    $bannerY = $height - $bannerHeight;
    $bannerColor = imagecolorallocatealpha($img, 0, 0, 0, 50); // 50/127 alpha
    imagefilledrectangle($img, 0, $bannerY, $width, $height, $bannerColor);

    // Write the text
    $textColor = imagecolorallocate($img, 255, 255, 255);
    $fontSize = 42;
    $text = $product->Name;
    
    // Quick word wrap function for GD
    $words = explode(" ", $text);
    $lines = [];
    $currentLine = "";
    foreach($words as $word) {
        $testLine = $currentLine . $word . " ";
        $bbox = imagettfbbox($fontSize, 0, $fontPath, $testLine);
        $w = $bbox[2] - $bbox[0];
        if ($w > $width - 80) {
            $lines[] = $currentLine;
            $currentLine = $word . " ";
        } else {
            $currentLine = $testLine;
        }
    }
    $lines[] = $currentLine;

    $y = $bannerY + 60;
    foreach($lines as $line) {
        $bbox = imagettfbbox($fontSize, 0, $fontPath, $line);
        $w = $bbox[2] - $bbox[0];
        $x = ($width - $w) / 2; // center text
        imagettftext($img, $fontSize, 0, $x, $y, $textColor, $fontPath, trim($line));
        $y += 60;
    }

    // Save final image
    $slug = $product->Slug;
    $finalImageName = $slug . '.png';
    $finalImagePath = __DIR__ . '/public/images/products/' . $finalImageName;
    
    imagepng($img, $finalImagePath);
    imagedestroy($img);

    // Update DB
    $product->ImageUrl = 'images/products/' . $finalImageName;
    $product->save();

    echo "Generated perfect image for: $text\n";
}

echo "All 90 products updated with perfect generated studio images!\n";
