<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use App\Models\Article;
use Illuminate\Support\Str;

$categories = [
    1 => ['name' => 'Điện thoại thông minh', 'keywords' => 'smartphone'],
    2 => ['name' => 'Laptop doanh nhân', 'keywords' => 'laptop'],
    3 => ['name' => 'Linh kiện PC', 'keywords' => 'cpu,motherboard,gpu'],
    4 => ['name' => 'Phụ kiện công nghệ', 'keywords' => 'headphones,mouse,keyboard'],
    5 => ['name' => 'Máy in văn phòng', 'keywords' => 'printer,scanner']
];

$context = stream_context_create([
    'http' => ['header' => "User-Agent: Mozilla/5.0\r\n"],
    'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]
]);

$brandIds = [1, 2, 3, 4, 5, 6];

// Generate Products
foreach ($categories as $catId => $data) {
    echo "Generating products for Category $catId...\n";
    for ($i = 1; $i <= 15; $i++) {
        $productName = $data['name'] . ' Pro Max V' . $i . '-' . rand(100, 999);
        $slug = Str::slug($productName);
        $sku = strtoupper(substr($data['keywords'], 0, 3)) . '-' . $i . rand(1000, 9999);
        $price = rand(10, 500) * 100000;
        
        $imageName = 'cat_'.$catId.'_prod_'.$i.'.jpg';
        $imagePath = __DIR__ . '/public/images/products/' . $imageName;
        
        if (!file_exists($imagePath)) {
            // Download unique image
            $url = "https://loremflickr.com/600/600/" . $data['keywords'] . "?lock=" . ($catId * 100 + $i);
            $content = @file_get_contents($url, false, $context);
            if ($content) {
                file_put_contents($imagePath, $content);
            } else {
                copy(__DIR__ . '/public/images/products/airpods.jpg', $imagePath);
            }
        }

        Product::create([
            'Name' => $productName,
            'Slug' => $slug,
            'SKU' => $sku,
            'Price' => $price,
            'OriginalPrice' => $price * 1.2,
            'Description' => 'Sản phẩm ' . $productName . ' thế hệ mới, tích hợp công nghệ tiên tiến nhất.',
            'Specifications' => "Bảo hành: 12 tháng\nThương hiệu: Chính hãng",
            'ImageUrl' => 'images/products/' . $imageName,
            'IsFeatured' => ($i <= 2),
            'IsSale' => ($i % 3 == 0),
            'IsBestSeller' => ($i % 4 == 0),
            'Stock' => rand(10, 100),
            'CategoryId' => $catId,
            'BrandId' => $brandIds[array_rand($brandIds)]
        ]);
        echo "Created product $i/15 for Category $catId\n";
    }
}

// Generate Articles
echo "Generating articles...\n";
for ($i = 1; $i <= 7; $i++) {
    $title = "Tin tức công nghệ nổi bật phần " . $i . ": Cập nhật xu hướng mới nhất " . rand(2025, 2030);
    $slug = Str::slug($title);
    
    $imageName = 'article_extra_'.$i.'.jpg';
    $imagePath = __DIR__ . '/public/images/articles/' . $imageName;
    
    if (!file_exists(__DIR__ . '/public/images/articles')) {
        mkdir(__DIR__ . '/public/images/articles', 0777, true);
    }
    
    if (!file_exists($imagePath)) {
        $url = "https://loremflickr.com/800/400/technology,news?lock=" . (1000 + $i);
        $content = @file_get_contents($url, false, $context);
        if ($content) {
            file_put_contents($imagePath, $content);
        } else {
            // fallback
            @copy(__DIR__ . '/public/images/products/airpods.jpg', $imagePath);
        }
    }

    Article::create([
        'Title' => $title,
        'Slug' => $slug,
        'Summary' => 'Những đột phá mới về công nghệ đã và đang làm thay đổi thế giới. Xem ngay chi tiết để không bỏ lỡ xu hướng.',
        'Content' => '<p>Trong bối cảnh công nghệ phát triển vượt bậc, chúng ta liên tục đón nhận những sản phẩm mới.</p><p>Bài viết này phân tích sâu sắc về cách thức công nghệ đang tối ưu hoá đời sống của chúng ta...</p>',
        'ImageUrl' => 'images/articles/' . $imageName,
        'CreatedDate' => now()->subDays(rand(1, 30))
    ]);
    echo "Created article $i/7\n";
}

echo "Done generating extra data!\n";
