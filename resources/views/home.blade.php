@extends('layouts.app')

@section('title', 'Giải Pháp Doanh Nghiệp (B2B)')

@section('content')
<!-- Hero Banner Section -->
<section class="hero-banner-section">
    <div class="hero-slider">
        <div class="slide active" style="background-image: linear-gradient(to right, rgba(0,0,0,0.9), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=1600&auto=format&fit=crop');">
            <div class="container hero-content">
                <span class="hero-badge" style="background-color: var(--primary-color); letter-spacing: 1px;"><i class="fas fa-building"></i> Giải Pháp B2B Chuyên Nghiệp</span>
                <h1 class="hero-title" style="font-size: 3.5rem;">Hạ Tầng CNTT<br/>Toàn Diện Cho Doanh Nghiệp</h1>
                <p class="hero-description" style="font-size: 1.15rem; color: #eee; margin-bottom: 40px;">Cung cấp thiết bị mạng, máy chủ, và vật tư chính hãng. Triển khai thi công, bảo trì hệ thống trọn gói với cam kết SLA cao nhất.</p>
                <div class="hero-actions">
                    <a href="{{ url('/services') }}" class="btn btn-red btn-large" style="border-radius: 50px; padding: 12px 35px;"><i class="fas fa-project-diagram"></i> Khám phá Giải Pháp</a>
                    <a href="{{ url('/contact') }}" class="btn btn-white btn-large" style="border-radius: 50px; padding: 12px 35px; color: var(--text-dark);"><i class="fas fa-file-invoice-dollar"></i> Yêu cầu báo giá nhanh</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Combo Giải Pháp Trọn Gói -->
