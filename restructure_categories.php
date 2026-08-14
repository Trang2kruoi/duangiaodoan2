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

// 1. Define Category Hierarchy
$hierarchy = [
    'Thiết Bị Mạng' => [
        'Switch',
        'Router',
        'Wi-Fi Access Point',
        'Firewall',
        'Module Quang'
    ],
    'Hạ Tầng & Vật Tư Mạng' => [
        'Tủ Mạng / Tủ Rack',
        'Cáp Mạng & Cáp Quang',
        'Vật Tư & Phụ Kiện' // shortened from 'Vật Tư & Phụ Kiện (Patch Panel, hạt mạng...'
    ],
    'Thiết Bị IT & Văn Phòng' => [
        'Máy Chấm Công & An Ninh',
        'Máy In',
        'Phụ Kiện Văn Phòng Khác'
    ],
    'Combo Giải Pháp Trọn Gói' => []
];

// 2. Define Product to Category mapping
$productMapping = [
    // Switch
    'Aruba 2930F 48G PoE+ Switch' => 'Switch',
    'Cisco Catalyst 9300 48-port PoE+' => 'Switch',
    'Core Switch Cisco Catalyst 3850 24 Port 10G' => 'Switch',
    'Juniper EX2300-24P Switch' => 'Switch',
    'Switch Aruba 2530 24G' => 'Switch',
    'Switch Aruba 2930F 48G PoE+ 4SFP' => 'Switch',
    'Switch Aruba CX 6200F 48G Class 4 PoE' => 'Switch',
    'Switch Cisco Catalyst 2960-X 24 GigE PoE+' => 'Switch',
    'Switch Cisco Catalyst 9200L 24-port Data' => 'Switch',
    
    // Router
    'Juniper SRX300 Services Gateway' => 'Router',
    'MikroTik CCR2116-12G-4S+ Router' => 'Router',
    'MikroTik hEX RB750Gr3' => 'Router',
    'Router Cisco ISR 1100 4 Ports' => 'Router',
    'Router Cisco ISR 4331 3GE, 2NIM' => 'Router',
    'Router Doanh Nghiệp DrayTek Vigor3910' => 'Router',
    'Router DrayTek Vigor2927' => 'Router',
    'Router MikroTik CCR1009-7G-1C-1S+' => 'Router',
    'Router MikroTik CCR2004-16G-2S+' => 'Router',
    'Ubiquiti UniFi Dream Machine Pro' => 'Router',
    
    // Wi-Fi Access Point
    'Aruba Instant On AP22 (Wi-Fi 6)' => 'Wi-Fi Access Point',
    'Ubiquiti UniFi U6 Pro Access Point' => 'Wi-Fi Access Point',
    'Wi-Fi Aruba AP-535 (Chuẩn Wi-Fi 6)' => 'Wi-Fi Access Point',
    'Wi-Fi Cisco Catalyst 9115AXI' => 'Wi-Fi Access Point',
    'Wi-Fi Cisco Meraki MR44 (Wi-Fi 6)' => 'Wi-Fi Access Point',
    'Wi-Fi Ruckus ZoneFlex R510' => 'Wi-Fi Access Point',
    'Wi-Fi Ubiquiti UniFi AC Pro' => 'Wi-Fi Access Point',
    
    // Firewall
    'Cisco Firepower 1010 NGFW' => 'Firewall',
    'Fortinet FortiGate 100F' => 'Firewall',
    'Fortinet FortiGate 60F' => 'Firewall',
    'Tường lửa Cisco ASA 5506-X with FirePOWER' => 'Firewall',
    'Tường lửa Cisco Firepower 1010 NGFW' => 'Firewall',
    'Tường lửa Fortinet FortiGate 200F' => 'Firewall',
    'Tường lửa Fortinet FortiGate 40F' => 'Firewall',
    'Tường lửa Fortinet FortiGate 80F' => 'Firewall',
    
    // Module Quang
    'Module Quang Aruba 10G SFP+ LC SR' => 'Module Quang',
    'Module Quang Aruba 1G SFP LC SX' => 'Module Quang',
    'Module Quang Cisco 1000BASE-T SFP' => 'Module Quang',
    'Module Quang Cisco 10GBASE-LR SFP+' => 'Module Quang',
    'Module Quang Cisco 10GBASE-SR SFP+' => 'Module Quang',
    
    // Máy Chấm Công & An Ninh
    'Camera AI Nhận Diện Khuôn Mặt Dahua 4MP' => 'Máy Chấm Công & An Ninh',
    'Camera IP Dahua 2MP Full-Color Starlight' => 'Máy Chấm Công & An Ninh',
    'Camera IP Dome Hikvision 4MP' => 'Máy Chấm Công & An Ninh',
    'Camera IP Hikvision 4MP Chống Ngược Sáng' => 'Máy Chấm Công & An Ninh',
    'Camera PTZ Speed Dome Hikvision 25x Zoom' => 'Máy Chấm Công & An Ninh',
    'Camera thân trụ Dahua 4MP Full-Color' => 'Máy Chấm Công & An Ninh',
    'Đầu ghi hình Camera IP (NVR) 16 kênh Hikvision' => 'Máy Chấm Công & An Ninh',
    'Hệ thống báo cháy trung tâm Hochiki 4 zone' => 'Máy Chấm Công & An Ninh',
    'Khóa cửa điện tử Yale YDM4109+' => 'Máy Chấm Công & An Ninh',
    'Máy chấm công khuôn mặt ZKTeco MB2000' => 'Máy Chấm Công & An Ninh',
    'Máy chấm công kiểm soát cửa Hikvision' => 'Máy Chấm Công & An Ninh',
    'Máy Chấm Công Nhận Diện Khuôn Mặt Ronald Jack FA210' => 'Máy Chấm Công & An Ninh',
    'Máy chấm công vân tay Ronald Jack X628-C' => 'Máy Chấm Công & An Ninh',
    'Máy dò kim loại cầm tay Garrett' => 'Máy Chấm Công & An Ninh',
    
    // Máy In
    'Máy in HP LaserJet Pro M404dn' => 'Máy In',
    
    // Phụ Kiện Văn Phòng Khác
    'Bàn phím cơ AKKO 3098B Multi-modes' => 'Phụ Kiện Văn Phòng Khác',
    'Bàn phím cơ Keychron K8 Pro' => 'Phụ Kiện Văn Phòng Khác',
    'Bàn phím cơ Keychron Q1 Custom' => 'Phụ Kiện Văn Phòng Khác',
    'Bàn phím cơ không dây Logitech MX Mechanical' => 'Phụ Kiện Văn Phòng Khác',
    'Bàn phím cơ Logitech MX Mechanical Wireless' => 'Phụ Kiện Văn Phòng Khác',
    'Bút trình chiếu Logitech Spotlight' => 'Phụ Kiện Văn Phòng Khác',
    'Chuột không dây Logitech MX Master 3S' => 'Phụ Kiện Văn Phòng Khác',
    'Chuột không dây Microsoft Arc Mouse' => 'Phụ Kiện Văn Phòng Khác',
    'Giá treo màn hình Monitor Arm North Bayou F160' => 'Phụ Kiện Văn Phòng Khác',
    'Hub USB-C đa năng UGREEN 9-in-1' => 'Phụ Kiện Văn Phòng Khác',
    'Màn Hình Dell UltraSharp U2723QE 4K Type-C' => 'Phụ Kiện Văn Phòng Khác',
    'Máy chiếu Epson EB-X06' => 'Phụ Kiện Văn Phòng Khác',
    'Máy Hủy Tài Liệu Silicon PS-6200C' => 'Phụ Kiện Văn Phòng Khác',
    'Webcam Logitech C930e 1080p' => 'Phụ Kiện Văn Phòng Khác',
    
    // Combo
    'Combo An Ninh & Chấm Công AI Thông Minh' => 'Combo Giải Pháp Trọn Gói',
    'Combo Server & Lưu Trữ (Data Center Mini)' => 'Combo Giải Pháp Trọn Gói',
    'Combo Setup Văn Phòng (Mạng & PC)' => 'Combo Giải Pháp Trọn Gói',
    'Combo Tổng Đài IP & Họp Trực Tuyến' => 'Combo Giải Pháp Trọn Gói'
];

