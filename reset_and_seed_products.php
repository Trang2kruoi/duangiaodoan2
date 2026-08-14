<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

// Helper to get Category ID by Slug
function getCatId($slug) {
    $cat = Category::where('Slug', $slug)->first();
    if (!$cat) {
        // Find by name similarity or fallback
        $cat = Category::firstOrCreate(['Slug' => $slug], ['Name' => ucwords(str_replace('-', ' ', $slug)), 'Description' => '']);
    }
    return $cat->Id ?? $cat->id;
}

// Helper to get Brand ID by Name
function getBrandId($name) {
    $brand = Brand::where('Name', $name)->first();
    if (!$brand) {
        $brand = Brand::create(['Name' => $name]);
        $brand = Brand::where('Name', $name)->first(); // re-fetch to get DB assigned ID if Eloquent is missing primaryKey config
    }
    return $brand->Id ?? $brand->id;
}

DB::statement('SET FOREIGN_KEY_CHECKS=0;');
Product::truncate();
DB::statement('SET FOREIGN_KEY_CHECKS=1;');

$aiImages = [
    'Switch Cisco Catalyst 3850 24 Port 10G' => 'images/products/prod_cisco_3850.png',
    'Switch Cisco Catalyst 2960-X 48 Port PoE' => 'images/products/prod_cisco_2960x.png',
    'Switch Cisco Business CBS250-24P' => 'images/products/prod_cisco_cbs250.png',
    'Firewall Fortinet FortiGate 60F' => 'images/products/prod_fortigate_60f.png',
    'Firewall Fortinet FortiGate 100F' => 'images/products/prod_fortigate_100f.png',
    'Firewall SonicWall TZ400' => 'images/products/prod_sonicwall_tz400.png',
    'Router MikroTik CCR1009-7G-1C-1S+' => 'images/products/prod_mikrotik_ccr1009.png',
    'Router MikroTik RB4011iGS+RM' => 'images/products/prod_mikrotik_rb4011.png',
    'Wi-Fi Aruba AP-515 (Wi-Fi 6)' => 'images/products/prod_aruba_ap515.png',
    'Wi-Fi Ubiquiti UniFi U6 Pro' => 'images/products/prod_unifi_u6pro.png',
    'Wi-Fi Ruijie RG-AP820-L(V2)' => 'images/products/prod_ruijie_ap820.png',
    'Máy Chủ Dell PowerEdge R750' => 'images/products/prod_dell_r750.png',
    'Lưu Trữ NAS Synology DS923+' => 'images/products/prod_synology_ds923.png',
    'Laptop Dell Latitude 7440 Core i7' => 'images/products/prod_dell_lat7440.png',
    'Laptop Dell Latitude 3420 Core i5' => 'images/products/prod_dell_lat3420.png',
    'Laptop Dell Latitude 5430 Core i5' => 'images/products/prod_dell_lat5430.png',
    'Laptop Dell Latitude 7330 Core i7' => 'images/products/prod_dell_lat7330.png',
    'Laptop HP ProBook 440 G9' => 'images/products/prod_hp_probook440.png',
    'Laptop HP EliteBook 840 G9' => 'images/products/prod_hp_elitebook840.png',
    'Laptop Lenovo ThinkPad E14' => 'images/products/prod_lenovo_e14.png',
    'Laptop Lenovo ThinkPad T14' => 'images/products/prod_lenovo_t14.png',
    'Laptop Dell Vostro 3510' => 'images/products/prod_dell_vostro3510.png',
    'Laptop HP ZBook Firefly' => 'images/products/prod_hp_zbook.png',
    'Laptop Dell XPS 15 9520' => 'images/products/prod_dell_xps15.png',
    'PC HP EliteDesk 800 G6' => 'images/products/prod_hp_elitedesk.png'
];

