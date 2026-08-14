<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;

$products = Product::all();

foreach ($products as $product) {
    $name = strtolower($product->Name);
    
    // Default Specs
    $specs = "Bảo hành: Chính hãng 12-24 tháng\nThương hiệu: PROTECH SYSTEMS";
    $desc = "Sản phẩm công nghệ chính hãng với chất lượng được đảm bảo. Thiết kế tinh tế, mang lại trải nghiệm sử dụng tuyệt vời cho người dùng.";

    // Phones
    if ($product->CategoryId == 1) {
        if (str_contains($name, 'iphone')) {
            $specs = "Màn hình: Super Retina XDR OLED\nChip: Apple A-Series Bionic / Pro\nRAM: 6GB - 8GB\nBộ nhớ trong: Tùy chọn 128GB đến 1TB\nCamera: Hệ thống camera Pro (Chính, Siêu rộng, Tele)\nPin: Sạc nhanh 20W, MagSafe\nHệ điều hành: iOS mới nhất";
            $desc = "Siêu phẩm điện thoại đến từ Apple mang lại đẳng cấp khác biệt. Vỏ viền hoàn thiện bằng vật liệu cao cấp (Titanium/Thép không gỉ). Trải nghiệm vuốt chạm vô cùng mượt mà với tần số quét 120Hz ProMotion và cụm camera quay video chuẩn điện ảnh.";
        } elseif (str_contains($name, 'samsung')) {
            $specs = "Màn hình: Dynamic AMOLED 2X, 120Hz\nChip: Snapdragon / Exynos thế hệ mới\nRAM: 8GB - 12GB\nBộ nhớ trong: Tùy chọn 256GB đến 1TB\nCamera: Cụm camera 50MP - 200MP, Zoom quang học\nPin: Lớn hơn 4500mAh, sạc nhanh 45W\nHệ điều hành: Android với One UI";
            $desc = "Đỉnh cao công nghệ thế giới Android với các tính năng Galaxy AI tiên tiến. Hỗ trợ bút S-Pen (tùy phiên bản) mang lại quyền năng sáng tạo vô hạn. Màn hình rực rỡ và chất lượng camera thu phóng bá đạo không đối thủ.";
        } else {
            $specs = "Màn hình: AMOLED tần số quét cao\nChip: Xử lý đa nhân mạnh mẽ\nRAM: 8GB - 12GB\nBộ nhớ trong: 256GB\nCamera: Chống rung quang học OIS\nPin: Dung lượng lớn, sạc siêu nhanh\nHệ điều hành: Android";
            $desc = "Thiết kế sang trọng, thời thượng cùng với hiệu năng mượt mà. Hỗ trợ sạc siêu nhanh giúp bạn không bao giờ bị gián đoạn công việc hay giải trí. Cụm camera hợp tác với các hãng nhiếp ảnh lớn cho chất lượng ảnh chân thực.";
        }
    } 
    // Laptops
    elseif ($product->CategoryId == 2) {
        if (str_contains($name, 'rog') || str_contains($name, 'legion') || str_contains($name, 'predator') || str_contains($name, 'nitro') || str_contains($name, 'tuf')) {
            $specs = "CPU: Intel Core i7/i9 hoặc AMD Ryzen 7/9 thế hệ mới nhất\nRAM: 16GB - 32GB DDR5 tốc độ cao\nỔ cứng: SSD PCIe Gen 4 512GB - 1TB\nMàn hình: 15.6 - 18 inch, 165Hz - 240Hz, 100% sRGB\nCard đồ họa: NVIDIA GeForce RTX 40 Series\nTản nhiệt: Hệ thống quạt kép, kim loại lỏng\nBàn phím: LED RGB từng phím";
            $desc = "Cỗ máy chiến game thực thụ (Gaming Laptop) với hiệu suất phá vỡ mọi giới hạn. Được trang bị card đồ họa RTX thế hệ 40 series mới nhất hỗ trợ DLSS 3 và Ray Tracing. Hệ thống tản nhiệt đỉnh cao giúp máy luôn mát mẻ trong các trận combat căng thẳng.";
        } else {
            $specs = "CPU: Intel Core i5/i7 thế hệ mới, tối ưu tiết kiệm điện\nRAM: 16GB LPDDR5\nỔ cứng: SSD NVMe 512GB siêu tốc\nMàn hình: 13.3 - 14 inch, OLED hoặc IPS chuẩn màu\nTrọng lượng: Siêu nhẹ, chỉ từ 1.1kg đến 1.4kg\nPin: Thời lượng sử dụng lên đến 12 tiếng\nCổng kết nối: Thunderbolt 4, Type-C";
            $desc = "Laptop văn phòng - doanh nhân mỏng nhẹ, thiết kế kim loại nguyên khối cực kỳ đẳng cấp. Cấu hình mạnh mẽ đủ sức xử lý mượt mà các tác vụ đa nhiệm phức tạp, chỉnh sửa ảnh 2D, render video ngắn. Tính di động cực cao, sẵn sàng đồng hành cùng bạn mọi lúc mọi nơi.";
        }
    }
    // Macbooks
    elseif ($product->CategoryId == 3) {
        $specs = "Vi xử lý: Apple M-Series (M1, M2, M3, Pro/Max)\nRAM: Unified Memory 8GB - 36GB\nỔ cứng: SSD siêu tốc 256GB - 1TB\nMàn hình: Liquid Retina (XDR), True Tone\nBàn phím: Magic Keyboard, Touch ID\nCổng kết nối: Thunderbolt, MagSafe 3\nPin: Lên đến 18 - 22 giờ sử dụng";
        $desc = "Tuyệt tác thiết kế từ Apple mang lại trải nghiệm phần mềm tối ưu bậc nhất. Sức mạnh từ chip M-Series phá vỡ mọi quy chuẩn về tỷ lệ hiệu năng trên điện năng tiêu thụ. Bạn có thể làm việc cường độ cao (render video 4K, code, đồ họa) mượt mà không cần cắm sạc. Màn hình vô cùng sắc nét, chuẩn màu tuyệt đối cho dân sáng tạo.";
    }
    // Accessories
    elseif ($product->CategoryId == 4) {
        if (str_contains($name, 'tai nghe') || str_contains($name, 'airpods') || str_contains($name, 'sony') || str_contains($name, 'marshall')) {
            $specs = "Kết nối: Bluetooth 5.3 độ trễ cực thấp\nChống ồn: Hỗ trợ chống ồn chủ động (ANC) và Xuyên âm\nDriver âm thanh: Được tinh chỉnh màng loa siêu cấp\nThời lượng pin: 24 - 40 giờ (kèm hộp sạc/Sử dụng liên tục)\nChất liệu: Hoàn thiện cao cấp, đeo êm ái nhẹ nhàng";
            $desc = "Trải nghiệm âm thanh đỉnh cao, bass đập sâu và mid trong trẻo. Tính năng chống ồn chủ động xuất sắc giúp bạn hoàn toàn đắm chìm vào thế giới âm nhạc, loại bỏ mọi tạp âm bên ngoài. Hỗ trợ thao tác cảm ứng/nút bấm thông minh và gọi trợ lý ảo nhanh chóng.";
        } elseif (str_contains($name, 'chuột') || str_contains($name, 'phím')) {
            $specs = "Kết nối: Wireless 2.4GHz (Dongle), Bluetooth, Cắm dây\nCảm biến (Chuột): Mắt đọc quang học cực nhạy, DPI cao\nSwitch (Phím): Cơ học / Quang học độ bền 50 triệu lần nhấn\nThiết kế: Công thái học chuẩn form tay\nTính năng: Phần mềm tùy chỉnh Macro, LED RGB\nThời lượng pin: Sạc Type-C, dùng vài tháng / sạc";
            $desc = "Công cụ đắc lực nâng cao tốc độ phản xạ trong game và hiệu suất làm việc văn phòng. Cảm giác gõ phím/click chuột cực nảy, êm tay và chính xác tuyệt đối. Thiết kế công thái học chống mỏi cổ tay khi sử dụng hàng giờ đồng hồ liền.";
        } else {
            $specs = "Loại sản phẩm: Phụ kiện thông minh\nKhả năng tương thích: iOS, Android, PC\nChất liệu: Bền bỉ, an toàn, chống cháy nổ (với sạc/pin)\nTính năng nổi bật: Hỗ trợ sạc siêu tốc, công nghệ chip thông minh";
            $desc = "Phụ kiện đi kèm không thể thiếu cho các tín đồ công nghệ. Đạt đầy đủ các chứng chỉ an toàn cháy nổ quốc tế, bảo vệ an toàn cho thiết bị của bạn. Kiểu dáng nhỏ gọn, tiện lợi mang theo bỏ túi.";
        }
    }
    // PC Components
    elseif ($product->CategoryId == 5) {
        if (str_contains($name, 'cpu')) {
            $specs = "Loại sản phẩm: Bộ vi xử lý trung tâm (CPU)\nSố nhân/Số luồng: Kiến trúc đa nhân mạnh mẽ (lên tới 24 nhân)\nXung nhịp: Base clock 3.0GHz - Boost clock 5.8GHz+\nBộ nhớ đệm (Cache): L3 Cache dung lượng cao\nTDP: Điện năng tiêu thụ tối ưu\nTiến trình: 3nm / 4nm / 5nm tiên tiến nhất";
            $desc = "Bộ não sức mạnh tuyệt đối của cả hệ thống PC. Phù hợp để chơi các tựa game AAA cấu hình cao nhất, stream trực tiếp mượt mà, hay xử lý các phần mềm thiết kế đồ hoạ 3D (Blender, Premiere, Maya) cực kỳ nhanh chóng. Hỗ trợ băng thông PCIe 5.0 và DDR5.";
        } elseif (str_contains($name, 'vga') || str_contains($name, 'rtx')) {
            $specs = "Loại sản phẩm: Card màn hình rời (VGA)\nBộ nhớ (VRAM): GDDR6X 8GB - 24GB\nCuda Cores / Stream Processors: Xử lý siêu khủng\nCổng kết nối: HDMI 2.1a, DisplayPort 1.4a\nCông nghệ hỗ trợ: Ray Tracing, DLSS 3, Frame Generation\nTản nhiệt: Dàn đồng tản nhiệt khủng, 3 quạt làm mát";
            $desc = "Chiếc card đồ họa khao khát của mọi Game thủ và Nhà sáng tạo nội dung. Xử lý xuất sắc độ phân giải 4K, công nghệ Ray Tracing tái tạo ánh sáng chân thực như ngoài đời. Quá trình làm việc Render Video 4K/8K giảm thời gian xuống còn một phần tư so với card đời cũ.";
        } elseif (str_contains($name, 'mainboard')) {
            $specs = "Loại sản phẩm: Bo mạch chủ (Mainboard)\nSocket: Hỗ trợ CPU Intel / AMD thế hệ mới nhất\nKích thước: ATX / mATX\nKhe cắm RAM: 4 khe, hỗ trợ DDR5 bus tốc độ cực cao\nLưu trữ: Nhiều khe M.2 NVMe PCIe 4.0/5.0 có tản nhiệt\nKết nối mạng: Wi-Fi 6E, LAN 2.5G\nPhase nguồn: VRM dàn phase siêu khủng cấp điện ổn định";
            $desc = "Nền tảng vững chắc kết nối mọi linh kiện PC lại với nhau. Bo mạch chủ mang thiết kế cực ngầu với các khối tản nhiệt nhôm lớn và LED RGB. Khả năng ép xung (Overclock) ấn tượng, kéo tối đa sức mạnh của CPU và RAM mà không sợ sụt áp.";
        } else {
            $specs = "Loại sản phẩm: Linh kiện máy tính (RAM/SSD/Nguồn)\nChuẩn công nghệ: DDR5, NVMe PCIe 4.0, Chuẩn nguồn 80 Plus Gold\nTốc độ đọc/ghi: Băng thông khổng lồ, truyền dữ liệu trong nháy mắt\nĐộ bền: Tuổi thọ cao, bảo hành siêu tốc lên đến 3-5 năm\nTản nhiệt: Có trang bị miếng dán/khối nhôm tản nhiệt";
            $desc = "Linh kiện cốt lõi để dàn máy hoạt động ổn định và bung hết hiệu suất. Bộ nhớ truy xuất tốc độ cao loại bỏ hoàn toàn hiện tượng giật lag, load game nhanh như chớp mắt. Nguồn cung cấp dòng điện sạch, an toàn tuyệt đối cho toàn bộ hệ thống đắt tiền của bạn.";
        }
    }
    // Printers
    elseif ($product->CategoryId == 6) {
        if (str_contains($name, 'mã vạch') || str_contains($name, 'hoá đơn')) {
            $specs = "Loại máy: Máy in nhiệt trực tiếp / In mã vạch\nTốc độ in: 150mm/s - 200mm/s siêu nhanh\nĐộ phân giải: Sắc nét, dễ dàng quét mã\nKhổ giấy: 58mm / 80mm / Decal tem nhãn\nKết nối: USB, LAN (Tùy chọn Bluetooth/Wi-Fi)\nCắt giấy tự động: Có trang bị dao cắt siêu bền";
            $desc = "Thiết bị không thể thiếu cho các cửa hàng bán lẻ, siêu thị, nhà hàng quán ăn, shop thời trang hay kho bãi. Tốc độ in bill cực nhanh giúp tăng tốc độ thanh toán. Máy hoạt động bền bỉ, sử dụng công nghệ in nhiệt nên không bao giờ tốn tiền mua mực in.";
        } else {
            $specs = "Loại máy: Máy in Laser / Máy in phun màu đa năng\nChức năng: In, Scan, Copy (In 2 mặt tự động)\nTốc độ in trắng đen: Lên tới 30 - 40 trang/phút\nTốc độ in màu: Bản in màu sắc sống động\nĐộ phân giải: Lên đến 4800 x 1200 dpi\nKết nối: Mạng LAN, Wi-Fi, in qua thiết bị di động (AirPrint, Mopria)\nKhay giấy đa năng: Chứa 250 - 500 tờ";
            $desc = "Giải pháp in ấn hàng đầu dành cho doanh nghiệp văn phòng và cả gia đình. Chất lượng bản in văn bản cực kỳ sắc nét, bản in hình ảnh rực rỡ và chân thực. Trang bị hệ thống nạp giấy tự động ADF tiện lợi. Thiết kế tối giản, dễ dàng nạp mực và thay thế cartridge giúp tiết kiệm tối đa chi phí vận hành.";
        }
    }

    $product->Specifications = $specs;
    $product->Description = $desc;
    $product->save();
}

echo "All products have been updated with highly detailed and realistic Specifications and Descriptions!\n";
