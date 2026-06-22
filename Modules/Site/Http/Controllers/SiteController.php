<?php

namespace Modules\Site\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\StaticPage;
use App\Models\Subject;
use App\Models\User;
use App\Models\Advertising;
use App\Models\Blog;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Modules\Site\Http\Services\PageService;
use Modules\Site\Http\Services\SubjectService;
use Modules\Site\Http\Services\TeacherService;

class SiteController extends Controller
{

    public function index()
    {
        $locale = app()->getLocale();

        $categories = Cache::remember("home:categories:$locale", 600, function () {
            return Category::withTranslation()
                ->with('media')
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->whereNull('parent_id')
                ->with([
                    'sub_categories' => function ($query) {
                        $query->withTranslation()
                            ->with('media')
                            ->where('is_active', 1)
                            ->whereNull('deleted_at')
                            ->orderBy('ord');
                    }
                ])
                ->orderBy('ord')
                ->get();
        });

        $advertisings = Cache::remember("home:advertisings:$locale", 600, function () {
            return Advertising::withTranslation()
                ->with('media')
                ->where('type', '1')
                ->where('is_active', 1)
                ->where('v_in_slide', 1)
                ->whereNull('deleted_at')
                ->orderBy('ord')
                ->get();
        });

        $cosmetics_products = Cache::remember("home:cosmetics_products:$locale", 600, function () {
            return Product::withTranslation()
                ->with('media')
                ->whereIn('category_id', $this->get_sub_category_from_category(Category::CATEGORY_COSMETICS))
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->orderBy('ord')
                ->take(12)
                ->get();
        });

        $skin_care_products  = Cache::remember("home:skin_care_products:$locale", 600, function () {
            return Product::withTranslation()
                ->with('media')
                ->whereIn('category_id', $this->get_sub_category_from_category(Category::CATEGORY_SKINCARE))
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->orderBy('ord')
                ->take(12)
                ->get();
        });

        $new_products = Cache::remember("home:new_products:$locale", 600, function () {
            return Product::withTranslation()
                ->with('media')
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->where('created_at', '>', now()->subMonth())
                ->orderBy('ord')
                ->take(8)
                ->get();
        });

        $baby_products  = Cache::remember("home:baby_products:$locale", 600, function () {
            return Product::withTranslation()
                ->with('media')
                ->whereIn('category_id', $this->get_sub_category_from_category(Category::CATEGORY_BABY))
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->orderBy('ord')
                ->take(12)
                ->get();
        });


        $categoryProducts = Cache::remember("home:category_products:$locale", 600, function () use ($categories) {
            $result = [];
            foreach ($categories as $category) {
                $categoryAndSubsIds = collect([$category->id])
                    ->merge($category->sub_categories->pluck('id'))
                    ->unique()
                    ->values();

                $products = Product::withTranslation()
                    ->with('media')
                    ->whereIn('category_id', $categoryAndSubsIds)
                    ->where('is_active', 1)
                    ->whereNull('deleted_at')
                    ->orderBy('ord')
                    ->take(8)
                    ->get();

                $result[] = [
                    'category' => $category,
                    'products' => $products,
                ];
            }
            return $result;
        });

        $weekly_discount_products = Cache::remember("home:weekly_discount_products:$locale", 300, function () {
            return Product::with(['activeDiscounts.weeklyDiscount', 'media'])
                ->withTranslation()
                ->whereHas('activeDiscounts')
                ->take(8)
                ->get();
        });
        // dd($weekly_discount_products);
        $services = Cache::remember("home:services:$locale", 600, function () {
            return StaticPage::where('type', 'services')
                ->where('is_active', true)
                ->orderBy('ord')
                ->get();
        });

        $brands = Cache::remember("home:brands:$locale", 600, function () {
            return StaticPage::where('type', 'brands')
                ->where('ord', '>', 0)
                ->orderBy('ord')
                ->get();
        });


        $blogs = Cache::remember("home:blogs:$locale", 600, function () {

            return Blog::with(['category', 'tags', 'added_by'])
                ->where('is_published', true)
                ->orderBy('published_date', 'desc')
                ->take(4)
                ->get();
        });
       //  dd($blogs);

        return view('site::pages.home', compact('categories', 'advertisings', 'cosmetics_products', 'skin_care_products', 'new_products', 'baby_products', 'categoryProducts', 'weekly_discount_products', 'services', 'brands', 'blogs'));
    }


    //------------------------------------------------------------------
    public function getCategories()
    {
        $categories = Category::withTranslation()
            ->where('is_active', 1)
            ->whereNull('deleted_at')
            // ->whereNull('parent_id')
            ->with([
                'sub_categories' => function ($query) {
                    $query->withTranslation()
                        ->where('is_active', 1)
                        ->whereNull('deleted_at')
                        ->orderBy('ord');
                }
            ])
            ->orderBy('ord')
            ->paginate(10);
        // dd($categories);
        return view('site::pages.categories.index', compact('categories'));
    }

    //------------------------------------------------------------------
    public function getAllCategoriesWithSubs()
    {
        $categories = Category::withTranslation()
            ->where('is_active', 1)
            ->whereNull('deleted_at')
            ->with([
                'sub_categories' => function ($query) {
                    $query->withTranslation()
                        ->where('is_active', 1)
                        ->whereNull('deleted_at')
                        ->orderBy('ord');
                }
            ])
            ->orderBy('ord')
            ->get();

        return response()->json($categories);
    }

    //------------------------------------------------------------------
    public function getCategoryById($id)
    {
        $category = Category::withTranslation()
            ->where('id', $id)
            ->where('is_active', 1)
            ->whereNull('deleted_at')
            ->with([
                'sub_categories' => function ($query) {
                    $query->withTranslation()
                        ->where('is_active', 1)
                        ->whereNull('deleted_at')
                        ->orderBy('ord');
                }
            ])
            ->firstOrFail();

        return view('site::pages.partials.category', compact('category'));
    }

    //------------------------------------------------------------------
    public function getSubCategories($parentId)
    {
        $subcategories = Category::withTranslation()
            ->where('parent_id', $parentId)
            ->where('is_active', 1)
            ->whereNull('deleted_at')
            ->orderBy('ord')
            ->get();

        return response()->json($subcategories);
    }


    //------------------------------------------------------------------
    public function get_sub_category_from_category($id)
    {
        return Category::where('id', $id)
            ->orWhere('parent_id', $id)
            ->pluck('id');
    }
    //-------------------------------------------------------------------


}
