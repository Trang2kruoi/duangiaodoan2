@php
    $discountPercent = 0;
    if ($product->OriginalPrice && $product->OriginalPrice > $product->Price) {
        $discountPercent = (int) round((($product->OriginalPrice - $product->Price) / $product->OriginalPrice) * 100);
    }
@endphp

<div class="product-card">
    <!-- Badges -->
    <div class="product-badges">
        @if ($product->IsSale && $discountPercent > 0)
            <span class="badge badge-sale">Giảm {{ $discountPercent }}%</span>
        @endif
        @if ($product->IsBestSeller)
            <span class="badge badge-hot">HOT</span>
        @endif
    </div>

    <!-- Product Image -->
    <div class="product-card-img" style="position: relative; overflow: hidden; group;">
        <a href="{{ url('/products/detail/' . $product->Id) }}" id="link-{{ $product->Slug }}">
            @php $firstImg = explode(',', $product->ImageUrl)[0]; @endphp
            <img src="{{ asset(trim($firstImg)) }}" 
                 id="img-{{ $product->Slug }}"
                 alt="{{ $product->Name }}" 
                 onerror="this.onerror=null;this.src='https://placehold.co/600x600/f9f9f9/a0a0a0?text=No+Image';" 
                 loading="lazy" />
        </a>
    </div>

    <!-- Product Details -->
    <div class="product-card-body">
        <span class="product-brand" style="display: inline-block; padding: 2px 8px; background: #f0f4f8; color: var(--primary-blue); font-weight: 600; font-size: 0.8rem; border-radius: 4px; margin-bottom: 8px;">
            <i class="fas fa-tag"></i> {{ optional($product->brand)->Name ?? 'Chính hãng' }}
        </span>
        <h3 class="product-name">
            <a href="{{ url('/products/detail/' . $product->Id) }}" title="{{ $product->Name }}">{{ $product->Name }}</a>
        </h3>
        
        <!-- Pricing -->
        <div class="product-price-row">
            @if ($product->CategoryId == 5)
                <span class="price-current" style="color: var(--primary-color);">Khảo sát & Báo giá</span>
            @elseif ($product->Price > 0)
                <span class="price-current">{{ number_format($product->Price, 0, ',', '.') }}&nbsp;đ</span>
                @if ($product->OriginalPrice && $product->OriginalPrice > $product->Price)
                    <span class="price-old">{{ number_format($product->OriginalPrice, 0, ',', '.') }}&nbsp;đ</span>
                @endif
            @else
                <span class="price-current" style="color: var(--primary-color);">Liên hệ báo giá</span>
            @endif
        </div>
    </div>

    <!-- Actions Footer -->
    <div class="product-card-actions">
        @if ($product->CategoryId == 5)
            <a href="{{ url('/products/detail/' . $product->Id) }}" class="btn-buy-now" style="width: 100%; text-align: center; text-decoration: none; background: var(--primary-color);">
                Xem Giải Pháp Nhanh
            </a>
        @elseif ($product->Price > 0)
            <!-- Add To Cart Form -->
            <form id="form-add-{{ $product->Id }}" action="{{ url('/cart/add') }}" method="post" class="add-to-cart-form ajax-cart-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->Id }}" />
                <input type="hidden" name="quantity" value="1" />
                <button type="submit" class="btn-icon-add" title="Thêm vào giỏ hàng">
                    <i class="fas fa-cart-plus"></i>
                </button>
            </form>

            <!-- Buy Now Form -->
            <form action="{{ url('/cart/add') }}" method="post" class="buy-now-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->Id }}" />
                <input type="hidden" name="quantity" value="1" />
                <input type="hidden" name="buy_now" value="true" />
                <button type="submit" class="btn-buy-now">
                    Mua ngay
                </button>
            </form>
        @else
            <a href="{{ url('/contact') }}" class="btn-buy-now" style="width: 100%; text-align: center; text-decoration: none;">
                Liên hệ báo giá
            </a>
        @endif
    </div>

</div>
