<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Article;
use Illuminate\Support\Str;

$articles = [
    [
        'Title' => 'Xu hướng Công nghệ 2026: Trí tuệ Nhân tạo (AI) Tích hợp Hoàn Toàn Trên Thiết Bị Di Động',
        'Summary' => 'Năm 2026 đánh dấu cột mốc quan trọng khi AI không còn phụ thuộc vào đám mây mà được xử lý trực tiếp trên chip di động, mang lại tốc độ và độ bảo mật tuyệt đối.',
        'Content' => '<p>Trong năm 2026, chúng ta đang chứng kiến sự bùng nổ của <strong>Edge AI (AI tại biên)</strong>. Các vi xử lý thế hệ mới từ Apple, Qualcomm và MediaTek đã tích hợp NPU (Neural Processing Unit) với hiệu năng vượt trội, cho phép xử lý hàng tỷ tham số AI ngay trên điện thoại mà không cần kết nối Internet.</p>
        <p>Điều này đồng nghĩa với việc trợ lý ảo sẽ phản hồi lập tức, khả năng dịch thuật thời gian thực siêu chính xác và tính năng chỉnh sửa ảnh, video bằng AI diễn ra hoàn toàn bảo mật trên thiết bị. Sự thay đổi này không chỉ tiết kiệm pin mà còn giải quyết triệt để các lo ngại về quyền riêng tư dữ liệu.</p>',
        'ImageUrl' => 'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?q=80&w=600&auto=format&fit=crop',
    ],
    [
        'Title' => 'Rò Rỉ Thiết Kế Apple iPhone 18 Pro Max: Camera Ẩn Dưới Màn Hình và Loại Bỏ Hoàn Toàn Nút Vật Lý',
        'Summary' => 'Những thông tin rò rỉ mới nhất năm 2026 cho thấy iPhone 18 Pro Max sẽ là một cuộc cách mạng thiết kế với màn hình vô khuyết và thiết kế unibody hoàn mỹ.',
        'Content' => '<p>Dù phải tới tháng 9 năm 2026 mới chính thức ra mắt, những nguyên mẫu rò rỉ từ các nhà cung ứng đã tiết lộ Apple cuối cùng đã thành công trong việc đưa cụm FaceID và Camera selfie xuống dưới màn hình. Điều này mang lại một mặt trước hoàn toàn liền mạch, không còn Dynamic Island.</p>
        <p>Bên cạnh đó, các phím bấm vật lý như nút nguồn và âm lượng được thay thế bằng hệ thống cảm ứng lực (Solid-State Buttons) siêu nhạy kết hợp Haptic Engine. Chiếc iPhone của năm 2026 giống như một khối kính cường lực pha lê không tì vết.</p>',
        'ImageUrl' => 'https://images.unsplash.com/photo-1512054502232-10a0a035d672?q=80&w=600&auto=format&fit=crop',
    ],
    [
        'Title' => 'NVIDIA Ra Mắt Card Đồ Họa RTX 6090: Sức Mạnh Vượt Qua Mọi Tưởng Tượng Của Game Thủ',
        'Summary' => 'Với kiến trúc Rubin mới nhất năm 2026, RTX 6090 được hứa hẹn mang lại hiệu năng gấp đôi thế hệ 5090 tiền nhiệm, mở ra kỷ nguyên chơi game 8K/120Hz.',
        'Content' => '<p>Sự kiện GTC 2026 vừa qua đã khiến cả thế giới công nghệ chấn động khi CEO Jensen Huang chính thức giới thiệu <strong>NVIDIA GeForce RTX 6090</strong>. Với 32GB VRAM GDDR7 siêu tốc và công nghệ Ray Tracing đa nhân mới, card đồ họa này có khả năng "nhai gọn" mọi tựa game AAA ở độ phân giải 8K với mức khung hình trên 120fps.</p>
        <p>Ngoài ra, công nghệ DLSS 4 sử dụng AI sinh hình ảnh (Generative Frame) giúp tối ưu hóa phần cứng ở mức chưa từng có. Tuy nhiên, mức công suất tiêu thụ điện (TDP) lên tới 600W sẽ đòi hỏi bộ nguồn tối thiểu 1000W từ hệ thống của người dùng.</p>',
        'ImageUrl' => 'https://images.unsplash.com/photo-1591488320449-011701bb6704?q=80&w=600&auto=format&fit=crop',
    ],
    [
        'Title' => '[Tuyển Dụng Tháng 7/2026] Protech Systems Mở Rộng Quy Mô Khắp TP.HCM, Tuyển Dụng Hàng Loạt Vị Trí',
        'Summary' => 'Nhằm đáp ứng nhu cầu mua sắm thiết bị công nghệ bùng nổ cuối năm 2026, hệ thống bán lẻ Protech Systems thông báo đợt tuyển dụng lớn nhất năm với nhiều chế độ đãi ngộ hấp dẫn.',
        'Content' => '<p>Bước vào giai đoạn nửa cuối năm 2026, <strong>Protech Systems</strong> đang trong quá trình mở rộng hệ thống Cửa hàng chính tại Quận 12 để phục vụ số lượng lớn khách hàng yêu cầu trải nghiệm thực tế các siêu phẩm công nghệ.</p>
        <p>Chúng tôi đang tìm kiếm các ứng viên tài năng, đam mê công nghệ cho các vị trí:</p>
        <ul>
            <li><strong>Nhân viên Tư vấn Bán hàng (Store Associate):</strong> Thu nhập 10-15 triệu. Không yêu cầu kinh nghiệm, được đào tạo từ A-Z về sản phẩm.</li>
            <li><strong>Kỹ thuật viên Sửa chữa phần cứng (PC/Laptop/Máy in):</strong> Thu nhập 12-18 triệu. Có chuyên môn tháo lắp, kiểm tra lỗi thiết bị.</li>
            <li><strong>Chuyên viên Content & Marketing:</strong> Chịu trách nhiệm review sản phẩm và viết bài cho website.</li>
        </ul>
        <p>Quyền lợi bao gồm BHXH đầy đủ, thưởng doanh số hàng tháng và cơ hội thăng tiến lên Cửa hàng phó chỉ sau 6 tháng. Nộp ngay CV tại mục <strong>Tuyển Dụng</strong> trên menu website!</p>',
        'ImageUrl' => 'https://images.unsplash.com/photo-1573164574572-cb89e39749b4?q=80&w=600&auto=format&fit=crop',
    ],
    [
        'Title' => 'Kỷ Nguyên Kết Nối Mới 2026: Mạng Wi-Fi 8 Dần Phổ Biến và Bước Đệm Tới Mạng 6G',
        'Summary' => 'Năm 2026 đánh dấu sự xuất hiện của các thiết bị phát sóng Wi-Fi 8 chuẩn thương mại, mang đến tốc độ truyền tải khủng khiếp lên tới 100 Gbps cho các hệ thống nhà thông minh.',
        'Content' => '<p>Khi mà Wi-Fi 7 vừa trở nên quen thuộc, IEEE đã bắt đầu thông qua các tiêu chuẩn sơ bộ cho <strong>Wi-Fi 8 (802.11bn)</strong> trong năm 2026. Điểm nhấn lớn nhất không chỉ là tốc độ tối đa vượt ngưỡng 100 Gbps mà là công nghệ <em>Ultra-Reliable Low Latency Communication (URLLC)</em>, giúp độ trễ giảm xuống gần bằng 0.</p>
        <p>Điều này tác động mạnh mẽ đến các xu hướng công nghệ khác như Kính thực tế ảo (VR/AR) và Xe tự lái. Đồng thời, mạng di động 6G cũng đang trong giai đoạn thử nghiệm cuối cùng tại một số quốc gia lớn, hứa hẹn mở ra một xã hội kết nối tức thời, nơi thế giới ảo và thực hòa làm một.</p>',
        'ImageUrl' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=600&auto=format&fit=crop',
    ]
];

foreach ($articles as $data) {
    Article::create([
        'Title' => $data['Title'],
        'Slug' => Str::slug($data['Title']),
        'Summary' => $data['Summary'],
        'Content' => $data['Content'],
        'ImageUrl' => $data['ImageUrl'],
        'CreatedDate' => now() // Will be current time in 2026
    ]);
}

echo "Successfully added 5 new articles for 2026!\n";
