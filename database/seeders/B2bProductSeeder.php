<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class B2bProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'Name' => 'Switch Cisco Catalyst 9300 48-port PoE+',
                'SKU' => 'C9300-48P-A',
                'Price' => 125000000,
                'OriginalPrice' => 140000000,
                'Description' => 'Thiết bị chuyển mạch Switch Core/Distribution Cisco Catalyst 9300 series. Hỗ trợ băng thông cao, bảo mật nâng cao và các tính năng SD-Access vượt trội cho doanh nghiệp quy mô vừa và lớn.',
                'Specifications' => "Thương hiệu: Cisco\nDòng sản phẩm: Catalyst 9300\nSố cổng: 48 Ports 10/100/1000 Mbps\nPoE: Có (PoE+)\nNguồn cấp: 715W AC\nBăng thông: 256 Gbps\nTính năng: SD-Access, Cisco DNA Advantage",
                'CategoryId' => 6, // Switch
                'BrandId' => 3, // Cisco
                'datasheet_url' => 'https://www.cisco.com/c/en/us/products/collateral/switches/catalyst-9300-series-switches/nb-06-cat9300-ser-data-sheet-cte-en.pdf',
            ],
            [
                'Name' => 'Firewall Fortinet FortiGate 200F',
                'SKU' => 'FG-200F',
                'Price' => 185000000,
                'OriginalPrice' => 200000000,
                'Description' => 'Tường lửa thế hệ mới (NGFW) FortiGate 200F cung cấp khả năng bảo vệ doanh nghiệp trước các mối đe dọa mạng bằng khả năng tăng tốc phần cứng nhờ bộ xử lý SPu tùy chỉnh (ASIC).',
                'Specifications' => "Thương hiệu: Fortinet\nDòng sản phẩm: FortiGate 200F\nFirewall Throughput: 27 Gbps\nIPsec VPN Throughput: 13 Gbps\nSố cổng: 18 x GE RJ45, 4 x 10GE SFP+\nThreat Protection: 3 Gbps\nBảo hành: 12 tháng (kèm 1 year UTP license)",
                'CategoryId' => 9, // Firewall
                'BrandId' => 2, // Fortinet
                'datasheet_url' => 'https://www.fortinet.com/content/dam/fortinet/assets/data-sheets/fortigate-200f-series.pdf',
            ],
            [
                'Name' => 'Máy chủ HPE ProLiant DL380 Gen11',
                'SKU' => 'P52562-B21',
                'Price' => 210000000,
                'OriginalPrice' => 250000000,
                'Description' => 'Máy chủ rack 2U phổ biến nhất thế giới HPE ProLiant DL380 Gen11. Hỗ trợ vi xử lý Intel Xeon Scalable thế hệ thứ 4, mang lại hiệu suất làm việc ấn tượng, bảo mật và khả năng mở rộng vô song.',
                'Specifications' => "Thương hiệu: HPE\nDòng sản phẩm: ProLiant DL380 Gen11\nForm Factor: 2U Rack\nCPU: Intel Xeon Silver 4410Y (12 core, 2.0 GHz)\nRAM: 32GB RDIMM\nLưu trữ: Tùy chọn 8 SFF HDD/SSD\nNguồn: 1x 800W Flex Slot",
                'CategoryId' => 2, // Server
                'BrandId' => 7, // HPE
                'datasheet_url' => 'https://www.hpe.com/psnow/doc/a00126926enw',
            ],
            [
                'Name' => 'Switch Aruba CX 6200F 48G Class 4 PoE 4SFP+ 370W',
                'SKU' => 'JL727A',
                'Price' => 85000000,
                'OriginalPrice' => 95000000,
                'Description' => 'Aruba CX 6200 Switch Series mang đến giải pháp chuyển mạch cấp doanh nghiệp thế hệ mới. Với kiến trúc AOS-CX mạnh mẽ, tự động hóa và phân tích phân tán.',
                'Specifications' => "Thương hiệu: Aruba\nDòng sản phẩm: CX 6200F\nSố cổng: 48x 10/100/1000Base-T\nPoE: Class 4 PoE (370W total)\nUplink: 4x 1/10G SFP+\nBăng thông chuyển mạch: 176 Gbps",
                'CategoryId' => 6, // Switch
                'BrandId' => 9, // Aruba
                'datasheet_url' => 'https://www.arubanetworks.com/assets/ds/DS_CX6200Series.pdf',
            ],
            [
                'Name' => 'Firewall Juniper SRX380 with 16x1GbE PoE+',
                'SKU' => 'SRX380-P-SYS-JB-AC',
                'Price' => 150000000,
                'OriginalPrice' => 165000000,
                'Description' => 'SRX380 Services Gateway kết hợp tường lửa thế hệ tiếp theo và khả năng SD-WAN tiên tiến, cung cấp kết nối mạng chi nhánh an toàn, đáng tin cậy.',
                'Specifications' => "Thương hiệu: Juniper\nDòng sản phẩm: SRX Series\nCổng mạng: 16 x 1GbE PoE+, 4 x 10GbE\nFirewall Throughput: 20 Gbps\nVPN Throughput: 4.4 Gbps\nIPS Throughput: 3 Gbps",
                'CategoryId' => 9, // Firewall
                'BrandId' => 17, // Juniper
                'datasheet_url' => 'https://www.juniper.net/content/dam/www/assets/datasheets/us/en/security/srx300-line-of-services-gateways-for-the-branch-datasheet.pdf',
            ]
        ];

        foreach ($products as $item) {
            $slug = Str::slug($item['Name']);
            // Burn a unique image for each of them using the base image mapped to category
            if ($item['CategoryId'] == 6) {
                $baseImg = public_path('images/products/switch-cisco-catalyst-9200l-24-port.png');
            } elseif ($item['CategoryId'] == 9) {
                $baseImg = public_path('images/products/tuong-lua-fortinet-fortigate-60f.png');
            } else {
                $baseImg = public_path('images/products/hero-server-r750.png');
            }
            
            $imageUrl = null;
            if (file_exists($baseImg)) {
                $img = @imagecreatefromstring(file_get_contents($baseImg));
                if ($img) {
                    $width = imagesx($img);
                    $height = imagesy($img);
                    $bannerHeight = 60;
                    $bannerColor = imagecolorallocatealpha($img, 0, 0, 0, 40);
                    imagefilledrectangle($img, 0, $height - $bannerHeight, $width, $height, $bannerColor);
                    
                    $textColor = imagecolorallocate($img, 255, 255, 255);
                    $fontPath = 'C:/Windows/Fonts/arialbd.ttf';
                    if(!file_exists($fontPath)) $fontPath = 'C:/Windows/Fonts/consola.ttf';
                    
                    if (file_exists($fontPath)) {
                        $fontSize = 18;
                        $textObj = imagettfbbox($fontSize, 0, $fontPath, $item['Name']);
                        $textWidth = abs($textObj[4] - $textObj[0]);
                        $x = intval(($width - $textWidth) / 2);
                        if ($x < 10) $x = 10;
                        $y = intval($height - ($bannerHeight / 2) + ($fontSize / 2));
                        imagettftext($img, $fontSize, 0, $x, $y, $textColor, $fontPath, $item['Name']);
                    } else {
                        imagestring($img, 4, 10, intval($height - 40), substr($item['Name'], 0, 40), $textColor);
                    }
                    
                    $imgName = "images/products/{$slug}_burned.png";
                    imagepng($img, public_path($imgName));
                    imagedestroy($img);
                    $imageUrl = $imgName;
                }
            }
            
            DB::table('Products')->insert([
                'Name' => $item['Name'],
                'Slug' => $slug,
                'SKU' => $item['SKU'],
                'Price' => $item['Price'],
                'OriginalPrice' => $item['OriginalPrice'],
                'Description' => $item['Description'],
                'Specifications' => $item['Specifications'],
                'ImageUrl' => $imageUrl,
                'CategoryId' => $item['CategoryId'],
                'BrandId' => $item['BrandId'],
                'Stock' => 10,
                'datasheet_url' => $item['datasheet_url'],
                'IsBestSeller' => true,
            ]);
        }
    }
}
