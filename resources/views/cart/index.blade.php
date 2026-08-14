@extends('layouts.app')

@section('title', 'Giỏ hàng')

@section('content')
<div class="breadcrumb-container">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            <li>Danh sách báo giá</li>
        </ul>
    </div>
</div>

<div class="container margin-bottom-50">
    <h1 class="page-title"><i class="fas fa-clipboard-list"></i> Danh sách thiết bị yêu cầu báo giá</h1>

    @if (!empty($cart) && count($cart) > 0)
        <div class="cart-layout">
            <!-- Left: Table of Cart Items -->
            <div class="cart-table-container">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th colspan="2">Thiết bị / Giải pháp</th>
                            <th>Đơn giá tạm tính</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cart as $item)
                            <tr id="cart-row-{{ $item['ProductId'] }}">
                                <td class="td-img">
                                    <a href="{{ url('/products/detail/' . $item['ProductId']) }}">
                                        @php $firstImg = explode(',', $item['ImageUrl'])[0]; @endphp
                                        <img id="cart-img-{{ $item['ProductId'] }}" src="{{ asset(trim($firstImg)) }}" alt="{{ $item['Name'] }}" class="cart-item-img" onerror="this.onerror=null;this.src='https://placehold.co/600x600/f9f9f9/a0a0a0?text=No+Image';" />
                                    </a>
                                </td>
                                <td class="td-name">
                                    <a href="{{ url('/products/detail/' . $item['ProductId']) }}" class="cart-item-name">{{ $item['Name'] }}</a>
                                    <span class="cart-item-sku">SKU: {{ $item['ProductId'] }}</span>
                                </td>
                                <td class="td-price">
                                    <span class="price-val">{{ number_format($item['Price'], 0, ',', '.') }}&nbsp;đ</span>
                                </td>
                                <td class="td-qty">
                                    <div class="cart-qty-control">
                                        <button type="button" class="btn-cart-qty" onclick="changeCartQty({{ $item['ProductId'] }}, -1)">-</button>
                                        <input type="number" id="cart-qty-{{ $item['ProductId'] }}" value="{{ $item['Quantity'] }}" min="1" readonly class="cart-qty-input" />
                                        <button type="button" class="btn-cart-qty" onclick="changeCartQty({{ $item['ProductId'] }}, 1)">+</button>
                                    </div>
                                </td>
                                <td class="td-total">
                                    <span id="item-total-{{ $item['ProductId'] }}" class="price-val text-red">{{ number_format($item['Price'] * $item['Quantity'], 0, ',', '.') }}&nbsp;đ</span>
                                </td>
                                <td class="td-action">
                                    <form action="{{ url('/cart/remove') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item['ProductId'] }}" />
                                        <button type="submit" class="btn-remove-item" title="Xóa khỏi giỏ hàng">
                                            <i class="far fa-trash-alt"></i> Xóa
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="cart-actions-row">
                    <a href="{{ url('/products') }}" class="btn btn-gray"><i class="fas fa-arrow-left"></i> Thêm thiết bị khác</a>
                </div>
            </div>

            <!-- Right: Order Summary -->
            <div class="cart-summary-card">
                <h3 class="summary-title">Tóm tắt yêu cầu</h3>
                
                <div class="summary-row">
                    <span>Tổng số lượng thiết bị:</span>
                    <strong id="summary-count">{{ array_sum(array_column($cart, 'Quantity')) }}</strong>
                </div>
                
                <div class="summary-row">
                    <span>Phí khảo sát & tư vấn:</span>
                    <span class="text-green font-weight-bold">Miễn phí</span>
                </div>
                
                <hr class="summary-divider" />
                
                @php
                    $total = 0;
                    foreach ($cart as $item) {
                        $total += $item['Price'] * $item['Quantity'];
                    }
                @endphp
                <div class="summary-row total-row">
                    <span>Tổng dự toán tạm tính:</span>
                    <strong id="summary-total" class="text-red">{{ number_format($total, 0, ',', '.') }}&nbsp;đ</strong>
                </div>

                <p class="vat-note">(Báo giá chính thức có thể thay đổi sau khi khảo sát thực tế)</p>

                <a href="{{ url('/checkout') }}" class="btn btn-red btn-block btn-large text-center margin-top-20">
                    <i class="fas fa-paper-plane"></i> Xác nhận & Gửi yêu cầu
                </a>
            </div>
        </div>
    @else
        <div class="empty-cart-box text-center">
            <div class="empty-icon"><i class="fas fa-clipboard"></i></div>
            <h2>Danh sách yêu cầu của bạn đang trống!</h2>
            <p>Vui lòng lựa chọn các thiết bị mạng, máy chủ hoặc combo giải pháp để chúng tôi có thể báo giá cho bạn.</p>
            <a href="{{ url('/products') }}" class="btn btn-red btn-large">Xem danh sách thiết bị</a>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function changeCartQty(productId, amount) {
        var qtyInput = document.getElementById('cart-qty-' + productId);
        var currentVal = parseInt(qtyInput.value);
        var newVal = currentVal + amount;
        if (newVal < 1) {
            return;
        }
        
        // AJAX to update cart
        var xhr = new XMLHttpRequest();
        xhr.open('POST', '{{ url("/cart/update") }}', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                var response = JSON.parse(xhr.responseText);
                if (response.success) {
                    qtyInput.value = newVal;
                    document.getElementById('item-total-' + productId).innerText = response.itemTotal;
                    document.getElementById('summary-total').innerText = response.totalAmount;
                    document.getElementById('summary-count').innerText = response.cartCount;
                    document.getElementById('cart-badge').innerText = response.cartCount;
                    showToast('Cập nhật số lượng thành công!');
                }
            }
        };
        xhr.send('product_id=' + productId + '&quantity=' + newVal);
    }
</script>
@endsection