$pdo->beginTransaction();

try {
    // 3. Create or Get Categories
    $categoryIds = [];
    
    // Helper function to get or create category
    $getOrCreateCategory = function($name, $parentId = null) use ($pdo, &$categoryIds) {
        $stmt = $pdo->prepare("SELECT Id FROM Categories WHERE Name = ? AND (ParentId <=> ?)");
        $stmt->execute([$name, $parentId]);
        $cat = $stmt->fetch();
        
        if ($cat) {
            $id = $cat['Id'];
        } else {
            $slug = generateSlug($name);
            // Check if slug exists to avoid duplicates
            $slugStmt = $pdo->prepare("SELECT Id FROM Categories WHERE Slug = ?");
            $slugStmt->execute([$slug]);
            if ($slugStmt->fetch()) {
                $slug = $slug . '-' . time();
            }
            
            $insert = $pdo->prepare("INSERT INTO Categories (Name, Slug, ParentId) VALUES (?, ?, ?)");
            $insert->execute([$name, $slug, $parentId]);
            $id = $pdo->lastInsertId();
        }
        $categoryIds[$name] = $id;
        return $id;
    };

    // Insert hierarchy
    foreach ($hierarchy as $parent => $children) {
        $parentId = $getOrCreateCategory($parent, null);
        foreach ($children as $child) {
            $getOrCreateCategory($child, $parentId);
        }
    }
    
    echo "Categories created/verified.\n";
    
    // 4. Update Products
    $updatedCount = 0;
    foreach ($productMapping as $productName => $categoryName) {
        if (!isset($categoryIds[$categoryName])) {
            echo "Warning: Category ID not found for $categoryName\n";
            continue;
        }
        $catId = $categoryIds[$categoryName];
        
        $updateStmt = $pdo->prepare("UPDATE Products SET CategoryId = ? WHERE Name = ?");
        $updateStmt->execute([$catId, $productName]);
        if ($updateStmt->rowCount() > 0) {
            $updatedCount++;
        }
    }
    
    echo "Updated $updatedCount products.\n";
    
    // Commit transaction
    $pdo->commit();
    echo "Database update successful.\n";
    
} catch (\Exception $e) {
    $pdo->rollBack();
    die("Error during update: " . $e->getMessage());
}
?>