$productData = [
    // --- 10 SWITCHES ---
    ['Name' => 'Switch Cisco Catalyst 3850 24 Port 10G', 'Cat' => 'switch', 'Brand' => 'Cisco'],
    ['Name' => 'Switch Cisco Catalyst 2960-X 48 Port PoE', 'Cat' => 'switch', 'Brand' => 'Cisco'],
    ['Name' => 'Switch Cisco Business CBS250-24P', 'Cat' => 'switch', 'Brand' => 'Cisco'],
    ['Name' => 'Switch Fortinet FortiSwitch 148F', 'Cat' => 'switch', 'Brand' => 'Fortinet'],
    ['Name' => 'Switch Juniper EX2300 48 Port', 'Cat' => 'switch', 'Brand' => 'Juniper'],
    ['Name' => 'Switch HPE Aruba 2930F', 'Cat' => 'switch', 'Brand' => 'HPE'],
    ['Name' => 'Switch MikroTik CRS326-24G-2S+RM', 'Cat' => 'switch', 'Brand' => 'MikroTik'],
    ['Name' => 'Switch Dell Networking N3024', 'Cat' => 'switch', 'Brand' => 'Dell EMC'],
    ['Name' => 'Switch Ubiquiti EdgeSwitch 24', 'Cat' => 'switch', 'Brand' => 'Ubiquiti'],
    ['Name' => 'Switch Ruijie Reyee RG-NBS3100', 'Cat' => 'switch', 'Brand' => 'Ruijie'],

    // --- 10 WI-FI ACCESS POINTS ---
    ['Name' => 'Wi-Fi Aruba AP-515 (Wi-Fi 6)', 'Cat' => 'thiet-bi-phat-wifi', 'Brand' => 'Aruba'],
    ['Name' => 'Wi-Fi Ubiquiti UniFi U6 Pro', 'Cat' => 'thiet-bi-phat-wifi', 'Brand' => 'Ubiquiti'],
    ['Name' => 'Wi-Fi Ruijie RG-AP820-L(V2)', 'Cat' => 'thiet-bi-phat-wifi', 'Brand' => 'Ruijie'],
    ['Name' => 'Wi-Fi Cisco Meraki MR46', 'Cat' => 'thiet-bi-phat-wifi', 'Brand' => 'Cisco'],
    ['Name' => 'Wi-Fi Fortinet FortiAP 231F', 'Cat' => 'thiet-bi-phat-wifi', 'Brand' => 'Fortinet'],
    ['Name' => 'Wi-Fi Juniper Mist AP43', 'Cat' => 'thiet-bi-phat-wifi', 'Brand' => 'Juniper'],
    ['Name' => 'Wi-Fi Ruckus R650', 'Cat' => 'thiet-bi-phat-wifi', 'Brand' => 'Ruckus'],
    ['Name' => 'Wi-Fi TP-Link Omada EAP660', 'Cat' => 'thiet-bi-phat-wifi', 'Brand' => 'TP-Link'],
    ['Name' => 'Wi-Fi Grandstream GWN7660', 'Cat' => 'thiet-bi-phat-wifi', 'Brand' => 'Grandstream'],
    ['Name' => 'Wi-Fi Zyxel NWA210AX', 'Cat' => 'thiet-bi-phat-wifi', 'Brand' => 'Zyxel'],

    // --- 10 ROUTERS ---
    ['Name' => 'Router MikroTik CCR1009-7G-1C-1S+', 'Cat' => 'router', 'Brand' => 'MikroTik'],
    ['Name' => 'Router MikroTik RB4011iGS+RM', 'Cat' => 'router', 'Brand' => 'MikroTik'],
    ['Name' => 'Router Cisco ISR 4331', 'Cat' => 'router', 'Brand' => 'Cisco'],
    ['Name' => 'Router DrayTek Vigor2927', 'Cat' => 'router', 'Brand' => 'DrayTek'],
    ['Name' => 'Router Ubiquiti EdgeRouter 4', 'Cat' => 'router', 'Brand' => 'Ubiquiti'],
    ['Name' => 'Router Juniper SRX300', 'Cat' => 'router', 'Brand' => 'Juniper'],
    ['Name' => 'Router Fortinet FortiGate 40F (Router Mode)', 'Cat' => 'router', 'Brand' => 'Fortinet'],
    ['Name' => 'Router TP-Link ER605', 'Cat' => 'router', 'Brand' => 'TP-Link'],
    ['Name' => 'Router Ruijie RG-EG210G-E', 'Cat' => 'router', 'Brand' => 'Ruijie'],
    ['Name' => 'Router Peplink Balance 20X', 'Cat' => 'router', 'Brand' => 'Peplink'],

    // --- 10 FIREWALLS ---
    ['Name' => 'Firewall Fortinet FortiGate 60F', 'Cat' => 'firewall', 'Brand' => 'Fortinet'],
    ['Name' => 'Firewall Fortinet FortiGate 100F', 'Cat' => 'firewall', 'Brand' => 'Fortinet'],
    ['Name' => 'Firewall SonicWall TZ400', 'Cat' => 'firewall', 'Brand' => 'SonicWall'],
    ['Name' => 'Firewall Cisco Firepower 1010', 'Cat' => 'firewall', 'Brand' => 'Cisco'],
    ['Name' => 'Firewall Palo Alto PA-400', 'Cat' => 'firewall', 'Brand' => 'Palo Alto'],
    ['Name' => 'Firewall Sophos XGS 116', 'Cat' => 'firewall', 'Brand' => 'Sophos'],
    ['Name' => 'Firewall Check Point Quantum Spark', 'Cat' => 'firewall', 'Brand' => 'Check Point'],
    ['Name' => 'Firewall WatchGuard Firebox T40', 'Cat' => 'firewall', 'Brand' => 'WatchGuard'],
    ['Name' => 'Firewall Barracuda CloudGen', 'Cat' => 'firewall', 'Brand' => 'Barracuda'],
    ['Name' => 'Firewall Juniper SRX340', 'Cat' => 'firewall', 'Brand' => 'Juniper'],

    // --- 10 MODULE QUANG ---
    ['Name' => 'Module Quang Cisco SFP-10G-SR', 'Cat' => 'phu-kien-mang', 'Brand' => 'Cisco'],
    ['Name' => 'Module Quang Cisco GLC-SX-MMD', 'Cat' => 'phu-kien-mang', 'Brand' => 'Cisco'],
    ['Name' => 'Module Quang Fortinet FN-TRAN-SFP+SR', 'Cat' => 'phu-kien-mang', 'Brand' => 'Fortinet'],
    ['Name' => 'Module Quang HPE Aruba 10G SFP+', 'Cat' => 'phu-kien-mang', 'Brand' => 'HPE'],
    ['Name' => 'Module Quang MikroTik S+85DLC03D', 'Cat' => 'phu-kien-mang', 'Brand' => 'MikroTik'],
    ['Name' => 'Module Quang Ubiquiti UACC-OM-MM-10G', 'Cat' => 'phu-kien-mang', 'Brand' => 'Ubiquiti'],
    ['Name' => 'Module Quang Juniper EX-SFP-10GE-SR', 'Cat' => 'phu-kien-mang', 'Brand' => 'Juniper'],
    ['Name' => 'Module Quang Dell SFP+ 10GbE', 'Cat' => 'phu-kien-mang', 'Brand' => 'Dell EMC'],
    ['Name' => 'Module Quang Ruijie 10G Base-SR', 'Cat' => 'phu-kien-mang', 'Brand' => 'Ruijie'],
    ['Name' => 'Module Quang TP-Link TL-SM311LM', 'Cat' => 'phu-kien-mang', 'Brand' => 'TP-Link'],

    // --- 10 MÁY CHỦ (SERVERS & NAS) ---
    ['Name' => 'Máy Chủ Dell PowerEdge R750', 'Cat' => 'may-chu-server', 'Brand' => 'Dell EMC'],
    ['Name' => 'Máy Chủ Dell PowerEdge R440', 'Cat' => 'may-chu-server', 'Brand' => 'Dell EMC'],
    ['Name' => 'Máy Chủ HPE ProLiant DL380 Gen10', 'Cat' => 'may-chu-server', 'Brand' => 'HPE'],
    ['Name' => 'Máy Chủ HPE ProLiant ML110 Gen10', 'Cat' => 'may-chu-server', 'Brand' => 'HPE'],
    ['Name' => 'Máy Chủ Lenovo ThinkSystem SR650', 'Cat' => 'may-chu-server', 'Brand' => 'Lenovo'],
    ['Name' => 'Máy Chủ Cisco UCS C220 M5', 'Cat' => 'may-chu-server', 'Brand' => 'Cisco'],
    ['Name' => 'Máy Chủ Fujitsu Primergy RX2540', 'Cat' => 'may-chu-server', 'Brand' => 'Fujitsu'],
    ['Name' => 'Lưu Trữ NAS Synology DS923+', 'Cat' => 'thiet-bi-luu-tru', 'Brand' => 'Synology'],
    ['Name' => 'Lưu Trữ NAS QNAP TS-453D', 'Cat' => 'thiet-bi-luu-tru', 'Brand' => 'QNAP'],
    ['Name' => 'Lưu Trữ NAS Asustor Lockerstor 4', 'Cat' => 'thiet-bi-luu-tru', 'Brand' => 'Asustor'],

    // --- 5 PC VĂN PHÒNG ---
    ['Name' => 'PC HP EliteDesk 800 G6', 'Cat' => 'pc-workstation', 'Brand' => 'HP'],
    ['Name' => 'PC Dell OptiPlex 7090 Micro', 'Cat' => 'pc-workstation', 'Brand' => 'Dell'],
    ['Name' => 'PC Lenovo ThinkCentre M70q', 'Cat' => 'pc-workstation', 'Brand' => 'Lenovo'],
    ['Name' => 'PC ASUS ExpertCenter D5', 'Cat' => 'pc-workstation', 'Brand' => 'ASUS'],
    ['Name' => 'PC Acer Veriton X', 'Cat' => 'pc-workstation', 'Brand' => 'Acer'],

    // --- 5 BÀN PHÍM ---
    ['Name' => 'Bàn phím Logitech MX Keys', 'Cat' => 'phu-kien-it', 'Brand' => 'Logitech'],
    ['Name' => 'Bàn phím Dell Premier Multi-Device', 'Cat' => 'phu-kien-it', 'Brand' => 'Dell'],
    ['Name' => 'Bàn phím HP Pavilion 600', 'Cat' => 'phu-kien-it', 'Brand' => 'HP'],
    ['Name' => 'Bàn phím Fuhlen L500', 'Cat' => 'phu-kien-it', 'Brand' => 'Fuhlen'],
    ['Name' => 'Bàn phím Microsoft Sculpt Ergonomic', 'Cat' => 'phu-kien-it', 'Brand' => 'Microsoft'],

    // --- 5 CAMERA ---
    ['Name' => 'Camera Hikvision DS-2CD2143G0', 'Cat' => 'phu-kien-it', 'Brand' => 'Hikvision'],
    ['Name' => 'Camera Dahua IPC-HFW1431S', 'Cat' => 'phu-kien-it', 'Brand' => 'Dahua'],
    ['Name' => 'Camera KBVision KX-A2111N2', 'Cat' => 'phu-kien-it', 'Brand' => 'KBVision'],
    ['Name' => 'Camera Vantech V-2010', 'Cat' => 'phu-kien-it', 'Brand' => 'Vantech'],
    ['Name' => 'Camera Ezviz C6N', 'Cat' => 'phu-kien-it', 'Brand' => 'Ezviz'],

    // --- COMBOS (GIẢI PHÁP) ---
    [
        'Name' => 'Combo Mạng Doanh Nghiệp Nhỏ (Dưới 50 User)', 
        'Cat' => 'combo-giai-phap', 
        'Brand' => 'Cisco',
        'Desc' => "Gói combo bao gồm toàn bộ dịch vụ và thiết bị mạng tiêu chuẩn:\n\n**1. Dịch Vụ Hạ Tầng CNTT:**\n- Khảo sát thực tế: Đánh giá mặt bằng, kiểm tra nhiễu sóng.\n- Thiết kế sơ đồ mạng: Xây dựng topology tối ưu.\n- Báo giá & Thi công: Đi dây mạng, lắp đặt thiết bị.\n- Bàn giao & Nghiệm thu: Chạy thử tải và bàn giao tài liệu quản trị.\n\n**2. Danh Sách Thiết Bị:**\n- 01 x Router Cisco ISR 4331\n- 02 x Switch Cisco Catalyst 2960-X\n- 03 x Wi-Fi Cisco Meraki MR46\n- Cáp mạng Cat6, Tủ Rack 15U."
    ],
    [
        'Name' => 'Combo Mạng Doanh Nghiệp Tầm Trung (50-150 User)', 
        'Cat' => 'combo-giai-phap', 
        'Brand' => 'Fortinet',
        'Desc' => "Giải pháp toàn diện an toàn bảo mật cao cấp:\n\n**1. Dịch Vụ:** Khảo sát tận nơi, thiết kế cấu trúc mạng Logical/Physical, triển khai cáp quang nội bộ, cấu hình Firewall chuyên sâu.\n\n**2. Danh Sách Thiết Bị:**\n- 01 x Firewall Fortinet FortiGate 100F\n- 04 x Switch Fortinet FortiSwitch 148F\n- 06 x Wi-Fi Fortinet FortiAP 231F\n- 02 x Module Quang 10G\n- Tủ Rack 27U, Patch Panel."
    ],
    [
        'Name' => 'Combo Server & Lưu Trữ Dữ Liệu An Toàn', 
        'Cat' => 'combo-giai-phap', 
        'Brand' => 'Dell EMC',
        'Desc' => "Combo phần cứng máy chủ kết hợp lưu trữ chuyên nghiệp.\n\n**1. Dịch Vụ:** Thiết kế hạ tầng ảo hóa, Cài đặt Server Windows/Linux, Thiết lập RAID lưu trữ an toàn, Bàn giao quy trình Backup tự động 3-2-1.\n\n**2. Thiết Bị:**\n- 02 x Máy Chủ Dell PowerEdge R750\n- 01 x Lưu Trữ NAS Synology DS923+\n- 01 x Switch Core 10G"
    ]
];

