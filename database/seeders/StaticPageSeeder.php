<?php

namespace Database\Seeders;

use App\Models\StaticPage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StaticPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StaticPage::create([
            'ord' => 1,
            'is_active' => true,
            'ar' => [
                'name' => 'عن الموقع',
                'details' => 'مرحبًا بكم في موقعنا!'
            ],
            'en' => [
                'name' => 'About Us',
                'details' => 'Welcome to our website!'
            ],
        ]);
        StaticPage::create([
            'ord' => 2,
            'is_active' => true,
            'ar' => [
                'name' => 'الشروط والأحكام',
                'details' => 'هذه صفحة الشروط والأحكام.'
            ],
            'en' => [
                'name' => 'Terms and Conditions',
                'details' => 'This is the terms and conditions page.'
            ],
        ]);
    }
}
