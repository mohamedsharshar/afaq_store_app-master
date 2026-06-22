<?php

namespace Database\Seeders;

use App\Models\StaticPage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReturnPolicySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sections = [
            [
                'ord' => 0,
                'type' => 'return_policy',
                'is_active' => true,
                'en' => [
                    'name' => 'Who we are',
                    'details' => '
<p>When visitors leave comments on the site we collect the data shown in the comments form, and also the visitor\'s IP address and browser user agent string to help spam detection. An anonymized string created from your email address (also called a hash) may be provided to the Gravatar service to see if you are using it. The Gravatar service privacy policy is available here. created from your email address (also called a hash) may.</p>',
                ],
                'ar' => [
                    'name' => 'من نحن',
                    'details' => '
<p>عندما يترك الزوار تعليقات على الموقع، نقوم بجمع البيانات المعروضة في نموذج التعليقات، وعنوان IP الخاص بالزائر وسلسلة وكيل المستخدم للمساعدة في اكتشاف البريد العشوائي. قد يتم توفير سلسلة مجهولة المصدر تم إنشاؤها من عنوان بريدك الإلكتروني (تسمى أيضًا التجزئة) لخدمة Gravatar لمعرفة ما إذا كنت تستخدمها.</p>',
                ],
            ],
            [
                'ord' => 1,
                'type' => 'return_policy',
                'is_active' => true,
                'en' => [
                    'name' => 'Comments',
                    'details' => '
<p>When visitors leave comments on the site we collect the data shown in the comments form, and also the visitor\'s IP address and browser user agent string to help spam detection. An anonymized string created from your email address (also called a hash) may be provided to the Gravatar service to see if you are using it.</p>
<ul>
    <li>Visitors to the website can download and extract any location data</li>
    <li>Gravatar service privacy policy is available here. created from your email address</li>
    <li>These are for your convenience so that you do not have to fill in your details again</li>
</ul>',
                ],
                'ar' => [
                    'name' => 'التعليقات',
                    'details' => '
<p>عندما يترك الزوار تعليقات على الموقع، نقوم بجمع البيانات المعروضة في نموذج التعليقات، وعنوان IP الخاص بالزائر وسلسلة وكيل المستخدم للمساعدة في اكتشاف البريد العشوائي.</p>
<ul>
    <li>يمكن للزوار تحميل واستخراج أي بيانات موقع</li>
    <li>سياسة الخصوصية لخدمة Gravatar متاحة هنا</li>
    <li>هذه للملاءمة حتى لا تضطر إلى ملء تفاصيلك مرة أخرى</li>
</ul>',
                ],
            ],
            [
                'ord' => 2,
                'type' => 'return_policy',
                'is_active' => true,
                'en' => [
                    'name' => 'Media',
                    'details' => '
<p>If you leave a comment on our site you may opt-in to saving your name, email address and website in cookies. These are for your convenience so that you do not have to fill in your details again when you leave another comment. These cookies will last for one year. If you visit our login page, we will set a temporary cookie to determine if your browser accepts cookies.</p>
<ul>
    <li>You should avoid uploading images with embedded location</li>
    <li>Visitors to the website can download and extract any location data</li>
    <li>Gravatar service privacy policy is available here. created from your email address</li>
    <li>When visitors leave comments on the site we collect the data shown in the comments</li>
    <li>These are for your convenience so that you do not have to fill in your details again</li>
</ul>
<p>When visitors leave comments on the site we collect the data shown in the comments form, and also the visitor\'s IP address and browser user agent string to help spam detection.</p>',
                ],
                'ar' => [
                    'name' => 'الوسائط',
                    'details' => '
<p>إذا تركت تعليقًا على موقعنا، يمكنك اختيار حفظ اسمك وعنوان بريدك الإلكتروني وموقع الويب في ملفات تعريف الارتباط. هذه للملاءمة حتى لا تضطر إلى ملء تفاصيلك مرة أخرى عندما تترك تعليقًا آخر.</p>
<ul>
    <li>يجب تجنب تحميل الصور مع موقع مضمن</li>
    <li>يمكن للزوار تحميل واستخراج أي بيانات موقع</li>
    <li>سياسة الخصوصية لخدمة Gravatar متاحة هنا</li>
    <li>عندما يترك الزوار تعليقات على الموقع نقوم بجمع البيانات المعروضة في التعليقات</li>
    <li>هذه للملاءمة حتى لا تضطر إلى ملء تفاصيلك مرة أخرى</li>
</ul>',
                ],
            ],
            [
                'ord' => 3,
                'type' => 'return_policy',
                'is_active' => true,
                'en' => [
                    'name' => 'Cookies',
                    'details' => '<p>If you leave a comment on our site you may opt-in to saving your name, email address and website in cookies. These are for your convenience so that you do not have to fill in your details again when you leave another comment. These cookies will last for one year. If you visit our login page, we will set a temporary cookie to determine if your browser accepts cookies.</p>',
                ],
                'ar' => [
                    'name' => 'ملفات تعريف الارتباط',
                    'details' => 'ملفات تعريف الارتباط
<p>إذا تركت تعليقًا على موقعنا، يمكنك اختيار حفظ اسمك وعنوان بريدك الإلكتروني وموقع الويب في ملفات تعريف الارتباط. هذه للملاءمة حتى لا تضطر إلى ملء تفاصيلك مرة أخرى عندما تترك تعليقًا آخر.</p>',
                ],
            ],
            [
                'ord' => 4,
                'type' => 'return_policy',
                'is_active' => true,
                'en' => [
                    'name' => 'Embedded content from other websites',
                    'details' => '
<p>When visitors leave comments on the site we collect the data shown in the comments form, and also the visitor\'s IP address and browser user agent string to help spam detection. Articles on this site may include embedded content (e.g. videos, images, articles, etc.). Embedded content from other websites behaves in the exact same way as if the visitor has visited the other website.</p>',
                ],
                'ar' => [
                    'name' => 'المحتوى المضمن من مواقع ويب أخرى',
                    'details' => '
<p>قد تتضمن المقالات على هذا الموقع محتوى مضمنًا (مثل مقاطع الفيديو والصور والمقالات وما إلى ذلك). يتصرف المحتوى المضمن من مواقع الويب الأخرى بنفس الطريقة تمامًا كما لو كان الزائر قد زار موقع الويب الآخر.</p>',
                ],
            ],
            [
                'ord' => 5,
                'type' => 'return_policy',
                'is_active' => true,
                'en' => [
                    'name' => 'How long we retain your data',
                    'details' => '
<p>If you leave a comment, the comment and its metadata are retained indefinitely. This is so we can recognize and approve any follow-up comments automatically instead of holding them in a moderation queue. For users that register on our website (if any), we also store the personal information they provide in their user profile.</p>
<ul>
    <li>You should avoid uploading images with embedded location</li>
    <li>Visitors to the website can download and extract any location data</li>
    <li>Gravatar service privacy policy is available here. created from your email address</li>
</ul>',
                ],
                'ar' => [
                    'name' => 'كم من الوقت نحتفظ ببياناتك',
                    'details' => '
<p>إذا تركت تعليقًا، يتم الاحتفاظ بالتعليق وبياناته الوصفية إلى أجل غير مسمى. هذا حتى نتمكن من التعرف على أي تعليقات متابعة والموافقة عليها تلقائيًا بدلاً من الاحتفاظ بها في قائمة انتظار المراجعة.</p>
<ul>
    <li>يجب تجنب تحميل الصور مع موقع مضمن</li>
    <li>يمكن للزوار تحميل واستخراج أي بيانات موقع</li>
    <li>سياسة الخصوصية لخدمة Gravatar متاحة هنا</li>
</ul>',
                ],
            ],
        ];

        foreach ($sections as $itemData) {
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
