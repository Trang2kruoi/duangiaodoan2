@extends('layouts.app')

@section('title', 'Thanh toán')

@section('content')
<div class="breadcrumb-container">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            <li><a href="{{ url('/cart') }}">Danh sách báo giá</a></li>
            <li>Gửi yêu cầu</li>
        </ul>
    </div>
</div>

<div class="container margin-bottom-50">
    <h1 class="page-title"><i class="fas fa-paper-plane"></i> Xác nhận thông tin yêu cầu</h1>

    <div class="checkout-layout">
        <!-- Left: Customer Form -->
        <div class="checkout-form-container">
            <h3 class="checkout-section-title">Thông tin Đối Tác Doanh Nghiệp</h3>
            
            <form action="{{ url('/checkout') }}" method="post" class="checkout-form">
                @csrf
                
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="text-danger">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                @if (session('ErrorMessage'))
                    <div class="alert alert-danger">
                        {{ session('ErrorMessage') }}
                    </div>
                @endif

                <div class="form-group">
                    <label for="FullName">Họ tên người đại diện <span class="text-red">*</span></label>
                    <input type="text" id="FullName" name="FullName" value="{{ old('FullName') }}" placeholder="Nhập đầy đủ họ và tên" required />
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="PhoneNumber">Số điện thoại liên hệ <span class="text-red">*</span></label>
                        <input type="tel" id="PhoneNumber" name="PhoneNumber" value="{{ old('PhoneNumber') }}" placeholder="Số điện thoại (Zalo/Hotline)" required />
                    </div>

                    <div class="form-group">
                        <label for="Email">Địa chỉ Email <span class="text-red">*</span></label>
                        <input type="email" id="Email" name="Email" value="{{ old('Email') }}" placeholder="Địa chỉ email để nhận hóa đơn" required />
                    </div>
                </div>

                <div class="form-group">
                    <label for="ShippingAddress">Địa chỉ Công ty / Nơi triển khai <span class="text-red">*</span></label>
                    <input type="text" id="ShippingAddress" name="ShippingAddress" value="{{ old('ShippingAddress') }}" placeholder="Nhập đầy đủ địa chỉ để kỹ sư lên kế hoạch khảo sát..." required />
                </div>

                <div class="form-group">
                    <label for="CompanyName">Tên công ty / Tổ chức</label>
                    <input type="text" id="CompanyName" name="CompanyName" value="{{ old('CompanyName') }}" placeholder="Nhập tên công ty" style="width: 100%; padding: 12px 15px; border: 1px solid var(--border-color); border-radius: var(--border-radius);" />
                </div>

                <div class="form-group">
                    <label for="CompanyScale">Quy mô nhân sự / Máy tính</label>
                    <select id="CompanyScale" name="CompanyScale" style="width: 100%; padding: 12px 15px; border: 1px solid var(--border-color); border-radius: var(--border-radius);">
                        <option value="">-- Chọn quy mô --</option>
                        <option value="<20">< 20 máy</option>
                        <option value="20-50">20 - 50 máy</option>
                        <option value="50-100">50 - 100 máy</option>
                        <option value=">100">> 100 máy</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Nhu cầu dịch vụ triển khai kèm theo (Có thể chọn nhiều)</label>
                    <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 10px;">
                        <label style="font-weight: normal; cursor: pointer;"><input type="checkbox" name="ServiceNeeds[]" value="Khảo sát thi công hạ tầng cáp"> Khảo sát thi công hạ tầng cáp</label>
                        <label style="font-weight: normal; cursor: pointer;"><input type="checkbox" name="ServiceNeeds[]" value="Cấu hình bảo mật mạng/Firewall"> Cấu hình bảo mật mạng/Firewall</label>
                        <label style="font-weight: normal; cursor: pointer;"><input type="checkbox" name="ServiceNeeds[]" value="Lắp đặt phòng Server-NAS"> Lắp đặt phòng Server-NAS</label>
                        <label style="font-weight: normal; cursor: pointer;"><input type="checkbox" name="ServiceNeeds[]" value="Mua sắm Laptop/thiết bị văn phòng"> Mua sắm Laptop/thiết bị văn phòng</label>
                        <label style="font-weight: normal; cursor: pointer;"><input type="checkbox" name="ServiceNeeds[]" value="Đăng ký bảo trì định kỳ"> Đăng ký bảo trì định kỳ</label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="OrderNotes">Ghi chú yêu cầu chi tiết (Tùy chọn)</label>
                    <textarea id="OrderNotes" name="OrderNotes" rows="4" placeholder="Mô tả chi tiết về nhu cầu băng thông, số lượng user, bảo mật...">{{ old('OrderNotes') }}</textarea>
                </div>

                <div class="checkout-payment-methods">
                    <h4 class="payment-title">Phương thức thanh toán hợp đồng dự kiến</h4>
                    
                    <!-- COD Option -->
                    <div class="payment-option active" style="margin-bottom: 15px;">
                        <input type="radio" id="cod" name="PaymentMethod" value="COD" checked onclick="togglePaymentMethod('COD')" />
                        <label for="cod">
                            <strong class="text-dark">Thanh toán theo nghiệm thu thực tế</strong>
                            <p class="payment-desc">Thanh toán bằng tiền mặt/chuyển khoản sau khi hai bên ký kết biên bản nghiệm thu hạng mục công trình.</p>
                        </label>
                    </div>

                    <!-- Online QR Option -->
                    <div class="payment-option" style="margin-bottom: 15px; display: flex; align-items: flex-start; gap: 12px;">
                        <input type="radio" id="online" name="PaymentMethod" value="Online" onclick="togglePaymentMethod('Online')" />
                        <label for="online">
                            <strong class="text-dark">Tạm ứng 50% bằng Chuyển khoản</strong>
                            <p class="payment-desc">Chuyển khoản tạm ứng trước để giữ ưu đãi. Thông tin tài khoản công ty sẽ hiển thị sau khi bạn bấm <strong>Gửi Yêu Cầu</strong>.</p>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-red btn-large btn-block margin-top-30">
                    <i class="fas fa-paper-plane"></i> Gửi Yêu Cầu Khảo Sát & Báo Giá
                </button>
            </form>
        </div>

        <!-- Right: Order Summary Preview -->
        <div class="checkout-summary-card">
            <h3 class="summary-title">Tóm tắt yêu cầu</h3>
            
            <div class="checkout-items-list">
                @foreach ($cart as $item)
                    <div class="checkout-item">
                        <div class="item-img-title">
                            @php $firstImg = explode(',', $item['ImageUrl'])[0]; @endphp
                            <img src="{{ asset(trim($firstImg)) }}" alt="{{ $item['Name'] }}" />
                            <div>
                                <h4 class="item-name">{{ $item['Name'] }}</h4>
                                <span class="item-qty">Số lượng: {{ $item['Quantity'] }}</span>
                            </div>
                        </div>
                        <span class="item-price">{{ number_format($item['Price'] * $item['Quantity'], 0, ',', '.') }}&nbsp;đ</span>
                    </div>
                @endforeach
            </div>

            <hr class="summary-divider" />
            
            <div class="summary-row">
                <span>Tạm tính:</span>
                <strong>{{ number_format($totalAmount, 0, ',', '.') }}&nbsp;đ</strong>
            </div>

            <div class="summary-row">
                <span>Phí khảo sát hiện trạng:</span>
                <span class="text-green font-weight-bold">Miễn phí</span>
            </div>

            <hr class="summary-divider" />

            <div class="summary-row total-row">
                <span>Tổng cộng:</span>
                <strong class="text-red">{{ number_format($totalAmount, 0, ',', '.') }}&nbsp;đ</strong>
            </div>
            
            <div class="safety-promise">
                <i class="fas fa-user-shield"></i>
                <span>Thông tin cá nhân của bạn được bảo mật tuyệt đối.</span>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function togglePaymentMethod(method) {
        const codOption = document.querySelector('input[id="cod"]').closest('.payment-option');
        const onlineOption = document.querySelector('input[id="online"]').closest('.payment-option');
        
        if (method === 'Online') {
            onlineOption.classList.add('active');
            codOption.classList.remove('active');
        } else {
            codOption.classList.add('active');
            onlineOption.classList.remove('active');
        }
    }
</script>
@endsection