// Re-add laptops from batch 2 which user generated AI images for
$productData[] = ['Name' => 'Laptop Dell Latitude 7440 Core i7', 'Cat' => 'laptop', 'Brand' => 'Dell'];
$productData[] = ['Name' => 'Laptop Dell Latitude 3420 Core i5', 'Cat' => 'laptop', 'Brand' => 'Dell'];
$productData[] = ['Name' => 'Laptop Dell Latitude 5430 Core i5', 'Cat' => 'laptop', 'Brand' => 'Dell'];
$productData[] = ['Name' => 'Laptop Dell Latitude 7330 Core i7', 'Cat' => 'laptop', 'Brand' => 'Dell'];
$productData[] = ['Name' => 'Laptop HP ProBook 440 G9', 'Cat' => 'laptop', 'Brand' => 'HP'];
$productData[] = ['Name' => 'Laptop HP EliteBook 840 G9', 'Cat' => 'laptop', 'Brand' => 'HP'];
$productData[] = ['Name' => 'Laptop Lenovo ThinkPad E14', 'Cat' => 'laptop', 'Brand' => 'Lenovo'];
$productData[] = ['Name' => 'Laptop Lenovo ThinkPad T14', 'Cat' => 'laptop', 'Brand' => 'Lenovo'];
$productData[] = ['Name' => 'Laptop Dell Vostro 3510', 'Cat' => 'laptop', 'Brand' => 'Dell'];
$productData[] = ['Name' => 'Laptop HP ZBook Firefly', 'Cat' => 'laptop', 'Brand' => 'HP'];
$productData[] = ['Name' => 'Laptop Dell XPS 15 9520', 'Cat' => 'laptop', 'Brand' => 'Dell'];

