<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        // الحصول على جميع الفئات
        $categories = Category::all();
        
        // إذا لم يكن هناك فئات، ننشئ بعض الفئات الافتراضية
        if ($categories->isEmpty()) {
            $this->call(CategoriesSeeder::class);
            $categories = Category::all();
        }

        $products = [];
        $productCounter = 1;

        // إنشاء 8 منتجات على الأقل لكل فئة
        foreach ($categories as $category) {
            for ($i = 1; $i <= 8; $i++) {
                $products[] = [
                    'type' => 'simple',
                    'ord' => $productCounter,
                    'barcode' => $this->generateBarcode($productCounter),
                    'sku' => strtoupper(substr($category->translate('en')->name, 0, 4)) . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'brand' => $this->getBrandForCategory($category),
                    'unit' => 'piece',
                    'selling_price' => $this->generatePrice(20, 200),
                    'sale_price' => $this->generatePrice(15, 180),
                    'stock_quantity' => rand(50, 500),
                    'expiry_date' => null,
                    'is_active' => true,
                    'category_id' => $category->id,
                    'price' => $this->generatePrice(20, 200),
                    'translations' => [
                        'en' => [
                            'name' => $this->generateProductName($category, 'en') . ' ' . $i,
                            'description' => $this->generateDescription($category, 'en'),
                        ],
                        'ar' => [
                            'name' => $this->generateProductName($category, 'ar') . ' ' . $i,
                            'description' => $this->generateDescription($category, 'ar'),
                        ],
                    ],
                ];
                $productCounter++;
            }
        }

        foreach ($products as $data) {
            $translations = $data['translations'];
            unset($data['translations']);

            $product = Product::create($data);
            foreach ($translations as $locale => $translation) {
                $product->translateOrNew($locale)->fill($translation);
            }
            $product->save();
        }
    }

    private function generateBarcode($number): string
    {
        return str_pad($number, 13, '0', STR_PAD_LEFT);
    }

    private function generatePrice($min, $max): float
    {
        return round(rand($min * 100, $max * 100) / 100, 2);
    }

    private function getBrandForCategory($category): string
    {
        $brands = [
            'Cosmetics' => ['L\'Oreal', 'Maybelline', 'Revlon', 'Nivea'],
            'Medical Supplies' => ['Johnson & Johnson', 'Bayer', 'Pfizer', 'Medtronic'],
            'Skincare Products' => ['Neutrogena', 'Cetaphil', 'La Roche-Posay', 'Dove'],
            'Baby Supplies' => ['Pampers', 'Huggies', 'Johnson\'s Baby', 'Gerber'],
            'Stationery' => ['Bic', 'Pilot', 'Staedtler', 'Moleskine'],
            'Cleaning Supplies' => ['Clorox', 'Lysol', 'Mr. Clean', 'Dettol'],
            'Makeup' => ['MAC', 'NYX', 'Estée Lauder', 'Clinique'],
            'Perfumes' => ['Chanel', 'Dior', 'Gucci', 'Versace', 'Calvin Klein', 'Armani'],
            'مستلزمات التجميل' => ['لوريال', 'مايبيلين', 'ريفلون', 'نيفيا'],
            'المستلزمات الطبية' => ['جونسون آند جونسون', 'باير', 'فايزر', 'ميدترونيك'],
            'منتجات العناية بالبشرة' => ['نيوتروجينا', 'سيتافيل', 'لا روش بوزيه', 'دوف'],
            'مستلزمات الاطفال' => ['بامبرز', 'هاجيز', 'جونسون بيبي', 'جيربر'],
            'الورقيات' => ['بيك', 'بايلوت', 'ستيدلر', 'مولسكين'],
            'المنظفات' => ['كلوروكس', 'لايسول', 'مستر كلين', 'ديتول'],
            'مكياج' => ['ماك', 'نيكس', 'إستي لودر', 'كلينيك'],
            'عطور' => ['شانيل', 'ديور', 'غوتشي', 'فيرساتشي', 'كالفن كلاين', 'أرماني']
        ];

        $categoryName = $category->translate('en')->name;
        
        // إذا لم توجد الفئة في المصفوفة، نستخدم اسم الفئة بالعربية
        if (!isset($brands[$categoryName])) {
            $categoryName = $category->translate('ar')->name;
        }
        
        // إذا لم توجد الفئة بعد، نستخدم علامة تجارية عامة
        if (!isset($brands[$categoryName])) {
            return 'Generic Brand';
        }

        return $brands[$categoryName][array_rand($brands[$categoryName])];
    }

    private function generateProductName($category, $locale): string
    {
        $names = [
            'en' => [
                'Cosmetics' => ['Lipstick', 'Mascara', 'Foundation', 'Blush', 'Eyeshadow', 'Concealer', 'Powder', 'Highlighter'],
                'Medical Supplies' => ['Bandage', 'Gauze', 'Thermometer', 'Syringe', 'Gloves', 'Mask', 'Stethoscope', 'Blood Pressure Monitor'],
                'Skincare Products' => ['Moisturizer', 'Cleanser', 'Sunscreen', 'Serum', 'Toner', 'Face Mask', 'Eye Cream', 'Exfoliator'],
                'Baby Supplies' => ['Diapers', 'Baby Wipes', 'Baby Powder', 'Baby Oil', 'Baby Shampoo', 'Baby Lotion', 'Pacifier', 'Baby Bottle'],
                'Stationery' => ['Pen', 'Pencil', 'Notebook', 'Eraser', 'Marker', 'Stapler', 'Paper Clips', 'Highlighter'],
                'Cleaning Supplies' => ['Detergent', 'Disinfectant', 'Bleach', 'Soap', 'Sponge', 'Broom', 'Mop', 'Cleaning Spray'],
                'Makeup' => ['Lip Gloss', 'Makeup Brushes', 'Makeup Palette', 'Setting Spray', 'Primer', 'Makeup Remover', 'BB Cream', 'CC Cream'],
                'Perfumes' => ['Eau de Toilette', 'Eau de Parfum', 'Perfume Oil', 'Body Spray', 'Cologne', 'Aftershave', 'Perfume Set', 'Travel Spray']
            ],
            'ar' => [
                'مستلزمات التجميل' => ['أحمر شفاه', 'ماسكارا', 'فونديشن', 'بلاشر', 'أيشادو', 'كونسيلر', 'بودرة', 'هاي لايتر'],
                'المستلزمات الطبية' => ['ضمادة', 'شاش', 'ترمومتر', 'إبرة', 'قفازات', 'قناع', 'سماعة طبية', 'جهاز ضغط الدم'],
                'منتجات العناية بالبشرة' => ['مرطب', 'منظف', 'واقي شمسي', 'سيروم', 'تونر', 'قناع الوجه', 'كريم العيون', 'مقشر'],
                'مستلزمات الاطفال' => ['حفاضات', 'مناديل أطفال', 'بودرة أطفال', 'زيت أطفال', 'شامبو أطفال', 'لوشن أطفال', 'لهاية', 'زجاجة رضاعة'],
                'الورقيات' => ['قلم', 'قلم رصاص', 'دفتر', 'ممحاة', 'ماركر', 'دباسة', 'مشابك ورق', 'قلم تمييز'],
                'المنظفات' => ['منظف', 'مطهر', 'مبيض', 'صابون', 'إسفنجة', 'مكنسة', 'ممسحة', 'بخاخ تنظيف'],
                'مكياج' => ['لمعان شفاه', 'فرش مكياج', 'بالتة مكياج', 'بخاخ تثبيت', 'برايمر', 'مزيل مكياج', 'بي بي كريم', 'سي سي كريم'],
                'عطور' => ['ماء تواليت', 'ماء عطر', 'زيت عطري', 'بخاخ الجسم', 'كولونيا', 'لوشن بعد الحلاقة', 'طقم عطور', 'بخاخ سفر']
            ]
        ];

        $categoryName = $category->translate($locale)->name;
        
        // البحث باللغة المعاكسة إذا لم توجد الفئة
        if (!isset($names[$locale][$categoryName])) {
            $oppositeLocale = ($locale === 'en') ? 'ar' : 'en';
            $oppositeName = $category->translate($oppositeLocale)->name;
            
            if (isset($names[$locale][$oppositeName])) {
                $categoryName = $oppositeName;
            } else {
                return ($locale === 'en') ? 'Product' : 'منتج';
            }
        }

        return $names[$locale][$categoryName][array_rand($names[$locale][$categoryName])];
    }

    private function generateDescription($category, $locale): string
    {
        $descriptions = [
            'en' => [
                'Cosmetics' => 'High-quality cosmetic product for daily use.',
                'Medical Supplies' => 'Essential medical supply for healthcare professionals.',
                'Skincare Products' => 'Premium skincare product for healthy skin.',
                'Baby Supplies' => 'Safe and reliable product for baby care.',
                'Stationery' => 'Quality stationery item for office and school use.',
                'Cleaning Supplies' => 'Effective cleaning product for household use.',
                'Makeup' => 'Professional makeup product for beauty enthusiasts.',
                'Perfumes' => 'Luxury fragrance with long-lasting scent.',
                'Perfumes' => 'Exquisite perfume with unique aroma.'
            ],
            'ar' => [
                'مستلزمات التجميل' => 'منتج تجميل عالي الجودة للاستخدام اليومي.',
                'المستلزمات الطبية' => 'مستلزمات طبية أساسية للمهنيين الصحيين.',
                'منتجات العناية بالبشرة' => 'منتج عناية بالبشرة متميز لبشرة صحية.',
                'مستلزمات الاطفال' => 'منتج آمن وموثوق لرعاية الأطفال.',
                'الورقيات' => 'مستلزمات مكتبية عالية الجودة للاستخدام في المكتب والمدرسة.',
                'المنظفات' => 'منتج تنظيف فعال للاستخدام المنزلي.',
                'مكياج' => 'منتج مكياج محترف لعشاق الجمال.',
                'عطور' => 'عطر فاخر برائحة طويلة الأمد.',
                'عطور' => 'عطر رائع برائحة فريدة من نوعها.'
            ]
        ];

        $categoryName = $category->translate($locale)->name;
        
        if (!isset($descriptions[$locale][$categoryName])) {
            $oppositeLocale = ($locale === 'en') ? 'ar' : 'en';
            $oppositeName = $category->translate($oppositeLocale)->name;
            
            if (isset($descriptions[$locale][$oppositeName])) {
                return $descriptions[$locale][$oppositeName];
            } else {
                return ($locale === 'en') ? 'High-quality product for everyday use.' : 'منتج عالي الجودة للاستخدام اليومي.';
            }
        }

        return $descriptions[$locale][$categoryName];
    }
}