@extends('layouts.app')

@section('title', 'Ứng tuyển - ' . $job->Title)

@section('content')
<div class="breadcrumb-container">
    <div class="container">
        <ul class="breadcrumb">
            <li><a href="{{ url('/') }}">Trang chủ</a></li>
            <li><a href="{{ url('/recruitment') }}">Tuyển dụng</a></li>
            <li><a href="{{ url('/recruitment/details/' . $job->Id) }}">Chi tiết công việc</a></li>
            <li>Nộp hồ sơ ứng tuyển</li>
        </ul>
    </div>
</div>

<div class="container margin-bottom-50">
    <div class="form-narrow-container">
        <h1 class="page-title text-center">Nộp hồ sơ ứng tuyển</h1>
        <p class="text-center text-muted">Vị trí: <strong class="text-red">{{ $job->Title }}</strong> ({{ $job->Department }})</p>

        <div class="form-card margin-top-30">
            <form action="{{ url('/recruitment/apply/' . $job->Id) }}" method="post" class="apply-job-form" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="RecruitmentPostId" value="{{ $job->Id }}" />

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="text-danger">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group">
                    <label for="FullName">Họ và tên của bạn <span class="text-red">*</span></label>
                    <input type="text" id="FullName" name="FullName" value="{{ old('FullName') }}" placeholder="Nhập đầy đủ họ và tên" required />
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="Email">Địa chỉ Email <span class="text-red">*</span></label>
                        <input type="email" id="Email" name="Email" value="{{ old('Email') }}" placeholder="ví dụ: email@gmail.com" required />
                    </div>

                    <div class="form-group">
                        <label for="PhoneNumber">Số điện thoại liên hệ <span class="text-red">*</span></label>
                        <input type="tel" id="PhoneNumber" name="PhoneNumber" value="{{ old('PhoneNumber') }}" placeholder="Số điện thoại cá nhân" required />
                    </div>
                </div>

                <div class="form-group">
                    <label for="cvFile">Tải lên file CV (PDF)</label>
                    <input type="file" id="cvFile" name="cvFile" accept=".pdf" style="padding: 10px; width: 100%; border: 1px solid #ddd; border-radius: 4px;" />
                    <small class="form-text text-muted">Hoặc cung cấp đường link bên dưới nếu bạn không có file PDF sẵn sàng.</small>
                </div>

                <div class="form-group">
                    <label for="CVUrlOrText">Đường link CV của bạn (Google Drive, Dropbox, TopCV...)</label>
                    <input type="text" id="CVUrlOrText" name="CVUrlOrText" value="{{ old('CVUrlOrText') }}" placeholder="Dán link CV công khai hoặc nhập tóm tắt thông tin kinh nghiệm" />
                    <small class="form-text text-muted">Vui lòng đảm bảo link CV ở chế độ chia sẻ công khai.</small>
                </div>

                <div class="form-group">
                    <label for="CoverLetter">Thư giới thiệu bản thân (Không bắt buộc)</label>
                    <textarea id="CoverLetter" name="CoverLetter" rows="5" placeholder="Chia sẻ thêm lý do bạn muốn ứng tuyển hoặc giới thiệu ngắn về kỹ năng nổi bật của bản thân...">{{ old('CoverLetter') }}</textarea>
                </div>

                <div class="form-actions-row margin-top-30">
                    <a href="{{ url('/recruitment/details/' . $job->Id) }}" class="btn btn-gray">Hủy bỏ</a>
                    <button type="submit" class="btn btn-red">Nộp đơn ứng tuyển <i class="fas fa-paper-plane"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
