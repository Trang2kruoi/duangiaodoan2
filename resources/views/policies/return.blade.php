@extends('layouts.app')

@section('title', 'Đổi trả thiết bị & RMA')

@section('content')
<div class="container margin-bottom-50" style="padding-top: 40px;">
    <h1 class="section-title">Chính sách Đổi trả thiết bị (RMA/Return Policy)</h1>
    
    <div class="html-content margin-top-30" style="background: #fff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); line-height: 1.8;">
        <h3>1. Điều kiện áp dụng Đổi trả (RMA)</h3>
        <p>Protech Systems chấp nhận <strong>1 đổi 1 trong vòng 7 - 14 ngày đầu tiên</strong> kể từ ngày bàn giao đối với các thiết bị phần cứng (Switch, Router, PC, Laptop...) phát sinh lỗi phần cứng do nhà sản xuất, với các điều kiện sau:</p>
        <ul>
            <li>Thiết bị phải còn nguyên tem mác, hộp đựng (Fullbox) và đầy đủ phụ kiện đi kèm.</li>
            <li>Không bị trầy xước, móp méo, vô nước hoặc có dấu hiệu can thiệp phần cứng từ phía khách hàng.</li>
            <li>Lỗi được bộ phận kỹ thuật Protech Systems hoặc Trung tâm bảo hành hãng xác nhận là do nhà sản xuất.</li>
        </ul>

        <h3 class="margin-top-30">2. Các trường hợp không hỗ trợ Đổi trả</h3>
        <ul>
            <li>Nguyên tắc đổi trả <strong>không áp dụng cho các phần mềm hoặc License (như License Firewall, Windows Server, phần mềm diệt virus...)</strong> đã được kích hoạt theo tên và hệ thống của công ty đối tác.</li>
            <li>Thiết bị hư hỏng do chập cháy điện, thiên tai hoặc sử dụng sai quy cách hướng dẫn.</li>
            <li>Các sản phẩm được đặt hàng đặc biệt (Make-to-order) theo yêu cầu riêng của dự án.</li>
        </ul>

        <h3 class="margin-top-30">3. Quy trình thực hiện Đổi trả (RMA Process)</h3>
        <p>Bước 1: Quý khách hàng thông báo tình trạng lỗi qua Hotline B2B hoặc Email dự án.<br>
        Bước 2: Kỹ thuật viên sẽ hỗ trợ kiểm tra lỗi từ xa hoặc trực tiếp tại site.<br>
        Bước 3: Nếu xác nhận lỗi do nhà sản xuất và đủ điều kiện, Protech Systems sẽ tiến hành thủ tục thu hồi thiết bị lỗi và cung cấp thiết bị mới tương đương (hoặc thiết bị cho mượn tạm thời để hệ thống không bị gián đoạn).</p>
    </div>
</div>
@endsection
