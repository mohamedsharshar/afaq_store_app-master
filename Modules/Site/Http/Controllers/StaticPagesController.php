<?php

namespace Modules\Site\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\ContactUs;
use App\Models\StaticPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StaticPagesController extends Controller
{
    public function aboutUs(){
        $aboutTitle = StaticPage::where('type', 'about')->where('ord', 0)->first();

        $aboutDescription = StaticPage::where('type', 'about')->where('ord', 1)->first();

        $aboutFeatures = StaticPage::where('type', 'about')
                                ->where('ord', '>', 1)
                                ->orderBy('ord')
                                ->get();

        $experienceContent = StaticPage::where('type', StaticPage::TYPE_EXPERIANCE)
            ->active()
            ->orderBy('ord')
            ->get();

        $bestTitle = StaticPage::where('type', 'why_we_are_the_best')
                    ->where('ord', 0)
                    ->first();

        $whyWeBestContent = StaticPage::where('type', 'why_we_are_the_best')
                ->where('ord', '>', 0)
                ->orderBy('ord')
                ->get();

        $mainTitle = StaticPage::where('type', 'services')
                    ->where('ord', 0)
                    ->first();

        $services = StaticPage::where('type', 'services')
                    ->where('is_active', true)
                    ->orderBy('ord')
                    ->get();

        $brandsTitle = StaticPage::where('type', 'brands')
                    ->where('ord', 0)
                    ->first();

        $brands = StaticPage::where('type', 'brands')
            ->where('ord', '>', 0)
            ->orderBy('ord')
            ->get();

        $blogs = Blog::with(['category', 'translations'])
            ->where('is_published', true)
            ->orderBy('published_date', 'desc')
            ->take(4)
            ->get();

        $counters = StaticPage::where('type', 'counters')
            ->where('is_active', true)
            ->orderBy('ord')
            ->get();

        return view('site::pages.static_pages.about-us', compact(
            'aboutTitle',
            'aboutDescription',
            'mainTitle',
            'services',
            'aboutFeatures',
            'bestTitle',
            'experienceContent',
            'whyWeBestContent',
            'brandsTitle',
            'brands',
            'blogs',
            'counters'
        ));
    }

    public function returnPolicy(){
        $policies = StaticPage::where('type', 'return_policy')
                                ->where('ord', '>=', 0)
                                ->orderBy('ord')
                                ->get();
        return view('site::pages.static_pages.return_policy', compact('policies'));
    }

    public function contactUs(){
        $settings = ms_setting();

        if (!$settings) {
            $settings = (object)[
                'hotline_phone' => '',
                'mobile' => '',
                'mobile2' => '',
                'whatsapp' => '',
                'email' => '',
                'google_map' => ''
            ];
        }

        // dd($contacts_data);
        return view('site::pages.static_pages.contact_us', compact('settings'));
    }

    public function contactStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        ContactUs::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', __('ms_lang.contact_submitted'));
    }

}
