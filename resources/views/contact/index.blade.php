@extends('layouts.app')

@section('title', 'Đăng Ký Tư Vấn & Báo Giá')

@section('content')
<div class="breadcrumb-container">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            <li>Liên hệ & Báo giá</li>
        </ul>
    </div>
</div>

<div class="container margin-bottom-50">
    <div class="contact-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-top: 40px;">
        <div class="contact-info-panel">
            <h2 class="section-title">Thông Tin Liên Hệ</h2>
            <p class="margin-bottom-20">Protech Systems chuyên cung cấp giải pháp CNTT toàn diện cho doanh nghiệp. Vui lòng để lại thông tin, đội ngũ tư vấn sẽ liên hệ với bạn trong vòng 24h.</p>
            
            <div class="contact-detail-item margin-bottom-15">
                <i class="fas fa-map-marker-alt text-red" style="font-size: 1.5rem; margin-right: 15px; vertical-align: middle;"></i>
                <span style="font-weight: 500;">Trụ sở chính: 123 Đường Công Nghệ, Quận 12, TP. Hồ Chí Minh</span>
            </div>
            <div class="contact-detail-item margin-bottom-20">
                <i class="fas fa-map-marker-alt text-red" style="font-size: 1.5rem; margin-right: 15px; vertical-align: middle;"></i>
                <span style="font-weight: 500;">Chi nhánh Hà Nội: Tòa nhà Keangnam, Khu đô thị mới Cầu Giấy, Nam Từ Liêm, Hà Nội</span>
            </div>
            <div class="contact-detail-item margin-bottom-20">
                <i class="fas fa-phone-alt text-red" style="font-size: 1.5rem; margin-right: 15px; vertical-align: middle;"></i>
                <span style="font-weight: 500;">Hotline B2B: 1900 8888 (Phím 2)</span>
            </div>
            <div class="contact-detail-item margin-bottom-20">
                <i class="fas fa-envelope text-red" style="font-size: 1.5rem; margin-right: 15px; vertical-align: middle;"></i>
                <span style="font-weight: 500;">Email dự án: protechsystems@gmail.com</span>
            </div>
            <div class="contact-map margin-top-30">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.5132741062075!2d106.70175551526053!3d10.771971892324634!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f4139eb9f87%3A0xc3433ed60afb19ea!2sBitexco%20Financial%20Tower!5e0!3m2!1svi!2s!4v1655355535555!5m2!1svi!2s" width="100%" height="400" style="border:0; border-radius: 8px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>

        <div class="contact-form-panel" style="background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <h3 class="margin-bottom-20">Gửi Yêu Cầu Khảo Sát & Báo Giá</h3>
            @if(session('SuccessMessage'))
                <div class="alert alert-success" style="padding: 15px; background: #d4edda; color: #155724; border-radius: 5px; margin-bottom: 20px;">
                    {{ session('SuccessMessage') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" style="padding: 15px; background: #f8d7da; color: #721c24; border-radius: 5px; margin-bottom: 20px;">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/contact') }}" method="POST">
                @csrf
                <div class="form-group margin-bottom-15">
                    <label for="FullName">Họ và tên người liên hệ <span class="text-red">*</span></label>
                    <input type="text" class="form-control" id="FullName" name="FullName" required placeholder="Nhập họ và tên">
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group margin-bottom-15">
                        <label for="PhoneNumber">Số điện thoại <span class="text-red">*</span></label>
                        <input type="tel" class="form-control" id="PhoneNumber" name="PhoneNumber" pattern="^(0)[0-9]{9}$" required placeholder="09xxxxxxx">
                    </div>
                    <div class="form-group margin-bottom-15">
                        <label for="Email">Email doanh nghiệp <span class="text-red">*</span></label>
                        <input type="email" class="form-control" id="Email" name="Email" required placeholder="email@company.com">
                    </div>
                </div>

                <div class="form-group margin-bottom-15">
                    <label for="CompanyName">Tên công ty / Tổ chức</label>
                    <input type="text" class="form-control" id="CompanyName" name="CompanyName" placeholder="Nhập tên công ty">
                </div>

                <div class="form-group margin-bottom-15">
                    <label for="CompanyScale">Quy mô nhân sự / Máy tính</label>
                    <select class="form-control" id="CompanyScale" name="CompanyScale">
                        <option value="">-- Chọn quy mô --</option>
                        <option value="<20">< 20 máy</option>
                        <option value="20-50">20 - 50 máy</option>
                        <option value="50-100">50 - 100 máy</option>
                        <option value=">100">> 100 máy</option>
                    </select>
                </div>

                <div class="form-group margin-bottom-15">
                    <label>Nhu cầu dịch vụ (Có thể chọn nhiều)</label>
                    <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 10px;">
                        <label style="font-weight: normal; cursor: pointer;"><input type="checkbox" name="ServiceNeeds[]" value="Khảo sát thi công hạ tầng cáp"> Khảo sát thi công hạ tầng cáp</label>
                        <label style="font-weight: normal; cursor: pointer;"><input type="checkbox" name="ServiceNeeds[]" value="Cấu hình bảo mật mạng/Firewall"> Cấu hình bảo mật mạng/Firewall</label>
                        <label style="font-weight: normal; cursor: pointer;"><input type="checkbox" name="ServiceNeeds[]" value="Lắp đặt phòng Server-NAS"> Lắp đặt phòng Server-NAS</label>
                        <label style="font-weight: normal; cursor: pointer;"><input type="checkbox" name="ServiceNeeds[]" value="Mua sắm Laptop/thiết bị văn phòng"> Mua sắm Laptop/thiết bị văn phòng</label>
                        <label style="font-weight: normal; cursor: pointer;"><input type="checkbox" name="ServiceNeeds[]" value="Đăng ký bảo trì định kỳ"> Đăng ký bảo trì định kỳ</label>
                    </div>
                </div>

                <div class="form-group margin-bottom-20">
                    <label for="Message">Mô tả tình trạng mạng / Yêu cầu bổ sung</label>
                    <textarea class="form-control" id="Message" name="Message" rows="4" placeholder="Chi tiết yêu cầu của bạn..."></textarea>
                </div>

                <button type="submit" class="btn btn-red btn-large" style="width: 100%; font-size: 1.1rem; padding: 15px;">
                    <i class="fas fa-paper-plane"></i> Gửi yêu cầu khảo sát & Báo giá miễn phí
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
