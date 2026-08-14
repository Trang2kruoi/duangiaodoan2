@extends('layouts.app')

@section('title', 'Đặt hàng thành công')

@section('content')
<div class="container margin-top-50 margin-bottom-50">
    <div class="success-card text-center">
        <div class="success-icon-wrapper">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1 class="success-title">Đặt hàng thành công!</h1>
        <p class="success-subtitle">Cảm ơn bạn đã mua sắm tại Protech Systems. Mã đơn hàng của bạn là: <strong>#ORD-{{ $order->Id }}</strong></p>
        <p class="success-info">Chúng tôi đã gửi email xác nhận kèm thông tin chi tiết đơn hàng đến địa chỉ <strong>{{ $order->Email }}</strong>.</p>
        
        <div class="success-details-box text-left">
            <h3>Thông tin nhận hàng</h3>
            <div class="details-grid-2">
                <div>
                    <span>Họ tên người nhận:</span>
                    <strong>{{ $order->FullName }}</strong>
                </div>
                <div>
                    <span>Số điện thoại:</span>
                    <strong>{{ $order->PhoneNumber }}</strong>
                </div>
                <div class="span-2">
                    <span>Địa chỉ giao hàng:</span>
                    <strong>{{ $order->ShippingAddress }}</strong>
                </div>
                @if (!empty($order->OrderNotes))
                    <div class="span-2">
                        <span>Ghi chú đơn hàng:</span>
                        <em>{{ $order->OrderNotes }}</em>
                    </div>
                @endif
                <div>
                    <span>Thời gian đặt hàng:</span>
                    <strong>{{ \Carbon\Carbon::parse($order->OrderDate)->format('d/m/Y H:i') }}</strong>
                </div>
                <div>
                    <span>Hình thức thanh toán:</span>
                    <strong>{{ $order->PaymentMethod == "Online" ? "Chuyển khoản Online qua QR" : "Thanh toán khi nhận hàng (COD)" }}</strong>
                </div>
            </div>
            
            @if ($order->PaymentMethod == "Online")
                <div class="alert alert-success margin-top-20" style="padding: 15px; border-radius: 8px; border: 1px solid #c3e6cb; background-color: #d4edda; color: #155724;">
                    <p class="margin-bottom-0"><i class="fas fa-check-circle"></i> Chúng tôi đã ghi nhận yêu cầu thanh toán chuyển khoản của bạn. Đơn hàng sẽ được xử lý ngay sau khi hệ thống xác nhận khoản tiền.</p>
                </div>
            @endif
            
            <h3 class="margin-top-30">Chi tiết sản phẩm</h3>
            <div class="order-success-items">
                @foreach ($order->orderDetails as $item)
                    <div class="success-item-row">
                        <div class="success-item-name-qty">
                            <span class="product-name-txt">{{ optional($item->product)->Name }}</span>
                            <span class="product-qty-txt">x {{ $item->Quantity }}</span>
                        </div>
                        <span class="product-total-txt">{{ number_format($item->UnitPrice * $item->Quantity, 0, ',', '.') }} đ</span>
                    </div>
                @endforeach
                <hr />
                <div class="success-total-row">
                    <span>Tổng tiền thanh toán:</span>
                    <strong class="text-red">{{ number_format($order->TotalAmount, 0, ',', '.') }}&nbsp;đ</strong>
                </div>
            </div>
        </div>

        <div class="success-actions margin-top-30">
            <a href="{{ url('/') }}" class="btn btn-red btn-large"><i class="fas fa-home"></i> Quay lại trang chủ</a>
            <a href="{{ url('/products') }}" class="btn btn-gray btn-large"><i class="fas fa-shopping-bag"></i> Tiếp tục mua sắm</a>
        </div>
    </div>
</div>
@endsection
