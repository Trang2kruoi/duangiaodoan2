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
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

function generateSlug($string) {
    $string = mb_strtolower($string, 'UTF-8');
    $string = preg_replace('/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/', 'a', $string);
    $string = preg_replace('/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/', 'e', $string);
    $string = preg_replace('/(ì|í|ị|ỉ|ĩ)/', 'i', $string);
    $string = preg_replace('/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/', 'o', $string);
    $string = preg_replace('/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/', 'u', $string);
    $string = preg_replace('/(ỳ|ý|ỵ|ỷ|ỹ)/', 'y', $string);
    $string = preg_replace('/(đ)/', 'd', $string);
    $string = preg_replace('/[^a-z0-9\-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

$pdo->beginTransaction();

try {
    // 1. Rename "Thiết Bị IT & Văn Phòng" to "Thiết Bị IT và Văn Phòng"
    $stmt = $pdo->prepare("UPDATE Categories SET Name = 'Thiết Bị IT và Văn Phòng' WHERE Name = 'Thiết Bị IT & Văn Phòng'");
    $stmt->execute();

    // 2. Get ID of "Thiết Bị IT và Văn Phòng"
    $stmt = $pdo->prepare("SELECT Id FROM Categories WHERE Name = 'Thiết Bị IT và Văn Phòng'");
    $stmt->execute();
    $parentCat = $stmt->fetch();
    if (!$parentCat) {
        die("Parent category not found!");
    }
    $parentId = $parentCat['Id'];

    // 3. Create "Máy Chấm Công" and "An Ninh"
    $getOrCreateCategory = function($name, $parentId) use ($pdo) {
        $stmt = $pdo->prepare("SELECT Id FROM Categories WHERE Name = ? AND ParentId = ?");
        $stmt->execute([$name, $parentId]);
        $cat = $stmt->fetch();
        if ($cat) return $cat['Id'];
        
        $slug = generateSlug($name);
        $insert = $pdo->prepare("INSERT INTO Categories (Name, Slug, ParentId) VALUES (?, ?, ?)");
        $insert->execute([$name, $slug, $parentId]);
        return $pdo->lastInsertId();
    };

    $idMayChamCong = $getOrCreateCategory('Máy Chấm Công', $parentId);
    $idAnNinh = $getOrCreateCategory('An Ninh', $parentId);

    // 4. Update products
    $mayChamCongProducts = [
        'Máy chấm công khuôn mặt ZKTeco MB2000',
        'Máy chấm công kiểm soát cửa Hikvision',
        'Máy Chấm Công Nhận Diện Khuôn Mặt Ronald Jack FA210',
        'Máy chấm công vân tay Ronald Jack X628-C'
    ];

    $anNinhProducts = [
        'Camera AI Nhận Diện Khuôn Mặt Dahua 4MP',
        'Camera IP Dahua 2MP Full-Color Starlight',
        'Camera IP Dome Hikvision 4MP',
        'Camera IP Hikvision 4MP Chống Ngược Sáng',
        'Camera PTZ Speed Dome Hikvision 25x Zoom',
        'Camera thân trụ Dahua 4MP Full-Color',
        'Đầu ghi hình Camera IP (NVR) 16 kênh Hikvision',
        'Hệ thống báo cháy trung tâm Hochiki 4 zone',
        'Khóa cửa điện tử Yale YDM4109+',
        'Máy dò kim loại cầm tay Garrett'
    ];

    $updateCount = 0;
    $updateStmt = $pdo->prepare("UPDATE Products SET CategoryId = ? WHERE Name = ?");

    foreach ($mayChamCongProducts as $prod) {
        $updateStmt->execute([$idMayChamCong, $prod]);
        $updateCount += $updateStmt->rowCount();
    }

    foreach ($anNinhProducts as $prod) {
        $updateStmt->execute([$idAnNinh, $prod]);
        $updateCount += $updateStmt->rowCount();
    }

    // 5. Delete old "Máy Chấm Công & An Ninh" category if it exists and has no products
    $stmt = $pdo->prepare("SELECT Id FROM Categories WHERE Name = 'Máy Chấm Công & An Ninh' AND ParentId = ?");
    $stmt->execute([$parentId]);
    $oldCat = $stmt->fetch();
    if ($oldCat) {
        $oldId = $oldCat['Id'];
        // Double check no products are left
        $check = $pdo->prepare("SELECT count(*) as c FROM Products WHERE CategoryId = ?");
        $check->execute([$oldId]);
        if ($check->fetch()['c'] == 0) {
            $pdo->prepare("DELETE FROM Categories WHERE Id = ?")->execute([$oldId]);
        }
    }

    $pdo->commit();
    echo "Successfully updated categories and moved $updateCount products.";

} catch (\Exception $e) {
    $pdo->rollBack();
    die("Error during update: " . $e->getMessage());
}
?>
