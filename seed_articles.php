<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Article;
use Illuminate\Support\Str;

$articles = [
    [
        'Title' => 'Xu hướng bảo mật mạng doanh nghiệp trong kỷ nguyên số 2026',
        'Summary' => 'Bảo mật thông tin không còn là tùy chọn mà là yếu tố sống còn. Cùng điểm qua các xu hướng phòng chống tấn công mạng mới nhất.',
        'ImageUrl' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=1200&auto=format&fit=crop',
        'Content' => '<h2>1. Đặt vấn đề về an toàn thông tin</h2><p>Trong năm 2026, các cuộc tấn công mạng nhằm vào hệ thống của doanh nghiệp quy mô vừa và lớn đang trở nên tinh vi hơn bao giờ hết. Sự gia tăng của các phần mềm tống tiền (Ransomware) và đánh cắp dữ liệu đòi hỏi các công ty phải liên tục cập nhật công nghệ phòng thủ.</p>' . str_repeat('<p>Hệ thống tường lửa (Firewall) thế hệ mới hiện nay không chỉ chặn các cổng kết nối một cách cứng nhắc, mà còn sử dụng học máy (Machine Learning) để phân tích hành vi của người dùng và thiết bị, qua đó phát hiện các nguy cơ tiềm ẩn ngay từ bên trong hệ thống nội bộ mạng.</p>', 10) . '<h2>2. Zero Trust Architecture</h2>' . str_repeat('<p>Kiến trúc Zero Trust (Không tin tưởng bất kỳ ai) đang là nền tảng mà mọi hệ thống mạng hiện đại hướng tới. Mỗi yêu cầu truy cập từ bất kỳ nhân viên nào, dù ngồi trong hay ngoài văn phòng, đều phải được xác thực nghiêm ngặt.</p>', 10) . '<h2>3. Giải pháp từ Protech Systems</h2>' . str_repeat('<p>Với kinh nghiệm nhiều năm triển khai hạ tầng bảo mật, Protech Systems luôn đưa các giải pháp tiên tiến nhất từ Fortinet và Cisco vào mô hình của khách hàng, đảm bảo dữ liệu được an toàn tuyệt đối trước các đợt sóng tấn công phức tạp.</p>', 10),
    ],
    [
        'Title' => 'Cách xây dựng hạ tầng máy chủ cho công ty khởi nghiệp (Startup)',
        'Summary' => 'Làm thế nào để các Startup có thể xây dựng một hệ thống máy chủ đủ mạnh nhưng vẫn tối ưu hóa chi phí đầu tư ban đầu?',
        'ImageUrl' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=1200&auto=format&fit=crop',
        'Content' => '<h2>1. Bài toán chi phí cho Startup</h2><p>Các công ty khởi nghiệp thường đối mặt với bài toán ngân sách hạn hẹp nhưng lại có nhu cầu phát triển công nghệ rất lớn. Việc mua sắm hệ thống máy chủ (Server) như thế nào để vừa tiết kiệm vừa đáp ứng tốt công việc là một câu hỏi khó.</p>' . str_repeat('<p>Ban đầu, nhiều doanh nghiệp có xu hướng lựa chọn nền tảng Cloud. Tuy nhiên, khi dữ liệu lớn lên, chi phí duy trì Cloud hàng tháng trở thành một gánh nặng khổng lồ. Đó là lúc họ nghĩ đến việc trang bị một máy chủ vật lý On-Premise.</p>', 10) . '<h2>2. Lựa chọn cấu hình phù hợp</h2>' . str_repeat('<p>Đối với quy mô khoảng 20-50 nhân sự, một máy chủ dạng tháp (Tower Server) từ Dell hoặc HP với vi xử lý Xeon cơ bản và khoảng 64GB RAM là một sự khởi đầu hoàn hảo. Chi phí đầu tư ban đầu rơi vào khoảng vài chục triệu đồng nhưng sẽ không phát sinh thêm chi phí duy trì cố định.</p>', 10) . '<h2>3. Mở rộng trong tương lai</h2>' . str_repeat('<p>Hệ thống cần được thiết kế theo hướng có khả năng mở rộng (Scalability). Doanh nghiệp có thể lắp thêm RAM, thay thế ổ cứng dung lượng lớn hơn hoặc nâng cấp thành hệ thống Server Rack khi số lượng nhân sự tăng đột biến lên hàng trăm người.</p>', 10),
    ],
    [
        'Title' => 'Chuyển đổi số trong quản lý dữ liệu với thiết bị lưu trữ mạng NAS',
        'Summary' => 'Lưu trữ mạng NAS đang dần thay thế các giải pháp chia sẻ file truyền thống nhờ tính linh hoạt, bảo mật và khả năng phân quyền tuyệt vời.',
        'ImageUrl' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=1200&auto=format&fit=crop',
        'Content' => '<h2>1. Bất cập của phương pháp lưu trữ cũ</h2><p>Hàng ngày, các doanh nghiệp sản xuất ra một lượng lớn tài liệu, file thiết kế, hóa đơn... Nếu chỉ lưu trên máy tính cá nhân hoặc ổ cứng di động, nguy cơ mất dữ liệu do ổ cứng hỏng hoặc virus mã hóa là rất cao.</p>' . str_repeat('<p>Bên cạnh đó, việc chia sẻ file dung lượng lớn qua Zalo, Email hay Skype gặp rất nhiều giới hạn, đồng thời dữ liệu bị phân tán, khó quản lý tập trung và dễ xảy ra tình trạng rò rỉ tài liệu mật ra bên ngoài.</p>', 10) . '<h2>2. NAS là gì và tại sao lại cần thiết?</h2>' . str_repeat('<p>NAS (Network Attached Storage) giống như một đám mây nội bộ của riêng doanh nghiệp bạn. Tất cả dữ liệu được lưu tại một thiết bị duy nhất đặt ở công ty, nhưng mọi nhân viên có thể truy cập bằng tài khoản riêng biệt thông qua kết nối mạng nội bộ hoặc từ xa.</p>', 10) . '<h2>3. Quản lý phân quyền chuyên nghiệp</h2>' . str_repeat('<p>Giám đốc có thể xem toàn bộ dữ liệu, kế toán chỉ xem được thư mục chứng từ, nhân sự chỉ xem được hồ sơ lương. Việc phân quyền chi tiết này kết hợp với khả năng tự động sao lưu định kỳ đã giúp NAS trở thành thiết bị không thể thiếu trong quy trình chuyển đổi số của mọi công ty.</p>', 10),
    ],
    [
        'Title' => 'Tối ưu hóa hệ thống mạng Wi-Fi cho văn phòng hiện đại đa thiết bị',
        'Summary' => 'Mạng Wi-Fi chập chờn, tốc độ chậm làm giảm hiệu suất làm việc. Bí quyết thiết lập mạng không dây chịu tải cao.',
        'ImageUrl' => 'https://images.unsplash.com/photo-1520869562399-e7745947ab5c?q=80&w=1200&auto=format&fit=crop',
        'Content' => '<h2>1. Vấn đề "Nút thắt cổ chai" mạng không dây</h2><p>Trong một văn phòng có 50 nhân viên, số lượng thiết bị kết nối Wi-Fi thực tế có thể lên đến 150 thiết bị (gồm Laptop, Điện thoại, Máy tính bảng, Máy in...). Nếu sử dụng các bộ phát Wi-Fi dân dụng thông thường, mạng sẽ lập tức bị "nghẽn" (bottleneck).</p>' . str_repeat('<p>Tình trạng rớt mạng liên tục, không lấy được địa chỉ IP hay tốc độ truy cập chậm chạp gây ức chế lớn cho nhân viên và ảnh hưởng trực tiếp đến kết quả kinh doanh, đặc biệt là trong các cuộc họp trực tuyến quan trọng.</p>', 10) . '<h2>2. Giải pháp Wi-Fi chuyên dụng (Enterprise)</h2>' . str_repeat('<p>Các bộ phát Wi-Fi (Access Point) cấp doanh nghiệp từ Cisco, Aruba hay Ubiquiti UniFi mang đến khả năng chịu tải lên tới hàng trăm thiết bị cùng lúc nhờ vi xử lý cực mạnh và các công nghệ ăng-ten đa hướng MU-MIMO hiện đại.</p>', 10) . '<h2>3. Quản lý mạng Roaming liền mạch</h2>' . str_repeat('<p>Nhờ hệ thống điều khiển trung tâm (Controller), người dùng có thể cầm laptop di chuyển từ phòng họp này sang phòng họp khác mà kết nối không hề bị gián đoạn. Công nghệ Roaming tự động chuyển thiết bị sang bộ phát gần nhất, sóng khỏe nhất, đảm bảo tính ổn định tuyệt đối.</p>', 10),
    ],
    [
        'Title' => 'Ứng dụng AI trong hệ thống camera giám sát an ninh doanh nghiệp',
        'Summary' => 'Không chỉ để ghi hình, Camera hiện nay đã được tích hợp Trí tuệ nhân tạo (AI) giúp nhận diện khuôn mặt, đếm số lượng người và phát hiện hành vi bất thường.',
        'ImageUrl' => 'https://images.unsplash.com/photo-1557597774-9d273605dfa9?q=80&w=1200&auto=format&fit=crop',
        'Content' => '<h2>1. Sự thay đổi trong công nghệ an ninh</h2><p>Trước đây, camera chỉ đóng vai trò như một thiết bị ghi hình và lưu trữ, người dùng phải ngồi hàng giờ để xem lại video khi có sự cố. Nhưng với sự bùng nổ của AI, chiếc camera đã trở nên "thông minh" hơn rất nhiều.</p>' . str_repeat('<p>Các chip xử lý AI tích hợp sẵn trên camera cho phép chúng tự động phân tích khung hình theo thời gian thực (Real-time). Nếu có người lạ đột nhập vào khu vực cấm lúc nửa đêm, hệ thống sẽ lập tức gửi cảnh báo trực tiếp về điện thoại của bộ phận an ninh.</p>', 10) . '<h2>2. Nhận diện khuôn mặt và chấm công</h2>' . str_repeat('<p>Công nghệ nhận diện khuôn mặt có độ chính xác lên đến 99%. Thay vì phải quẹt thẻ hay bấm vân tay, nhân viên chỉ cần bước qua cửa là hệ thống đã nhận diện và ghi nhận chấm công tự động, rất vệ sinh và tránh ùn tắc vào giờ cao điểm.</p>', 10) . '<h2>3. Phân tích dữ liệu khách hàng (Retail Analytics)</h2>' . str_repeat('<p>Trong môi trường chuỗi cửa hàng bán lẻ, Camera AI có thể đếm chính xác số lượng khách ra vào, phân tích khu vực khách hàng nán lại lâu nhất (Heatmap). Điều này mang lại dữ liệu vô cùng quý giá cho bộ phận Marketing để điều chỉnh chiến lược trưng bày sản phẩm.</p>', 10),
    ]
];

$count = 0;
foreach ($articles as $articleData) {
    $exists = Article::where('Title', $articleData['Title'])->exists();
    if (!$exists) {
        Article::create([
            'Title' => $articleData['Title'],
            'Slug' => Str::slug($articleData['Title']),
            'Summary' => $articleData['Summary'],
            'Content' => $articleData['Content'],
            'ImageUrl' => $articleData['ImageUrl'],
            'CreatedDate' => now()->subDays(rand(1, 30))
        ]);
        $count++;
    }
}

echo "Created " . $count . " new articles.\n";
