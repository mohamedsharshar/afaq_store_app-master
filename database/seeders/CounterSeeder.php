<?php

namespace Database\Seeders;

use App\Models\StaticPage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CounterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $counters = [
            [
                'ord' => 1,
                'type' => 'counters',
                'is_active' => true,
                'en' => [
                    'name' => 'Happy Customers',
                    'details' => '+950',
                ],
                'ar' => [
                    'name' => 'العملاء السعداء',
                    'details' => '+950',
                ],
            ],
            [
                'ord' => 2,
                'is_active' => true,
                'type' => 'counters',
                'en' => [
                    'name' => 'Expert Team',
                    'details' => '+350',
                ],
                'ar' => [
                    'name' => 'فريق ذو خبرة',
                    'details' => '+350',
                ],
            ],
            [
                'ord' => 3,
                'is_active' => true,
                'type' => 'counters',
                'en' => [
                    'name' => 'Award winning',
                    'details' => '+35',
                ],
                'ar' => [
                    'name' => 'حائز على جائزة',
                    'details' => '+35',
                ],
            ],
            [
                'ord' => 4,
                'is_active' => true,
                'type' => 'counters',
                'en' => [
                    'name' => 'Average rating',
                    'details' => '+4.9',
                ],
                'ar' => [
                    'name' => 'متوسط ​​التقييم',
                    'details' => '+4.9',
                ],
            ]
        ];

        foreach ($counters as $counter) {
            StaticPage::create($counter);
        }
    }
}
