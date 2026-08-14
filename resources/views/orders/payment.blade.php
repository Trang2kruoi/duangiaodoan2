@extends('layouts.app')

@section('title', 'Thanh toán trực tuyến')

@section('content')
<div class="breadcrumb-container">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            <li><a href="{{ url('/cart') }}">Giỏ hàng</a></li>
            <li><a href="{{ url('/checkout') }}">Thanh toán</a></li>
            <li>Chuyển khoản</li>
        </ul>
    </div>
</div>

<div class="container margin-top-50 margin-bottom-50">
    <div class="form-narrow-container" style="max-width: 600px;">
        <h1 class="page-title text-center"><i class="fas fa-qrcode text-red"></i> Thanh toán đơn hàng</h1>
        <p class="text-center text-muted">Vui lòng quét mã QR dưới đây để thanh toán cho đơn hàng <strong>#{{ $order->Id }}</strong> của bạn.</p>

        <div class="form-card margin-top-30 text-center">
            @php
                $formattedName = urlencode("PROTECH " . $order->Id);
                $accountName = urlencode("NGUYEN HUYNH THUY TRANG");
            @endphp
            
            <h4 style="color: var(--primary-color); font-weight: 700; margin-bottom: 20px;">Thông tin chuyển khoản</h4>
            
            <div style="display: flex; flex-direction: column; align-items: center; gap: 15px;">
                <img src="https://img.vietqr.io/image/VCB-9333818924-print.png?amount={{ (int)$order->TotalAmount }}&addInfo={{ $formattedName }}&accountName={{ $accountName }}" alt="VietQR Code" style="max-width: 250px; border: 1px solid #ddd; border-radius: 12px; box-shadow: 0 8px 16px rgba(0,0,0,0.1);" />
                
                <div style="text-align: left; width: 100%; max-width: 350px; font-size: 1rem; line-height: 1.8; margin-top: 15px; padding: 15px; background: #f9f9f9; border-radius: 8px;">
                    <p><strong>Ngân hàng:</strong> Vietcombank (VCB)</p>
                    <p><strong>Số tài khoản:</strong> <span style="font-family: monospace; font-size: 1.2rem; color: var(--primary-color); font-weight: bold;">9333818924</span></p>
                    <p><strong>Chủ tài khoản:</strong> NGUYỄN HUỲNH THUỲ TRANG</p>
                    <p><strong>Số tiền:</strong> <strong class="text-red" style="font-size: 1.1rem;">{{ number_format($order->TotalAmount, 0, ',', '.') }} đ</strong></p>
                    <p><strong>Nội dung CK:</strong> <span style="font-family: monospace; background: #eee; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 1rem;">PROTECH {{ $order->Id }}</span></p>
                </div>
            </div>

            <div class="margin-top-40">
                <div id="payment-status-container" style="padding: 15px; border-radius: 8px; background-color: #e8f4fd; color: #0056b3; font-weight: bold; margin-bottom: 15px; display: flex; align-items: center; justify-content: center; gap: 10px;">
                    <i class="fas fa-spinner fa-spin"></i> Đang chờ thanh toán...
                </div>
                <p class="text-danger" style="font-size: 0.9rem; margin-bottom: 15px;"><em>Lưu ý: Đơn hàng sẽ tự động được xác nhận ngay khi tiền vào tài khoản. Xin vui lòng không đóng trang này!</em></p>
                
                <a href="{{ url('/') }}" class="btn btn-gray btn-block margin-top-10">
                    <i class="fas fa-arrow-left"></i> Về trang chủ (Đơn hàng đã được ghi nhận)
                </a>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        let orderId = {{ $order->Id }};
        let checkInterval = setInterval(function() {
            fetch(`/checkout/payment-status/${orderId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'Paid') {
                        clearInterval(checkInterval);
                        let statusContainer = document.getElementById('payment-status-container');
                        statusContainer.style.backgroundColor = '#d4edda';
                        statusContainer.style.color = '#155724';
                        statusContainer.innerHTML = '<i class="fas fa-check-circle"></i> Thanh toán thành công! Đang chuyển hướng...';
                        
                        setTimeout(function() {
                            window.location.href = `/checkout/success/${orderId}`;
                        }, 2000);
                    }
                })
                .catch(error => console.error('Error checking payment status:', error));
        }, 3000); // Poll every 3 seconds
    });
</script>
@endsection
