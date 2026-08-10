<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Province;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Fetch required lookups
        $categories = Category::pluck('id', 'name');
        $provinces  = Province::pluck('id', 'code');

        $canHo     = $categories['Căn hộ'];
        $nhaPho    = $categories['Nhà phố'];
        $bietThu   = $categories['Biệt thự'];
        $shophouse = $categories['Shophouse'];
        $datNen    = $categories['Đất nền'];

        $hn  = $provinces['01'];   // Hà Nội
        $hcm = $provinces['79'];   // TP. Hồ Chí Minh
        $dn  = $provinces['48'];   // Đà Nẵng
        $bd  = $provinces['74'];   // Bình Dương
        $hp  = $provinces['31'];   // Hải Phòng

        $products = [
            // ---- Căn hộ (6) ----
            [
                'title'       => 'Căn hộ cao cấp Vinhomes Grand Park',
                'category_id' => $canHo,
                'province_id' => $hcm,
                'price'       => 15,
                'price_unit'  => 'triệu/tháng',
                'area'        => 68,
                'direction'   => 'Đông Nam',
                'address'     => 'Đường Nguyễn Xiển, Phường Long Thạnh Mỹ, Quận 9, TP. Hồ Chí Minh',
                'bedrooms'    => 2,
                'bathrooms'   => 2,
                'is_hot'      => true,
                'description' => 'Căn hộ 2 phòng ngủ đầy đủ nội thất cao cấp tại dự án Vinhomes Grand Park. View thoáng mát, ban công rộng hướng Đông Nam đón nắng sáng. Tiện ích nội khu đẳng cấp gồm hồ bơi, gym, công viên xanh.',
            ],
            [
                'title'       => 'Căn hộ 3 phòng ngủ Masteri Thảo Điền',
                'category_id' => $canHo,
                'province_id' => $hcm,
                'price'       => 25,
                'price_unit'  => 'triệu/tháng',
                'area'        => 95,
                'direction'   => 'Đông Bắc',
                'address'     => '159 Xa Lộ Hà Nội, Phường Thảo Điền, Thành phố Thủ Đức, TP. Hồ Chí Minh',
                'bedrooms'    => 3,
                'bathrooms'   => 2,
                'is_hot'      => false,
                'description' => 'Căn hộ 3PN tại Masteri Thảo Điền, view sông Sài Gòn cực đẹp. Nội thất hoàn thiện cao cấp, sẵn sàng ở ngay. Khu vực yên tĩnh, gần trường quốc tế và siêu thị.',
            ],
            [
                'title'       => 'Căn hộ studio Vinhomes Smart City',
                'category_id' => $canHo,
                'province_id' => $hn,
                'price'       => 8,
                'price_unit'  => 'triệu/tháng',
                'area'        => 28,
                'direction'   => 'Nam',
                'address'     => 'Đại Lộ Thăng Long, Nam Từ Liêm, Hà Nội',
                'bedrooms'    => 1,
                'bathrooms'   => 1,
                'is_hot'      => false,
                'description' => 'Căn studio thông minh tại Vinhomes Smart City, thiết kế tối ưu không gian. Đầy đủ nội thất thông minh, phù hợp cho người độc thân hoặc cặp đôi trẻ. Gần trung tâm thương mại và các tiện ích hiện đại.',
            ],
            [
                'title'       => 'Căn hộ 2PN Sun Grand City Ancora',
                'category_id' => $canHo,
                'province_id' => $hn,
                'price'       => 18,
                'price_unit'  => 'triệu/tháng',
                'area'        => 75,
                'direction'   => 'Tây Nam',
                'address'     => '3 Lương Yên, Hai Bà Trưng, Hà Nội',
                'bedrooms'    => 2,
                'bathrooms'   => 2,
                'is_hot'      => true,
                'description' => 'Căn hộ 2 phòng ngủ view sông Hồng tuyệt đẹp tại Sun Grand City Ancora. Nội thất cao cấp châu Âu, đầy đủ thiết bị gia dụng. Vị trí đắc địa ngay trung tâm Hà Nội.',
            ],
            [
                'title'       => 'Căn hộ cao cấp Monarchy Đà Nẵng',
                'category_id' => $canHo,
                'province_id' => $dn,
                'price'       => 12,
                'price_unit'  => 'triệu/tháng',
                'area'        => 62,
                'direction'   => 'Đông',
                'address'     => '182 Bạch Đằng, Phường Phước Ninh, Hải Châu, Đà Nẵng',
                'bedrooms'    => 2,
                'bathrooms'   => 1,
                'is_hot'      => false,
                'description' => 'Căn hộ hạng sang tại Monarchy Đà Nẵng, view sông Hàn lãng mạn. Thiết kế tinh tế, nội thất nhập khẩu cao cấp. Hưởng trọn tiện ích 5 sao trong tòa nhà.',
            ],
            [
                'title'       => 'Căn hộ Aio City Bình Tân',
                'category_id' => $canHo,
                'province_id' => $hcm,
                'price'       => 10,
                'price_unit'  => 'triệu/tháng',
                'area'        => 52,
                'direction'   => 'Bắc',
                'address'     => '428 Kinh Dương Vương, Phường An Lạc A, Bình Tân, TP. Hồ Chí Minh',
                'bedrooms'    => 2,
                'bathrooms'   => 1,
                'is_hot'      => false,
                'description' => 'Căn hộ 2PN Aio City khu vực Bình Tân, giá thuê hợp lý. Nội thất cơ bản, có thể bàn giao thêm theo yêu cầu. Giao thông thuận tiện, gần chợ và trường học.',
            ],

            // ---- Nhà phố (4) ----
            [
                'title'       => 'Nhà phố 4 tầng Thảo Điền cho thuê',
                'category_id' => $nhaPho,
                'province_id' => $hcm,
                'price'       => 45,
                'price_unit'  => 'triệu/tháng',
                'area'        => 160,
                'direction'   => 'Tây',
                'address'     => '35 Đường 41, Phường Thảo Điền, Thành phố Thủ Đức, TP. Hồ Chí Minh',
                'bedrooms'    => 4,
                'bathrooms'   => 4,
                'is_hot'      => true,
                'description' => 'Nhà phố 4 tầng tại khu dân cư cao cấp Thảo Điền, đầy đủ nội thất. Thiết kế hiện đại, sân thượng rộng với view đẹp. Phù hợp gia đình hoặc làm văn phòng đại diện.',
            ],
            [
                'title'       => 'Nhà phố Hoàng Quốc Việt Hà Nội',
                'category_id' => $nhaPho,
                'province_id' => $hn,
                'price'       => 30,
                'price_unit'  => 'triệu/tháng',
                'area'        => 120,
                'direction'   => 'Nam',
                'address'     => '78 Hoàng Quốc Việt, Nghĩa Đô, Cầu Giấy, Hà Nội',
                'bedrooms'    => 4,
                'bathrooms'   => 3,
                'is_hot'      => false,
                'description' => 'Nhà phố 5 tầng khu vực Cầu Giấy, vị trí đắc địa gần các trường đại học lớn. Nội thất đầy đủ, có thang máy. Tầng 1 rộng phù hợp kinh doanh hoặc làm văn phòng.',
            ],
            [
                'title'       => 'Nhà phố mặt tiền Hải Phòng trung tâm',
                'category_id' => $nhaPho,
                'province_id' => $hp,
                'price'       => 20,
                'price_unit'  => 'triệu/tháng',
                'area'        => 100,
                'direction'   => 'Đông',
                'address'     => '15 Điện Biên Phủ, Hồng Bàng, Hải Phòng',
                'bedrooms'    => 3,
                'bathrooms'   => 3,
                'is_hot'      => false,
                'description' => 'Nhà phố mặt tiền đường lớn trung tâm Hải Phòng, lý tưởng kinh doanh. Thiết kế thông thoáng, 3 tầng rộng rãi. Bàn giao ngay, giá hợp lý cho vị trí đắc địa.',
            ],
            [
                'title'       => 'Nhà phố liền kề KDC Anh Hùng Bình Dương',
                'category_id' => $nhaPho,
                'province_id' => $bd,
                'price'       => 15,
                'price_unit'  => 'triệu/tháng',
                'area'        => 90,
                'direction'   => 'Tây Bắc',
                'address'     => 'KDC Anh Hùng, Phường Thuận Giao, Thuận An, Bình Dương',
                'bedrooms'    => 3,
                'bathrooms'   => 2,
                'is_hot'      => false,
                'description' => 'Nhà phố liền kề trong khu dân cư khép kín, an ninh 24/7. Thiết kế hiện đại, sân trước rộng để xe. Gần KCN, phù hợp chuyên gia và gia đình công nhân viên.',
            ],

            // ---- Biệt thự (4) ----
            [
                'title'       => 'Biệt thự đơn lập Vinhomes Riverside Hà Nội',
                'category_id' => $bietThu,
                'province_id' => $hn,
                'price'       => 120,
                'price_unit'  => 'triệu/tháng',
                'area'        => 350,
                'direction'   => 'Đông Nam',
                'address'     => 'Khu Đô Thị Vinhomes Riverside, Phúc Lợi, Long Biên, Hà Nội',
                'bedrooms'    => 5,
                'bathrooms'   => 5,
                'is_hot'      => true,
                'description' => 'Biệt thự đơn lập hạng sang tại Vinhomes Riverside, bên cạnh hồ sinh thái. Nội thất nhập khẩu cao cấp, bể bơi riêng và sân vườn rộng. Môi trường sống đẳng cấp, an ninh tuyệt đối.',
            ],
            [
                'title'       => 'Biệt thự song lập Thảo Điền Pearl',
                'category_id' => $bietThu,
                'province_id' => $hcm,
                'price'       => 150,
                'price_unit'  => 'triệu/tháng',
                'area'        => 500,
                'direction'   => 'Nam',
                'address'     => 'Khu Biệt Thự Thảo Điền Pearl, Thảo Điền, Thành phố Thủ Đức, TP. Hồ Chí Minh',
                'bedrooms'    => 6,
                'bathrooms'   => 6,
                'is_hot'      => true,
                'description' => 'Biệt thự song lập cao cấp tại Thảo Điền Pearl, thiết kế kiến trúc Châu Âu sang trọng. Sân vườn lớn, hồ bơi riêng, garage 2 xe. Khu vực an ninh cao cấp, gần trường quốc tế.',
            ],
            [
                'title'       => 'Biệt thự nghỉ dưỡng Đà Nẵng view biển',
                'category_id' => $bietThu,
                'province_id' => $dn,
                'price'       => 80,
                'price_unit'  => 'triệu/tháng',
                'area'        => 400,
                'direction'   => 'Đông',
                'address'     => 'Đường Trường Sa, Ngũ Hành Sơn, Đà Nẵng',
                'bedrooms'    => 4,
                'bathrooms'   => 4,
                'is_hot'      => false,
                'description' => 'Biệt thự nghỉ dưỡng gần biển Mỹ Khê, view biển tuyệt đẹp. Thiết kế resort cao cấp với hồ bơi tràn, sân vườn xanh mát. Lý tưởng cho gia đình hoặc cho thuê Airbnb sinh lợi.',
            ],
            [
                'title'       => 'Biệt thự liền kề Bình Dương New City',
                'category_id' => $bietThu,
                'province_id' => $bd,
                'price'       => 50,
                'price_unit'  => 'triệu/tháng',
                'area'        => 280,
                'direction'   => 'Tây Nam',
                'address'     => 'Khu Đô Thị Bình Dương New City, Dĩ An, Bình Dương',
                'bedrooms'    => 4,
                'bathrooms'   => 3,
                'is_hot'      => false,
                'description' => 'Biệt thự liền kề trong khu đô thị hiện đại Bình Dương New City. Thiết kế hiện đại, sân vườn riêng, hầm để xe rộng rãi. Hạ tầng hoàn chỉnh, gần trung tâm thương mại và bệnh viện.',
            ],

            // ---- Shophouse (3) ----
            [
                'title'       => 'Shophouse Vinhomes Ocean Park mặt đường lớn',
                'category_id' => $shophouse,
                'province_id' => $hn,
                'price'       => 40,
                'price_unit'  => 'triệu/tháng',
                'area'        => 130,
                'direction'   => 'Đông Bắc',
                'address'     => 'Khu Đô Thị Vinhomes Ocean Park, Gia Lâm, Hà Nội',
                'bedrooms'    => 3,
                'bathrooms'   => 3,
                'is_hot'      => true,
                'description' => 'Shophouse mặt đường lớn tại Vinhomes Ocean Park, mật độ dân cư cao. Tầng trệt kinh doanh, các tầng trên làm nhà ở. Lượng khách hàng tiềm năng lớn, sinh lời ngay từ ngày đầu.',
            ],
            [
                'title'       => 'Shophouse Sala Đại Quang Minh Thủ Đức',
                'category_id' => $shophouse,
                'province_id' => $hcm,
                'price'       => 55,
                'price_unit'  => 'triệu/tháng',
                'area'        => 180,
                'direction'   => 'Nam',
                'address'     => 'Khu Đô Thị Sala, Mai Chí Thọ, An Phú, Thành phố Thủ Đức, TP. Hồ Chí Minh',
                'bedrooms'    => 4,
                'bathrooms'   => 4,
                'is_hot'      => false,
                'description' => 'Shophouse cao cấp tại khu đô thị Sala Đại Quang Minh, view hồ sinh thái. Thiết kế thương mại chuyên nghiệp, phù hợp nhà hàng, cafe, spa. Cư dân đông đúc, tiềm năng kinh doanh cao.',
            ],
            [
                'title'       => 'Shophouse Becamex Bình Dương trung tâm',
                'category_id' => $shophouse,
                'province_id' => $bd,
                'price'       => 25,
                'price_unit'  => 'triệu/tháng',
                'area'        => 110,
                'direction'   => 'Bắc',
                'address'     => 'Đại Lộ Bình Dương, Phú Hòa, Thủ Dầu Một, Bình Dương',
                'bedrooms'    => 3,
                'bathrooms'   => 2,
                'is_hot'      => false,
                'description' => 'Shophouse mặt tiền Đại lộ Bình Dương, vị trí kinh doanh lý tưởng. Tầng trệt thông thoáng, diện tích lớn phù hợp nhiều loại hình kinh doanh. Gần các khu công nghiệp lớn.',
            ],

            // ---- Đất nền (3) ----
            [
                'title'       => 'Đất nền khu dân cư Nhơn Trạch Đồng Nai',
                'category_id' => $datNen,
                'province_id' => $hcm,
                'price'       => 3.5,
                'price_unit'  => 'tỷ',
                'area'        => 100,
                'direction'   => 'Tây Nam',
                'address'     => 'KDC Nhơn Trạch, Huyện Nhơn Trạch, gần cầu Nhơn Trạch, TP. Hồ Chí Minh',
                'bedrooms'    => 0,
                'bathrooms'   => 0,
                'is_hot'      => false,
                'description' => 'Lô đất nền 100m² trong KDC hiện hữu, sổ đỏ riêng từng lô. Đường nhựa 12m trước lô, hạ tầng hoàn chỉnh điện nước đầy đủ. Khu vực phát triển mạnh nhờ hạ tầng cầu Nhơn Trạch.',
            ],
            [
                'title'       => 'Đất nền phân lô KDC Lê Hồng Phong Hải Phòng',
                'category_id' => $datNen,
                'province_id' => $hp,
                'price'       => 2.8,
                'price_unit'  => 'tỷ',
                'area'        => 90,
                'direction'   => 'Đông',
                'address'     => 'Khu Dân Cư Lê Hồng Phong 2, An Dương, Hải Phòng',
                'bedrooms'    => 0,
                'bathrooms'   => 0,
                'is_hot'      => false,
                'description' => 'Đất nền phân lô đẹp tại KDC Lê Hồng Phong 2, pháp lý hoàn chỉnh. Vị trí đẹp trong khu quy hoạch bài bản, đường 10m thông thoáng. Gần trường học, bệnh viện và chợ trung tâm.',
            ],
            [
                'title'       => 'Đất nền biệt thự Bình Dương xây dựng tự do',
                'category_id' => $datNen,
                'province_id' => $bd,
                'price'       => 5.2,
                'price_unit'  => 'tỷ',
                'area'        => 200,
                'direction'   => 'Nam',
                'address'     => 'Khu Biệt Thự Ecolakes Mỹ Phước, Bến Cát, Bình Dương',
                'bedrooms'    => 0,
                'bathrooms'   => 0,
                'is_hot'      => false,
                'description' => 'Lô đất biệt thự 200m² tại Ecolakes Mỹ Phước, hồ sinh thái rộng lớn. Môi trường sống trong lành, xây dựng tự do theo thiết kế riêng. Pháp lý rõ ràng, sổ đỏ lâu dài.',
            ],
        ];

        $imageCounter = 1;

        foreach ($products as $data) {
            $product = Product::create(array_merge($data, [
                'is_active' => true,
                'slug'      => Str::slug($data['title']),
            ]));

            // Download and attach 3 images per product
            for ($i = 0; $i < 3; $i++) {
                try {
                    $randomNum = $imageCounter++;
                    $response  = Http::timeout(30)->get("https://picsum.photos/800/600?random={$randomNum}");

                    if ($response->successful()) {
                        $tempPath = tempnam(sys_get_temp_dir(), 'bds_') . '.jpg';
                        file_put_contents($tempPath, $response->body());
                        $product->addMedia($tempPath)->toMediaCollection('product-images');
                    }
                } catch (\Exception $e) {
                    $this->command->warn("Could not download image for product {$product->id}: " . $e->getMessage());
                }
            }

            $this->command->info("Seeded: {$product->title}");
        }

        $this->command->info('ProductSeeder completed: ' . count($products) . ' products created.');
    }
}
