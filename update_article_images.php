<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Article;

// Update iPhone Article
$iphoneArticle = Article::find(1);
if ($iphoneArticle) {
    $iphoneArticle->Content = '<p>Khung viền Titanium siêu nhẹ, viền màn hình mỏng nhất thế giới cùng camera zoom quang 5X là những điểm nhấn đáng giá trên iPhone 15 Pro Max.</p>
<div style="text-align: center; margin: 25px 0;">
    <img src="https://images.unsplash.com/photo-1695048133142-1a20484d2569?q=80&w=800&auto=format&fit=crop" alt="iPhone 15 Pro Max Titanium" style="max-width: 100%; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08);" />
    <p style="font-size: 0.95em; color: #666; margin-top: 10px; font-style: italic;">Thiết kế viền Titanium nhám sang trọng, siêu nhẹ trên iPhone 15 Pro Max</p>
</div>
<ul>
    <li style="margin-bottom: 8px;">Hiệu năng vượt trội với chip A17 Pro tiến trình 3nm</li>
    <li style="margin-bottom: 8px;">Camera tele với công nghệ tetraprism zoom quang học 5X</li>
    <li style="margin-bottom: 8px;">Cổng sạc USB-C tốc độ cao thay thế hoàn toàn Lightning</li>
</ul>
<div style="text-align: center; margin: 25px 0;">
    <img src="https://images.unsplash.com/photo-1696446702206-8b2c2ebec85a?q=80&w=800&auto=format&fit=crop" alt="Camera iPhone 15 Pro Max" style="max-width: 100%; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08);" />
    <p style="font-size: 0.95em; color: #666; margin-top: 10px; font-style: italic;">Cụm 3 camera sau siêu lớn hỗ trợ quay video không gian (Spatial Video)</p>
</div>
<p>Nhìn chung, đây đích thị là chiếc điện thoại toàn diện nhất năm, vô đối ở cả khả năng chơi game lẫn quay phim chuyên nghiệp.</p>';
    $iphoneArticle->save();
}

// Update Laptop Article
$laptopArticle = Article::find(2);
if ($laptopArticle) {
    $laptopArticle->Content = '<p>Lập trình viên (IT) cần một chiếc máy tính có cấu hình mạnh mẽ, RAM tối thiểu 16GB và bàn phím gõ thoải mái trong thời gian dài. Các dòng máy trạm như Thinkpad hay hệ sinh thái MacOS của Macbook Pro luôn là những ứng viên hàng đầu.</p>
<div style="text-align: center; margin: 25px 0;">
    <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?q=80&w=800&auto=format&fit=crop" alt="MacBook Pro cho Coder" style="max-width: 100%; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08);" />
    <p style="font-size: 0.95em; color: #666; margin-top: 10px; font-style: italic;">MacBook Pro luôn là sự lựa chọn số 1 của các Lập trình viên vì sự ổn định tuyệt đối</p>
</div>
<h3 style="color: var(--primary-red); margin-top: 30px;">1. Apple MacBook Pro 14 inch (M-Series)</h3>
<p>Sở hữu chip Silicon siêu mạnh, màn hình Mini-LED sắc nét và thời lượng pin "vô đối" có thể dùng cả ngày để build code mà không cần cắm sạc. Môi trường Unix cũng rất thân thiện với các công cụ phát triển phần mềm.</p>
<div style="text-align: center; margin: 25px 0;">
    <img src="https://images.unsplash.com/photo-1593642702821-c823b281617e?q=80&w=800&auto=format&fit=crop" alt="ThinkPad X1 Carbon" style="max-width: 100%; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08);" />
    <p style="font-size: 0.95em; color: #666; margin-top: 10px; font-style: italic;">Bàn phím ThinkPad - Huyền thoại không thể thay thế cho dân lập trình</p>
</div>
<h3 style="color: var(--primary-red); margin-top: 30px;">2. Lenovo ThinkPad X1 Carbon Gen 11</h3>
<p>Dành cho các Coder trung thành với hệ điều hành Windows/Linux. Bàn phím ThinkPad là huyền thoại không có đối thủ, cực kỳ êm ái, hành trình sâu phím, vô cùng phù hợp cho việc gõ hàng vạn dòng code mỗi ngày mà không bị mỏi tay.</p>';
    $laptopArticle->save();
}

echo "Successfully added images to the two articles!\n";
