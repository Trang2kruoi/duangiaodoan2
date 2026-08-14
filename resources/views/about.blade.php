@extends('layouts.app')

@section('title', 'Giới thiệu')

@section('content')
<div class="breadcrumb-container">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            <li>Giới thiệu</li>
        </ul>
    </div>
</div>

<div class="container page-content margin-bottom-50">
    <div class="about-hero">
        <div class="about-hero-text">
            <h1 class="page-title">Hồ sơ năng lực Protech Systems B2B</h1>
            <p class="subtitle">Giải pháp công nghệ toàn diện cho doanh nghiệp hiện đại</p>
        </div>
    </div>

    <!-- Company Intro -->
    <section class="about-intro-grid" style="grid-template-columns: 1fr;">
        <div class="about-intro-content">
            <h2>Về Protech Systems</h2>
            <p><strong>Protech Systems</strong> là đơn vị hàng đầu trong lĩnh vực cung cấp và triển khai các giải pháp hạ tầng Công Nghệ Thông Tin (IT Infrastructure) dành cho khối khách hàng doanh nghiệp (B2B).</p>
            <p>Với đội ngũ kỹ sư chuyên môn cao và là đối tác chiến lược của các hãng công nghệ lớn như Cisco, Fortinet, MikroTik, Dell, HP và Synology, chúng tôi cam kết mang đến những hệ thống Mạng - Máy Chủ - Lưu trữ hoạt động ổn định, bảo mật và khả năng mở rộng không giới hạn, đáp ứng mọi bài toán chuyển đổi số của doanh nghiệp.</p>
        </div>
    </section>

    <!-- Mission - Vision - Values -->
    <!-- Vision -->
    <section class="margin-bottom-30" style="background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid var(--primary-color); display: flex; align-items: center; gap: 30px;">
        <div style="font-size: 3.5rem; color: var(--primary-color); width: 80px; text-align: center;">
            <i class="fas fa-eye"></i>
        </div>
        <div>
            <h2 style="margin-bottom: 10px; font-size: 1.8rem;">Tầm nhìn</h2>
            <p style="font-size: 1.1rem; line-height: 1.6; color: #555; margin: 0;">Trở thành System Integrator (Nhà tích hợp hệ thống) uy tín số 1 tại Việt Nam, mang lại sự tin cậy tuyệt đối cho hàng ngàn doanh nghiệp trong nước và quốc tế.</p>
        </div>
    </section>

    <!-- Mission -->
    <section class="margin-bottom-30" style="background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid var(--primary-color); display: flex; align-items: center; gap: 30px;">
        <div style="font-size: 3.5rem; color: var(--primary-color); width: 80px; text-align: center;">
            <i class="fas fa-bullseye"></i>
        </div>
        <div>
            <h2 style="margin-bottom: 10px; font-size: 1.8rem;">Sứ mệnh</h2>
            <p style="font-size: 1.1rem; line-height: 1.6; color: #555; margin: 0;">Đồng hành cùng sự phát triển của doanh nghiệp bằng việc xây dựng một hạ tầng CNTT vững chắc, tối ưu hóa chi phí và bảo vệ an toàn dữ liệu khỏi mọi rủi ro.</p>
        </div>
    </section>

    <!-- Core Values -->
    <section class="margin-bottom-50" style="background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-left: 5px solid var(--primary-color); display: flex; align-items: center; gap: 30px;">
        <div style="font-size: 3.5rem; color: var(--primary-color); width: 80px; text-align: center;">
            <i class="fas fa-handshake"></i>
        </div>
        <div>
            <h2 style="margin-bottom: 10px; font-size: 1.8rem;">Giá trị cốt lõi</h2>
            <p style="font-size: 1.1rem; line-height: 1.6; color: #555; margin: 0;">
                <strong>Chuyên nghiệp & Chuẩn mực:</strong> Tuân thủ khắt khe các tiêu chuẩn kỹ thuật quốc tế.<br>
                <strong>Cam kết SLA:</strong> Luôn hỗ trợ nhanh chóng và đảm bảo hệ thống vận hành liên tục 24/7.
            </p>
        </div>
    </section>

    <!-- Milestones -->
    <section class="about-milestones">
        <h2 class="section-title text-center margin-bottom-30">Dấu ấn phát triển dự án</h2>
        <div class="timeline">
            <div class="timeline-item">
                <div class="timeline-badge">2023</div>
                <div class="timeline-panel">
                    <h4>Thành lập & Xây dựng hạ tầng mạng chuyên sâu</h4>
                    <p>Khởi nguồn với mục tiêu chuyên biệt, tư vấn và thi công thành công hệ thống hạ tầng mạng cốt lõi cho các công ty và doanh nghiệp lớn nhỏ.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-badge">2024</div>
                <div class="timeline-panel">
                    <h4>Đẩy mạnh Giải pháp Bảo mật (Security)</h4>
                    <p>Trở thành đối tác phân phối và triển khai giải pháp Firewall chuyên nghiệp từ Fortinet, Sophos. Bảo vệ an toàn dữ liệu cho hơn 50+ khách hàng doanh nghiệp.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-badge">2025</div>
                <div class="timeline-panel">
                    <h4>Triển khai Data Center Mini & Server</h4>
                    <p>Mở rộng mảng thiết kế và xây dựng phòng máy chủ (Server Room), cung cấp Server Dell/HP và hệ thống lưu trữ NAS Synology chuyên dụng.</p>
                </div>
            </div>
            <div class="timeline-item">
                <div class="timeline-badge">2026</div>
                <div class="timeline-panel">
                    <h4>Chuyển đổi B2B Toàn Diện</h4>
                    <p>Ra mắt cổng thông tin Protech Systems B2B với các gói Combo giải pháp tối ưu cho mọi loại hình văn phòng. Đáp ứng mọi yêu cầu tích hợp hệ thống quy mô lớn.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- DỊCH VỤ (Tích hợp từ trang dịch vụ cũ) -->
    <hr style="margin: 60px 0; border: 0; border-top: 1px solid #eaeaea;">
    <div class="section-header text-center margin-bottom-50">
        <h2 class="section-title">Dịch Vụ CNTT Trọn Gói Cho Doanh Nghiệp</h2>
        <p class="section-subtitle">Đồng hành cùng sự phát triển của doanh nghiệp bạn với hạ tầng công nghệ tối ưu</p>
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
            <div style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 4px solid #1976d2;">
                <h4 style="color: #1976d2; margin-bottom: 15px;"><i class="fas fa-server"></i> Máy Chủ & Lưu Trữ</h4>
                <p style="font-size: 0.95rem; color: #555; line-height: 1.6;"><strong>Công dụng:</strong> Đóng vai trò là "bộ não" lưu trữ. Máy chủ vật lý (Server) dùng để vận hành các phần mềm doanh nghiệp (Kế toán, ERP). Tủ đĩa mạng (NAS/SAN) dùng để chia sẻ file tập trung và tự động sao lưu dữ liệu quan trọng mỗi ngày để phòng tránh rủi ro mất mát.</p>
            </div>
            <!-- Group 3 -->
            <div style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 4px solid #f57c00;">
                <h4 style="color: #f57c00; margin-bottom: 15px;"><i class="fas fa-tools"></i> Hạ Tầng Vật Lý & Nguồn</h4>
                <p style="font-size: 0.95rem; color: #555; line-height: 1.6;"><strong>Công dụng:</strong> Giúp hệ thống hoạt động bền bỉ. Tủ Rack bảo vệ và tản nhiệt cho thiết bị; hệ thống cáp mạng đảm bảo tín hiệu thông suốt; Bộ lưu điện (UPS) cung cấp điện dự phòng giúp máy chủ không bị sập nguồn đột ngột khi cúp điện.</p>
            </div>
            <!-- Group 4 -->
            <div style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 4px solid #388e3c;">
                <h4 style="color: #388e3c; margin-bottom: 15px;"><i class="fas fa-desktop"></i> Thiết Bị Giao Tiếp</h4>
                <p style="font-size: 0.95rem; color: #555; line-height: 1.6;"><strong>Công dụng:</strong> Bao gồm PC Văn phòng, hệ thống Hội nghị truyền hình, máy in và Tổng đài điện thoại (IP PBX). Phục vụ trực tiếp cho công việc hàng ngày của nhân viên, giúp liên lạc nội bộ miễn phí và họp trực tuyến chuyên nghiệp.</p>
            </div>
            <!-- Group 5 -->
            <div style="background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 4px solid #7b1fa2;">
                <h4 style="color: #7b1fa2; margin-bottom: 15px;"><i class="fas fa-video"></i> An Ninh & Giám Sát</h4>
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
