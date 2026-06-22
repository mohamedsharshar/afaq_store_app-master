<?php

namespace Database\Seeders;

use App\Models\StaticPage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WhyWeBestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mainSection = [
            'ord' => 0,
            'type' => 'why_we_are_the_best',
            'is_active' => true,
            'en' => [
                'name' => 'Why we are the best',
                'details' => 'Main section for why we are the best',
            ],
            'ar' => [
                'name' => 'لماذا نحن الأفضل',
                'details' => 'القسم الرئيسي لماذا نحن الأفضل',
            ],
        ];

        $features = [
            [
                'ord' => 1,
                'type' => 'why_we_are_the_best',
                'is_active' => true,
                'en' => [
                    'name' => 'Quality Products',
                    'details' => 'Objectively pontificate quality models before intuitive information.',
                ],
                'ar' => [
                    'name' => 'منتجات عالية الجودة',
                    'details' => 'نقدم منتجات عالية الجودة مع نماذج ممتازة قبل المعلومات البديهية.',
                ],
            ],
            [
                'ord' => 2,
                'type' => 'why_we_are_the_best',
                'is_active' => true,
                'en' => [
                    'name' => 'Fast Delivery',
                    'details' => 'Objectively pontificate quality models before intuitive information.',
                ],
                'ar' => [
                    'name' => 'توصيل سريع',
                    'details' => 'نقدم خدمة توصيل سريعة مع نماذج عالية الجودة قبل المعلومات البديهية.',
                ],
            ],
            [
                'ord' => 3,
                'type' => 'why_we_are_the_best',
                'is_active' => true,
                'en' => [
                    'name' => 'Return Policy',
                    'details' => 'Objectively pontificate quality models before intuitive information.',
                ],
                'ar' => [
                    'name' => 'سياسة الإرجاع',
                    'details' => 'نوفر سياسة إرجاع مرنة مع نماذج عالية الجودة قبل المعلومات البديهية.',
                ],
            ],
            [
                'ord' => 4,
                'type' => 'why_we_are_the_best',
                'is_active' => true,
                'en' => [
                    'name' => '24/7 Service',
                    'details' => 'Objectively pontificate quality models before intuitive information.',
                ],
                'ar' => [
                    'name' => 'خدمة 24/7',
                    'details' => 'نقدم خدمة عملاء على مدار الساعة مع نماذج عالية الجودة قبل المعلومات البديهية.',
                ],
            ],
        ];

        $allData = array_merge([$mainSection], $features);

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
