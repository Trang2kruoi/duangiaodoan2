@extends('layouts.app')

@section('title', 'Danh sách sản phẩm')

@section('content')
@php
    $selectedCategory = request('category_id');
    $currentCategoryName = "Tất cả sản phẩm";
    if ($selectedCategory > 0 && isset($categories)) {
        $cat = collect($categories)->firstWhere('Id', $selectedCategory);
        if ($cat) {
            $currentCategoryName = $cat->Name;
        }
    }
@endphp

<div class="breadcrumb-container">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            @if ($selectedCategory > 0)
                <li><a href="{{ url('/products') }}">Sản phẩm</a></li>
                <li>{{ $currentCategoryName }}</li>
            @else
                <li>Sản phẩm</li>
            @endif
        </ul>
    </div>
</div>

<div class="container margin-bottom-50">
    <div class="catalog-layout">
        <!-- Sidebar filters -->
        <div class="catalog-sidebar">
            <div class="sidebar-widget filter-widget">
                <h3 class="sidebar-title">Danh mục</h3>
            <ul class="filter-list" style="padding-left: 0;">
                @if(isset($categories))
                    @php
                        $allowedParents = ['Thiết Bị Mạng', 'Hạ Tầng & Vật Tư Mạng', 'Thiết Bị IT và Văn Phòng', 'Combo Giải Pháp Trọn Gói'];
                    @endphp
                    @foreach ($categories as $cat)
                        @if(!in_array($cat->Name, $allowedParents))
                            @continue
                        @endif
                        @php
                            $isOpen = false;
                            if ($selectedCategory == $cat->Id) $isOpen = true;
                            if ($cat->children->contains('Id', $selectedCategory)) $isOpen = true;
                            $isCombo = ($cat->Slug == 'combo-giai-phap');
                        @endphp
                        <li style="margin-bottom: 5px; list-style: none;">
                            @if($cat->children->count() > 0)
                                <details {{ $isOpen ? 'open' : '' }} class="category-accordion">
                                    <summary style="padding: 8px 0; font-weight: {{ $isOpen ? '600' : 'normal' }}; color: {{ $isOpen ? 'var(--primary-color)' : '#333' }}; display: flex; justify-content: space-between; align-items: center; user-select: none;">
                                        <a href="{{ request()->fullUrlWithQuery(['category_id' => $cat->Id]) }}" style="color: inherit; text-decoration: none; flex-grow: 1;">{{ $cat->Name }}</a>
                                        <span onclick="event.preventDefault(); let d = this.closest('details'); d.open = !d.open;" style="cursor: pointer; padding: 0 5px;">
                                            <i class="fas fa-chevron-down" style="font-size: 0.75rem; transition: transform 0.3s; color:#999;"></i>
                                        </span>
                                    </summary>
                                    <ul style="padding-left: 15px; margin-top: 5px; margin-bottom: 5px; border-left: 2px solid #f0f0f0;">
                                        @foreach($cat->children as $child)
                                            <li style="list-style: none;"><a href="{{ request()->fullUrlWithQuery(['category_id' => $child->Id]) }}" class="{{ $selectedCategory == $child->Id ? 'active' : '' }}" style="font-size: 0.95rem; display: block; padding: 6px 0;">{{ $child->Name }}</a></li>
                                        @endforeach
                                    </ul>
                                </details>
                            @else
                                <a href="{{ request()->fullUrlWithQuery(['category_id' => $cat->Id]) }}" class="{{ $selectedCategory == $cat->Id ? 'active' : '' }}" style="display: block; padding: 8px 0; {{ $isCombo ? 'color: var(--primary-color); font-weight: 700;' : '' }}">
                                    @if($isCombo) <i class="fas fa-gift" style="margin-right:5px;"></i> {{ $cat->Name }} @else {{ $cat->Name }} @endif
                                </a>
                            @endif
                        </li>
                    @endforeach
                @endif
            </ul>
        </div>
        
        <style>
        details.category-accordion summary::-webkit-details-marker {
            display: none;
        }
        details.category-accordion[open] summary i.fa-chevron-down {
            transform: rotate(180deg);
        }
        </style>
            
            <form action="{{ url('/products') }}" method="get" id="sidebar-filter-form">
                <input type="hidden" name="category_id" value="{{ request('category_id') }}" />
                <input type="hidden" name="search" value="{{ request('search') }}" />
                <input type="hidden" name="sort_by" value="{{ request('sort_by') }}" />

                <div class="sidebar-widget filter-widget margin-top-30">
                    <h3 class="sidebar-title">Lọc theo giá</h3>
                    <ul class="filter-list" style="margin-top: 15px;">
                        <li style="margin-bottom: 12px;">
                            <label style="cursor:pointer; display:flex; align-items:center; gap:10px; font-size: 0.95rem; color: #424242;">
                                <input type="radio" name="price_range" value="" {{ !request('price_range') ? 'checked' : '' }} onchange="document.getElementById('sidebar-filter-form').submit()">
                                Tất cả mức giá
                            </label>
                        </li>
                        <li style="margin-bottom: 12px;">
                            <label style="cursor:pointer; display:flex; align-items:center; gap:10px; font-size: 0.95rem; color: #424242;">
                                <input type="radio" name="price_range" value="under_10" {{ request('price_range') == 'under_10' ? 'checked' : '' }} onchange="document.getElementById('sidebar-filter-form').submit()">
                                Dưới 10 triệu
                            </label>
                        </li>
                        <li style="margin-bottom: 12px;">
                            <label style="cursor:pointer; display:flex; align-items:center; gap:10px; font-size: 0.95rem; color: #424242;">
                                <input type="radio" name="price_range" value="10_20" {{ request('price_range') == '10_20' ? 'checked' : '' }} onchange="document.getElementById('sidebar-filter-form').submit()">
                                Từ 10 - 20 triệu
                            </label>
                        </li>
                        <li style="margin-bottom: 12px;">
                            <label style="cursor:pointer; display:flex; align-items:center; gap:10px; font-size: 0.95rem; color: #424242;">
                                <input type="radio" name="price_range" value="20_30" {{ request('price_range') == '20_30' ? 'checked' : '' }} onchange="document.getElementById('sidebar-filter-form').submit()">
                                Từ 20 - 30 triệu
                            </label>
                        </li>
                        <li>
                            <label style="cursor:pointer; display:flex; align-items:center; gap:10px; font-size: 0.95rem; color: #424242;">
                                <input type="radio" name="price_range" value="above_30" {{ request('price_range') == 'above_30' ? 'checked' : '' }} onchange="document.getElementById('sidebar-filter-form').submit()">
                                Trên 30 triệu
                            </label>
                        </li>
                    </ul>
                </div>
            </form>
        </div>

        <!-- Catalog main list -->
        <div class="catalog-main">
            <!-- Header bar: current selection & sorting -->
            <div class="catalog-header-bar">
                <div class="catalog-info">
                    <h1 class="catalog-title">{{ $currentCategoryName }}</h1>
                    <span class="catalog-count">Tìm thấy <strong>{{ count($products) }}</strong> sản phẩm</span>
                </div>
                
                <div class="catalog-sorting">
                    <form id="sort-form" action="{{ url('/products') }}" method="get">
                        <input type="hidden" name="category_id" value="{{ request('category_id') }}" />
                        <input type="hidden" name="search" value="{{ request('search') }}" />
                        <input type="hidden" name="price_range" value="{{ request('price_range') }}" />
                        @if(is_array(request('brand_ids')))
                            @foreach(request('brand_ids') as $bId)
                                <input type="hidden" name="brand_ids[]" value="{{ $bId }}" />
                            @endforeach
                        @endif

                        <label for="sort_by">Sắp xếp theo:</label>
                        <select name="sort_by" id="sort_by" onchange="document.getElementById('sort-form').submit()">
                            <option value="newest" {{ request('sort_by') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                            <option value="price_asc" {{ request('sort_by') == 'price_asc' ? 'selected' : '' }}>Giá: Thấp đến Cao</option>
                            <option value="price_desc" {{ request('sort_by') == 'price_desc' ? 'selected' : '' }}>Giá: Cao đến Thấp</option>
                            <option value="name_asc" {{ request('sort_by') == 'name_asc' ? 'selected' : '' }}>Tên: A-Z</option>
                        </select>
                    </form>
                </div>
            </div>

            <!-- Product Grid -->
            @if (count($products) > 0)
                <div class="products-grid-3">
                    @foreach ($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            @else
                <div class="empty-results-box">
                    <div class="empty-icon"><i class="fas fa-search-minus"></i></div>
                    <h3>Không tìm thấy sản phẩm nào!</h3>
                    <p>Vui lòng thử lại với các bộ lọc khác hoặc nhập từ khóa tìm kiếm mới.</p>
                    <a href="{{ url('/products') }}" class="btn btn-red">Đặt lại bộ lọc</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
