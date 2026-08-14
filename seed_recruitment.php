<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\RecruitmentPost;

$positions = [
    ['Title' => 'Nhân viên Hành chính văn phòng', 'Department' => 'Hành chính'],
    ['Title' => 'Chuyên viên Kỹ thuật - IT', 'Department' => 'Kỹ thuật-IT'],
    ['Title' => 'Kế toán tổng hợp', 'Department' => 'Kế toán'],
    ['Title' => 'Nhân viên Kinh doanh B2B', 'Department' => 'Kinh doanh'],
    ['Title' => 'Chuyên viên Chăm sóc khách hàng', 'Department' => 'Chăm sóc khách hàng'],
    ['Title' => 'Chuyên viên Digital Marketing', 'Department' => 'Marketing'],
    ['Title' => 'Chuyên viên Tuyển dụng và Nhân sự', 'Department' => 'Nhân sự'],
    ['Title' => 'Kỹ sư Phát triển phần mềm', 'Department' => 'Phát triển phần mềm']
];

$count = 0;
foreach ($positions as $pos) {
    // Check if already exists to avoid duplicate
    $exists = RecruitmentPost::where('Title', $pos['Title'])->exists();
    if (!$exists) {
        RecruitmentPost::create([
            'Title' => $pos['Title'],
            'Department' => $pos['Department'],
            'Location' => 'TP. Hồ Chí Minh',
            'SalaryRange' => 'Thỏa thuận',
            'Description' => 'Tham gia làm việc tại bộ phận ' . $pos['Department'] . ' của Protech Systems. Môi trường làm việc năng động, chuyên nghiệp. Hỗ trợ đầy đủ trang thiết bị làm việc hiện đại.',
            'Requirements' => 'Có kinh nghiệm ít nhất 1 năm ở vị trí tương đương. Tốt nghiệp Cao đẳng/Đại học chuyên ngành liên quan. Có tinh thần trách nhiệm cao và kỹ năng làm việc nhóm tốt.',
            'Benefits' => 'Lương tháng 13, thưởng KPI định kỳ. BHYT, BHXH đầy đủ theo quy định. Nghỉ mát hằng năm, cơ hội thăng tiến cao.',
            'Deadline' => now()->addMonths(2)
        ]);
        $count++;
    }
}

echo "Created " . $count . " new recruitment posts.\n";
