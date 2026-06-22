<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blogs = [
            [
                'category_id' => 1,
                'author_name' => 'John Smith',
                'published_date' => now()->subDays(5),
                'comments_count' => 12,
                'is_featured' => true,
                'is_published' => true,
                'tags' => [1, 2, 3],
                'en' => [
                    'title' => 'The Future of Artificial Intelligence in 2024',
                    'slug' => 'future-of-artificial-intelligence-2024',
                    'excerpt' => 'Exploring the latest advancements in AI and how they will transform various industries in the coming year.',
                    'content' => '<p>Artificial Intelligence continues to evolve at an unprecedented pace. In 2024, we expect to see significant breakthroughs in machine learning, natural language processing, and computer vision.</p><p>Businesses across all sectors are integrating AI solutions to improve efficiency, reduce costs, and enhance customer experiences.</p>',
                    'meta_title' => 'AI Future 2024 - Technology Trends',
                    'meta_description' => 'Discover the future of artificial intelligence and how it will impact various industries in 2024.',
                ],
                'ar' => [
                    'title' => 'مستقبل الذكاء الاصطناعي في 2024',
                    'slug' => 'مستقبل-الذكاء-الاصطناعي-2024',
                    'excerpt' => 'استكشاف أحدث التطورات في الذكاء الاصطناعي وكيف ستغير مختلف الصناعات في العام القادم.',
                    'content' => '<p>يستمر الذكاء الاصطناعي في التطور بسرعة غير مسبوقة. في عام 2024، نتوقع رؤية إنجازات كبيرة في التعلم الآلي ومعالجة اللغة الطبيعية ورؤية الكمبيوتر.</p><p>تقوم الشركات في جميع القطاعات بدمج حلول الذكاء الاصطناعي لتحسين الكفاءة وتقليل التكاليف وتعزيز تجارب العملاء.</p>',
                    'meta_title' => 'مستقبل الذكاء الاصطناعي 2024 - اتجاهات التكنولوجيا',
                    'meta_description' => 'اكتشف مستقبل الذكاء الاصطناعي وكيف سيؤثر على مختلف الصناعات في 2024.',
                ],
            ],
            [
                'category_id' => 2,
                'author_name' => 'Sarah Johnson',
                'published_date' => now()->subDays(3),
                'comments_count' => 8,
                'is_featured' => false,
                'is_published' => true,
                'tags' => [5, 2, 4],
                'en' => [
                    'title' => 'Top 10 Hidden Gems in Europe You Must Visit',
                    'slug' => 'top-10-hidden-gems-europe',
                    'excerpt' => 'Discover the most beautiful and less crowded destinations in Europe that will take your breath away.',
                    'content' => '<p>Europe is full of amazing destinations beyond the typical tourist spots. From charming medieval villages to stunning natural landscapes, these hidden gems offer unique experiences.</p><p>In this article, we explore 10 incredible places that deserve a spot on your travel bucket list.</p>',
                    'meta_title' => 'Hidden European Gems - Travel Guide',
                    'meta_description' => 'Explore the top 10 hidden gems in Europe that offer unforgettable travel experiences away from crowds.',
                ],
                'ar' => [
                    'title' => 'أفضل 10 كنوز مخفية في أوروبا يجب أن تزورها',
                    'slug' => 'أفضل-10-كنوز-مخفية-في-أوروبا',
                    'excerpt' => 'اكتشف أجمل الوجهات الأقل ازدحامًا في أوروبا التي ستأخذ أنفاسك.',
                    'content' => '<p>أوروبا مليئة بالوجهات المدهشة beyond الأماكن السياحية النموذجية. من القرى medieval الساحرة إلى المناظر الطبيعية المذهلة، تقدم هذه الكنوز المخفية تجارب فريدة.</p><p>في هذه المقالة، نستكشف 10 أماكن لا تصدق تستحق مكانًا في قائمة رحلاتك.</p>',
                    'meta_title' => 'كنوز أوروبا المخفية - دليل السفر',
                    'meta_description' => 'استكشف أفضل 10 كنوز مخفية في أوروبا تقدم تجارب سفر لا تُنسى بعيدًا عن الزحام.',
                ],
            ],
            [
                'category_id' => 3,
                'author_name' => 'Maria Garcia',
                'published_date' => now()->subDay(),
                'comments_count' => 15,
                'is_featured' => true,
                'is_published' => true,
                'tags' => [3, 2, 5],
                'en' => [
                    'title' => 'Healthy Mediterranean Recipes for Busy Weeknights',
                    'slug' => 'healthy-mediterranean-recipes',
                    'excerpt' => 'Quick and delicious Mediterranean recipes that you can prepare in under 30 minutes for healthy weeknight dinners.',
                    'content' => '<p>The Mediterranean diet is renowned for its health benefits and delicious flavors. These recipes are perfect for busy individuals who want to eat healthy without spending hours in the kitchen.</p><p>From fresh salads to hearty main courses, discover how to bring the flavors of the Mediterranean to your table.</p>',
                    'meta_title' => 'Mediterranean Recipes - Healthy Cooking',
                    'meta_description' => 'Quick and healthy Mediterranean recipes perfect for busy weeknights. Ready in under 30 minutes!',
                ],
                'ar' => [
                    'title' => 'وصفات صحية من البحر المتوسط ليالي الأسبوع المشغولة',
                    'slug' => 'وصفات-صحية-من-البحر-المتوسط',
                    'excerpt' => 'وصفات سريعة ولذيذة من البحر المتوسط يمكنك تحضيرها في أقل من 30 دقيقة لعشاء صحي في ليالي الأسبوع.',
                    'content' => '<p>يشتهر نظام البحر المتوسط الغذائي بفوائده الصحية ونكهاته اللذيذة. هذه الوصفات مثالية للأشخاص المشغولين الذين يريدون تناول طعام صحي دون قضاء ساعات في المطبخ.</p><p>من السلطات الطازجة إلى الأطباق الرئيسية الشهية، اكتشف كيف تجلب نكهات البحر المتوسط إلى مائدتك.</p>',
                    'meta_title' => 'وصفات البحر المتوسط - طبخ صحي',
                    'meta_description' => 'وصفات سريعة وصحية من البحر المتوسط مثالية ليالي الأسبوع المشغولة. جاهزة في أقل من 30 دقيقة!',
                ],
            ],
        ];

        foreach ($blogs as $blogData) {
            $tags = $blogData['tags'];
            unset($blogData['tags']);

            $translations = [];
            foreach (config('translatable.locales') as $locale) {
                if (isset($blogData[$locale])) {
                    $translations[$locale] = $blogData[$locale];
                    unset($blogData[$locale]);
                }
            }

            if (isset($blogData['gallery_images']) && is_array($blogData['gallery_images'])) {
                $blogData['gallery_images'] = json_encode($blogData['gallery_images']);
            }

            $blog = Blog::create($blogData);

            foreach ($translations as $locale => $translation) {
                $blog->translations()->create(array_merge($translation, [
                    'locale' => $locale,
                    'blog_id' => $blog->id
                ]));
            }

            if (!empty($tags)) {
                $blog->tags()->sync($tags);
            }
        }
    }
}
