<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use App\Models\Article;
use App\Models\OrderDetail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

// 1. Delete generated data (keep original 7 products and 2 articles)
OrderDetail::where('ProductId', '>', 7)->delete();
Product::where('Id', '>', 7)->delete();
Article::where('Id', '>', 2)->delete();

$context = stream_context_create([
    'http' => ['header' => "User-Agent: Mozilla/5.0\r\n"],
    'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]
]);

if (!file_exists(__DIR__ . '/public/images/products')) {
    mkdir(__DIR__ . '/public/images/products', 0777, true);
}

// 2. Define the exact products
$productsData = [
    // CAT 1: Điện thoại
    1 => [
        ['name' => 'iPhone 15 Pro Max 1TB', 'keyword' => 'iphone,15,promax'],
        ['name' => 'iPhone 15 Pro 512GB', 'keyword' => 'iphone,15,pro'],
        ['name' => 'iPhone 15 Plus 256GB', 'keyword' => 'iphone,15'],
        ['name' => 'iPhone 14 Pro Max 256GB', 'keyword' => 'iphone,14,promax'],
        ['name' => 'iPhone 13 128GB', 'keyword' => 'iphone,13'],
        ['name' => 'Samsung Galaxy S24 Ultra 5G', 'keyword' => 'samsung,galaxy,s24'],
        ['name' => 'Samsung Galaxy S24 Plus', 'keyword' => 'samsung,smartphone'],
        ['name' => 'Samsung Galaxy S23 Ultra', 'keyword' => 'samsung,s23'],
        ['name' => 'Samsung Galaxy Z Fold5', 'keyword' => 'samsung,foldable'],
        ['name' => 'Samsung Galaxy Z Flip5', 'keyword' => 'samsung,flip'],
        ['name' => 'Xiaomi 14 Pro', 'keyword' => 'xiaomi,smartphone'],
        ['name' => 'Xiaomi 13T Pro', 'keyword' => 'xiaomi,phone'],
        ['name' => 'Oppo Find N3 Fold', 'keyword' => 'oppo,smartphone'],
        ['name' => 'Oppo Reno10 Pro+', 'keyword' => 'oppo,phone'],
        ['name' => 'Vivo X100 Pro', 'keyword' => 'vivo,smartphone'],
    ],
    // CAT 2: Laptop
    2 => [
        ['name' => 'ASUS ROG Strix Scar 18', 'keyword' => 'asus,rog,laptop'],
        ['name' => 'ASUS Zephyrus G14', 'keyword' => 'asus,laptop,gaming'],
        ['name' => 'ASUS TUF Gaming A15', 'keyword' => 'asus,tuf,laptop'],
        ['name' => 'Lenovo Legion 5 Pro', 'keyword' => 'lenovo,legion,laptop'],
        ['name' => 'Lenovo ThinkPad X1 Carbon Gen 11', 'keyword' => 'lenovo,thinkpad'],
        ['name' => 'Lenovo IdeaPad Slim 5', 'keyword' => 'lenovo,ideapad'],
        ['name' => 'Dell XPS 15 9530', 'keyword' => 'dell,xps,laptop'],
        ['name' => 'Dell XPS 13 Plus', 'keyword' => 'dell,laptop'],
        ['name' => 'Dell Inspiron 14', 'keyword' => 'dell,inspiron'],
        ['name' => 'HP Spectre x360', 'keyword' => 'hp,spectre'],
        ['name' => 'HP Envy 13', 'keyword' => 'hp,envy'],
        ['name' => 'HP Pavilion 15', 'keyword' => 'hp,pavilion'],
        ['name' => 'Acer Predator Helios 300', 'keyword' => 'acer,predator'],
        ['name' => 'Acer Nitro 5', 'keyword' => 'acer,nitro'],
        ['name' => 'MSI Pulse GL66', 'keyword' => 'msi,laptop,gaming'],
    ],
    // CAT 3: Macbook
    3 => [
        ['name' => 'MacBook Pro 16 M3 Max', 'keyword' => 'macbook,pro,m3'],
        ['name' => 'MacBook Pro 14 M3 Pro', 'keyword' => 'macbook,pro,apple'],
        ['name' => 'MacBook Pro 14 M3', 'keyword' => 'macbook,laptop'],
        ['name' => 'MacBook Air 15 M2', 'keyword' => 'macbook,air,m2'],
        ['name' => 'MacBook Air 13 M2', 'keyword' => 'macbook,apple'],
        ['name' => 'MacBook Pro 16 M2 Pro', 'keyword' => 'macbook,pro,m2'],
        ['name' => 'MacBook Pro 14 M2 Pro', 'keyword' => 'macbook,pro'],
        ['name' => 'MacBook Pro 13 M2', 'keyword' => 'macbook,13'],
        ['name' => 'MacBook Air M1', 'keyword' => 'macbook,air,m1'],
        ['name' => 'MacBook Pro 16 M1 Max', 'keyword' => 'macbook,m1'],
        ['name' => 'MacBook Pro 14 M1 Pro', 'keyword' => 'macbook,silver'],
        ['name' => 'Mac Studio M2 Max', 'keyword' => 'macstudio,apple'],
        ['name' => 'Mac mini M2', 'keyword' => 'macmini,apple'],
        ['name' => 'iMac 24 inch M3', 'keyword' => 'imac,apple'],
        ['name' => 'iMac 24 inch M1', 'keyword' => 'imac,desktop'],
    ],
    // CAT 4: Phụ kiện
    4 => [
        ['name' => 'Tai nghe AirPods Pro Gen 2', 'keyword' => 'airpods,earbuds'],
        ['name' => 'Tai nghe AirPods 3', 'keyword' => 'airpods,apple'],
        ['name' => 'Sony WH-1000XM5', 'keyword' => 'sony,headphones'],
        ['name' => 'Marshall Major IV', 'keyword' => 'marshall,headphones'],
        ['name' => 'JBL Tour One M2', 'keyword' => 'jbl,headphones'],
        ['name' => 'Chuột Logitech MX Master 3S', 'keyword' => 'logitech,mouse'],
        ['name' => 'Chuột Logitech G Pro X', 'keyword' => 'gaming,mouse'],
        ['name' => 'Chuột Razer DeathAdder V3', 'keyword' => 'razer,mouse'],
        ['name' => 'Bàn phím Keychron Q1', 'keyword' => 'keychron,keyboard'],
        ['name' => 'Bàn phím Akko 3098B', 'keyword' => 'mechanical,keyboard'],
        ['name' => 'Bàn phím Razer BlackWidow', 'keyword' => 'razer,keyboard'],
        ['name' => 'Loa Bluetooth Marshall Stanmore III', 'keyword' => 'marshall,speaker'],
        ['name' => 'Loa JBL Charge 5', 'keyword' => 'jbl,speaker'],
        ['name' => 'Củ sạc Anker 65W', 'keyword' => 'charger,anker'],
        ['name' => 'Pin dự phòng Baseus 20000mAh', 'keyword' => 'powerbank,baseus'],
    ],
    // CAT 5: Linh kiện PC
    5 => [
        ['name' => 'CPU Intel Core i9-14900K', 'keyword' => 'intel,cpu,processor'],
        ['name' => 'CPU Intel Core i7-14700K', 'keyword' => 'intel,cpu'],
        ['name' => 'CPU Intel Core i5-13600K', 'keyword' => 'intel,processor'],
        ['name' => 'CPU AMD Ryzen 9 7950X', 'keyword' => 'amd,cpu,ryzen'],
        ['name' => 'CPU AMD Ryzen 7 7800X3D', 'keyword' => 'amd,ryzen'],
        ['name' => 'Mainboard ASUS ROG MAXIMUS Z790', 'keyword' => 'asus,motherboard'],
        ['name' => 'Mainboard GIGABYTE B760M', 'keyword' => 'gigabyte,motherboard'],
        ['name' => 'Mainboard MSI MAG B650', 'keyword' => 'msi,motherboard'],
        ['name' => 'RAM Corsair Vengeance 32GB DDR5', 'keyword' => 'ram,corsair'],
        ['name' => 'RAM Kingston FURY 16GB DDR4', 'keyword' => 'ram,kingston'],
        ['name' => 'VGA NVIDIA RTX 4090 24GB', 'keyword' => 'nvidia,gpu,rtx'],
        ['name' => 'VGA ASUS TUF RTX 4070 Ti', 'keyword' => 'asus,gpu,graphicscard'],
        ['name' => 'VGA GIGABYTE RTX 4060', 'keyword' => 'gigabyte,gpu'],
        ['name' => 'SSD Samsung 990 Pro 1TB', 'keyword' => 'ssd,samsung'],
        ['name' => 'Nguồn Corsair RM850x 850W', 'keyword' => 'psu,corsair'],
    ],
    // CAT 6: Máy in
    6 => [
        ['name' => 'Máy in HP LaserJet Pro M404dn', 'keyword' => 'printer,hp'],
        ['name' => 'Máy in Canon LBP2900', 'keyword' => 'printer,canon'],
        ['name' => 'Máy in Brother HL-L2321D', 'keyword' => 'printer,brother'],
        ['name' => 'Máy in Epson EcoTank L3250', 'keyword' => 'printer,epson'],
        ['name' => 'Máy in đa năng Canon PIXMA G3010', 'keyword' => 'printer,canon,scanner'],
        ['name' => 'Máy in HP Neverstop Laser 1000w', 'keyword' => 'hp,laser,printer'],
        ['name' => 'Máy in Brother DCP-T720DW', 'keyword' => 'brother,printer'],
        ['name' => 'Máy in phun màu Epson L121', 'keyword' => 'epson,colorprinter'],
        ['name' => 'Máy in HP Color LaserJet Pro', 'keyword' => 'hp,colorprinter'],
        ['name' => 'Máy in Canon MF241d', 'keyword' => 'canon,laserprinter'],
        ['name' => 'Máy in mã vạch Xprinter XP-350B', 'keyword' => 'barcode,printer'],
        ['name' => 'Máy in hoá đơn Xprinter XP-K200L', 'keyword' => 'receipt,printer'],
        ['name' => 'Máy scan tài liệu Epson V39', 'keyword' => 'scanner,epson'],
        ['name' => 'Máy quét mã vạch Zebra LS2208', 'keyword' => 'barcodescanner'],
        ['name' => 'Máy in thẻ nhựa Fargo DTC1250e', 'keyword' => 'cardprinter'],
    ]
];

