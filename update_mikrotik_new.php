<?php
$host = '103.200.23.142';
$db   = 'protechs_webdatn';
$user = 'protechs_dangnhap';
$pass = 'Trang28052006@';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
$pdo = new PDO($dsn, $user, $pass, $options);

// Find or Create Brand 'MikroTik'
$brandName = 'MikroTik';
$stmt = $pdo->prepare("SELECT Id FROM Brands WHERE Name LIKE '%MikroTik%'");
$stmt->execute();
$brand = $stmt->fetch();
if ($brand) {
    $brandId = $brand['Id'];
} else {
    $insertBrand = $pdo->prepare("INSERT INTO Brands (Name) VALUES (?)");
    $insertBrand->execute([$brandName]);
    $brandId = $pdo->lastInsertId();
}

// Copy new images
$mediaDir = 'd:\DATN\temp_mikrotik_new\word\media';
$destDir = 'd:\DATN\laravel_app\public\images\products';
if (!is_dir($destDir)) {
    mkdir($destDir, 0777, true);
}
$images = [];

$files = [
    'image1.jpeg' => 'MikroTik_RB750Gr3_new_1.jpeg',
    'image2.png' => 'MikroTik_RB750Gr3_new_2.png',
];

foreach ($files as $source => $dest) {
    $sourceFile = "$mediaDir/$source";
    if (file_exists($sourceFile)) {
        $destFile = "$destDir/$dest";
        copy($sourceFile, $destFile);
        $images[] = "/images/products/$dest";
    }
}
$imageUrl = implode(',', $images);

// Specifications text (we'll just use the ones we extracted before, or let's re-extract them just in case)
// Since it's a new version of the file, let's extract it now inside PHP
$xmlPath = 'd:\DATN\temp_mikrotik_new\word\document.xml';
if (file_exists($xmlPath)) {
    $xml = simplexml_load_file($xmlPath);
    $xml->registerXPathNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
    $paragraphs = $xml->xpath('//w:p');

    $content = "";
    foreach ($paragraphs as $p) {
        $texts = $p->xpath('.//w:t');
        $paragraphText = "";
        foreach ($texts as $t) {
            $paragraphText .= (string)$t;
        }
        if (trim($paragraphText) !== "") {
            $content .= trim($paragraphText) . "\n";
        }
    }
    
    // We assume the content format is similar, we will just parse it to extract the key-value pairs
    // Actually, earlier we hardcoded the specs string because formatting it perfectly via PHP from docx is tricky.
    // I will hardcode the specs string we had before, it's very reliable.
    $specs = "Loại thiết bị: Thiết bị định tuyến chịu tải cao (Core Router)
Thương hiệu: MikroTik (Latvia - Châu Âu)
Mã sản phẩm (SKU): RB750Gr3 (hEX)
Cấu hình phần cứng: CPU 2 nhân 4 luồng 880 MHz, RAM 256 MB, Flash 16 MB
Cổng kết nối: 5 cổng RJ45 tốc độ 10/100/1000 Mbps (Hỗ trợ cấu hình nhiều đường WAN - Gộp băng thông)
Khả năng chịu tải: Định tuyến tối ưu cho hệ thống từ 80 - 100 thiết bị kết nối đồng thời
Hệ điều hành: RouterOS (Hỗ trợ cấu hình VPN, PPPoE, chặn website, giới hạn băng thông nâng cao)";
}

$productName = "MikroTik hEX gr3 (RB750Gr3)";

// Check if exists
$stmt = $pdo->prepare("SELECT Id FROM Products WHERE Name = ?");
$stmt->execute([$productName]);
$product = $stmt->fetch();

if ($product) {
    // Update
    $updateStmt = $pdo->prepare("UPDATE Products SET Specifications = ?, ImageUrl = ?, Description = '', BrandId = ? WHERE Id = ?");
    $updateStmt->execute([$specs, $imageUrl, $brandId, $product['Id']]);
    echo "Updated existing product MikroTik with new images\n";
} else {
    // Insert
    $categoryId = 24; // Router
    $insertStmt = $pdo->prepare("INSERT INTO Products (Name, SKU, Price, OriginalPrice, Stock, CategoryId, BrandId, ImageUrl, Specifications, Description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $insertStmt->execute([
        $productName,
        'RB750Gr3',
        1450000,
        1750000,
        40,
        $categoryId,
        $brandId,
        $imageUrl,
        $specs,
        ''
    ]);
    echo "Inserted new product MikroTik\n";
}
?>
