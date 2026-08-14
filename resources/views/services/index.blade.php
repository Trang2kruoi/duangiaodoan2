@extends('layouts.app')

@section('title', 'Dịch Vụ Kỹ Thuật')

@section('content')
<div class="breadcrumb-container">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            <li>Dịch Vụ Kỹ Thuật</li>
        </ul>
    </div>
</div>

<div class="container margin-bottom-50">
    <div class="section-header text-center">
        <h1 class="section-title">Dịch Vụ CNTT Trọn Gói Cho Doanh Nghiệp</h1>
        <p class="section-subtitle">Đồng hành cùng sự phát triển của doanh nghiệp bạn với hạ tầng công nghệ tối ưu</p>
    </div>

    <!-- Workflow 5 Bước -->
    <div class="workflow-section margin-top-50">
        <h3 class="text-center margin-bottom-30">Quy Trình Làm Việc Chuyên Nghiệp</h3>
        <div class="workflow-steps" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; text-align:center;">
            <div class="step-item" style="padding: 15px; background: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <div class="step-img-wrap" style="height: 140px; overflow: hidden; border-radius: 6px; margin-bottom: 15px;">
                    <img src="{{ asset('images/services/khaosat.png') }}" style="width: 100%; height: 100%; object-fit: cover;" alt="Khảo sát">
                </div>
                <h4>Bước 1</h4>
                <p>Khảo sát thực tế</p>
            </div>
            <div class="step-item" style="padding: 15px; background: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <div class="step-img-wrap" style="height: 140px; overflow: hidden; border-radius: 6px; margin-bottom: 15px;">
                    <img src="{{ asset('images/services/thietke.png') }}" style="width: 100%; height: 100%; object-fit: cover;" alt="Thiết kế">
                </div>
                <h4>Bước 2</h4>
                <p>Thiết kế sơ đồ</p>
            </div>
            <div class="step-item" style="padding: 15px; background: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <div class="step-img-wrap" style="height: 140px; overflow: hidden; border-radius: 6px; margin-bottom: 15px;">
                    <img src="{{ asset('images/services/baogia.png') }}" style="width: 100%; height: 100%; object-fit: cover;" alt="Báo giá">
                </div>
                <h4>Bước 3</h4>
                <p>Báo giá vật tư</p>
            </div>
            <div class="step-item" style="padding: 15px; background: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <div class="step-img-wrap" style="height: 140px; overflow: hidden; border-radius: 6px; margin-bottom: 15px;">
                    <img src="{{ asset('images/services/thicong.png') }}" style="width: 100%; height: 100%; object-fit: cover;" alt="Thi công">
                </div>
                <h4>Bước 4</h4>
                <p>Thi công lắp đặt</p>
            </div>
            <div class="step-item" style="padding: 15px; background: #fff; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <div class="step-img-wrap" style="height: 140px; overflow: hidden; border-radius: 6px; margin-bottom: 15px;">
                    <img src="{{ asset('images/services/bangiao.png') }}" style="width: 100%; height: 100%; object-fit: cover;" alt="Bàn giao">
                </div>
                <h4>Bước 5</h4>
                <p>Bàn giao & Nghiệm thu</p>
            </div>
        </div>
    </div>

    <!-- Compare Maintenance Packages -->
    <div class="maintenance-packages margin-top-50">
        <h3 class="text-center margin-bottom-30">Gói Bảo Trì Hệ Thống</h3>
        <table class="table table-bordered table-striped" style="width: 100%; border-collapse: collapse;">
            <thead class="bg-dark text-white">
                <tr>
                    <th style="padding:15px; border: 1px solid #ddd; width: 40%;">Tiêu Chí</th>
                    <th style="padding:15px; border: 1px solid #ddd; width: 30%; text-align:center;">Gói Cơ Bản (Theo Tháng)</th>
                    <th style="padding:15px; border: 1px solid #ddd; width: 30%; text-align:center;">Gói Giám Sát 24/7 (Theo Năm)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding:15px; border: 1px solid #ddd;">Hỗ trợ qua Ultraviewer/TeamViewer</td>
                    <td style="padding:15px; border: 1px solid #ddd; text-align:center; color:green;"><i class="fas fa-check"></i> Giờ hành chính</td>
                    <td style="padding:15px; border: 1px solid #ddd; text-align:center; color:green;"><i class="fas fa-check"></i> 24/7 Bất kể lễ tết</td>
                </tr>
                <tr>
                    <td style="padding:15px; border: 1px solid #ddd;">Kiểm tra định kỳ (On-site)</td>
                    <td style="padding:15px; border: 1px solid #ddd; text-align:center;">1 lần / Tháng</td>
                    <td style="padding:15px; border: 1px solid #ddd; text-align:center;">4 lần / Tháng (Hàng tuần)</td>
                </tr>
                <tr>
                    <td style="padding:15px; border: 1px solid #ddd;">Thời gian xử lý sự cố mạng/Server down</td>
                    <td style="padding:15px; border: 1px solid #ddd; text-align:center;">Trong vòng 8 - 12h</td>
                    <td style="padding:15px; border: 1px solid #ddd; text-align:center;">Có mặt tại site trong 2h - 4h</td>
                </tr>
                <tr>
                    <td style="padding:15px; border: 1px solid #ddd;">Bảo trì phần cứng (Vệ sinh máy, thay keo tản nhiệt)</td>
                    <td style="padding:15px; border: 1px solid #ddd; text-align:center; color:red;"><i class="fas fa-times"></i> Không bao gồm</td>
                    <td style="padding:15px; border: 1px solid #ddd; text-align:center; color:green;"><i class="fas fa-check"></i> Miễn phí 1 lần/Năm</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Giải Pháp Thiết Bị Hạ Tầng -->
    <div class="infrastructure-solutions margin-top-50">
        <h3 class="text-center margin-bottom-30">Các Giải Pháp Thiết Bị Hạ Tầng</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px;">
            <!-- Group 1 -->
            <div style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 4px solid var(--primary-color);">
                <h4 style="color: var(--primary-color); margin-bottom: 15px;"><i class="fas fa-shield-alt"></i> Mạng Core & Bảo Mật</h4>
                <p style="font-size: 0.95rem; color: #555; line-height: 1.6;"><strong>Công dụng:</strong> Đây là "trái tim" của hệ thống mạng. Các thiết bị như Router, Firewall, Core Switch, Access Point giúp kết nối nội bộ với Internet tốc độ cao, điều hướng dữ liệu, ngăn chặn mã độc, kiểm soát quyền truy cập và đảm bảo sóng Wi-Fi phủ rộng, ổn định.</p>
            </div>
            <!-- Group 2 -->
            <div style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 4px solid var(--blue);">
                <h4 style="color: var(--blue); margin-bottom: 15px;"><i class="fas fa-server"></i> Máy Chủ & Lưu Trữ</h4>
                <p style="font-size: 0.95rem; color: #555; line-height: 1.6;"><strong>Công dụng:</strong> Đóng vai trò là "bộ não" lưu trữ. Máy chủ vật lý (Server) dùng để vận hành các phần mềm doanh nghiệp (Kế toán, ERP). Tủ đĩa mạng (NAS/SAN) dùng để chia sẻ file tập trung và tự động sao lưu dữ liệu quan trọng mỗi ngày để phòng tránh rủi ro mất mát.</p>
            </div>
            <!-- Group 3 -->
            <div style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 4px solid var(--orange);">
                <h4 style="color: var(--orange); margin-bottom: 15px;"><i class="fas fa-tools"></i> Hạ Tầng Vật Lý & Nguồn</h4>
                <p style="font-size: 0.95rem; color: #555; line-height: 1.6;"><strong>Công dụng:</strong> Giúp hệ thống hoạt động bền bỉ. Tủ Rack bảo vệ và tản nhiệt cho thiết bị; hệ thống cáp mạng đảm bảo tín hiệu thông suốt; Bộ lưu điện (UPS) cung cấp điện dự phòng giúp máy chủ không bị sập nguồn đột ngột khi cúp điện.</p>
            </div>
            <!-- Group 4 -->
            <div style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 4px solid var(--green);">
                <h4 style="color: var(--green); margin-bottom: 15px;"><i class="fas fa-desktop"></i> Thiết Bị Giao Tiếp</h4>
                <p style="font-size: 0.95rem; color: #555; line-height: 1.6;"><strong>Công dụng:</strong> Bao gồm PC Văn phòng, hệ thống Hội nghị truyền hình, máy in và Tổng đài điện thoại (IP PBX). Phục vụ trực tiếp cho công việc hàng ngày của nhân viên, giúp liên lạc nội bộ miễn phí và họp trực tuyến chuyên nghiệp.</p>
            </div>
            <!-- Group 5 -->
            <div style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 4px solid var(--purple);">
                <h4 style="color: var(--purple); margin-bottom: 15px;"><i class="fas fa-video"></i> An Ninh & Giám Sát</h4>
                <p style="font-size: 0.95rem; color: #555; line-height: 1.6;"><strong>Công dụng:</strong> Bảo vệ tài sản vật lý của doanh nghiệp. Hệ thống Camera IP giám sát 24/7 sắc nét; máy chấm công & kiểm soát cửa (Access Control) sử dụng vân tay hoặc thẻ từ để giới hạn khu vực quan trọng như phòng Server.</p>
            </div>
        </div>
    </div>

    <div class="cta-section text-center margin-top-50" style="padding: 40px; background-color: #f8f9fa; border-radius: 8px;">
        <h3>Bạn cần tư vấn giải pháp và báo giá?</h3>
        <p class="margin-bottom-20">Hãy để lại thông tin, đội ngũ kỹ sư của Protech sẽ liên hệ tư vấn và khảo sát miễn phí cho doanh nghiệp của bạn.</p>
        <a href="{{ url('/contact') }}" class="btn btn-red btn-large"><i class="fas fa-clipboard-list"></i> Đăng ký tư vấn khảo sát</a>
    </div>
</div>
@endsection
