@extends('layouts.app')

@section('title', 'Giải Pháp Bảo Mật Mạng - Network Security')

@section('content')
<div class="breadcrumb-container">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            <li><a href="{{ url('/services') }}">Dịch vụ</a></li>
            <li>Giải Pháp Bảo Mật Mạng</li>
        </ul>
    </div>
</div>

<section style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 80px 0;">
    <div class="container" style="display:flex; align-items:center; gap: 50px;">
        <div style="flex:1;">
            <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 20px;">Bảo Vệ Hạ Tầng Mạng Doanh Nghiệp Toàn Diện</h1>
            <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 30px; opacity: 0.9;">Giải pháp tường lửa thế hệ mới (NGFW), chống tấn công DDoS và thiết lập VPN an toàn. Ngăn chặn triệt để rò rỉ dữ liệu với công nghệ bảo mật hàng đầu thế giới từ Cisco, Fortinet, và Palo Alto.</p>
            <a href="{{ url('/contact') }}" class="btn btn-red btn-large" style="padding: 15px 35px; font-size: 1.1rem;"><i class="fas fa-shield-alt"></i> Đăng ký tư vấn miễn phí</a>
        </div>
        <div style="flex:1;">
            <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=800&auto=format&fit=crop" style="width:100%; border-radius: 12px; box-shadow: 0 20px 40px rgba(0,0,0,0.3);" alt="Network Security">
        </div>
    </div>
</section>

<section class="container" style="padding: 60px 0;">
    <h2 class="text-center" style="font-size: 2rem; margin-bottom: 40px;">Tại sao doanh nghiệp cần nâng cấp bảo mật mạng?</h2>
    <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap: 30px;">
        <div style="padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align:center;">
            <i class="fas fa-user-secret" style="font-size: 3rem; color: var(--red); margin-bottom: 20px;"></i>
            <h3 style="font-size: 1.3rem; margin-bottom: 15px;">Phòng chống Ransomware</h3>
            <p style="color: #666; line-height: 1.6;">Ngăn chặn mã độc tống tiền xâm nhập vào máy chủ kế toán và dữ liệu nội bộ qua các lỗ hổng mạng.</p>
        </div>
        <div style="padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align:center;">
            <i class="fas fa-network-wired" style="font-size: 3rem; color: var(--blue); margin-bottom: 20px;"></i>
            <h3 style="font-size: 1.3rem; margin-bottom: 15px;">Mạng SD-WAN & VPN An Toàn</h3>
            <p style="color: #666; line-height: 1.6;">Kết nối an toàn giữa chi nhánh, trụ sở và nhân viên làm việc từ xa (Work From Home) với dữ liệu được mã hóa chuẩn IPsec.</p>
        </div>
        <div style="padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align:center;">
            <i class="fas fa-lock" style="font-size: 3rem; color: var(--green); margin-bottom: 20px;"></i>
            <h3 style="font-size: 1.3rem; margin-bottom: 15px;">Zero Trust Architecture</h3>
            <p style="color: #666; line-height: 1.6;">Xây dựng kiến trúc không tin cậy bất kỳ ai, yêu cầu xác thực 2 lớp (2FA) trước khi truy cập vào hạ tầng Core.</p>
        </div>
    </div>
</section>

@endsection