$brandIds = [1, 2, 3, 4, 5, 6];

foreach ($productsData as $catId => $products) {
    echo "Processing Category $catId...\n";
    $idx = 1;
    foreach ($products as $prod) {
        $slug = Str::slug($prod['name']);
        $sku = 'SKU-' . $catId . '-' . $idx . rand(100, 999);
        $price = rand(5, 500) * 100000;
        
        $imageName = 'real_cat_'.$catId.'_prod_'.$idx.'.jpg';
        $imagePath = __DIR__ . '/public/images/products/' . $imageName;
        
        if (!file_exists($imagePath)) {
            $url = "https://loremflickr.com/600/600/" . $prod['keyword'] . "?lock=" . ($catId * 100 + $idx);
            $content = @file_get_contents($url, false, $context);
            if ($content) {
                file_put_contents($imagePath, $content);
            } else {
                copy(__DIR__ . '/public/images/products/airpods.jpg', $imagePath);
            }
        }

        Product::create([
            'Name' => $prod['name'],
            'Slug' => $slug,
            'SKU' => $sku,
            'Price' => $price,
            'OriginalPrice' => $price * 1.1,
            'Description' => 'Sản phẩm ' . $prod['name'] . ' chính hãng, thiết kế ấn tượng.',
            'Specifications' => "Bảo hành: 12-24 tháng\nThương hiệu: Chính hãng",
            'ImageUrl' => 'images/products/' . $imageName,
            'IsFeatured' => ($idx <= 2),
            'IsSale' => ($idx % 3 == 0),
            'IsBestSeller' => ($idx % 4 == 0),
            'Stock' => rand(10, 100),
            'CategoryId' => $catId,
            'BrandId' => $brandIds[array_rand($brandIds)]
        ]);
        $idx++;
    }
}

echo "Done generating exactly realistic products!\n";
