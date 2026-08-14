@extends('layouts.app')

@section('title', 'Tin tức Công nghệ')

@section('content')
<div class="breadcrumb-container">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            <li>Tin tức & Bài viết</li>
        </ul>
    </div>
</div>

<div class="container margin-bottom-50">
    <h1 class="page-title"><i class="far fa-newspaper text-red"></i> Tin tức & Bài viết Công nghệ</h1>
    <p class="page-subtitle">Cập nhật tin tức công nghệ mới nhất, đánh giá sản phẩm và hướng dẫn mua sắm.</p>

    @if (count($articles) > 0)
        <div class="articles-grid">
            @foreach ($articles as $article)
                <div class="article-card">
                    <div class="article-card-img">
                        <a href="{{ url('/articles/details/' . $article->Id) }}">
                            <img src="{{ $article->ImageUrl }}" alt="{{ $article->Title }}" />
                        </a>
                    </div>
                    <div class="article-card-body">
                        <span class="article-date"><i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($article->CreatedDate)->format('d/m/Y') }}</span>
                        <h3 class="article-title">
                            <a href="{{ url('/articles/details/' . $article->Id) }}">{{ $article->Title }}</a>
                        </h3>
                        <p class="article-summary">{{ $article->Summary }}</p>
                        <a href="{{ url('/articles/details/' . $article->Id) }}" class="btn-read-more">Đọc tiếp <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-center text-muted">Hiện tại chưa có bài viết nào được đăng.</p>
    @endif
</div>
@endsection
