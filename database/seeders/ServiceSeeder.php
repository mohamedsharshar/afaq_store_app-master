<?php

namespace Database\Seeders;

use App\Models\StaticPage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'ord' => 1,
                'type' => 'services',
                'is_active' => true,
                'en' => [
                    'name' => 'Return & refund',
                    'details' => 'Money back guarantee',
                ],
                'ar' => [
                    'name' => 'إرجاع واسترداد',
                    'details' => 'ضمان استرداد الأموال',
                ],
            ],
            [
                'ord' => 2,
                'type' => 'services',
                'is_active' => true,
                'en' => [
                    'name' => 'Quality Support',
                    'details' => 'Always online 24/7',
                ],
                'ar' => [
                    'name' => 'دعم الجودة',
                    'details' => 'متاح دائماً على الإنترنت 24/7',
                ],
            ],
            [
                'ord' => 3,
                'type' => 'services',
                'is_active' => true,
                'en' => [
                    'name' => 'Secure Payment',
                    'details' => '30% off by subscribing',
                ],
                'ar' => [
                    'name' => 'دفع آمن',
                    'details' => 'خصم 30٪ عند الاشتراك',
                ],
            ],
            [
                'ord' => 4,
                'type' => 'services',
                'is_active' => true,
                'en' => [
                    'name' => 'Daily Offers',
                    'details' => '20% off by subscribing',
                ],
                'ar' => [
                    'name' => 'عروض يومية',
                    'details' => 'خصم 20٪ عند الاشتراك',
                ],
            ],
        ];

        foreach ($services as $featureData) {
            $translations = [];
            foreach (config('translatable.locales') as $locale) {
                if (isset($featureData[$locale])) {
                    $translations[$locale] = $featureData[$locale];
                    unset($featureData[$locale]);
                }
            }

            $page = StaticPage::updateOrCreate(
                [
                    'type' => $featureData['type'],
                    'ord' => $featureData['ord']
                ],
                $featureData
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
