<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CategoriesSeeder extends Seeder
{

    public function run()
    {
        // Optional: clear tables when reseeding locally
        // DB::table('categories')->truncate();
        // DB::table('category_translations')->truncate();

        $categories = [
            [
                'ord' => 1,
                'is_active' => true,
                'parent_id' => null,
                'img' => null,
                'translations' => [
                    'en' => ['name' => 'Cosmetics', 'details' => 'Beauty and cosmetic products'],
                    'ar' => ['name' => 'مستلزمات التجميل', 'details' => 'منتجات التجميل والعناية بالجمال'],
                ],
            ],
            [
                'ord' => 2,
                'is_active' => true,
                'parent_id' => null,
                'img' => null,
                'translations' => [
                    'en' => ['name' => 'Medical Supplies', 'details' => 'Medical equipment and supplies'],
                    'ar' => ['name' => 'المستلزمات الطبية', 'details' => 'معدات ومستلزمات طبية'],
                ],
            ],
            [
                'ord' => 3,
                'is_active' => true,
                'parent_id' => null,
                'img' => null,
                'translations' => [
                    'en' => ['name' => 'Skincare Products', 'details' => 'Skin care and beauty products'],
                    'ar' => ['name' => 'منتجات العناية بالبشرة', 'details' => 'منتجات العناية بالبشرة والجمال'],
                ],
            ],
            [
                'ord' => 4,
                'is_active' => true,
                'parent_id' => null,
                'img' => null,
                'translations' => [
                    'en' => ['name' => 'Baby Supplies', 'details' => 'Baby care and children products'],
                    'ar' => ['name' => 'مستلزمات الاطفال', 'details' => 'مستلزمات رعاية الأطفال'],
                ],
            ],
            [
                'ord' => 5,
                'is_active' => true,
                'parent_id' => null,
                'img' => null,
                'translations' => [
                    'en' => ['name' => 'Stationery', 'details' => 'Paper products and office supplies'],
                    'ar' => ['name' => 'الورقيات', 'details' => 'منتجات ورقية ومستلزمات مكتبية'],
                ],
            ],
            [
                'ord' => 6,
                'is_active' => true,
                'parent_id' => null,
                'img' => null,
                'translations' => [
                    'en' => ['name' => 'Cleaning Supplies', 'details' => 'Cleaning and household products'],
                    'ar' => ['name' => 'المنظفات', 'details' => 'منتجات التنظيف والمنزلية'],
                ],
            ],
        ];

        foreach ($categories as $data) {
            $translations = $data['translations'];
            unset($data['translations']);

            $category = new Category($data);
            $category->fill($translations);
            $category->save();
        }

        // Example of creating a child category using the created parent id
        $parent = Category::whereTranslation('name', 'Cosmetics', 'en')->first();
        if ($parent) {
            $child = new Category([
                'ord' => 7,
                'is_active' => true,
                'parent_id' => $parent->id,
                'img' => null,
            ]);
            $child->fill([
                'en' => ['name' => 'Makeup', 'details' => 'Makeup and beauty accessories'],
                'ar' => ['name' => 'مكياج', 'details' => 'مستحضرات المكياج وإكسسوارات الجمال'],
            ]);
            $child->save();
        }
    }
}
