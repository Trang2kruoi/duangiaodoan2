@extends('layouts.app')

@section('title', 'Sản phẩm bán chạy nhất')

@section('content')
<div class="breadcrumb-container">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            <li>Sản phẩm bán chạy</li>
        </ul>
    </div>
</div>

<div class="container margin-bottom-50">
    <div class="section-header">
        <h1 class="page-title"><i class="fas fa-fire text-red"></i> Top Sản Phẩm Bán Chạy Nhất</h1>
        <p class="page-subtitle">Những thiết bị công nghệ được khách hàng săn đón nhiều nhất trong tháng qua.</p>
    </div>

    @if ($bestSellers->count() > 0)
        <div class="products-grid-5">
            @foreach ($bestSellers as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    @else
        <div class="text-center margin-top-50">
            <h3>Chưa có sản phẩm bán chạy nào được cập nhật.</h3>
            <p>Vui lòng quay lại sau.</p>
        </div>
    @endif
</div>
@endsection
