<?php

namespace Database\Seeders;

use App\Models\SettingMs;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingMsSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء السجل الأساسي
        $setting = SettingMs::create([
            'type'          => 1,
            'name'          => 'Afaq', 
            'country_id'    => 1, 
            'hotline_phone' => '0201093434912',
            'mobile'        => null,
            'mobile2'       => null,
            'whatsapp'      => null,
            'email'         => 'info@afaq-trade.com',
            'google_map'    => null,
            'latitude'      => null,
            'longitude'     => null,
            'is_active'     => true,
        ]);

        // ترجمة بالعربي
        $setting->translateOrNew('ar')->name = 'آفاق';
        $setting->translateOrNew('ar')->address = 'شارع الطيران - مدينة نصر - القاهرة';

        // ترجمة بالإنجليزي (اختياري)
        $setting->translateOrNew('en')->name = 'Afaq';
        $setting->translateOrNew('en')->address = 'Tayaran Street - Nasr City - Cairo';

        $setting->save();
    }
}
