@extends('layouts.app')

@section('title', 'Dịch Vụ Cho Thuê Thiết Bị IT - IT Equipment Rental')

@section('content')
<div class="breadcrumb-container">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            <li><a href="{{ url('/services') }}">Dịch vụ</a></li>
            <li>Cho Thuê Thiết Bị IT</li>
        </ul>
    </div>
</div>

<section style="background: linear-gradient(135deg, #f12711 0%, #f5af19 100%); color: white; padding: 80px 0;">
    <div class="container" style="display:flex; align-items:center; gap: 50px;">
        <div style="flex:1;">
            <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 20px;">Dịch Vụ Cho Thuê Thiết Bị IT Ngắn Hạn & Dài Hạn</h1>
            <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 30px; opacity: 0.9;">Tối ưu hóa chi phí đầu tư ban đầu (CAPEX) bằng giải pháp thuê Server, Laptop, Switch và Firewall. Chuyển đổi sang mô hình chi phí vận hành (OPEX) linh hoạt, phù hợp cho startup, sự kiện hoặc dự án ngắn hạn.</p>
            <a href="{{ url('/contact') }}" class="btn btn-dark btn-large" style="padding: 15px 35px; font-size: 1.1rem; background-color: #333; color: #fff;"><i class="fas fa-laptop"></i> Gửi yêu cầu cấu hình thuê</a>
        </div>
        <div style="flex:1;">
            <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=800&auto=format&fit=crop" style="width:100%; border-radius: 12px; box-shadow: 0 20px 40px rgba(0,0,0,0.3);" alt="IT Rental">
        </div>
    </div>
</section>

<section class="container" style="padding: 60px 0;">
    <h2 class="text-center" style="font-size: 2rem; margin-bottom: 40px;">Lợi ích khi thuê thiết bị tại Protech</h2>
    <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap: 30px;">
        <div style="padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align:center;">
            <i class="fas fa-chart-line" style="font-size: 3rem; color: var(--red); margin-bottom: 20px;"></i>
            <h3 style="font-size: 1.3rem; margin-bottom: 15px;">Tối Ưu Dòng Tiền</h3>
            <p style="color: #666; line-height: 1.6;">Không cần bỏ ra hàng trăm triệu đồng ngay từ đầu. Trả phí theo tháng giúp doanh nghiệp linh hoạt nguồn vốn.</p>
        </div>
        <div style="padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align:center;">
            <i class="fas fa-tools" style="font-size: 3rem; color: var(--blue); margin-bottom: 20px;"></i>
            <h3 style="font-size: 1.3rem; margin-bottom: 15px;">Bảo Trì & Thay Thế Miễn Phí</h3>
            <p style="color: #666; line-height: 1.6;">Nếu thiết bị phần cứng gặp lỗi, chúng tôi sẽ lập tức mang thiết bị tương đương đến thay thế trong vòng 4 giờ (SLA 4H).</p>
        </div>
        <div style="padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align:center;">
            <i class="fas fa-sync" style="font-size: 3rem; color: var(--green); margin-bottom: 20px;"></i>
            <h3 style="font-size: 1.3rem; margin-bottom: 15px;">Linh Hoạt Nâng Cấp</h3>
            <p style="color: #666; line-height: 1.6;">Dễ dàng nâng cấp RAM, CPU, hoặc đổi sang dòng Server cao hơn khi dự án của bạn đột ngột mở rộng quy mô.</p>
        </div>
    </div>
</section>
@endsection
