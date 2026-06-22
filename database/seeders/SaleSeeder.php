<?php

namespace Database\Seeders;

use App\Models\Sale;
use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        // Get the first user to assign as the user who added the sales
        $user = User::first();
        
        // Get all products to attach to sales
        $products = Product::all();
        
        $sales = [
            [
                'ord' => 1,
                'img' => null,
                'img_thumbnail' => null,
                'ends_at' => Carbon::now()->addDays(30),
                'price' => 25.00,
                'user_ip' => '192.168.1.1',
                'user_pc_info' => 'Windows 10 Chrome',
                'user_added' => $user ? $user->id : null,
                'is_active' => true,
                'product_ids' => [1, 2, 3, 4, 5], // Electronics and fashion products
                'translations' => [
                    'en' => [
                        'name' => 'Summer Sale 2024',
                        'details' => 'Get up to 50% off on all summer items. Limited time offer!',
                    ],
                    'ar' => [
                        'name' => 'تخفيضات الصيف 2024',
                        'details' => 'احصل على خصم يصل إلى 50% على جميع منتجات الصيف. عرض لفترة محدودة!',
                    ],
                ],
            ],
            [
                'ord' => 2,
                'img' => null,
                'img_thumbnail' => null,
                'ends_at' => Carbon::now()->addDays(15),
                'price' => 15.00,
                'user_ip' => '192.168.1.2',
                'user_pc_info' => 'Windows 11 Firefox',
                'user_added' => $user ? $user->id : null,
                'is_active' => true,
                'product_ids' => [1, 7, 11, 14], // Electronics products
                'translations' => [
                    'en' => [
                        'name' => 'Electronics Flash Sale',
                        'details' => 'Amazing deals on smartphones, laptops, and gadgets. Don\'t miss out!',
                    ],
                    'ar' => [
                        'name' => 'تخفيضات الإلكترونيات السريعة',
                        'details' => 'عروض مذهلة على الهواتف الذكية وأجهزة الكمبيوتر المحمولة والأجهزة. لا تفوتها!',
                    ],
                ],
            ],
            [
                'ord' => 3,
                'img' => null,
                'img_thumbnail' => null,
                'ends_at' => Carbon::now()->addDays(7),
                'price' => 10.00,
                'user_ip' => '192.168.1.3',
                'user_pc_info' => 'macOS Safari',
                'user_added' => $user ? $user->id : null,
                'is_active' => true,
                'product_ids' => [2, 6, 9, 13], // Fashion products
                'translations' => [
                    'en' => [
                        'name' => 'Fashion Week Special',
                        'details' => 'New arrivals with special pricing. Update your wardrobe today!',
                    ],
                    'ar' => [
                        'name' => 'عرض أسبوع الموضة الخاص',
                        'details' => 'وصلات جديدة بأسعار خاصة. حدث خزانة ملابسك اليوم!',
                    ],
                ],
            ],
            [
                'ord' => 4,
                'img' => null,
                'img_thumbnail' => null,
                'ends_at' => Carbon::now()->addDays(45),
                'price' => 30.00,
                'user_ip' => '192.168.1.4',
                'user_pc_info' => 'Linux Chrome',
                'user_added' => $user ? $user->id : null,
                'is_active' => true,
                'product_ids' => [5, 8, 12, 15], // Home & Kitchen products
                'translations' => [
                    'en' => [
                        'name' => 'Home & Kitchen Clearance',
                        'details' => 'Massive clearance sale on home appliances and kitchen essentials.',
                    ],
                    'ar' => [
                        'name' => 'تخفيضات المنزل والمطبخ',
                        'details' => 'تخفيضات ضخمة على الأجهزة المنزلية وأساسيات المطبخ.',
                    ],
                ],
            ],
            [
                'ord' => 5,
                'img' => null,
                'img_thumbnail' => null,
                'ends_at' => Carbon::now()->addDays(21),
                'price' => 20.00,
                'user_ip' => '192.168.1.5',
                'user_pc_info' => 'Windows 10 Edge',
                'user_added' => $user ? $user->id : null,
                'is_active' => true,
                'product_ids' => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10], // All products for Black Friday
                'translations' => [
                    'en' => [
                        'name' => 'Black Friday Preview',
                        'details' => 'Early access to Black Friday deals. Shop before everyone else!',
                    ],
                    'ar' => [
                        'name' => 'معاينة الجمعة السوداء',
                        'details' => 'وصول مبكر لعروض الجمعة السوداء. تسوق قبل الجميع!',
                    ],
                ],
            ],
            [
                'ord' => 6,
                'img' => null,
                'img_thumbnail' => null,
                'ends_at' => Carbon::now()->addDays(14),
                'price' => 12.50,
                'user_ip' => '192.168.1.6',
                'user_pc_info' => 'Android Chrome',
                'user_added' => $user ? $user->id : null,
                'is_active' => true,
                'product_ids' => [1, 4, 10, 14], // Mobile and accessories
                'translations' => [
                    'en' => [
                        'name' => 'Mobile Accessories Sale',
                        'details' => 'Great deals on phone cases, chargers, and mobile accessories.',
                    ],
                    'ar' => [
                        'name' => 'تخفيضات إكسسوارات الهواتف',
                        'details' => 'عروض رائعة على أغلفة الهواتف والشواحن وإكسسوارات الهواتف المحمولة.',
                    ],
                ],
            ],
            [
                'ord' => 7,
                'img' => null,
                'img_thumbnail' => null,
                'ends_at' => Carbon::now()->addDays(60),
                'price' => 40.00,
                'user_ip' => '192.168.1.7',
                'user_pc_info' => 'iOS Safari',
                'user_added' => $user ? $user->id : null,
                'is_active' => true,
                'product_ids' => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15], // All products for holidays
                'translations' => [
                    'en' => [
                        'name' => 'Holiday Season Special',
                        'details' => 'Celebrate the holidays with amazing discounts on all categories.',
                    ],
                    'ar' => [
                        'name' => 'عرض موسم العطلات الخاص',
                        'details' => 'احتفل بالعطلات مع خصومات مذهلة على جميع الفئات.',
                    ],
                ],
            ],
            [
                'ord' => 8,
                'img' => null,
                'img_thumbnail' => null,
                'ends_at' => Carbon::now()->addDays(3),
                'price' => 5.00,
                'user_ip' => '192.168.1.8',
                'user_pc_info' => 'Windows 11 Chrome',
                'user_added' => $user ? $user->id : null,
                'is_active' => true,
                'product_ids' => [2, 6, 9], // Quick fashion items
                'translations' => [
                    'en' => [
                        'name' => 'Weekend Flash Sale',
                        'details' => 'Quick weekend deals that won\'t last long. Shop now!',
                    ],
                    'ar' => [
                        'name' => 'تخفيضات نهاية الأسبوع السريعة',
                        'details' => 'عروض نهاية الأسبوع السريعة التي لن تدوم طويلاً. تسوق الآن!',
                    ],
                ],
            ],
            [
                'ord' => 9,
                'img' => null,
                'img_thumbnail' => null,
                'ends_at' => Carbon::now()->addDays(90),
                'price' => 50.00,
                'user_ip' => '192.168.1.9',
                'user_pc_info' => 'macOS Chrome',
                'user_added' => $user ? $user->id : null,
                'is_active' => true,
                'product_ids' => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15], // All products for New Year
                'translations' => [
                    'en' => [
                        'name' => 'New Year Mega Sale',
                        'details' => 'Start the new year with incredible savings on everything you need.',
                    ],
                    'ar' => [
                        'name' => 'تخفيضات رأس السنة الضخمة',
                        'details' => 'ابدأ السنة الجديدة مع توفيرات لا تصدق على كل ما تحتاجه.',
                    ],
                ],
            ],
            [
                'ord' => 10,
                'img' => null,
                'img_thumbnail' => null,
                'ends_at' => Carbon::now()->addDays(5),
                'price' => 8.00,
                'user_ip' => '192.168.1.10',
                'user_pc_info' => 'Linux Firefox',
                'user_added' => $user ? $user->id : null,
                'is_active' => false, // This sale is inactive
                'product_ids' => [1, 2], // Limited products for expired sale
                'translations' => [
                    'en' => [
                        'name' => 'Expired Sale',
                        'details' => 'This sale has ended. Check out our other ongoing promotions.',
                    ],
                    'ar' => [
                        'name' => 'عرض منتهي الصلاحية',
                        'details' => 'انتهى هذا العرض. تحقق من عروضنا الجارية الأخرى.',
                    ],
                ],
            ],
        ];

        foreach ($sales as $data) {
            $translations = $data['translations'];
            $productIds = $data['product_ids'] ?? [];
            unset($data['translations'], $data['product_ids']);

            $sale = new Sale($data);
            $sale->fill($translations);
            $sale->save();

            // Attach products to the sale
            if (!empty($productIds) && $products->count() > 0) {
                // Filter product IDs to only include existing products
                $validProductIds = $products->whereIn('id', $productIds)->pluck('id')->toArray();
                $sale->products()->attach($validProductIds);
            }
        }
    }
}
