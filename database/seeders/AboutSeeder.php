<?php

namespace Database\Seeders;

use App\Models\StaticPage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mainSection = [
            'ord' => 0,
            'type' => 'about',
            'is_active' => true,
            'en' => [
                'name' => 'About Company',
                'details' => 'Well-coordinated Teamwork Speaks About Us',
            ],
            'ar' => [
                'name' => 'عن الشركة',
                'details' => 'العمل الجماعي المنسق يتحدث عنا',
            ],
        ];

        $mainDescription = [
            'ord' => 1,
            'type' => 'about',
            'is_active' => true,
            'en' => [
                'name' => 'Main Description',
                'details' => 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Cupiditate aspernatur molestiae minima pariatur consequatur voluptate sapiente deleniti soluta.',
            ],
            'ar' => [
                'name' => 'الوصف الرئيسي',
                'details' => 'نحن شركة رائدة في مجال التجارة الإلكترونية، نقدم أفضل المنتجات والخدمات لعملائنا الكرام بأعلى معايير الجودة والاحترافية.',
            ],
        ];

        $features = [
            [
                'ord' => 2,
                'type' => 'about',
                'is_active' => true,
                'en' => [
                    'name' => 'Trusted Partner',
                    'details' => 'Lorem Ipsum Dolor Sit Amet Consectetur, Adipisicing Elit. Minus, Officiis Placeat Iusto Quasi Adipisci Impedit Delectus Beatae Ab Maxime. Lorem Ipsum Dolor Sit Amet Consectetur, Adipisicing Elit.',
                ],
                'ar' => [
                    'name' => 'شريك موثوق',
                    'details' => 'نحن شركاؤكم الموثوقون في رحلة النجاح، نقدم خدمات متميزة وحلول مبتكرة تلبي احتياجاتكم وتحقق أهدافكم بكفاءة عالية ومهنية متقدمة.',
                ],
            ],
            [
                'ord' => 3,
                'type' => 'about',
                'is_active' => true,
                'en' => [
                    'name' => 'Quality Products',
                    'details' => 'Lorem Ipsum Dolor Sit Amet Consectetur, Adipisicing Elit. Minus, Officiis Placeat Iusto Quasi Adipisci Impedit Delectus Beatae Ab Maxime. Lorem Ipsum Dolor Sit Amet Consectetur.',
                ],
                'ar' => [
                    'name' => 'منتجات عالية الجودة',
                    'details' => 'نوفر منتجات عالية الجودة مصنوعة بأفضل المواد وأحدث التقنيات، مع ضمان الجودة والمتانة لتلبية توقعات عملائنا وتحقيق رضاهم التام.',
                ],
            ],
            [
                'ord' => 4,
                'type' => 'about',
                'is_active' => true,
                'en' => [
                    'name' => 'Fast Delivery',
                    'details' => 'Lorem Ipsum Dolor Sit Amet Consectetur, Adipisicing Elit. Minus, Officiis Placeat Iusto Quasi Adipisci Impedit Delectus Beatae Ab Maxime. Lorem Ipsum Dolor Sit Amet Consectetur Adipisicing Elit Minus Officiis.',
                ],
                'ar' => [
                    'name' => 'توصيل سريع',
                    'details' => 'نقدم خدمة توصيل سريعة وآمنة لجميع المناطق، مع تتبع الطلبات وضمان وصولها في الوقت المحدد بأفضل حالة وبعناية فائقة لضمان رضا العملاء.',
                ],
            ],
            [
                'ord' => 5,
                'type' => 'about',
                'is_active' => true,
                'en' => [
                    'name' => 'Secure Payment',
                    'details' => 'Lorem Ipsum Dolor Sit Amet Consectetur, Adipisicing Elit. Minus, Officiis Placeat Iusto Quasi Adipisci Impedit Delectus Beatae Ab Maxime. Lorem Ipsum Dolor Sit Amet Consectetur',
                ],
                'ar' => [
                    'name' => 'دفع آمن',
                    'details' => 'نوفر أنظمة دفع آمنة ومشفرة بأحدث التقنيات لحماية بياناتكم المالية، مع دعم جميع وسائل الدفع الإلكترونية والتقليدية لراحتكم وأمانكم.',
                ],
            ],
        ];

        $allData = array_merge([$mainSection], [$mainDescription], $features);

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
