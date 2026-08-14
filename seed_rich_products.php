<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use Illuminate\Support\Str;

$products = Product::all();
$count = 0;

foreach ($products as $product) {
    $name = strtolower($product->Name);
    
    $desc = "";
    $specs = "";

    if (strpos($name, 'máy chủ hpe') !== false || strpos($name, 'server hpe') !== false) {
        $desc = "
            <h3>Giới thiệu Máy chủ HPE ProLiant</h3>
            <p>Bạn đang tìm kiếm một giải pháp máy chủ có khả năng mở rộng để cung cấp năng lượng cho khối lượng công việc dung lượng lớn, cường độ dữ liệu của mình?</p>
            <p>Máy chủ HPE ProLiant là một giải pháp 2U/1U có thể mở rộng, mang lại khả năng tính toán đặc biệt cho các môi trường đa dạng. Được hỗ trợ bởi Bộ xử lý Intel® Xeon® Scalable, tăng băng thông bộ nhớ và I/O PCIe tốc độ cao.</p>
            <h3>Đặc điểm cải tiến</h3>
            <ul>
                <li>Hỗ trợ bộ xử lý Intel® Xeon® thế hệ mới nhất với số lượng lõi vượt trội.</li>
                <li>Hỗ trợ bộ nhớ DDR5 lên đến nhiều Terabyte với băng thông cao giúp tăng hiệu suất.</li>
                <li>Bao gồm phần mềm quản lý máy chủ HPE iLO (Integrated Lights-Out) cho phép giám sát và cập nhật từ xa một cách an toàn.</li>
                <li>Khả năng cắm nóng ổ cứng, độ sẵn sàng cao chuẩn Enterprise.</li>
            </ul>
        ";
        $specs = "
            <table class='table table-bordered table-striped'>
                <tr><th style='width: 30%;'>Processors</th><td>Intel Xeon Scalable (Hỗ trợ từ 16 đến 60 lõi)</td></tr>
                <tr><th>Memory</th><td>Khe cắm bộ nhớ thông minh, hỗ trợ tối đa 8TB RAM DDR5 ECC</td></tr>
                <tr><th>Drive bays</th><td>Hỗ trợ 8 hoặc 12 ổ cứng LFF/SFF SAS/SATA/SSD Cắm nóng</td></tr>
                <tr><th>Quản lý hạ tầng</th><td>HPE iLO Standard với Intelligent Provisioning</td></tr>
                <tr><th>Power Supply</th><td>Nguồn dự phòng cắm nóng kép 800W hoặc 1600W (1+1 Redundant)</td></tr>
                <tr><th>Form Factor</th><td>Rackmount (1U hoặc 2U tùy cấu hình)</td></tr>
                <tr><th>Bảo mật</th><td>HPE TPM 2.0 trên bo mạch chủ. Tùy chọn khóa Bezel Kit.</td></tr>
            </table>
        ";
    }
    elseif (strpos($name, 'switch cisco') !== false || strpos($name, 'thiết bị chuyển mạch cisco') !== false) {
        $desc = "
            <h3>Giới thiệu Switch Cisco Catalyst</h3>
            <p>Cisco Catalyst là dòng thiết bị chuyển mạch (Switch) Layer 2/Layer 3 hàng đầu thế giới, mang đến kết nối mạng an toàn, tin cậy và liền mạch cho môi trường doanh nghiệp quy mô vừa và lớn.</p>
            <p>Được thiết kế để đơn giản hóa các hoạt động, thiết bị hỗ trợ cấu hình qua giao diện web trực quan, đồng thời tích hợp sẵn các cổng cấp nguồn PoE+ giúp triển khai dễ dàng Camera IP, Điện thoại IP và Bộ phát Wi-Fi.</p>
            <h3>Đặc điểm nổi bật</h3>
            <ul>
                <li>Tự động cấu hình thông minh (Smart Install) và quản lý tập trung qua Cisco DNA Center.</li>
                <li>Bảo mật vượt trội với tính năng TrustSec, MACsec mã hóa dữ liệu trên đường truyền.</li>
                <li>Hỗ trợ nguồn điện dự phòng và công nghệ Stacking giúp kết nối nhiều Switch thành một khối thống nhất.</li>
            </ul>
        ";
        $specs = "
            <table class='table table-bordered table-striped'>
                <tr><th style='width: 30%;'>Loại thiết bị</th><td>Managed Switch Layer 2/3 (Cisco Catalyst)</td></tr>
                <tr><th>Cổng giao tiếp</th><td>24/48 x 10/100/1000 Gigabit Ethernet ports</td></tr>
                <tr><th>Uplink Ports</th><td>4 x 1G SFP hoặc 4 x 10G SFP+ uplink</td></tr>
                <tr><th>PoE+ Budget</th><td>Hỗ trợ cấp nguồn PoE/PoE+ lên đến 370W hoặc 740W</td></tr>
                <tr><th>Băng thông chuyển mạch</th><td>Lên đến 176 Gbps hoặc cao hơn</td></tr>
                <tr><th>Khả năng Stacking</th><td>Cisco FlexStack-Plus / StackWise-160, băng thông stack 160 Gbps</td></tr>
                <tr><th>Tính năng phần mềm</th><td>Cisco IOS LAN Base / IP Base / LAN Lite</td></tr>
            </table>
        ";
    }
    elseif (strpos($name, 'camera') !== false || strpos($name, 'camera ai') !== false) {
        $desc = "
            <h3>Giới thiệu Camera An Ninh AI</h3>
            <p>Giải pháp Camera IP thông minh tích hợp Trí tuệ nhân tạo (AI) giúp bảo vệ an ninh doanh nghiệp 24/7 một cách chủ động. Không chỉ ghi hình siêu nét, hệ thống còn tự động phân tích hành vi để đưa ra cảnh báo chính xác nhất.</p>
            <h3>Đặc điểm cải tiến</h3>
            <ul>
                <li>Công nghệ học sâu (Deep Learning) giúp nhận diện chính xác khuôn mặt và biển số xe.</li>
                <li>Phân biệt mục tiêu (Người và Xe cộ), loại bỏ tới 95% báo động giả do vật nuôi hoặc thời tiết.</li>
                <li>Ống kính Starlight/DarkFighter cho khả năng nhìn xuyên màn đêm với hình ảnh có màu sắc nét.</li>
                <li>Hỗ trợ tính năng đếm người (People Counting) và vẽ Bản đồ nhiệt (Heatmap) rất phù hợp cho chuỗi bán lẻ.</li>
            </ul>
        ";
        $specs = "
            <table class='table table-bordered table-striped'>
                <tr><th style='width: 30%;'>Độ phân giải</th><td>4.0 Megapixel (2K+) hoặc 8.0 Megapixel (4K Ultra HD)</td></tr>
                <tr><th>Cảm biến hình ảnh</th><td>CMOS quét lũy tiến độ nhạy sáng cực cao (DarkFighter)</td></tr>
                <tr><th>Ống kính</th><td>Ống kính thay đổi tiêu cự tự động (Motorized Varifocal) 2.8mm - 12mm</td></tr>
                <tr><th>Hồng ngoại / Đèn trợ sáng</th><td>Tầm xa hồng ngoại thông minh (Smart IR) lên đến 50m - 80m</td></tr>
                <tr><th>Tính năng AI (Thông minh)</th><td>Nhận diện khuôn mặt, Phát hiện vượt hàng rào ảo, Báo động xâm nhập trái phép</td></tr>
                <tr><th>Chuẩn nén hình ảnh</th><td>H.265+ / H.265 / H.264 (Giúp tiết kiệm 80% dung lượng ổ cứng)</td></tr>
                <tr><th>Chống nước & Va đập</th><td>Tiêu chuẩn IP67 (Chống bụi, nước) và IK10 (Chống đập phá)</td></tr>
            </table>
        ";
    }
    elseif (strpos($name, 'bàn phím') !== false || strpos($name, 'ban phim') !== false) {
        $desc = "
            <h3>Giới thiệu Bàn Phím Cơ Cao Cấp</h3>
            <p>Nâng tầm trải nghiệm gõ phím của bạn với dòng bàn phím cơ cao cấp dành riêng cho dân văn phòng, lập trình viên và người dùng chuyên nghiệp. Thiết kế công thái học kết hợp cùng switch bấm siêu êm giúp giảm thiểu tối đa sự mệt mỏi khi làm việc trong thời gian dài.</p>
            <h3>Đặc điểm nổi bật</h3>
            <ul>
                <li>Trang bị hệ thống Switch cơ học tuyến tính (Linear) hoặc có khấc (Tactile) mang lại phản hồi phím hoàn hảo.</li>
                <li>Kết nối đa thiết bị linh hoạt: Bluetooth 5.0, Wireless 2.4Ghz qua receiver hoặc cáp Type-C tháo rời.</li>
                <li>Keycap chất liệu PBT Doubleshot siêu bền, chống bám mồ hôi và không bao giờ phai chữ.</li>
                <li>Hệ thống đèn LED nền (Backlight) sang trọng, hỗ trợ làm việc hiệu quả trong môi trường thiếu sáng.</li>
            </ul>
        ";
        $specs = "
            <table class='table table-bordered table-striped'>
                <tr><th style='width: 30%;'>Loại bàn phím</th><td>Bàn phím cơ không dây / có dây</td></tr>
                <tr><th>Layout (Bố cục)</th><td>Tenkeyless (TKL 87 phím), 75% hoặc Fullsize (104 phím)</td></tr>
                <tr><th>Switch type</th><td>Cherry MX / Gateron / Akko Switch (Có tùy chọn Hot-swap)</td></tr>
                <tr><th>Chất liệu Keycap</th><td>Nhựa PBT in khắc laser hoặc Doubleshot siêu bền</td></tr>
                <tr><th>Pin & Thời lượng</th><td>Pin sạc Lithium dung lượng lớn, sử dụng lên đến 30 - 45 ngày (tắt LED)</td></tr>
                <tr><th>Kết nối</th><td>Bluetooth 5.1 / Wireless 2.4G / USB Type-C</td></tr>
                <tr><th>Tương thích hệ điều hành</th><td>Windows, macOS, Linux, Android và iOS</td></tr>
            </table>
        ";
    }
    elseif (strpos($name, 'ups') !== false || strpos($name, 'bộ lưu điện') !== false) {
         $desc = "
            <h3>Giới thiệu Bộ Lưu Điện (UPS) Chuyên Dụng</h3>
            <p>Bảo vệ toàn diện hệ thống máy chủ, thiết bị mạng và dữ liệu quan trọng của doanh nghiệp khỏi các sự cố về nguồn điện. Bộ lưu điện (UPS) cung cấp nguồn năng lượng dự phòng sạch, ổn định và liên tục, ngăn chặn hiện tượng sập nguồn đột ngột gây hư hỏng phần cứng.</p>
            <h3>Đặc điểm cải tiến</h3>
            <ul>
                <li>Công nghệ chuyển đổi kép trực tuyến (Online Double Conversion) hoặc Line-Interactive cung cấp sóng sin chuẩn 100%.</li>
                <li>Màn hình LCD trực quan giúp dễ dàng theo dõi tải tiêu thụ, thời lượng pin và điện áp đầu vào/đầu ra.</li>
                <li>Tính năng tự động điều chỉnh điện áp (AVR) giúp kéo dài tuổi thọ ắc quy mà không cần xả pin liên tục.</li>
                <li>Quản lý qua mạng LAN: Hỗ trợ thẻ mạng SNMP cho phép quản trị viên giám sát tắt/mở máy chủ tự động từ xa.</li>
            </ul>
        ";
        $specs = "
            <table class='table table-bordered table-striped'>
                <tr><th style='width: 30%;'>Công suất nguồn (VA/W)</th><td>Tùy chọn từ 1000VA (800W) đến 3000VA (2700W)</td></tr>
                <tr><th>Công nghệ</th><td>Line-Interactive hoặc Online thuần (Pure Sine Wave)</td></tr>
                <tr><th>Thời gian lưu điện</th><td>Trung bình 15 - 30 phút ở mức nửa tải (Half Load)</td></tr>
                <tr><th>Thời gian sạc lại</th><td>Khoảng 3 giờ để nạp đầy 90% dung lượng ắc quy</td></tr>
                <tr><th>Giao tiếp quản lý</th><td>Cổng USB, SmartSlot (Card mạng SNMP tùy chọn), Cổng Serial RS-232</td></tr>
                <tr><th>Loại Ắc quy</th><td>Ắc quy Axit-chì kín khí (VRLA), có thể thay thế nóng (Hot-swappable)</td></tr>
                <tr><th>Bảo vệ quá tải</th><td>Ngắt mạch tự động khi phát hiện quá tải hoặc đoản mạch</td></tr>
            </table>
        ";
    }
    else {
        // Fallback for generic IT products
        $desc = "
            <h3>Giới thiệu Sản phẩm B2B Chuyên Nghiệp</h3>
            <p>Thiết bị công nghệ thông tin chính hãng được phân phối bởi Protech Systems, mang đến độ tin cậy và hiệu suất vượt trội cho môi trường làm việc cường độ cao của doanh nghiệp.</p>
            <p>Sản phẩm trải qua quy trình kiểm định chất lượng khắt khe, đi kèm gói dịch vụ bảo hành tận nơi chuẩn SLA (Service Level Agreement) cam kết thời gian khắc phục sự cố nhanh nhất.</p>
            <h3>Đặc điểm nổi bật</h3>
            <ul>
                <li>Hoạt động bền bỉ, ổn định 24/7 trong môi trường doanh nghiệp.</li>
                <li>Thiết kế tối giản, chuyên nghiệp, dễ dàng lắp đặt và bảo trì.</li>
                <li>Tích hợp các tiêu chuẩn bảo mật phần cứng tiên tiến nhất hiện nay.</li>
            </ul>
        ";
        $specs = "
            <table class='table table-bordered table-striped'>
                <tr><th style='width: 30%;'>Phân khúc sản phẩm</th><td>Dành cho Doanh nghiệp (Enterprise/Business Class)</td></tr>
                <tr><th>Nguồn gốc xuất xứ</th><td>Cam kết hàng chính hãng (Có đầy đủ CO/CQ)</td></tr>
                <tr><th>Khả năng tương thích</th><td>Tương thích hoàn hảo với các hệ thống hạ tầng IT tiêu chuẩn</td></tr>
                <tr><th>Vật liệu cấu thành</th><td>Hợp kim cao cấp, chống cháy nổ, chịu nhiệt tốt</td></tr>
                <tr><th>Tiêu chuẩn bảo hành</th><td>Bảo hành 12 - 36 tháng, hỗ trợ đổi trả 1-1 trong 30 ngày đầu</td></tr>
                <tr><th>Hỗ trợ kỹ thuật</th><td>Hỗ trợ tư vấn, cài đặt và khắc phục sự cố từ xa 24/7</td></tr>
            </table>
        ";
    }

    $product->Description = $desc;
    $product->Specifications = $specs;
    $product->save();
    $count++;
}

echo "Successfully updated rich HTML Description and Specifications for $count products.\n";
