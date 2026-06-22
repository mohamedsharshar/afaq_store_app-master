<?php

namespace Database\Seeders;

use App\Models\StaticPage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BrandsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mainSection = [
            'ord' => 0,
            'type' => 'brands',
            'is_active' => true,
            'img' => null,
            'en' => [
                'name' => 'Our Top Brands',
                'details' => 'View all',
            ],
            'ar' => [
                'name' => 'علاماتنا التجارية الرائدة',
                'details' => 'عرض الكل',
            ],
        ];

        $brands = [
            [
                'ord' => 1,
                'type' => 'brands',
                'is_active' => true,
                'en' => [
                    'name' => 'Brand 1',
                    'details' => 'Top quality brand products',
                ],
                'ar' => [
                    'name' => 'العلامة التجارية 1',
                    'details' => 'منتجات عالية الجودة',
                ],
            ],
            [
                'ord' => 2,
                'type' => 'brands',
                'is_active' => true,
                'en' => [
                    'name' => 'Brand 2',
                    'details' => 'Premium brand collection',
                ],
                'ar' => [
                    'name' => 'العلامة التجارية 2',
                    'details' => 'مجموعة علامات تجارية مميزة',
                ],
            ],
            [
                'ord' => 3,
                'type' => 'brands',
                'is_active' => true,
                'en' => [
                    'name' => 'Brand 3',
                    'details' => 'Trusted brand since years',
                ],
                'ar' => [
                    'name' => 'العلامة التجارية 3',
                    'details' => 'علامة تجارية موثوقة منذ سنوات',
                ],
            ],
            [
                'ord' => 4,
                'type' => 'brands',
                'is_active' => true,
                'en' => [
                    'name' => 'Brand 4',
                    'details' => 'International brand standards',
                ],
                'ar' => [
                    'name' => 'العلامة التجارية 4',
                    'details' => 'معايير علامة تجارية عالمية',
                ],
            ],
            [
                'ord' => 5,
                'type' => 'brands',
                'is_active' => true,
                'en' => [
                    'name' => 'Brand 5',
                    'details' => 'Leading market brand',
                ],
                'ar' => [
                    'name' => 'العلامة التجارية 5',
                    'details' => 'علامة تجارية رائدة في السوق',
                ],
            ],
            [
                'ord' => 6,
                'type' => 'brands',
                'is_active' => true,
                'en' => [
                    'name' => 'Brand 6',
                    'details' => 'Innovation and quality brand',
                ],
                'ar' => [
                    'name' => 'العلامة التجارية 6',
                    'details' => 'علامة تجارية للابتكار والجودة',
                ],
            ],
            [
                'ord' => 7,
                'type' => 'brands',
                'is_active' => true,
                'en' => [
                    'name' => 'Brand 7',
                    'details' => 'Customer favorite brand',
                ],
                'ar' => [
                    'name' => 'العلامة التجارية 7',
                    'details' => 'العلامة التجارية المفضلة للعملاء',
                ],
            ],
            [
                'ord' => 8,
                'type' => 'brands',
                'is_active' => true,
                'en' => [
                    'name' => 'Brand 8',
                    'details' => 'Excellence in manufacturing',
                ],
                'ar' => [
                    'name' => 'العلامة التجارية 8',
                    'details' => 'التميز في التصنيع',
                ],
            ],
            [
                'ord' => 9,
                'type' => 'brands',
                'is_active' => true,
                'en' => [
                    'name' => 'Brand 9',
                    'details' => 'Sustainable brand practices',
                ],
                'ar' => [
                    'name' => 'العلامة التجارية 9',
                    'details' => 'ممارسات علامة تجارية مستدامة',
                ],
            ],
            [
                'ord' => 10,
                'type' => 'brands',
                'is_active' => true,
                'en' => [
                    'name' => 'Brand 10',
                    'details' => 'Global brand recognition',
                ],
                'ar' => [
                    'name' => 'العلامة التجارية 10',
                    'details' => 'اعتراف عالمي بالعلامة التجارية',
                ],
            ],
        ];

        $allData = array_merge([$mainSection], $brands);

        foreach ($allData as $itemData) {
            $translations = [];
            foreach (config('translatable.locales') as $locale) {
                if (isset($itemData[$locale])) {
                    $translations[$locale] = $itemData[$locale];
                    unset($itemData[$locale]);
                }
            }

            $page = StaticPage::updateOrCreate(
                [
                    'type' => $itemData['type'],
                    'ord' => $itemData['ord']
                ],
                $itemData
            );

            foreach ($translations as $locale => $translation) {
                $page->translations()->updateOrCreate(
                    [
                        'locale' => $locale,
                        'static_page_id' => $page->id
                    ],
                    $translation
                );
            }
        }
    }
}
