@extends('layouts.app')

@section('title', $product->Name)

@section('content')
@php
    $discountPercent = 0;
    if ($product->OriginalPrice && $product->OriginalPrice > $product->Price) {
        $discountPercent = (int) round((($product->OriginalPrice - $product->Price) / $product->OriginalPrice) * 100);
    }
    $brandName = optional($product->brand)->Name ?? 'PROTECH';
    $isFirewall = str_contains(mb_strtolower($product->Name, 'UTF-8'), 'firewall') || str_contains(mb_strtolower($product->Name, 'UTF-8'), 'fortigate') || str_contains(mb_strtolower($product->Name, 'UTF-8'), 'fortinet');
    $isSwitch = str_contains(mb_strtolower($product->Name, 'UTF-8'), 'switch');
    $isRouter = str_contains(mb_strtolower($product->Name, 'UTF-8'), 'router');
    $isServer = str_contains(mb_strtolower($product->Name, 'UTF-8'), 'server') || str_contains(mb_strtolower($product->Name, 'UTF-8'), 'máy chủ');
    $isNetworkDevice = $isFirewall || $isSwitch || $isRouter;
    $imageUrls = !empty($product->ImageUrl) ? explode(',', $product->ImageUrl) : ['https://placehold.co/600x600/e0e0e0/666666?text=Protech+Product'];
    $displayImage = asset(trim($imageUrls[0]));
@endphp

<div class="breadcrumb-container">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            <li><a href="{{ url('/products') }}">Sản phẩm</a></li>
            <li><a href="{{ url('/products?category_id='.$product->CategoryId) }}">{{ optional($product->category)->Name }}</a></li>
            <li>{{ $product->Name }}</li>
        </ul>
    </div>
</div>

