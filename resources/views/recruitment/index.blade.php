@extends('layouts.app')

@section('title', 'Tuyển dụng')

@section('content')
<div class="breadcrumb-container">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            <li>Tuyển dụng</li>
        </ul>
    </div>
</div>

<div class="container margin-bottom-50">
    <div class="recruitment-hero" style="background-image: linear-gradient(to right, rgba(0,0,0,0.8), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=1200&auto=format&fit=crop');">
        <div class="hero-inner">
            <span class="hero-tag">GIA NHẬP ĐỘI NGŨ PROTECH SYSTEMS B2B</span>
            <h1>Kiến tạo hạ tầng, vững bước tương lai</h1>
            <p>Chúng tôi luôn chào đón những ứng viên chuyên nghiệp, am hiểu công nghệ và nhiệt huyết đồng hành trong các dự án B2B quy mô lớn.</p>
        </div>
    </div>

    <div class="margin-top-40">
        <h2 class="section-title text-center">Vị trí đang tuyển dụng</h2>
        <p class="section-subtitle text-center">Tìm kiếm cơ hội việc làm phù hợp nhất với bạn</p>
        
        @if (count($jobs) > 0)
            <div class="jobs-list margin-top-30">
                @foreach ($jobs as $job)
                    @if(in_array($job->Title, ['Chuyên viên Digital Marketing', 'Nhân viên Kinh doanh B2B']))
                        @continue
                    @endif
                    <div class="job-item-card">
                        <div class="job-info-left">
                            <h3 class="job-card-title">{{ $job->Title }}</h3>
                            <div class="job-meta-row">
                                <span><i class="fas fa-briefcase"></i> {{ $job->Department }}</span>
                                <span><i class="fas fa-map-marker-alt"></i> {{ $job->Location }}</span>
                                <span><i class="fas fa-money-bill-wave"></i> {{ $job->SalaryRange }}</span>
                            </div>
                        </div>
                        <div class="job-action-right">
                            <span class="job-deadline"><i class="far fa-clock"></i> Hạn nộp: {{ \Carbon\Carbon::parse($job->Deadline)->format('d/m/Y') }}</span>
                            @if (in_array($job->Title, ['Kế toán tổng hợp', 'Nhân viên Hành chính văn phòng', 'Nhân viên Kinh doanh B2B']))
                                <a href="javascript:void(0)" class="btn btn-secondary" style="background-color: #999; border-color: #999; cursor: not-allowed; pointer-events: none;">Ngưng ứng tuyển</a>
                            @else
                                <a href="{{ url('/recruitment/details/' . $job->Id) }}" class="btn btn-red">Ứng tuyển ngay</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center padding-50 border rounded bg-light">
                <i class="fas fa-user-clock text-muted size-large"></i>
                <h3 class="margin-top-15">Hiện tại chưa có vị trí mới!</h3>
                <p class="text-muted">Chúng tôi tạm thời chưa tuyển vị trí mới. Bạn vui lòng quay lại sau hoặc gửi CV trực tiếp qua email tuyển dụng.</p>
            </div>
        @endif
    </div>
</div>
@endsection
