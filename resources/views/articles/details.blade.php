@extends('layouts.app')

@section('title', $article->Title)

@section('content')
<style>
    /* Minimalist Article Styling */
    .minimal-article-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
    }
    
    .minimal-banner-img {
        width: 100%;
        height: 500px;
        object-fit: cover;
        border-radius: 12px;
        margin-bottom: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    }
    
    .minimal-content-wrapper {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .minimal-article-header {
        text-align: center;
        margin-bottom: 40px;
    }
    
    .minimal-meta {
        font-size: 0.95rem;
        color: #777;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
        margin-bottom: 15px;
        display: block;
    }
    
    .minimal-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #222;
        line-height: 1.3;
        margin-bottom: 20px;
    }
    
    .minimal-summary {
        font-size: 1.25rem;
        color: #555;
        line-height: 1.6;
        font-style: italic;
        border-bottom: 1px solid #eee;
        padding-bottom: 30px;
    }
    
    .minimal-body-content {
        font-size: 1.15rem;
        line-height: 1.8;
        color: #333;
    }
    
    .minimal-body-content h2 {
        font-size: 1.8rem;
        font-weight: 700;
        color: #111;
        margin-top: 50px;
        margin-bottom: 20px;
    }
    
    .minimal-body-content p {
        margin-bottom: 25px;
    }
    
    .minimal-body-content img {
        width: 100%;
        border-radius: 12px;
        margin: 40px 0;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    }
    
    .minimal-author {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-top: 60px;
        padding-top: 30px;
        border-top: 2px solid #eee;
    }
    
    .minimal-author .avatar {
        width: 60px;
        height: 60px;
        background: var(--primary-color, #e50000);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    
    .minimal-author h4 {
        margin: 0 0 5px 0;
        font-size: 1.2rem;
        font-weight: 700;
    }
    
    .minimal-author p {
        margin: 0;
        color: #666;
        font-size: 0.95rem;
    }
</style>

<div class="breadcrumb-container" style="background: transparent; border-bottom: none;">
    <div class="container">
        <ul class="breadcrumb" style="justify-content: center; margin-bottom: 0;">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            <li><a href="{{ url('/articles') }}">Tin tức</a></li>
            <li style="color: #999;">{{ Str::limit($article->Title, 40) }}</li>
        </ul>
    </div>
</div>

<div class="minimal-article-container margin-bottom-50">
    <div class="margin-top-30">
        <!-- Main Article Content -->
        <article>
            <div class="minimal-content-wrapper">
                <header class="minimal-article-header">
                    <span class="minimal-meta"><i class="far fa-calendar-alt"></i> Đăng ngày {{ \Carbon\Carbon::parse($article->CreatedDate)->format('d/m/Y') }}</span>
                    <h1 class="minimal-title">{{ $article->Title }}</h1>
                    <p class="minimal-summary">{{ $article->Summary }}</p>
                </header>
            </div>
            
            <img src="{{ $article->ImageUrl }}" alt="{{ $article->Title }}" class="minimal-banner-img" />

            <div class="minimal-content-wrapper">
                <div class="minimal-body-content html-content">
                    {!! $article->Content !!}
                </div>
                
                <div class="minimal-author">
                    <div class="avatar"><i class="fas fa-pen-nib"></i></div>
                    <div>
                        <h4>Biên tập viên Protech Systems</h4>
                        <p>Chuyên viên tổng hợp tin tức công nghệ và đánh giá thiết bị hạ tầng.</p>
                    </div>
                </div>
            </div>
        </article>
    </div>
</div>
@endsection
