@extends('layouts.app')

@section('title', 'Chính sách Bảo mật & NDA')

@section('content')
<div class="container margin-bottom-50" style="padding-top: 40px;">
    <h1 class="section-title">Chính sách Bảo mật Thông tin (Privacy Policy & NDA)</h1>
    
    <div class="html-content margin-top-30" style="background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); line-height: 1.8;">
        <h3>1. Thỏa thuận bảo mật (NDA)</h3>
        <p>Protech Systems cam kết bảo mật tuyệt đối mọi thông tin liên quan đến:</p>
        <ul>
            <li>Sơ đồ hạ tầng mạng, cấu trúc hệ thống của doanh nghiệp.</li>
            <li>Cấu hình IP, port, thông tin quản trị tài khoản thiết bị (Router, Firewall, Server).</li>
            <li>Dữ liệu nội bộ và các thông tin chiến lược của doanh nghiệp đối tác.</li>
        </ul>
        <p>Chúng tôi cam kết không tiết lộ, mua bán hay trao đổi thông tin này cho bất kỳ bên thứ ba nào dưới mọi hình thức, trừ khi có yêu cầu bằng văn bản từ cơ quan pháp luật có thẩm quyền.</p>

        <h3 class="margin-top-30">2. Bảo mật dữ liệu trên Website</h3>
        <p>Thông tin thu thập thông qua Form "Đăng ký nhận báo giá" bao gồm: Họ tên, Số điện thoại, Email doanh nghiệp và quy mô hạ tầng mạng.</p>
        <p>Tất cả dữ liệu được mã hóa SSL/TLS. Chúng tôi chỉ sử dụng thông tin này phục vụ cho mục đích tư vấn giải pháp, gửi báo giá và chăm sóc khách hàng. Protech Systems tuyệt đối không sử dụng thông tin của đối tác để gửi thư rác (spam).</p>

        <h3 class="margin-top-30">3. Tiêu chuẩn lưu trữ</h3>
        <p>Tài liệu cấu hình hệ thống sau khi bàn giao dự án sẽ được lưu trữ dưới dạng file mã hóa (hoặc bàn giao toàn bộ bản cứng cho đối tác và xóa bản mềm) theo thỏa thuận NDA ký kết ban đầu giữa hai bên.</p>
    </div>
</div>
@endsection
