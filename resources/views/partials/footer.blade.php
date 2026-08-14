<footer class="main-footer">
    <div class="footer-top-bar">
        <div class="container footer-grid">
            <!-- Col 1: About -->
            <div class="footer-col">
                <h3 class="footer-title">Về Protech Systems B2B</h3>
                <p class="footer-about-text">
                    Protech Systems chuyên tư vấn, thiết kế và thi công hệ thống hạ tầng CNTT, máy chủ, lưu trữ và các giải pháp bảo mật toàn diện cho doanh nghiệp.
                </p>
                <div class="footer-socials">
                    <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Col 2: Categories -->
            <div class="footer-col">
                <h3 class="footer-title">Giải Pháp & Thiết Bị</h3>
                <ul class="footer-links">
                    <li><a href="{{ url('/products?category_id=1') }}">Thiết bị mạng & Bảo mật</a></li>
                    <li><a href="{{ url('/products?category_id=2') }}">Máy chủ & Lưu trữ (Server-NAS)</a></li>
                    <li><a href="{{ url('/products?category_id=3') }}">Laptop & Thiết bị văn phòng</a></li>
                    <li><a href="{{ url('/products?category_id=4') }}">Vật tư & Phụ kiện hạ tầng</a></li>
                    <li><a href="{{ url('/services') }}">Dịch vụ kỹ thuật trọn gói</a></li>
                </ul>
            </div>

            <!-- Col 3: Policies -->
            <div class="footer-col">
                <h3 class="footer-title">Chính Sách Khách Hàng B2B</h3>
                <ul class="footer-links">
                    <li><a href="{{ url('/policies/warranty') }}">Bảo hành & Hỗ trợ kỹ thuật (SLA)</a></li>
                    <li><a href="{{ url('/policies/privacy') }}">Bảo mật thông tin (NDA)</a></li>
                    <li><a href="{{ url('/policies/payment') }}">Thanh toán & Hợp đồng dự án</a></li>
                    <li><a href="{{ url('/policies/return') }}">Đổi trả thiết bị (RMA)</a></li>
                    <li><a href="{{ url('/recruitment') }}">Cơ hội việc làm (Tuyển dụng)</a></li>
                </ul>
            </div>

            <!-- Col 4: Contact -->
            <div class="footer-col">
                <h3 class="footer-title">Thông tin liên hệ</h3>
                <ul class="footer-contact-info" style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 12px; display: flex; align-items: flex-start; gap: 10px;">
                        <i class="fas fa-building" style="margin-top: 4px; color: var(--primary-color);"></i>
                        <div>
                            <strong>Trụ sở chính:</strong><br/>
                            <span>123 Đường Công Nghệ, Quận 12, TP.HCM</span>
                        </div>
                    </li>
                    <li style="margin-bottom: 12px; display: flex; align-items: flex-start; gap: 10px;">
                        <i class="fas fa-map-marker-alt" style="margin-top: 4px; color: var(--primary-color);"></i>
                        <div>
                            <strong>VP Đại diện Hà Nội:</strong><br/>
                            <span>Tòa nhà Keangnam, Nam Từ Liêm, HN</span>
                        </div>
                    </li>
                    <li style="margin-bottom: 12px; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-phone-alt" style="color: var(--primary-color);"></i>
                        <span><strong>1900 8888 (Phím 2)</strong></span>
                    </li>
                    <li style="margin-bottom: 12px; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-envelope" style="color: var(--primary-color);"></i>
                        <span>protechsystems@gmail.com</span>
                    </li>
                    <li style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-clock" style="color: var(--primary-color);"></i>
                        <span>8:00 AM - 5:30 PM (Thứ 2 - Thứ 6)</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container footer-bottom-flex">
            <p>&copy; {{ date('Y') }} Protech Systems B2B. Tất cả quyền được bảo lưu. Đối tác đáng tin cậy của doanh nghiệp.</p>
            <div class="payment-methods" style="display: flex; gap: 15px; font-size: 1.8rem; color: #888;">
                <i class="fas fa-money-check-alt" title="Chuyển khoản Công ty"></i>
                <i class="fab fa-cc-visa" title="Visa"></i>
                <i class="fab fa-cc-mastercard" title="Mastercard"></i>
                <i class="fab fa-cc-paypal" title="PayPal"></i>
            </div>
        </div>
    </div>
</footer>
