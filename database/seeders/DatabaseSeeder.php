<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Dọn dẹp dữ liệu cũ (Tùy chọn, nếu cần)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('Products')->truncate();
        DB::table('Categories')->truncate();
        DB::table('Brands')->truncate();
        DB::table('Articles')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Insert Categories (Chuẩn hóa 6 danh mục theo yêu cầu + 1 Combo)
        $categories = [
            ['Id' => 5, 'Name' => 'Combo Giải Pháp Trọn Gói', 'Slug' => 'combo-giai-phap', 'Description' => 'Giải pháp đồng bộ', 'ParentId' => null],
            ['Id' => 6, 'Name' => 'Switch', 'Slug' => 'switch', 'Description' => 'Thiết bị chuyển mạch', 'ParentId' => null],
            ['Id' => 7, 'Name' => 'Router', 'Slug' => 'router', 'Description' => 'Thiết bị định tuyến', 'ParentId' => null],
            ['Id' => 8, 'Name' => 'Wi-Fi Access Point', 'Slug' => 'wifi-access-point', 'Description' => 'Thiết bị phát sóng Wifi', 'ParentId' => null],
            ['Id' => 9, 'Name' => 'Firewall', 'Slug' => 'firewall', 'Description' => 'Thiết bị tường lửa', 'ParentId' => null],
            ['Id' => 10, 'Name' => 'Module Quang', 'Slug' => 'module-quang', 'Description' => 'Module quang SFP', 'ParentId' => null],
            ['Id' => 21, 'Name' => 'Thiết bị văn phòng', 'Slug' => 'thiet-bi-van-phong', 'Description' => 'Máy chủ, PC, Laptop, Phụ kiện', 'ParentId' => null],
        ];
        DB::table('Categories')->insert($categories);

        // 3. Insert Brands (Đảm bảo có đủ Cisco, MikroTik, Aruba, Fortinet, Juniper, HP, Dell)
        $brands = [
            ['Id' => 1, 'Name' => 'MikroTik'], ['Id' => 2, 'Name' => 'Fortinet'],
            ['Id' => 3, 'Name' => 'Cisco'], ['Id' => 4, 'Name' => 'Dell'],
            ['Id' => 5, 'Name' => 'Synology'], ['Id' => 6, 'Name' => 'Ubiquiti'],
            ['Id' => 7, 'Name' => 'HP'], ['Id' => 8, 'Name' => 'Protechs'],
            ['Id' => 9, 'Name' => 'Aruba'], ['Id' => 10, 'Name' => 'Ruijie'],
            ['Id' => 11, 'Name' => 'SonicWall'], ['Id' => 12, 'Name' => 'Hikvision'],
            ['Id' => 13, 'Name' => 'Dahua'], ['Id' => 14, 'Name' => 'Logitech'],
            ['Id' => 15, 'Name' => 'Fuhlen'], ['Id' => 16, 'Name' => 'Juniper'] 
        ];
        foreach($brands as &$b) {
            $b['Description'] = $b['Name'];
            $b['Logo'] = '';
        }
        DB::table('Brands')->insert($brands);

        // Khôi phục Categories con để Home Controller hoạt động đúng, gắn ParentId = 21 để Sidebar vẫn gọn gàng
        $subCategories = [
            ['Id' => 2, 'Name' => 'Máy Chủ & Lưu Trữ', 'Slug' => 'may-chu', 'Description' => '', 'ParentId' => 21],
            ['Id' => 3, 'Name' => 'Laptop Doanh Nghiệp', 'Slug' => 'laptop', 'Description' => '', 'ParentId' => 21],
            ['Id' => 11, 'Name' => 'PC Đồng Bộ & Máy Trạm', 'Slug' => 'pc-dong-bo', 'Description' => '', 'ParentId' => 21],
            ['Id' => 12, 'Name' => 'Phụ Kiện Văn Phòng', 'Slug' => 'phu-kien', 'Description' => '', 'ParentId' => 21],
            ['Id' => 13, 'Name' => 'An Ninh & Máy Chấm Công', 'Slug' => 'an-ninh', 'Description' => '', 'ParentId' => 21],
        ];
        DB::table('Categories')->insert($subCategories);

        // 4. Đọc dữ liệu sinh ra từ ảnh thật (không dùng loremflickr)
        $jsonData = file_get_contents(base_path('generated_products.json'));
        $productData = json_decode($jsonData, true);

        $products = [];
        $imgIdCounter = 1;

        foreach ($productData as $item) {
            $name = $item['Name'];
            $products[] = [
                'Name' => $name,
                'Slug' => Str::slug($name . '-' . rand(100, 999)), // Đảm bảo unique
                'SKU' => strtoupper(Str::random(8)),
                'Price' => rand(15, 80) * 1000000,
                'OriginalPrice' => rand(85, 100) * 1000000,
                'Description' => 'Thiết bị chính hãng, bảo hành 24 tháng.',
                'Specifications' => 'Hàng chính hãng, chất lượng cao',
                'ImageUrl' => $item['Img'], // 100% Ảnh AI thật
                'IsFeatured' => 1,
                'IsSale' => rand(0, 1),
                'IsBestSeller' => 1,
                'Stock' => rand(10, 100),
                'CategoryId' => $item['Cat'],
                'BrandId' => $item['Brand']
            ];
        }

        // Add Combos
        $products[] = [
            'Name' => 'Combo Setup Văn Phòng (Mạng & PC)',
            'Slug' => 'combo-setup-van-phong',
            'SKU' => 'CB-VP01',
            'Price' => 0, // Liên hệ báo giá
            'OriginalPrice' => null,
            'Description' => 'Giải pháp mạng nội bộ hoàn chỉnh.',
            'Specifications' => 'Gói thi công tiêu chuẩn',
            'ImageUrl' => 'images/products/combo-setup-van-phong.png',
            'IsFeatured' => 1,
            'IsSale' => 0,
            'IsBestSeller' => 1,
            'Stock' => 10,
            'CategoryId' => 5,
            'BrandId' => 8
        ];

        // Insert in chunks
        foreach (array_chunk($products, 50) as $chunk) {
            DB::table('Products')->insert($chunk);
        }
        
        // 5. Seed Articles just to prevent empty homepage errors
        $articles = [
            [
                'Title' => 'Giải pháp hạ tầng mạng',
                'Slug' => 'giai-phap',
                'Summary' => 'Mạng B2B',
                'Content' => 'Nội dung',
                'ImageUrl' => 'images/articles/news1.jpg',
                'CreatedDate' => Carbon::now()
            ]
        ];
        DB::table('Articles')->insert($articles);

        // 6. Sinh dữ liệu Tin tuyển dụng (RecruitmentPosts)
        $recruitments = [
            [
                'Title' => 'Kỹ sư Hệ thống / IT Support (Helpdesk)',
                'Department' => 'Phòng Kỹ Thuật',
                'Location' => 'Quận 12, TP.HCM',
                'SalaryRange' => '12.000.000 - 18.000.000 VNĐ',
                'Description' => 'Hỗ trợ người dùng các vấn đề về IT, phần cứng, mạng. Triển khai hệ thống mạng, server cho khách hàng doanh nghiệp.',
                'Requirements' => '- Tốt nghiệp CĐ/ĐH chuyên ngành CNTT.<br>- Ít nhất 1 năm kinh nghiệm IT Helpdesk/System.<br>- Có kiến thức về Network (Cisco, Mikrotik) là lợi thế.',
                'Benefits' => '- Lương tháng 13, thưởng dự án.<br>- Đóng BHXH đầy đủ.<br>- Được đào tạo nâng cao chuyên môn.',
                'Deadline' => now()->addDays(30)
            ],
            [
                'Title' => 'Chuyên viên Tư vấn Giải pháp CNTT (B2B Sales)',
                'Department' => 'Phòng Kinh Doanh',
                'Location' => 'Quận 1, TP.HCM',
                'SalaryRange' => '10.000.000 VNĐ + Hoa hồng không giới hạn',
                'Description' => 'Tư vấn giải pháp hạ tầng CNTT, Server, Network, Camera cho khách hàng doanh nghiệp. Lập báo giá, theo dõi tiến độ dự án.',
                'Requirements' => '- Có đam mê kinh doanh.<br>- Ưu tiên ứng viên có kiến thức cơ bản về thiết bị IT.<br>- Kỹ năng giao tiếp và thuyết phục tốt.',
                'Benefits' => '- Hoa hồng dự án hấp dẫn, không giới hạn.<br>- Tham gia các khóa học kỹ năng mềm.<br>- Du lịch công ty hàng năm.',
                'Deadline' => now()->addDays(20)
            ],
            [
                'Title' => 'Kỹ sư Mạng & Bảo mật (Network & Security Engineer)',
                'Department' => 'Phòng Kỹ Thuật',
                'Location' => 'Cầu Giấy, Hà Nội',
                'SalaryRange' => '20.000.000 - 35.000.000 VNĐ',
                'Description' => 'Thiết kế, triển khai hệ thống mạng phức tạp và bảo mật (Firewall Fortinet, Palo Alto) cho các dự án lớn.',
                'Requirements' => '- Có chứng chỉ CCNA/CCNP hoặc tương đương.<br>- Kinh nghiệm triển khai Firewall, VPN, Routing phức tạp.<br>- Khả năng đọc hiểu tài liệu tiếng Anh.',
                'Benefits' => '- Chế độ đãi ngộ xuất sắc.<br>- Cấp thẻ taxi, chi phí tiếp khách.<br>- Bảo hiểm sức khỏe cao cấp (PVI).',
                'Deadline' => now()->addDays(45)
            ]
        ];
        DB::table('RecruitmentPosts')->insert($recruitments);
    }
}