<section class="home-shelf-section bg-light-gray" style="padding: 40px 0;">
    <div class="container">
        <div class="section-header-flex">
            <div>
                <h2 class="section-title text-red"><i class="fas fa-box-open"></i> Combo Giải Pháp Trọn Gói</h2>
                <p class="section-subtitle">Tối ưu chi phí đầu tư - Vận hành đồng bộ - Triển khai thần tốc</p>
            </div>
        </div>
        
        <style>
            .combo-card {
                background: #fff;
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 4px 15px rgba(0,0,0,0.05);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                border: 1px solid #eee;
                display: flex;
                flex-direction: column;
                height: 100%;
            }
            .combo-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 25px rgba(229,57,53,0.15);
                border-color: #ffcdd2;
            }
            .combo-header {
                padding: 20px;
                color: #fff;
                text-align: center;
                position: relative;
            }
            .combo-header h3 {
                margin: 0;
                font-size: 1.2rem;
                font-weight: 700;
            }
            .combo-header.startup { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
            .combo-header.sme { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
            .combo-header.smart { background: linear-gradient(135deg, #f6d365 0%, #fda085 100%); }
            .combo-header.enterprise { background: linear-gradient(135deg, #ff0844 0%, #ffb199 100%); }
            
            .combo-body {
                padding: 20px;
                flex-grow: 1;
                display: flex;
                flex-direction: column;
            }
            .combo-desc {
                font-size: 0.9rem;
                color: #555;
                margin-bottom: 15px;
                text-align: center;
                font-style: italic;
            }
            .combo-list {
                list-style: none;
                padding: 0;
                margin: 0 0 20px 0;
                flex-grow: 1;
            }
            .combo-list li {
                font-size: 0.9rem;
                color: #333;
                margin-bottom: 10px;
                display: flex;
                align-items: flex-start;
            }
            .combo-list li i {
                color: var(--primary-color);
                margin-top: 3px;
                margin-right: 10px;
                font-size: 0.85rem;
            }
            .combo-price {
                text-align: center;
                margin-bottom: 15px;
            }
            .combo-price .label {
                font-size: 0.8rem;
                color: #777;
                display: block;
            }
            .combo-price .amount {
                font-size: 1.4rem;
                font-weight: 700;
                color: var(--primary-color);
            }
            .combo-action {
                text-align: center;
            }
        </style>

        <div class="products-grid-4" style="gap: 20px;">
            <!-- Combo 1: Khởi nghiệp -->
            <div class="combo-card">
                <div class="combo-header startup">
                    <h3>Khởi Nghiệp (Startup)</h3>
                </div>
                <div class="combo-body">
                    <p class="combo-desc">Phù hợp văn phòng nhỏ (5-15 người), tối ưu chi phí đầu tư ban đầu.</p>
                    <ul class="combo-list">
                        <li><i class="fas fa-check-circle"></i> 01 x Router Wi-Fi (MikroTik / DrayTek)</li>
                        <li><i class="fas fa-check-circle"></i> 01 x Switch 8-port Gigabit</li>
                        <li><i class="fas fa-check-circle"></i> 01 x Camera IP An Ninh góc rộng</li>
                        <li><i class="fas fa-check-circle"></i> Thi công mạng LAN cơ bản</li>
                    </ul>
                    <div class="combo-price">
                        <span class="label">Chỉ từ</span>
                        <span class="amount">Liên hệ khảo sát</span>
                    </div>
                    <div class="combo-action">
                        <a href="{{ url('/contact') }}" class="btn btn-red" style="width: 100%;"><i class="fas fa-headset"></i> Tư vấn ngay</a>
                    </div>
                </div>
            </div>

            <!-- Combo 2: SME -->
            <div class="combo-card">
                <div class="combo-header sme">
                    <h3>Doanh Nghiệp SME</h3>
                </div>
                <div class="combo-body">
                    <p class="combo-desc">Phù hợp công ty quy mô 20-50 người, đảm bảo kết nối ổn định liên tục.</p>
                    <ul class="combo-list">
                        <li><i class="fas fa-check-circle"></i> 01 x Router chịu tải cao (Ubiquiti)</li>
                        <li><i class="fas fa-check-circle"></i> 01 x Switch 24-port PoE</li>
                        <li><i class="fas fa-check-circle"></i> 02 x Wi-Fi Access Point (Aruba/Unifi)</li>
                        <li><i class="fas fa-check-circle"></i> 01 x Máy chấm công vân tay</li>
                    </ul>
                    <div class="combo-price">
                        <span class="label">Chỉ từ</span>
                        <span class="amount">Liên hệ khảo sát</span>
                    </div>
                    <div class="combo-action">
                        <a href="{{ url('/contact') }}" class="btn btn-red" style="width: 100%;"><i class="fas fa-headset"></i> Tư vấn ngay</a>
                    </div>
                </div>
            </div>

            <!-- Combo 3: Smart Office -->
            <div class="combo-card">
                <div class="combo-header smart">
                    <h3>Văn Phòng Hiện Đại</h3>
                </div>
                <div class="combo-body">
                    <p class="combo-desc">Tích hợp đầy đủ hạ tầng mạng và thiết bị IT tự động hóa.</p>
                    <ul class="combo-list">
                        <li><i class="fas fa-check-circle"></i> Hệ thống Router & Switch Core</li>
                        <li><i class="fas fa-check-circle"></i> 03 x Wi-Fi 6 Access Point tốc độ cao</li>
                        <li><i class="fas fa-check-circle"></i> 01 x Máy chấm công khuôn mặt AI</li>
                        <li><i class="fas fa-check-circle"></i> 01 x Máy in đa năng & Tủ Rack 12U</li>
                    </ul>
                    <div class="combo-price">
                        <span class="label">Chỉ từ</span>
                        <span class="amount">Liên hệ khảo sát</span>
                    </div>
                    <div class="combo-action">
                        <a href="{{ url('/contact') }}" class="btn btn-red" style="width: 100%;"><i class="fas fa-headset"></i> Tư vấn ngay</a>
                    </div>
                </div>
            </div>

            <!-- Combo 4: Enterprise -->
            <div class="combo-card">
                <div class="combo-header enterprise">
                    <h3>Bảo Mật Toàn Diện</h3>
                </div>
                <div class="combo-body">
                    <p class="combo-desc">Dành cho tập đoàn, yêu cầu khắt khe về bảo mật và lưu trữ an toàn.</p>
                    <ul class="combo-list">
                        <li><i class="fas fa-check-circle"></i> 01 x Hardware Firewall (Fortinet)</li>
                        <li><i class="fas fa-check-circle"></i> Hệ thống Switch Layer 3 quản trị tập trung</li>
                        <li><i class="fas fa-check-circle"></i> 04 x Camera AI & Đầu ghi hình</li>
                        <li><i class="fas fa-check-circle"></i> 01 x Server/NAS lưu trữ dữ liệu an toàn</li>
                    </ul>
                    <div class="combo-price">
                        <span class="label">Chỉ từ</span>
                        <span class="amount">Liên hệ khảo sát</span>
                    </div>
                    <div class="combo-action">
                        <a href="{{ url('/contact') }}" class="btn btn-red" style="width: 100%;"><i class="fas fa-headset"></i> Tư vấn ngay</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Top Categories Section -->
<section class="home-categories-section container" style="padding: 40px 15px;">
    <div class="section-header">
        <h2 class="section-title">Danh mục nổi bật</h2>
        <p class="section-subtitle">Truy cập nhanh vào các nhóm giải pháp cốt lõi cho doanh nghiệp</p>
    </div>
    <div class="categories-grid" style="grid-template-columns: repeat(3, 1fr);">
        <!-- Thiết Bị Mạng -->
        <a href="{{ url('/products?category_id=22') }}" class="category-card-item">
            <div class="category-icon-circle" style="background-color: #e3f2fd;">
                <i class="fas fa-network-wired" style="color: #1976d2;"></i>
            </div>
            <h4 class="category-card-name">Thiết Bị Mạng</h4>
        </a>
        <!-- Hạ Tầng & Vật Tư Mạng -->
        <a href="{{ url('/products?category_id=28') }}" class="category-card-item">
            <div class="category-icon-circle" style="background-color: #e8f5e9;">
                <i class="fas fa-server" style="color: #388e3c;"></i>
            </div>
            <h4 class="category-card-name">Hạ Tầng & Vật Tư Mạng</h4>
        </a>
        <!-- Thiết Bị IT và Văn Phòng -->
        <a href="{{ url('/products?category_id=32') }}" class="category-card-item">
            <div class="category-icon-circle" style="background-color: #fff3e0;">
                <i class="fas fa-desktop" style="color: #f57c00;"></i>
            </div>
            <h4 class="category-card-name">Thiết Bị IT và Văn Phòng</h4>
        </a>
    </div>


</section>

<!-- Infrastructure Solutions Section -->
<section class="home-shelf-section container" style="padding: 40px 15px;">
    <div class="section-header-flex">
        <div>
            <h2 class="section-title"><i class="fas fa-layer-group text-blue" style="color: #1976d2;"></i> Giải Pháp Hạ Tầng Chuyên Sâu</h2>
            <p class="section-subtitle">Tối ưu hóa kiến trúc CNTT với thiết bị chuyên dụng từ các hãng công nghệ hàng đầu</p>
        </div>
        <a href="{{ url('/articles') }}" class="btn-view-all">Xem tất cả giải pháp hạ tầng <i class="fas fa-chevron-right"></i></a>
    </div>

    <!-- Infrastructure Showcase Grid -->
    <style>
        .infra-showcase {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .infra-card {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            height: 250px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
        }
        .infra-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .infra-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .infra-card:hover img {
            transform: scale(1.08);
        }
        .infra-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0) 100%);
            padding: 30px 20px 20px;
            color: #fff;
        }
        .infra-overlay h4 {
            margin: 0 0 5px;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
        }
        .infra-overlay h3 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }
        .infra-overlay p {
            margin: 5px 0 0;
            font-size: 0.9rem;
            color: #e0e0e0;
        }
        .infra-read-more {
            display: inline-block;
            margin-top: 10px;
            font-size: 0.85rem;
            font-weight: 600;
        }
    </style>

    <div class="infra-showcase">
        <!-- Bài viết ID 2: Hạ tầng máy chủ -->
        <a href="{{ url('/articles/details/2') }}" class="infra-card">
            <img src="{{ asset('images/networking/switch.png') }}" alt="Network Switch">
            <div class="infra-overlay">
                <h4 style="color: #64b5f6;">Network Switch</h4>
                <h3>Enterprise Switch</h3>
                <p>Quản lý luồng dữ liệu, tối ưu tốc độ và băng thông mạng nội bộ.</p>
                <span class="infra-read-more" style="color: #90caf9;"><i class="fas fa-arrow-right"></i> Đọc bài viết</span>
            </div>
        </a>
        <!-- Bài viết ID 3: Lưu trữ NAS -->
        <a href="{{ url('/articles/details/3') }}" class="infra-card">
            <img src="{{ asset('images/networking/router.png') }}" alt="Business Router">
            <div class="infra-overlay">
                <h4 style="color: #ffb74d;">Business Router</h4>
                <h3>Business Router</h3>
                <p>Định tuyến tốc độ cao, chịu tải lớn, kết nối liên tục không gián đoạn.</p>
                <span class="infra-read-more" style="color: #ef9a9a;"><i class="fas fa-arrow-right"></i> Đọc bài viết</span>
            </div>
        </a>
        <!-- Bài viết ID 1: Bảo mật mạng -->
        <a href="{{ url('/articles/details/1') }}" class="infra-card">
            <img src="{{ asset('images/networking/firewall.png') }}" alt="Hardware Firewall">
            <div class="infra-overlay">
                <h4 style="color: #81c784;">Hardware Firewall</h4>
                <h3>Firewall Security</h3>
                <p>Ngăn chặn tấn công mạng, bảo vệ hệ thống dữ liệu doanh nghiệp an toàn.</p>
                <span class="infra-read-more" style="color: #a5d6a7;"><i class="fas fa-arrow-right"></i> Đọc bài viết</span>
            </div>
        </a>
        <!-- Bài viết ID 4: Mạng Wi-Fi -->
        <a href="{{ url('/articles/details/4') }}" class="infra-card">
            <img src="{{ asset('images/networking/wifi.png') }}" alt="Wi-Fi Access Point">
            <div class="infra-overlay">
                <h4 style="color: #ba68c8;">Wi-Fi Access Point</h4>
                <h3>Wi-Fi 6 Access Point</h3>
                <p>Mạng không dây thế hệ mới, phủ sóng rộng, hỗ trợ mật độ kết nối cao.</p>
                <span class="infra-read-more" style="color: #ce93d8;"><i class="fas fa-arrow-right"></i> Đọc bài viết</span>
            </div>
        </a>
    </div>

</section>

<!-- Network Devices Section -->
<section class="home-shelf-section bg-light-gray" style="padding: 40px 0;">
    <div class="container">
        <div class="section-header-flex">
            <div>
                <h2 class="section-title"><i class="fas fa-network-wired text-dark"></i> Thiết Bị Mạng</h2>
                <p class="section-subtitle">Giải pháp kết nối tốc độ cao: Switch, Router, Firewall, Wi-Fi và Module Quang</p>
            </div>
            <a href="{{ url('/products?category_id=22') }}" class="btn-view-all">Xem tất cả <i class="fas fa-chevron-right"></i></a>
        </div>
        
        <div style="margin-bottom: 25px; border-radius: 12px; overflow: hidden; height: 200px; position: relative; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=1200&auto=format&fit=crop" style="width: 100%; height: 100%; object-fit: cover; filter: brightness(0.8);" alt="Networking Banner">
            <div style="position: absolute; bottom: 20px; left: 30px; color: white;">
                <h3 style="font-size: 1.8rem; font-weight: 700; margin: 0; text-shadow: 1px 1px 4px rgba(0,0,0,0.6);">Kết nối không giới hạn</h3>
                <p style="font-size: 1.1rem; margin: 5px 0 0; text-shadow: 1px 1px 4px rgba(0,0,0,0.6);">Thiết lập hạ tầng mạng mạnh mẽ, an toàn và ổn định</p>
            </div>
        </div>

        <div class="products-grid-4">
            @foreach ($featuredNetworkDevices as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>

<!-- Infrastructure & Materials Section -->
<section class="home-shelf-section container" style="padding: 40px 15px;">
    <div class="section-header-flex">
        <div>
            <h2 class="section-title"><i class="fas fa-server text-primary"></i> Hạ Tầng & Vật Tư Mạng</h2>
            <p class="section-subtitle">Tủ mạng, Cáp mạng, Cáp quang và các Vật tư phụ kiện chuyên dụng</p>
        </div>
        <a href="{{ url('/products?category_id=28') }}" class="btn-view-all">Xem tất cả <i class="fas fa-chevron-right"></i></a>
    </div>
    
    <div style="margin-bottom: 25px; border-radius: 12px; overflow: hidden; height: 200px; position: relative; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        <img src="https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=1200&auto=format&fit=crop" style="width: 100%; height: 100%; object-fit: cover; filter: brightness(0.8);" alt="Infrastructure Banner">
        <div style="position: absolute; bottom: 20px; left: 30px; color: white;">
            <h3 style="font-size: 1.8rem; font-weight: 700; margin: 0; text-shadow: 1px 1px 4px rgba(0,0,0,0.6);">Nền tảng vững chắc</h3>
            <p style="font-size: 1.1rem; margin: 5px 0 0; text-shadow: 1px 1px 4px rgba(0,0,0,0.6);">Chuẩn hóa không gian lắp đặt thiết bị với chất lượng vượt trội</p>
        </div>
    </div>

    <div class="products-grid-4">
        @foreach ($featuredInfraMaterials as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
</section>

<!-- Office Equipment Section -->
<section class="home-shelf-section bg-light-gray" style="padding: 40px 0;">
    <div class="container">
        <div class="section-header-flex">
            <div>
                <h2 class="section-title"><i class="fas fa-desktop text-success"></i> Thiết Bị IT và Văn Phòng</h2>
                <p class="section-subtitle">Máy in, Máy chấm công, Hệ thống An ninh Camera và Phụ kiện</p>
            </div>
            <a href="{{ url('/products?category_id=32') }}" class="btn-view-all">Xem tất cả <i class="fas fa-chevron-right"></i></a>
        </div>
        
        <div style="margin-bottom: 25px; border-radius: 12px; overflow: hidden; height: 200px; position: relative; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <img src="https://images.unsplash.com/photo-1497215728101-856f4ea42174?q=80&w=1200&auto=format&fit=crop" style="width: 100%; height: 100%; object-fit: cover; filter: brightness(0.8);" alt="Office Equipment Banner">
            <div style="position: absolute; bottom: 20px; left: 30px; color: white;">
                <h3 style="font-size: 1.8rem; font-weight: 700; margin: 0; text-shadow: 1px 1px 4px rgba(0,0,0,0.6);">Văn phòng hiện đại</h3>
                <p style="font-size: 1.1rem; margin: 5px 0 0; text-shadow: 1px 1px 4px rgba(0,0,0,0.6);">Nâng cao năng suất làm việc và kiểm soát an ninh tối ưu</p>
            </div>
        </div>

        <div class="products-grid-4">
            @foreach ($featuredOfficeEq as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>

<!-- Infrastructure Services Section -->
<section class="home-shelf-section" style="padding: 40px 0;">
    <div class="container">
        <div class="section-header-flex">
            <div>
                <h2 class="section-title"><i class="fas fa-network-wired text-blue"></i> Dịch Vụ Hạ Tầng CNTT</h2>
                <p class="section-subtitle">Giải pháp toàn diện từ khảo sát, thiết kế đến triển khai và bảo trì</p>
            </div>
            <a href="{{ url('/services') }}" class="btn-view-all">Xem quy trình chi tiết <i class="fas fa-chevron-right"></i></a>
        </div>
        
        <div style="margin-bottom: 25px; border-radius: 12px; overflow: hidden; height: 200px; position: relative; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
            <img src="https://images.unsplash.com/photo-1573164713988-8665fc963095?q=80&w=1200&auto=format&fit=crop" style="width: 100%; height: 100%; object-fit: cover; filter: brightness(0.8);" alt="IT Services Banner">
            <div style="position: absolute; bottom: 20px; left: 30px; color: white;">
                <h3 style="font-size: 1.8rem; font-weight: 700; margin: 0; text-shadow: 1px 1px 4px rgba(0,0,0,0.6);">Chuyên nghiệp & Toàn diện</h3>
                <p style="font-size: 1.1rem; margin: 5px 0 0; text-shadow: 1px 1px 4px rgba(0,0,0,0.6);">Đồng hành cùng doanh nghiệp từ tư vấn, thiết kế đến vận hành</p>
            </div>
        </div>

        <div class="products-grid-5">
            <!-- Service 1 -->
            <div class="product-card" style="cursor:pointer;" onclick="openServiceModal('khaosat')">
                <div class="product-card-img" style="height: 140px; border-radius: 4px; overflow: hidden;">
                    <img src="{{ asset('images/services/khaosat.png') }}" style="width:100%; height:100%; object-fit:cover;" alt="Khảo sát thực tế">
                </div>
                <div class="product-card-body text-center" style="margin-top: 10px;">
                    <h4 style="font-size: 1rem; font-weight: 700; color: var(--primary-color);"><i class="fas fa-search-location"></i> Khảo sát</h4>
                    <p style="font-size: 0.85rem; color: #555; margin-top: 5px;">Xem thông tin chi tiết</p>
                </div>
            </div>

            <!-- Service 2 -->
            <div class="product-card" style="cursor:pointer;" onclick="openServiceModal('thietke')">
                <div class="product-card-img" style="height: 140px; border-radius: 4px; overflow: hidden;">
                    <img src="{{ asset('images/services/thietke.png') }}" style="width:100%; height:100%; object-fit:cover;" alt="Thiết kế sơ đồ">
                </div>
                <div class="product-card-body text-center" style="margin-top: 10px;">
                    <h4 style="font-size: 1rem; font-weight: 700; color: var(--primary-color);"><i class="fas fa-sitemap"></i> Thiết kế</h4>
                    <p style="font-size: 0.85rem; color: #555; margin-top: 5px;">Xem thông tin chi tiết</p>
                </div>
            </div>

            <!-- Service 3 -->
            <div class="product-card" style="cursor:pointer;" onclick="openServiceModal('baogia')">
                <div class="product-card-img" style="height: 140px; border-radius: 4px; overflow: hidden;">
                    <img src="{{ asset('images/services/baogia.png') }}" style="width:100%; height:100%; object-fit:cover;" alt="Báo giá vật tư">
                </div>
                <div class="product-card-body text-center" style="margin-top: 10px;">
                    <h4 style="font-size: 1rem; font-weight: 700; color: var(--primary-color);"><i class="fas fa-file-invoice-dollar"></i> Báo giá</h4>
                    <p style="font-size: 0.85rem; color: #555; margin-top: 5px;">Xem thông tin chi tiết</p>
                </div>
            </div>

            <!-- Service 4 -->
            <div class="product-card" style="cursor:pointer;" onclick="openServiceModal('thicong')">
                <div class="product-card-img" style="height: 140px; border-radius: 4px; overflow: hidden;">
                    <img src="{{ asset('images/services/thicong.png') }}" style="width:100%; height:100%; object-fit:cover;" alt="Thi công lắp đặt">
                </div>
                <div class="product-card-body text-center" style="margin-top: 10px;">
                    <h4 style="font-size: 1rem; font-weight: 700; color: var(--primary-color);"><i class="fas fa-tools"></i> Thi công</h4>
                    <p style="font-size: 0.85rem; color: #555; margin-top: 5px;">Xem thông tin chi tiết</p>
                </div>
            </div>

            <!-- Service 5 -->
            <div class="product-card" style="cursor:pointer;" onclick="openServiceModal('bangiao')">
                <div class="product-card-img" style="height: 140px; border-radius: 4px; overflow: hidden;">
                    <img src="{{ asset('images/services/bangiao.png') }}" style="width:100%; height:100%; object-fit:cover;" alt="Bàn giao & Nghiệm thu">
                </div>
                <div class="product-card-body text-center" style="margin-top: 10px;">
                    <h4 style="font-size: 1rem; font-weight: 700; color: var(--primary-color);"><i class="fas fa-handshake"></i> Bàn giao</h4>
                    <p style="font-size: 0.85rem; color: #555; margin-top: 5px;">Xem thông tin chi tiết</p>
                </div>
            </div>
        </div>
    </div>
</section>




<!-- Modals for Services -->
@php
$servicesInfo = [
    'khaosat' => ['Khảo sát thực tế', 'Kỹ sư của chúng tôi sẽ đến tận nơi để đánh giá hiện trạng mặt bằng, đo đạc kích thước và kiểm tra các yếu tố ảnh hưởng đến hệ thống mạng (nhiễu sóng, vật cản).', 'Bản vẽ thô mặt bằng, báo cáo đánh giá hiện trạng, và các đề xuất vị trí lắp đặt dự kiến.'],
    'thietke' => ['Thiết kế sơ đồ mạng', 'Dựa trên kết quả khảo sát, các chuyên gia thiết kế kiến trúc mạng (Topology) tối ưu nhất, đảm bảo khả năng dự phòng (Redundancy) và dễ dàng mở rộng (Scalability) trong tương lai.', 'Sơ đồ Logic, sơ đồ Vật lý, và tài liệu thiết kế hệ thống chi tiết.'],
    'baogia'  => ['Báo giá vật tư & thiết bị', 'Lên danh sách chi tiết (BoQ) các thiết bị phần cứng (Server, Router, Switch, Cáp mạng) và phần mềm cần thiết, kèm theo chi phí minh bạch, bám sát ngân sách của doanh nghiệp.', 'Bảng báo giá chi tiết (Quotation) và danh mục vật tư.'],
    'thicong' => ['Thi công lắp đặt', 'Đội ngũ kỹ thuật viên lành nghề sẽ tiến hành kéo cáp, bấm đầu mạng, lắp ráp tủ Rack, cấu hình Server/Firewall theo đúng chuẩn quốc tế đảm bảo tính thẩm mỹ và an toàn.', 'Hệ thống phần cứng được lắp đặt hoàn thiện, sẵn sàng cấu hình phần mềm.'],
    'bangiao' => ['Bàn giao & Nghiệm thu', 'Chạy thử tải hệ thống (Stress test), kiểm tra tính toàn vẹn dữ liệu, hướng dẫn sử dụng và bàn giao toàn bộ tài liệu quản trị (Tài khoản, sơ đồ hoàn công) cho doanh nghiệp.', 'Biên bản nghiệm thu, tài liệu hướng dẫn quản trị, và kích hoạt gói bảo hành SLA.']
];
@endphp

@foreach($servicesInfo as $key => $info)
<div id="serviceModal-{{ $key }}" class="combo-modal" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.6); backdrop-filter:blur(4px); overflow:auto;">
    <div class="combo-modal-content" style="background-color:#fff; margin:5% auto; padding:30px; border-radius:var(--border-radius-large); width:90%; max-width:600px; position:relative; box-shadow:0 10px 30px rgba(0,0,0,0.2);">
        <span class="combo-modal-close" onclick="closeServiceModal('{{ $key }}')" style="color:#aaa; position:absolute; top:15px; right:25px; font-size:28px; font-weight:bold; cursor:pointer;">&times;</span>
        <h2 class="combo-modal-title" style="font-size:1.5rem; font-weight:700; margin-bottom:20px; padding-bottom:15px; border-bottom:1px solid var(--border-color-light);"><i class="fas fa-info-circle text-blue"></i> {{ $info[0] }}</h2>
        
        <div style="margin-bottom: 15px;">
            <img src="{{ asset('images/services/'.$key.'.png') }}" style="width:100%; border-radius: 8px; margin-bottom: 20px;">
        </div>

        <div class="combo-info-box" style="background-color:var(--bg-gray); padding:20px; border-radius:var(--border-radius); border-left:4px solid var(--primary-color); margin-bottom:15px;">
            <h4 style="font-size:1.1rem; font-weight:600; margin-bottom:10px;"><i class="fas fa-tasks text-gold"></i> Chi tiết công việc</h4>
            <p style="font-size:0.95rem; line-height:1.5;">{{ $info[1] }}</p>
        </div>

        <div class="combo-info-box" style="background-color:var(--bg-gray); padding:20px; border-radius:var(--border-radius); border-left:4px solid var(--green);">
            <h4 style="font-size:1.1rem; font-weight:600; margin-bottom:10px;"><i class="fas fa-box text-green"></i> Kết quả nhận được (Deliverables)</h4>
            <p style="font-size:0.95rem; line-height:1.5;">{{ $info[2] }}</p>
        </div>
        
        <div style="margin-top:25px; text-align:right; border-top:1px solid var(--border-color-light); padding-top:15px;">
            <button type="button" class="btn btn-red" onclick="closeServiceModal('{{ $key }}')">Đã hiểu</button>
        </div>
    </div>
</div>
@endforeach

<script>
    function openServiceModal(key) {
        document.getElementById('serviceModal-' + key).style.display = 'block';
    }
    function closeServiceModal(key) {
        document.getElementById('serviceModal-' + key).style.display = 'none';
    }
    // Handle outside click for service modals
    window.addEventListener("click", function(event) {
        if (event.target.classList.contains("combo-modal") && event.target.id.startsWith("serviceModal-")) {
            event.target.style.display = "none";
        }
    });
</script>

@endsection