$missingImagesList = [];

foreach ($productData as $index => $item) {
    $sku = strtoupper(Str::random(8));
    $name = $item['Name'];
    
    // Check if we have an AI image
    if (isset($aiImages[$name])) {
        $imageUrl = $aiImages[$name];
    } else {
        // Generative placeholder based on loremflickr
        $keyword = urlencode(explode(' ', $name)[0]);
        $imageUrl = "https://loremflickr.com/800/600/".$keyword."?lock=".rand(1, 1000);
        
        $missingImagesList[] = [
            'Name' => $name,
            'SKU' => $sku
        ];
    }
    
    Product::create([
        'Name' => $name,
        'Slug' => Str::slug($name),
        'SKU' => $sku,
        'Price' => rand(15, 80) * 1000000,
        'OriginalPrice' => rand(85, 100) * 1000000,
        'Description' => $item['Desc'] ?? 'Thiết bị chính hãng, bảo hành 24 tháng.',
        'Specifications' => 'Hàng chính hãng, chất lượng cao',
        'ImageUrl' => $imageUrl,
        'IsFeatured' => rand(0, 1),
        'IsSale' => rand(0, 1),
        'IsBestSeller' => rand(0, 1),
        'Stock' => rand(10, 100),
        'CategoryId' => getCatId($item['Cat']),
        'BrandId' => getBrandId($item['Brand']),
        'port_count' => in_array($item['Cat'], ['switch', 'router']) ? (rand(0,1) ? 24 : 48) : null,
        'has_poe' => in_array($item['Cat'], ['switch', 'router']) ? rand(0,1) : false
    ]);
}

// Write the missing images to JSON for Cron Job
file_put_contents(__DIR__ . '/remaining_products.json', json_encode($missingImagesList, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "Da reset data và tao thanh cong " . count($productData) . " san pham!\n";
echo "Co " . count($missingImagesList) . " san pham dang cho AI generate hinh anh.\n";