<div class="container margin-bottom-50">
    <div class="product-details-grid">
        <!-- ========== LEFT: Advanced Product Image Gallery ========== -->
        <div class="advanced-gallery">
            <!-- Main Display Area -->
            <div class="gallery-main-display" id="galleryMainDisplay">
                @if ($product->IsSale && $discountPercent > 0)
                    <span class="detail-badge-sale" style="position: absolute; top: 10px; right: 10px; z-index: 10;">Giảm {{ $discountPercent }}%</span>
                @endif

                <!-- Layout Selector Controls -->
                @if($isNetworkDevice)
                <div class="gallery-layout-controls">
                    <button class="layout-ctrl-btn active" onclick="switchGalleryLayout('showcase', this)" title="Hình ảnh sản phẩm">
                        <i class="fas fa-camera"></i>
                    </button>
                    <button class="layout-ctrl-btn" onclick="switchGalleryLayout('ports', this)" title="Sơ đồ cổng kỹ thuật">
                        <i class="fas fa-ethernet"></i>
                    </button>
                    <button class="layout-ctrl-btn" onclick="switchGalleryLayout('diagram', this)" title="Sơ đồ mạng">
                        <i class="fas fa-project-diagram"></i>
                    </button>
                </div>
                @endif

                <!-- Panel 1: Showcase (Product Image) -->
                <div class="gallery-view-panel active" id="panel-showcase">
                    <img src="{{ $displayImage }}" alt="{{ $product->Name }}" id="galleryMainImg"
                         onerror="this.onerror=null;this.src='https://placehold.co/600x600/f9f9f9/a0a0a0?text=No+Image';" />
                </div>

                <!-- Panel 2: Technical Port Diagram -->
                @if($isFirewall)
                <div class="gallery-view-panel" id="panel-ports">
                    <div class="tech-port-diagram">
                        <div class="port-diagram-title">{{ $product->Name }} — Sơ đồ cổng kết nối mặt sau</div>
                        <div style="display:flex; gap:12px; flex-wrap:wrap; justify-content:center;">
                            <!-- WAN Ports -->
                            <div class="port-group">
                                <div class="port-group-label">WAN</div>
                                <div class="port-row">
                                    <div class="port-block"><div class="port-icon wan">W1</div><div class="port-label">WAN1</div></div>
                                    <div class="port-block"><div class="port-icon wan">W2</div><div class="port-label">WAN2</div></div>
                                </div>
                            </div>
                            <!-- LAN Ports -->
                            <div class="port-group">
                                <div class="port-group-label">LAN / FortiLink</div>
                                <div class="port-row">
                                    @for($i = 1; $i <= 6; $i++)
                                    <div class="port-block"><div class="port-icon {{ $i <= 2 ? 'fortilink' : 'lan' }}">{{ $i }}</div><div class="port-label">{{ $i <= 2 ? 'FL'.$i : 'P'.$i }}</div></div>
                                    @endfor
                                </div>
                            </div>
                            <!-- SFP / HA / Management -->
                            <div class="port-group">
                                <div class="port-group-label">SFP / Quản trị</div>
                                <div class="port-row">
                                    <div class="port-block"><div class="port-icon sfp">SFP</div><div class="port-label">SFP</div></div>
                                    <div class="port-block"><div class="port-icon ha">HA</div><div class="port-label">HA</div></div>
                                    <div class="port-block"><div class="port-icon console">CON</div><div class="port-label">Console</div></div>
                                    <div class="port-block"><div class="port-icon usb">USB</div><div class="port-label">USB</div></div>
                                    <div class="port-block"><div class="port-icon power">⏻</div><div class="port-label">Nguồn</div></div>
                                </div>
                            </div>
                        </div>
                        <div style="font-size:0.68rem; color:#aaa; margin-top:6px;">
                            <i class="fas fa-info-circle"></i> Bố trí cổng minh họa — Tham khảo tài liệu kỹ thuật chính hãng để biết chi tiết chính xác
                        </div>
                    </div>
                </div>
                @elseif($isSwitch)
                <div class="gallery-view-panel" id="panel-ports">
                    <div class="tech-port-diagram">
                        <div class="port-diagram-title">{{ $product->Name }} — Sơ đồ cổng kết nối</div>
                        <div style="display:flex; gap:12px; flex-wrap:wrap; justify-content:center;">
                            <div class="port-group">
                                <div class="port-group-label">GE RJ45 Ports</div>
                                <div class="port-row">
                                    @for($i = 1; $i <= 8; $i++)
                                    <div class="port-block"><div class="port-icon lan">{{ $i }}</div><div class="port-label">GE{{ $i }}</div></div>
                                    @endfor
                                </div>
                            </div>
                            <div class="port-group">
                                <div class="port-group-label">Uplink / Quản trị</div>
                                <div class="port-row">
                                    <div class="port-block"><div class="port-icon sfp">SFP</div><div class="port-label">Uplink</div></div>
                                    <div class="port-block"><div class="port-icon console">CON</div><div class="port-label">Console</div></div>
                                    <div class="port-block"><div class="port-icon power">⏻</div><div class="port-label">Nguồn</div></div>
                                </div>
                            </div>
                        </div>
                        <div style="font-size:0.68rem; color:#aaa; margin-top:6px;"><i class="fas fa-info-circle"></i> Bố trí cổng minh họa</div>
                    </div>
                </div>
                @elseif($isRouter)
                <div class="gallery-view-panel" id="panel-ports">
                    <div class="tech-port-diagram">
                        <div class="port-diagram-title">{{ $product->Name }} — Sơ đồ cổng kết nối</div>
                        <div style="display:flex; gap:12px; flex-wrap:wrap; justify-content:center;">
                            <div class="port-group">
                                <div class="port-group-label">WAN</div>
                                <div class="port-row">
                                    <div class="port-block"><div class="port-icon wan">W1</div><div class="port-label">WAN1</div></div>
                                    <div class="port-block"><div class="port-icon wan">W2</div><div class="port-label">WAN2</div></div>
                                </div>
                            </div>
                            <div class="port-group">
                                <div class="port-group-label">LAN</div>
                                <div class="port-row">
                                    @for($i = 1; $i <= 4; $i++)
                                    <div class="port-block"><div class="port-icon lan">{{ $i }}</div><div class="port-label">LAN{{ $i }}</div></div>
                                    @endfor
                                </div>
                            </div>
                            <div class="port-group">
                                <div class="port-group-label">Quản trị</div>
                                <div class="port-row">
                                    <div class="port-block"><div class="port-icon sfp">SFP</div><div class="port-label">SFP</div></div>
                                    <div class="port-block"><div class="port-icon console">CON</div><div class="port-label">Console</div></div>
                                    <div class="port-block"><div class="port-icon usb">USB</div><div class="port-label">USB</div></div>
                                    <div class="port-block"><div class="port-icon power">⏻</div><div class="port-label">Nguồn</div></div>
                                </div>
                            </div>
                        </div>
                        <div style="font-size:0.68rem; color:#aaa; margin-top:6px;"><i class="fas fa-info-circle"></i> Bố trí cổng minh họa</div>
                    </div>
                </div>
                @endif

                <!-- Panel 3: Network Diagram -->
                @if($isNetworkDevice)
                <div class="gallery-view-panel" id="panel-diagram">
                    <div class="network-diagram">
                        <div class="net-node" style="border-color:#1976d2; background:#e3f2fd;">
                            <i class="fas fa-globe" style="color:#1976d2;"></i>
                            <span>Internet / ISP</span>
                        </div>
                        <div class="net-connector"></div>
                        @if($isRouter)
                        <div class="net-node" style="border-color:#f57c00; background:#fff3e0;">
                            <i class="fas fa-route" style="color:#f57c00;"></i>
                            <span>{{ $product->Name }}</span>
                        </div>
                        @elseif($isFirewall)
                        <div class="net-node firewall">
                            <i class="fas fa-shield-alt"></i>
                            <span>{{ $product->Name }}</span>
                        </div>
                        @else
                        <div class="net-node" style="border-color:#388e3c; background:#e8f5e9;">
                            <i class="fas fa-network-wired" style="color:#388e3c;"></i>
                            <span>{{ $product->Name }}</span>
                        </div>
                        @endif
                        <div class="net-connector"></div>
                        <div class="net-node" style="border-color:#388e3c; background:#e8f5e9;">
                            <i class="fas fa-network-wired" style="color:#388e3c;"></i>
                            <span>Core Switch</span>
                        </div>
                        <div class="net-connector"></div>
                        <div class="net-row">
                            <div class="net-branch">
                                <div class="net-node"><i class="fas fa-wifi" style="color:#1976d2;"></i><span>Wi-Fi AP</span></div>
                            </div>
                            <div class="net-branch">
                                <div class="net-node"><i class="fas fa-server" style="color:#f57c00;"></i><span>Server Farm</span></div>
                            </div>
                            <div class="net-branch">
                                <div class="net-node"><i class="fas fa-desktop" style="color:#7b1fa2;"></i><span>Người dùng</span></div>
                            </div>
                            <div class="net-branch">
                                <div class="net-node"><i class="fas fa-video" style="color:#00838f;"></i><span>Camera IP</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <span class="gallery-zoom-hint"><i class="fas fa-search-plus"></i> Di chuột để phóng to</span>
            </div>

            <!-- Thumbnail Row -->
            <div class="gallery-thumbnails">
                @foreach($imageUrls as $idx => $img)
                    @php $imgUrl = asset(trim($img)); @endphp
                    <div class="gallery-thumb {{ $idx == 0 ? 'active' : '' }}" onclick="setThumb(this, '{{ $imgUrl }}')">
                        <img src="{{ $imgUrl }}" alt="Hình {{ $idx + 1 }}" onerror="this.onerror=null;this.src='https://placehold.co/72x72/f9f9f9/aaa?text={{ $idx + 1 }}';" />
                    </div>
                @endforeach
            </div>
        </div>

        <!-- ========== RIGHT: Purchase Panel & Quick Info ========== -->
        <div class="product-info-panel">
            <span class="info-brand">Thương hiệu: <strong>{{ $brandName }}</strong></span>
            <h1 class="info-title">{{ $product->Name }}</h1>
            
            <div class="info-meta-row">
                <span>SKU: <strong class="text-dark">{{ $product->SKU }}</strong></span>
                <span>|</span>
                <span>Tình trạng: 
                    @if ($product->Stock > 0)
                        <strong class="text-green"><i class="fas fa-check"></i> Còn hàng ({{ $product->Stock }})</strong>
                    @else
                        <strong class="text-red"><i class="fas fa-times"></i> Hết hàng</strong>
                    @endif
                </span>
            </div>

            <!-- Price Box -->
            <div class="info-price-box">
                @if ($product->CategoryId == 5)
                    <div class="price-current-large" style="color: var(--primary-color);">Khảo sát & Báo giá theo thực tế</div>
                @elseif($product->Price > 0)
                    <div class="price-current-large">{{ number_format($product->Price, 0, ',', '.') }}&nbsp;đ</div>
                    @if ($product->OriginalPrice && $product->OriginalPrice > $product->Price)
                        <div class="price-old-large">{{ number_format($product->OriginalPrice, 0, ',', '.') }}&nbsp;đ</div>
                        <div class="price-save">Tiết kiệm: {{ number_format($product->OriginalPrice - $product->Price, 0, ',', '.') }}&nbsp;đ</div>
                    @endif
                @else
                    <div class="price-current-large text-red">Liên hệ báo giá dự án</div>
                @endif
            </div>

            <!-- Short description -->
            <div class="info-description">
                <p>{{ Str::limit(strip_tags($product->Description), 200) }}</p>
            </div>

            <!-- Add to Cart controls -->
            @if ($product->Stock > 0)
                <div class="info-actions-box">
                    <form action="{{ url('/cart/add') }}" method="post" class="detail-purchase-form ajax-cart-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->Id }}" />
                        
                        <div class="quantity-selector-row">
                            <label for="detail-qty">Số lượng:</label>
                            <div class="qty-control">
                                <button type="button" onclick="adjustQty(-1)" class="btn-qty">-</button>
                                <input type="number" id="detail-qty" name="quantity" value="1" min="1" max="{{ $product->Stock }}" readonly />
                                <button type="button" onclick="adjustQty(1)" class="btn-qty">+</button>
                            </div>
                        </div>

                        <div class="action-buttons-row" style="display:flex; flex-wrap:wrap; gap: 10px;">
                            @if($product->Price <= 20000000 && $product->Price > 0)
                            <button type="submit" class="btn btn-red-outline btn-large btn-add-cart">
                                <i class="fas fa-cart-plus"></i> Mua ngay
                            </button>
                            @endif
                            <a href="{{ url('/contact') }}" class="btn btn-red btn-large btn-buy" style="display:inline-flex; align-items:center; justify-content:center; flex-grow: 1;">
                                <i class="fas fa-file-invoice"></i> YÊU CẦU BÁO GIÁ DỰ ÁN
                            </a>
                        </div>
                    </form>
                    
                    @if($product->Price > 20000000)
                    <div style="margin-top: 15px; padding: 10px; background-color: #fff3cd; color: #856404; border-left: 4px solid #ffeeba; font-size: 0.9rem;">
                        <i class="fas fa-info-circle"></i> Sản phẩm cao cấp yêu cầu tư vấn giải pháp và license. Vui lòng liên hệ để nhận báo giá tốt nhất.
                    </div>
                    @endif
                </div>
            @else
                <div class="out-of-stock-box">
                    <button class="btn btn-gray btn-large" disabled>Hết hàng tạm thời</button>
                    <p class="margin-top-10 text-muted">Vui lòng quay lại sau hoặc liên hệ Hotline để được tư vấn dòng sản phẩm tương đương.</p>
                </div>
            @endif

            <!-- Services badge list -->
            <div class="detail-service-promises">
                <div class="promise-item">
                    <i class="fas fa-truck-moving"></i>
                    <span>Miễn phí vận chuyển toàn quốc</span>
                </div>
                <div class="promise-item">
                    <i class="fas fa-shield-alt"></i>
                    <span>Bảo hành chính hãng 12-24 tháng</span>
                </div>
                <div class="promise-item">
                    <i class="fas fa-sync-alt"></i>
                    <span>Đổi trả miễn phí trong 15 ngày</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ========== ENHANCED B2B TABS SECTION ========== -->
    <div class="details-b2b-section margin-top-50">
        <div class="b2b-tabs-enhanced">
            <button class="b2b-tab-btn-v2 active">
                Thông Số Kỹ Thuật
            </button>
        </div>

        <!-- ===== TAB: Thông Số Kỹ Thuật ===== -->
        <div id="tab-specs" class="b2b-tab-content">
            @if (!empty($product->Specifications))
                {{-- Render existing specs from DB --}}
                <table class="specs-table" style="width:100%; border-collapse: collapse;">
                    <tbody>
                        @foreach (explode("\n", $product->Specifications) as $specLine)
                            @php
                                if(trim($specLine) == '') continue;
                                $parts = explode(':', $specLine);
                                $label = $parts[0] ?? '';
                                $value = $parts[1] ?? '';
                            @endphp
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 12px 15px; background: #fdfdfd; font-weight: 600; width: 30%;">{{ trim($label) }}</td>
                                <td style="padding: 12px 15px;">{{ trim($value) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                {{-- Fallback: Detailed hardcoded specs for network devices --}}
                @if($isFirewall)
                @php
                $specGroups = [
                    ['icon' => 'fas fa-ethernet', 'title' => 'Giao diện mạng & Cổng kết nối', 'specs' => [
                        ['Cổng GE RJ45', '8 cổng (bao gồm 2 WAN, 1 DMZ, 5 Internal)'],
                        ['Cổng FortiLink', '2 cổng (chia sẻ với Internal)'],
                        ['Cổng SFP', '2 cổng Shared Media'],
                        ['Cổng GE RJ45 Management', '1 cổng'],
                        ['Cổng HA', '1 cổng'],
                        ['Cổng USB', '1 cổng USB 3.0'],
                        ['Cổng Console', '1 cổng RJ45'],
                    ]],
                    ['icon' => 'fas fa-tachometer-alt', 'title' => 'Hiệu năng Firewall & Bảo mật', 'specs' => [
                        ['Firewall Throughput (1518/512/64 byte, UDP)', '10 / 10 / 6 Gbps'],
                        ['Firewall Latency (64 byte, UDP)', '4.08 μs'],
                        ['Firewall Throughput (Packets Per Second)', '9 Mpps'],
                        ['Concurrent Sessions (TCP)', '1.500.000'],
                        ['New Sessions/Second (TCP)', '45.000'],
                        ['Firewall Policies (Tối đa)', '5.000'],
                        ['IPsec VPN Throughput (512 byte)', '6.5 Gbps'],
                        ['Gateway-to-Gateway IPsec VPN Tunnels', '200'],
                        ['Client-to-Gateway IPsec VPN Tunnels', '2.500'],
                        ['SSL VPN Throughput', '490 Mbps'],
                        ['Concurrent SSL VPN Users (Khuyến nghị / Tối đa)', '100 / 200'],
                        ['IPS Throughput (HTTP / Enterprise Mix)', '1.4 Gbps / 1 Gbps'],
                        ['SSL Inspection Throughput (IPS, HTTPS)', '715 Mbps'],
                        ['Application Control Throughput (HTTP)', '1.8 Gbps'],
                        ['NGFW Throughput', '1 Gbps'],
                        ['Threat Protection Throughput', '900 Mbps'],
                    ]],
                    ['icon' => 'fas fa-database', 'title' => 'Dung lượng hệ thống', 'specs' => [
                        ['Bộ lưu trữ nội bộ', 'Không (hỗ trợ FortiCloud)'],
                        ['VLAN (Tối đa)', '256'],
                        ['Số lượng FortiAP (Tối đa)', '32 / 16 (Tunnel)'],
                        ['Số lượng FortiSwitch (Tối đa)', '16'],
                        ['Số lượng FortiToken (Tối đa)', '500'],
                    ]],
                    ['icon' => 'fas fa-lock', 'title' => 'Tính năng bảo mật nâng cao', 'specs' => [
                        ['Antivirus', 'Có (Flow-based & Proxy-based)'],
                        ['Botnet C&C Domain/IP Blocking', 'Có'],
                        ['Web Filtering', 'Có (với FortiGuard subscription)'],
                        ['Anti-Spam', 'Có'],
                        ['DLP', 'Có'],
                        ['Application Control', 'Có (hơn 4.000 ứng dụng)'],
                        ['SD-WAN', 'Có (Tích hợp sẵn)'],
                        ['FortiSandbox Integration', 'Có'],
                    ]],
                    ['icon' => 'fas fa-ruler-combined', 'title' => 'Thông số vật lý & Nguồn điện', 'specs' => [
                        ['Form Factor', 'Desktop'],
                        ['Kích thước (D x R x C)', '216 x 169.4 x 38.2 mm'],
                        ['Trọng lượng', '0.89 kg'],
                        ['Nguồn điện', '12V DC, 3A (Adapter ngoài)'],
                        ['Công suất tiêu thụ (Trung bình / Tối đa)', '11.2W / 16.7W'],
                        ['Tản nhiệt tối đa (BTU/h)', '56.99'],
                        ['Nhiệt độ hoạt động', '0°C đến 40°C'],
                        ['Độ ẩm hoạt động', '10% đến 90% (không ngưng tụ)'],
                        ['Chứng nhận', 'FCC, CE, UL, CB, VCCI'],
                    ]],
                ];
                @endphp
                @foreach($specGroups as $group)
                <div class="specs-group">
                    <div class="specs-group-header">
                        <i class="{{ $group['icon'] }}"></i>
                        <h4>{{ $group['title'] }}</h4>
                    </div>
                    <table class="specs-group-table">
                        @foreach($group['specs'] as $spec)
                        <tr>
                            <td>{{ $spec[0] }}</td>
                            <td>{{ $spec[1] }}</td>
                        </tr>
                        @endforeach
                    </table>
                </div>
                @endforeach
                @else
                <p>Thông số kỹ thuật chi tiết đang được cập nhật. Vui lòng tham khảo Tài liệu kỹ thuật của hãng.</p>
                @endif
            @endif
            
            @if(!empty($product->Description))
                <div class="product-description-in-specs margin-top-30" style="border-top: 1px dashed #ccc; padding-top: 20px;">
                    {!! $product->Description !!}
                </div>
            @endif
        </div>


    </div> <!-- End details-b2b-section -->
</div> <!-- End main container -->
        
        @if($product->CategoryId == 5)
            <!-- Combo Components Section FULL SCREEN -->
            <div class="combo-services-section-wrapper" style="width: 100vw; position: relative; left: 50%; right: 50%; margin-left: -50vw; margin-right: -50vw; background: #f4f6f8; padding: 60px 0; margin-top: 50px; margin-bottom: 50px; border-top: 1px solid #e0e0e0; border-bottom: 1px solid #e0e0e0;">
                <div style="max-width: 1600px; margin: 0 auto; padding: 0 40px;">
                    <div style="text-align: center; margin-bottom: 50px;">
                        <h2 style="font-size: 2.2rem; font-weight: 800; color: var(--text-dark); margin-bottom: 15px;"><i class="fas fa-box-open text-red"></i> Chi tiết các thiết bị trong {{ $product->Name }}</h2>
                        <p style="font-size: 1.1rem; color: var(--text-muted); max-width: 800px; margin: 0 auto;">Cấu trúc phần cứng cốt lõi trong giải pháp trọn gói</p>
                    </div>
                
                @php
                    $componentDetails = [
                        'cáp mạng' => ['Cáp Mạng Cấu Trúc', 'Cáp tiêu chuẩn Cat6/Cat6A truyền tải tốc độ Gigabit ổn định, đảm bảo kết nối vật lý thông suốt.', 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=400&auto=format&fit=crop'],
                        'tủ rack' => ['Tủ Mạng Rack', 'Tủ chứa thiết bị mạng chuẩn chuyên dụng giúp tản nhiệt tốt, bảo vệ phần cứng và quản lý dây cáp thẩm mỹ.', 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=400&auto=format&fit=crop'],
                        'router' => ['Bộ Định Tuyến (Router)', 'Quản lý luồng dữ liệu, cân bằng tải đa đường truyền Internet và cấp phát IP toàn hệ thống.', 'https://images.unsplash.com/photo-1606229365485-937df2718127?q=80&w=400&auto=format&fit=crop'],
                        'switch poe' => ['Switch PoE', 'Chia mạng nội bộ tốc độ cao và cấp nguồn trực tiếp qua cáp mạng cho Camera, Wi-Fi.', 'https://plus.unsplash.com/premium_photo-1680196813204-e0b63b2fbf23?q=80&w=400&auto=format&fit=crop'],
                        'switch' => ['Switch Chia Mạng', 'Bộ chia mạng nội bộ tốc độ Gigabit xử lý lưu lượng lớn giữa các phòng ban.', 'https://images.unsplash.com/photo-1551710048-fb7c9cbbd53c?q=80&w=400&auto=format&fit=crop'],
                        'ap' => ['Bộ Phát Wi-Fi (AP)', 'Thiết bị phát sóng Wi-Fi chuẩn 6 chịu tải cao, hỗ trợ Roaming mượt mà không rớt mạng.', 'https://images.unsplash.com/photo-1629853966567-c2579df20067?q=80&w=400&auto=format&fit=crop'],
                        'laptop' => ['Laptop Doanh Nhân', 'Máy tính xách tay cấu hình cao cấp, xử lý mượt mà các ứng dụng văn phòng.', 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?q=80&w=400&auto=format&fit=crop'],
                        'máy in' => ['Máy In Đa Năng', 'Máy in laser đa chức năng in/scan/copy tốc độ cao, hỗ trợ in mạng không dây.', 'https://images.unsplash.com/photo-1612815154858-60aa4c59eaa6?q=80&w=400&auto=format&fit=crop'],
                        'máy chủ vật lý' => ['Máy Chủ Vật Lý (Server)', 'Server hiệu năng cực cao, chuyên chạy các phần mềm cốt lõi (ERP, Kế toán) và ảo hóa.', 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=400&auto=format&fit=crop'],
                        'nas' => ['Thiết Bị Lưu Trữ NAS', 'Hệ thống lưu trữ dữ liệu tập trung, phân quyền an toàn và sao lưu dự phòng tự động.', 'https://images.unsplash.com/photo-1563207153-f403bf289096?q=80&w=400&auto=format&fit=crop'],
                        'firewall' => ['Tường Lửa (Firewall)', 'Bảo vệ hệ thống khỏi tấn công, lọc nội dung web độc hại và thiết lập VPN mã hóa an toàn.', 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=400&auto=format&fit=crop'],
                        'ups' => ['Bộ Lưu Điện (UPS)', 'Cung cấp điện dự phòng tức thời, giữ hệ thống an toàn không gián đoạn khi gặp sự cố điện.', 'https://images.unsplash.com/photo-1591370874773-6702e8f12fd8?q=80&w=400&auto=format&fit=crop'],
                        'ip phone yealink' => ['Điện Thoại IP Phone', 'Điện thoại VoIP chuẩn doanh nghiệp, đàm thoại HD rõ nét và thiết lập tổng đài nội bộ.', 'https://images.unsplash.com/photo-1593508512255-86ab42a8e620?q=80&w=400&auto=format&fit=crop'],
                        'camera ip' => ['Camera IP Giám Sát', 'Camera giám sát độ nét cao, ghi hình 24/7 bảo vệ an ninh và hỗ trợ theo dõi từ xa.', 'https://images.unsplash.com/photo-1557800636-894a64c1696f?q=80&w=400&auto=format&fit=crop'],
                    ];

                    $comboItems = [];
                    $serviceList = [];
                    $specsLines = explode("\n", $product->Specifications);
                    
                    foreach($specsLines as $line) {
                        $lineTrimmed = trim($line);
                        if(str_starts_with($lineTrimmed, 'Gồm:')) {
                            $itemsStr = str_replace('Gồm:', '', $lineTrimmed);
                            $items = explode(',', $itemsStr);
                            foreach($items as $item) {
                                $cleanItem = trim($item);
                                $key = mb_strtolower($cleanItem, 'UTF-8');
                                
                                $found = false;
                                foreach($componentDetails as $cKey => $cValue) {
                                    if($cKey == $key) {
                                        $comboItems[] = $cValue;
                                        $found = true;
                                        break;
                                    }
                                }
                                if (!$found && $cleanItem != '') {
                                    $comboItems[] = [$cleanItem, 'Thành phần cấu thành hệ thống hạ tầng.', 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=400&auto=format&fit=crop'];
                                }
                            }
                        } elseif (str_starts_with($lineTrimmed, 'Kèm:')) {
                            $serviceStr = str_replace('Kèm:', '', $lineTrimmed);
                            $svcs = explode(',', $serviceStr);
                            foreach($svcs as $svc) {
                                if(trim($svc) != '') {
                                    $serviceList[] = trim($svc);
                                }
                            }
                        } else {
                            if($lineTrimmed != '') {
                                $serviceList[] = $lineTrimmed;
                            }
                        }
                    }
                @endphp

                <!-- Grid hiển thị từng sản phẩm thực tế trong Combo -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 35px; margin-bottom: 50px;">
                    @foreach($comboItems as $itemInfo)
                        <div style="border: 1px solid #eaeaea; border-radius: 12px; overflow: hidden; background: #fff; box-shadow: 0 8px 25px rgba(0,0,0,0.06); transition: transform 0.3s ease;">
                            <img src="{{ $itemInfo[2] }}" alt="{{ $itemInfo[0] }}" style="width: 100%; height: 220px; object-fit: cover;">
                            <div style="padding: 25px;">
                                <h4 style="font-size: 1.25rem; color: #222; margin-bottom: 12px; font-weight: 700;">{{ $itemInfo[0] }}</h4>
                                <p style="font-size: 1rem; color: #666; line-height: 1.6; margin: 0;">{{ $itemInfo[1] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Danh sách dịch vụ đi kèm và phạm vi -->
                <div style="background: #fdfdfd; padding: 25px; border-radius: 8px; border: 1px solid #f0f0f0;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                        <div>
                            <h3 style="font-size: 1.15rem; color: var(--primary-blue); margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee;"><i class="fas fa-tools"></i> Dịch vụ đi kèm:</h3>
                            <ul style="list-style: none; padding-left: 0; margin-bottom: 0;">
                                @foreach($serviceList as $svc)
                                    <li style="margin-bottom: 10px; display: flex; align-items: flex-start;">
                                        <i class="fas fa-check text-green" style="margin-top: 4px; margin-right: 10px;"></i>
                                        <span style="font-weight: 500; color: #424242;">{{ $svc }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div>
                            <h3 style="font-size: 1.15rem; color: var(--primary-blue); margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee;"><i class="fas fa-info-circle"></i> Mục đích & Lợi ích:</h3>
                            <div style="color: #424242; font-size: 0.95rem; line-height: 1.6;">
                                {!! $product->Description !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- End max-width wrapper -->
        </div> <!-- End 100vw full width wrapper -->
        @endif

    <div class="container margin-bottom-50"> <!-- Re-open container for related products -->
    <!-- Related Products -->
    @if (count($relatedProducts) > 0)
        <section class="related-products-section margin-top-50">
            <div class="section-header">
                <h2 class="section-title">Sản phẩm liên quan</h2>
                <p class="section-subtitle">Có thể bạn sẽ quan tâm đến các sản phẩm này</p>
            </div>
            <div class="products-grid-4">
                @foreach ($relatedProducts as $relProduct)
                    @include('partials.product-card', ['product' => $relProduct])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function adjustQty(amount) {
        var qtyInput = document.getElementById('detail-qty');
        var currentVal = parseInt(qtyInput.value);
        var maxVal = parseInt(qtyInput.getAttribute('max')) || 100;
        var newVal = currentVal + amount;
        if (newVal >= 1 && newVal <= maxVal) {
            qtyInput.value = newVal;
        }
    }

    // Enhanced Tab Switching (V2)
    function switchTabV2(tabId, element) {
        document.querySelectorAll('.b2b-tab-content').forEach(el => el.style.display = 'none');
        document.querySelectorAll('.b2b-tab-btn-v2').forEach(el => el.classList.remove('active'));
        document.getElementById('tab-' + tabId).style.display = 'block';
        if (element) element.classList.add('active');
    }

    // Legacy support for old tab function name
    function switchTab(tabId, element) {
        switchTabV2(tabId, element);
    }

    // Gallery Layout Switching
    function switchGalleryLayout(layoutId, btnElement) {
        // Hide all panels
        document.querySelectorAll('.gallery-view-panel').forEach(el => el.classList.remove('active'));
        // Deactivate all layout buttons
        document.querySelectorAll('.layout-ctrl-btn').forEach(el => el.classList.remove('active'));
        
        // Show selected panel
        var panel = document.getElementById('panel-' + layoutId);
        if (panel) panel.classList.add('active');
        
        // Activate button
        if (btnElement) btnElement.classList.add('active');

        // Reset thumbnail active states
        document.querySelectorAll('.gallery-thumb').forEach(el => el.classList.remove('active'));
    }

    // Thumbnail click to change main image
    function setThumb(thumbEl, imgSrc) {
        // Switch to showcase mode
        switchGalleryLayout('showcase', document.querySelector('.layout-ctrl-btn:first-child'));
        
        // Update main image
        var mainImg = document.getElementById('galleryMainImg');
        if (mainImg) mainImg.src = imgSrc;
        
        // Update active thumbnail
        document.querySelectorAll('.gallery-thumb').forEach(el => el.classList.remove('active'));
        if (thumbEl) thumbEl.classList.add('active');
    }
</script>
@endpush
