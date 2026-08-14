@extends('layouts.app')

@section('title', 'Di Dời & Thi Công Hạ Tầng - Infrastructure Relocation')

@section('content')
<div class="breadcrumb-container">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            <li><a href="{{ url('/services') }}">Dịch vụ</a></li>
            <li>Di Dời & Thi Công Hạ Tầng</li>
        </ul>
    </div>
</div>

<section style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; padding: 80px 0;">
    <div class="container" style="display:flex; align-items:center; gap: 50px;">
        <div style="flex:1;">
            <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 20px;">Di Dời & Thi Công Hạ Tầng Data Center Chuyên Nghiệp</h1>
            <p style="font-size: 1.1rem; line-height: 1.8; margin-bottom: 30px; opacity: 0.9;">Dịch vụ di dời toàn bộ hệ thống máy chủ, tủ Rack, thiết bị mạng từ văn phòng cũ sang văn phòng mới. Đảm bảo an toàn tuyệt đối cho phần cứng và dữ liệu, giảm thiểu tối đa thời gian Downtime của hệ thống (Zero-Downtime Migration).</p>
            <a href="{{ url('/contact') }}" class="btn btn-dark btn-large" style="padding: 15px 35px; font-size: 1.1rem; background-color: #333; color: #fff;"><i class="fas fa-truck"></i> Yêu cầu khảo sát mặt bằng</a>
        </div>
        <div style="flex:1;">
            <img src="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=800&auto=format&fit=crop" style="width:100%; border-radius: 12px; box-shadow: 0 20px 40px rgba(0,0,0,0.3);" alt="IT Relocation">
        </div>
    </div>
</section>

<section class="container" style="padding: 60px 0;">
    <h2 class="text-center" style="font-size: 2rem; margin-bottom: 40px;">Quy Trình Di Dời An Toàn Tuyệt Đối</h2>
    <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap: 30px;">
        <div style="padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align:center;">
            <i class="fas fa-search-location" style="font-size: 3rem; color: var(--blue); margin-bottom: 20px;"></i>
            <h3 style="font-size: 1.3rem; margin-bottom: 15px;">1. Khảo Sát & Lên Phương Án</h3>
            <p style="color: #666; line-height: 1.6;">Khảo sát hệ thống điện, lạnh, kết nối cáp quang tại vị trí mới. Đánh dấu (Labeling) toàn bộ dây mạng và thiết bị tại vị trí cũ.</p>
        </div>
        <div style="padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align:center;">
            <i class="fas fa-box" style="font-size: 3rem; color: var(--orange); margin-bottom: 20px;"></i>
            <h3 style="font-size: 1.3rem; margin-bottom: 15px;">2. Tháo Dỡ & Đóng Gói</h3>
            <p style="color: #666; line-height: 1.6;">Shut down hệ thống theo chuẩn quy trình. Tháo dỡ Server/Switch cẩn thận và đóng gói bằng vật liệu chống sốc, chống tĩnh điện.</p>
        </div>
        <div style="padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align:center;">
            <i class="fas fa-server" style="font-size: 3rem; color: var(--green); margin-bottom: 20px;"></i>
            <h3 style="font-size: 1.3rem; margin-bottom: 15px;">3. Lắp Đặt & Vận Hành Lại</h3>
            <p style="color: #666; line-height: 1.6;">Vận chuyển bằng xe chuyên dụng giảm xóc. Ráp thiết bị vào tủ Rack mới, đi dây cáp (Cable Management) thẩm mỹ và bật nguồn Test hệ thống.</p>
        </div>
    </div>
</section>
@endsection
