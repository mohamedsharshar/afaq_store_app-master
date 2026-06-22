<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create subcategories for مستلزمات التجميل (Cosmetics)
        $cosmetics = Category::whereTranslation('name', 'مستلزمات التجميل', 'ar')->first();
        if ($cosmetics) {
            $cosmeticsSubcategories = [
                [
                    'ord' => 1,
                    'is_active' => true,
                    'parent_id' => $cosmetics->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'Makeup', 'details' => 'Makeup products and accessories'],
                        'ar' => ['name' => 'مكياج', 'details' => 'منتجات المكياج وإكسسواراتها'],
                    ],
                ],
                [
                    'ord' => 2,
                    'is_active' => true,
                    'parent_id' => $cosmetics->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'Perfumes', 'details' => 'Fragrances and perfumes'],
                        'ar' => ['name' => 'عطور', 'details' => 'العطور والروائح العطرة'],
                    ],
                ],
                [
                    'ord' => 3,
                    'is_active' => true,
                    'parent_id' => $cosmetics->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'Hair Care', 'details' => 'Hair care and styling products'],
                        'ar' => ['name' => 'العناية بالشعر', 'details' => 'منتجات العناية بالشعر وتصفيفه'],
                    ],
                ],
            ];

            foreach ($cosmeticsSubcategories as $data) {
                $translations = $data['translations'];
                unset($data['translations']);

                $subcategory = new Category($data);
                $subcategory->fill($translations);
                $subcategory->save();
            }
        }

        // Create subcategories for المستلزمات الطبية (Medical Supplies)
        $medical = Category::whereTranslation('name', 'المستلزمات الطبية', 'ar')->first();
        if ($medical) {
            $medicalSubcategories = [
                [
                    'ord' => 1,
                    'is_active' => true,
                    'parent_id' => $medical->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'First Aid', 'details' => 'First aid supplies and bandages'],
                        'ar' => ['name' => 'الإسعافات الأولية', 'details' => 'مستلزمات الإسعافات الأولية والضمادات'],
                    ],
                ],
                [
                    'ord' => 2,
                    'is_active' => true,
                    'parent_id' => $medical->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'Medical Equipment', 'details' => 'Medical devices and equipment'],
                        'ar' => ['name' => 'المعدات الطبية', 'details' => 'الأجهزة والمعدات الطبية'],
                    ],
                ],
                [
                    'ord' => 3,
                    'is_active' => true,
                    'parent_id' => $medical->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'Supplements', 'details' => 'Vitamins and health supplements'],
                        'ar' => ['name' => 'المكملات الغذائية', 'details' => 'الفيتامينات والمكملات الصحية'],
                    ],
                ],
            ];

            foreach ($medicalSubcategories as $data) {
                $translations = $data['translations'];
                unset($data['translations']);

                $subcategory = new Category($data);
                $subcategory->fill($translations);
                $subcategory->save();
            }
        }

        // Create subcategories for منتجات العناية بالبشرة (Skincare Products)
        $skincare = Category::whereTranslation('name', 'منتجات العناية بالبشرة', 'ar')->first();
        if ($skincare) {
            $skincareSubcategories = [
                [
                    'ord' => 1,
                    'is_active' => true,
                    'parent_id' => $skincare->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'Face Care', 'details' => 'Facial skincare products'],
                        'ar' => ['name' => 'العناية بالوجه', 'details' => 'منتجات العناية بالبشرة الوجهية'],
                    ],
                ],
                [
                    'ord' => 2,
                    'is_active' => true,
                    'parent_id' => $skincare->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'Body Care', 'details' => 'Body skincare and moisturizers'],
                        'ar' => ['name' => 'العناية بالجسم', 'details' => 'منتجات العناية بالجسم والمرطبات'],
                    ],
                ],
                [
                    'ord' => 3,
                    'is_active' => true,
                    'parent_id' => $skincare->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'Sunscreen', 'details' => 'Sun protection products'],
                        'ar' => ['name' => 'واقي الشمس', 'details' => 'منتجات الحماية من الشمس'],
                    ],
                ],
            ];

            foreach ($skincareSubcategories as $data) {
                $translations = $data['translations'];
                unset($data['translations']);

                $subcategory = new Category($data);
                $subcategory->fill($translations);
                $subcategory->save();
            }
        }

        // Create subcategories for مستلزمات الاطفال (Baby Supplies)
        $baby = Category::whereTranslation('name', 'مستلزمات الاطفال', 'ar')->first();
        if ($baby) {
            $babySubcategories = [
                [
                    'ord' => 1,
                    'is_active' => true,
                    'parent_id' => $baby->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'Baby Food', 'details' => 'Baby food and feeding supplies'],
                        'ar' => ['name' => 'طعام الأطفال', 'details' => 'طعام الأطفال ومستلزمات التغذية'],
                    ],
                ],
                [
                    'ord' => 2,
                    'is_active' => true,
                    'parent_id' => $baby->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'Diapers', 'details' => 'Diapers and baby hygiene products'],
                        'ar' => ['name' => 'الحفاضات', 'details' => 'الحفاضات ومنتجات نظافة الأطفال'],
                    ],
                ],
                [
                    'ord' => 3,
                    'is_active' => true,
                    'parent_id' => $baby->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'Baby Clothes', 'details' => 'Baby clothing and accessories'],
                        'ar' => ['name' => 'ملابس الأطفال', 'details' => 'ملابس وإكسسوارات الأطفال'],
                    ],
                ],
            ];

            foreach ($babySubcategories as $data) {
                $translations = $data['translations'];
                unset($data['translations']);

                $subcategory = new Category($data);
                $subcategory->fill($translations);
                $subcategory->save();
            }
        }

        // Create subcategories for الورقيات (Stationery)
        $stationery = Category::whereTranslation('name', 'الورقيات', 'ar')->first();
        if ($stationery) {
            $stationerySubcategories = [
                [
                    'ord' => 1,
                    'is_active' => true,
                    'parent_id' => $stationery->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'Office Supplies', 'details' => 'Office stationery and supplies'],
                        'ar' => ['name' => 'المستلزمات المكتبية', 'details' => 'مستلزمات المكتب والقرطاسية'],
                    ],
                ],
                [
                    'ord' => 2,
                    'is_active' => true,
                    'parent_id' => $stationery->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'School Supplies', 'details' => 'School and educational materials'],
                        'ar' => ['name' => 'مستلزمات مدرسية', 'details' => 'مستلزمات المدرسة والمواد التعليمية'],
                    ],
                ],
                [
                    'ord' => 3,
                    'is_active' => true,
                    'parent_id' => $stationery->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'Art Supplies', 'details' => 'Art and craft materials'],
                        'ar' => ['name' => 'مستلزمات الرسم', 'details' => 'مواد الرسم والحرف اليدوية'],
                    ],
                ],
            ];

            foreach ($stationerySubcategories as $data) {
                $translations = $data['translations'];
                unset($data['translations']);

                $subcategory = new Category($data);
                $subcategory->fill($translations);
                $subcategory->save();
            }
        }

        // Create subcategories for المنظفات (Cleaning Supplies)
        $cleaning = Category::whereTranslation('name', 'المنظفات', 'ar')->first();
        if ($cleaning) {
            $cleaningSubcategories = [
                [
                    'ord' => 1,
                    'is_active' => true,
                    'parent_id' => $cleaning->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'Household Cleaners', 'details' => 'General household cleaning products'],
                        'ar' => ['name' => 'منظفات منزلية', 'details' => 'منتجات التنظيف المنزلية العامة'],
                    ],
                ],
                [
                    'ord' => 2,
                    'is_active' => true,
                    'parent_id' => $cleaning->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'Laundry Products', 'details' => 'Laundry detergents and fabric care'],
                        'ar' => ['name' => 'منتجات الغسيل', 'details' => 'منظفات الغسيل والعناية بالأقمشة'],
                    ],
                ],
                [
                    'ord' => 3,
                    'is_active' => true,
                    'parent_id' => $cleaning->id,
                    'img' => null,
                    'translations' => [
                        'en' => ['name' => 'Kitchen Cleaners', 'details' => 'Kitchen and dish cleaning products'],
                        'ar' => ['name' => 'منظفات المطبخ', 'details' => 'منتجات تنظيف المطبخ والأطباق'],
                    ],
                ],
            ];

            foreach ($cleaningSubcategories as $data) {
                $translations = $data['translations'];
                unset($data['translations']);

                $subcategory = new Category($data);
                $subcategory->fill($translations);
                $subcategory->save();
            }
        }
    }
}
