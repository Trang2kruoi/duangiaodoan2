@extends('layouts.app')

@section('title', 'Chính sách vận chuyển & Thanh toán')

@section('content')
<div class="breadcrumb-container">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            <li>Chính sách vận chuyển & Thanh toán</li>
        </ul>
    </div>
</div>

<div class="container page-content margin-bottom-50">
    <div class="policy-header" style="text-align: center; margin-bottom: 40px;">
        <h1 class="page-title" style="color: var(--primary-color); font-weight: 800; font-size: 2.2rem;">Chính Sách Vận Chuyển & Thanh Toán</h1>
        <p class="subtitle text-muted">Mua sắm tiện lợi, giao hàng thần tốc, thanh toán an toàn</p>
    </div>

    <div class="policy-body html-content" style="background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); line-height: 1.8;">
        
        <h2 style="color: var(--text-dark); margin-top: 0; border-bottom: 2px solid var(--border-color); padding-bottom: 10px;">A. CHÍNH SÁCH VẬN CHUYỂN</h2>
        
        <h3 style="margin-top: 20px;">1. Giao hàng Hỏa Tốc (Nội thành TP.HCM)</h3>
        <ul style="padding-left: 20px;">
            <li><strong>Khu vực áp dụng:</strong> Tất cả các quận nội thành TP.HCM (Trừ các huyện ngoại thành như Củ Chi, Cần Giờ...).</li>
            <li><strong>Thời gian giao:</strong> Trong vòng 2 - 4 tiếng kể từ khi chốt đơn thành công.</li>
            <li><strong>Cước phí:</strong> <strong>MIỄN PHÍ VẬN CHUYỂN</strong> cho mọi đơn hàng Laptop, Điện thoại, MacBook. Hỗ trợ tối đa 50.000đ phí giao hàng Grab/Ahamove cho các đơn phụ kiện.</li>
        </ul>

        <h3 style="margin-top: 20px;">2. Giao hàng Toàn Quốc (Chuyển phát nhanh)</h3>
        <ul style="padding-left: 20px;">
            <li><strong>Đối tác vận chuyển:</strong> Giao Hàng Tiết Kiệm (GHTK), Viettel Post, Nhất Tín Logistics.</li>
            <li><strong>Thời gian giao:</strong> Từ 2 - 5 ngày làm việc tùy thuộc vào khoảng cách địa lý (Không tính Chủ Nhật và Lễ/Tết).</li>
            <li><strong>Cước phí:</strong> Miễn phí vận chuyển toàn quốc cho đơn hàng có giá trị trên <strong>3.000.000 VNĐ</strong>. Dưới mức này phí ship sẽ tính theo biểu phí tiêu chuẩn của đối tác vận chuyển.</li>
        </ul>

        <h3 style="margin-top: 20px;">3. Trách nhiệm đóng gói và kiểm hàng (Đồng kiểm)</h3>
        <p>Tất cả hàng hóa được gửi đi từ Protech Systems đều được đóng gói đa lớp chống sốc, niêm phong bằng băng keo chuyên dụng có logo công ty. Chúng tôi khuyến khích khách hàng:</p>
        <ul style="padding-left: 20px;">
            <li><strong>Được phép quay video mở hộp (Unbox):</strong> Khách hàng vui lòng quay lại toàn bộ quá trình mở kiện hàng để làm bằng chứng nếu xảy ra sự cố (hàng bể vỡ, móp méo, thiếu phụ kiện).</li>
            <li><strong>Không hỗ trợ đồng kiểm bóc seal sản phẩm:</strong> Bạn có thể kiểm tra hình thức hộp bên ngoài, nhưng đối với các sản phẩm nguyên seal (như iPhone mới), việc bóc seal chỉ được thực hiện sau khi đã thanh toán thành công.</li>
        </ul>

        <h2 style="color: var(--text-dark); margin-top: 40px; border-bottom: 2px solid var(--border-color); padding-bottom: 10px;">B. HƯỚNG DẪN THANH TOÁN</h2>
        
        <p>Nhằm mang lại sự tiện lợi cao nhất, chúng tôi cung cấp nhiều phương thức thanh toán linh hoạt:</p>
        
        <h3 style="margin-top: 20px;">1. Thanh toán khi nhận hàng (COD)</h3>
        <ul style="padding-left: 20px;">
            <li>Khách hàng thanh toán tiền mặt trực tiếp cho nhân viên giao hàng khi nhận sản phẩm.</li>
            <li><em>Lưu ý:</em> Đối với các đơn hàng giá trị cao (trên 20.000.000đ), Protech Systems có thể yêu cầu đặt cọc trước một khoản phí nhỏ (từ 500k - 1 triệu đồng) để xác nhận đơn hàng, chống tình trạng bom hàng.</li>
        </ul>

        <h3 style="margin-top: 20px;">2. Chuyển khoản ngân hàng (Online/Quét mã QR)</h3>
        <ul style="padding-left: 20px;">
            <li>Phương thức an toàn, nhanh chóng và được khuyến khích nhất hiện nay.</li>
            <li>Khi chọn thanh toán Online, hệ thống sẽ hiển thị mã <strong>QR Code MB Bank</strong>. Bạn chỉ cần mở ứng dụng ngân hàng và quét mã để thanh toán mà không cần nhập thủ công số tài khoản.</li>
            <li>Nội dung chuyển khoản mặc định sẽ bao gồm Mã đơn hàng và Tên khách hàng.</li>
        </ul>
        <div style="background-color: #e8f5e9; border-left: 4px solid #4caf50; padding: 15px; margin-top: 15px;">
            <strong>Thông tin tài khoản chính thức:</strong><br>
            Ngân hàng: <strong>MB Bank (Ngân hàng Quân Đội)</strong><br>
            Số tài khoản: <strong>0333818924</strong><br>
            Chủ tài khoản: <strong>Nguyễn Huỳnh Thuỳ Trang</strong>
        </div>

        <h3 style="margin-top: 20px;">3. Quẹt thẻ tín dụng / Trả góp (Tại cửa hàng)</h3>
        <p>Hỗ trợ quẹt tất cả các loại thẻ (Visa, Mastercard, JCB, ATM nội địa) qua máy mPOS. Khách hàng cũng có thể làm thủ tục trả góp 0% lãi suất qua thẻ tín dụng của 26 ngân hàng liên kết trực tiếp tại showroom.</p>
    </div>
</div>
@endsection
