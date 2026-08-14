<style>
    .white-header {
        background: #FFFFFF;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.05);
        position: sticky; 
        top: 0; 
        z-index: 1000;
    }
    .white-header .menu-item {
        color: #333333 !important;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.95rem;
        padding: 10px 5px;
        position: relative;
        text-decoration: none;
        transition: color 0.2s;
    }
    .white-header .menu-item:hover,
    .white-header .menu-item.active {
        color: var(--primary-color) !important;
    }
    .white-header .menu-item::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background-color: var(--primary-color);
        transition: width 0.3s;
    }
    .white-header .menu-item:hover::after,
    .white-header .menu-item.active::after {
        width: 100%;
    }
</style>

<header class="main-header white-header">

    <!-- Header Main -->
    <div class="header-main container" style="display: flex; align-items: center; justify-content: space-between; min-height: 90px; padding: 10px 15px;">
        
        <!-- Logo Block -->
        <div class="logo-block" style="flex-shrink: 0; margin-right: 30px;">
            <a href="{{ url('/') }}" class="logo" style="display: flex; align-items: center; text-decoration: none;">
                <img src="{{ asset('images/logo.jfif') }}" alt="Protech Systems Logo" style="max-height: 55px; width: auto; object-fit: contain;" />
            </a>
        </div>

        <!-- Main Navigation -->
        <nav class="main-nav" style="flex: 1; display: flex; align-items: center; justify-content: center;">
            <ul class="nav-menu" style="display: flex; flex-direction: row; gap: 25px; margin: 0; padding: 0; list-style: none; white-space: nowrap;">
                <li><a href="{{ url('/') }}" class="menu-item {{ request()->is('/') ? 'active' : '' }}">Trang Chủ</a></li>
                <li><a href="{{ url('/products') }}" class="menu-item {{ request()->is('products') || request()->is('products/detail/*') ? 'active' : '' }}">Sản Phẩm</a></li>
                <li><a href="{{ url('/about') }}" class="menu-item {{ request()->is('about') ? 'active' : '' }}">Giới Thiệu</a></li>
                <li><a href="{{ url('/articles') }}" class="menu-item {{ request()->is('articles*') ? 'active' : '' }}">Tin Tức</a></li>
                <li><a href="{{ url('/recruitment') }}" class="menu-item {{ request()->is('recruitment*') ? 'active' : '' }}">Tuyển Dụng</a></li>
            </ul>
        </nav>

        <!-- Right Actions (Search, Cart & CTA) -->
        <div class="header-actions" style="display: flex; align-items: center; gap: 15px; flex-shrink: 0; margin-left: 15px;">
            <!-- Prominent Search Bar -->
            <form action="{{ url('/products') }}" method="get" class="search-form-mini" style="display: flex; align-items: center; background: #f5f7fa; border: 1px solid #e2e8f0; border-radius: 6px; overflow: hidden; width: 240px;">
                <input type="text" name="search" placeholder="Tìm kiếm..." style="border: none; background: transparent; padding: 10px 15px; outline: none; font-size: 0.9rem; flex: 1; color: #333;" value="{{ request('search') }}" />
                <button type="submit" style="background: transparent; color: #718096; border: none; padding: 10px 15px; cursor: pointer; transition: color 0.2s;"><i class="fas fa-search"></i></button>
            </form>

            <!-- Cart -->
            <a href="{{ url('/cart') }}" class="cart-btn" style="background-color: transparent; color: #4a5568; box-shadow: none; padding: 5px; display: flex; align-items: center; gap: 5px; position: relative; text-decoration: none;">
                <div class="cart-icon-wrapper" style="font-size: 1.5rem;">
                    <i class="fas fa-shopping-cart"></i>
                    <span id="cart-badge" class="cart-badge" style="background-color: var(--primary-color); color: white; top: -5px; right: -8px;">0</span>
                </div>
            </a>
            
            <!-- Red CTA Button -->
            <a href="{{ url('/contact') }}" class="btn btn-red" style="font-weight: 700; border-radius: 6px; padding: 10px 20px; box-shadow: 0 4px 12px rgba(229, 57, 53, 0.25); white-space: nowrap;">
                Liên hệ tư vấn
            </a>
        </div>
    </div>
</header>
