@extends('layouts.app')

@section('title', 'Bảo hành & Hỗ trợ (SLA)')

@section('content')
<div class="container margin-bottom-50" style="padding-top: 40px;">
    <h1 class="section-title">Chính sách Bảo hành & Hỗ trợ kỹ thuật (Warranty & SLA)</h1>
    
    <div class="html-content margin-top-30" style="background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); line-height: 1.8;">
        <h3>1. Bảo hành phần cứng chính hãng</h3>
        <p>Protech Systems cam kết 100% thiết bị hạ tầng phần cứng (Server, Router, Switch, Firewall, Laptop...) được phân phối và triển khai cho dự án là hàng chính hãng mới 100%, có đầy đủ CO/CQ.</p>
        <ul>
            <li><strong>Thời hạn bảo hành:</strong> Từ 12 đến 36 tháng tùy theo tiêu chuẩn của từng nhà sản xuất (Cisco, Dell, Fortinet, HP, MikroTik...).</li>
            <li><strong>Quy trình RMA (Return Merchandise Authorization):</strong> Hỗ trợ thủ tục bảo hành nhanh chóng, tiếp nhận và gửi đi trung tâm bảo hành hãng thay cho khách hàng.</li>
        </ul>

        <h3 class="margin-top-30">2. Cam kết mức độ dịch vụ (SLA - Service Level Agreement)</h3>
        <p>Đối với các khách hàng B2B có ký kết "Gói bảo trì và Giám sát hệ thống" với Protech Systems, chúng tôi đưa ra cam kết SLA khắt khe nhất để đảm bảo hệ thống vận hành liên tục:</p>
        <ul>
            <li><strong>Thời gian tiếp nhận sự cố:</strong> Dưới 30 phút kể từ khi nhận được thông báo qua Hotline/Email/Hệ thống ticket.</li>
            <li><strong>Hỗ trợ từ xa (Remote Support):</strong> Kỹ thuật viên sẽ can thiệp ngay lập tức qua Ultraviewer, TeamViewer hoặc VPN để xử lý các sự cố cấu hình phần mềm.</li>
            <li><strong>Hỗ trợ tại chỗ (On-site Support):</strong> Đối với các sự cố nghiêm trọng (Down mạng toàn hệ thống, Server vật lý bị lỗi), kỹ thuật viên sẽ có mặt tại site trong vòng 2h - 4h (tùy khu vực nội thành) để khắc phục sự cố.</li>
            <li><strong>Thiết bị thay thế tạm thời:</strong> Trong trường hợp phần cứng phải đem đi bảo hành dài ngày, chúng tôi hỗ trợ cho mượn thiết bị có tính năng tương đương để duy trì hệ thống mạng.</li>
        </ul>
    </div>
</div>
@endsection
