<?php

namespace Database\Seeders;

use App\Models\BlogTag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogTagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            [
                'en' => [
                    'name' => 'Artificial Intelligence',
                    'slug' => 'artificial-intelligence',
                ],
                'ar' => [
                    'name' => 'الذكاء الاصطناعي',
                    'slug' => 'الذكاء-الاصطناعي',
                ],
            ],
            [
                'en' => [
                    'name' => 'Web Development',
                    'slug' => 'web-development',
                ],
                'ar' => [
                    'name' => 'تطوير الويب',
                    'slug' => 'تطوير-الويب',
                ],
            ],
            [
                'en' => [
                    'name' => 'Europe',
                    'slug' => 'europe',
                ],
                'ar' => [
                    'name' => 'أوروبا',
                    'slug' => 'أوروبا',
                ],
            ],
            [
                'en' => [
                    'name' => 'Asia',
                    'slug' => 'asia',
                ],
                'ar' => [
                    'name' => 'آسيا',
                    'slug' => 'آسيا',
                ],
            ],
            [
                'en' => [
                    'name' => 'Recipes',
                    'slug' => 'recipes',
                ],
                'ar' => [
                    'name' => 'وصفات',
                    'slug' => 'وصفات',
                ],
            ],
            [
                'en' => [
                    'name' => 'Healthy Eating',
                    'slug' => 'healthy-eating',
                ],
                'ar' => [
                    'name' => 'الأكل الصحي',
                    'slug' => 'الأكل-الصحي',
                ],
            ],
        ];

        foreach ($tags as $tagData) {
            $translations = [];
            foreach (config('translatable.locales') as $locale) {
                if (isset($tagData[$locale])) {
                    $translations[$locale] = $tagData[$locale];
                    unset($tagData[$locale]);
                }
            }

            $tag = BlogTag::create($tagData);

            foreach ($translations as $locale => $translation) {
                $tag->translations()->create(array_merge($translation, [
                    'locale' => $locale,
                    'blog_tag_id' => $tag->id
                ]));
            }
        }
    }
}
