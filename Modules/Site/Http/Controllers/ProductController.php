<?php

namespace Modules\Site\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\StaticPage;
use App\Models\Subject;
use App\Models\User;
use App\Models\Advertising;
use App\Models\Cart;
use App\Models\Product;
use Hashids\Hashids;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Modules\Site\Http\Services\PageService;
use Modules\Site\Http\Services\SubjectService;
use Modules\Site\Http\Services\TeacherService;

class ProductController extends Controller
{
    public function index()
    {
        return view('site::pages.products.index');
    }
    public function index1(Request $request)
    {
        $query = Product::with([
            'translation' => function ($query) {
                $query->where('locale', app()->getLocale());
            },
            'category.translation' => function ($query) {
                $query->where('locale', app()->getLocale());
            },
            'media'
        ])
        ->where('is_active', 1);

        $this->applyFilters($query, $request);

        $this->applySorting($query, $request);

        $perPage = $request->get('per_page', 12);
        $perPage = in_array($perPage, [12, 16, 20, 24]) ? $perPage : 12;

        $products = $query->paginate($perPage);
        // dd($products);
        $categories = $this->getCategories();

        $top_rated_products = $this->getTopRatedProducts();

        return view('site::pages.products.index', compact(
            'products',
            'categories',
            'top_rated_products'
        ));
    }
    private function getTopRatedProducts($limit = 5)
    {
        return Product::with([
                'translation' => function ($query) {
                    $query->where('locale', app()->getLocale());
                },
                'media'
            ])
            ->where('is_active', 1)
            ->orderBy('views', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->take($limit)
            ->get();
    }

    /**
     * Apply filters to the query
     */

    public function getCategories()
    {
        return Category::withTranslation()
            ->where('is_active', 1)
            ->whereNull('deleted_at')
            ->whereNull('parent_id')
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
    }
    private function applyFilters($query, Request $request)
    {
        if ($request->has('min_price') && $request->min_price != '') {
            $query->where(function ($q) use ($request) {
                $q->where('selling_price', '>=', $request->min_price)
                  ->orWhere(function ($subQ) use ($request) {
                      $subQ->whereNotNull('sale_price')
                           ->where('sale_price', '>=', $request->min_price);
                  });
            });
        }

        if ($request->has('max_price') && $request->max_price != '') {
            $query->where(function ($q) use ($request) {
                $q->where('selling_price', '<=', $request->max_price)
                  ->orWhere(function ($subQ) use ($request) {
                      $subQ->whereNotNull('sale_price')
                           ->where('sale_price', '<=', $request->max_price);
                  });
            });
        }

        // Category filter
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        if ($request->has('in_stock') && $request->in_stock == '1') {
            $query->where('stock_quantity', '>', 0);
        }

        if ($request->has('on_sale') && $request->on_sale == '1') {
            $query->whereNotNull('sale_price')
                   ->whereColumn('sale_price', '<', 'selling_price');
        }

        if ($request->has('medicine') && $request->medicine == '1') {
            $query->where('medicine', 1);
        }

        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->whereHas('translation', function ($translationQuery) use ($searchTerm) {
                    $translationQuery->where('name', 'like', "%{$searchTerm}%")
                                    ->orWhere('description', 'like', "%{$searchTerm}%");
                })
                ->orWhere('sku', 'like', "%{$searchTerm}%")
                ->orWhere('code', 'like', "%{$searchTerm}%")
                ->orWhere('brand', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->has('brand') && $request->brand != '') {
            $query->where('brand', $request->brand);
        }
    }

    /**
     * Apply sorting to the query
     */
    private function applySorting($query, Request $request)
    {
        $sort = $request->get('sort', '');

        switch ($sort) {
            case 'price_low':
                $query->orderByRaw('COALESCE(sale_price, selling_price, price) ASC');
                break;

            case 'price_high':
                $query->orderByRaw('COALESCE(sale_price, selling_price, price) DESC');
                break;

            case 'name_asc':
                $query->join('product_translations as pt', function ($join) {
                    $join->on('products.id', '=', 'pt.product_id')
                         ->where('pt.locale', app()->getLocale());
                })->orderBy('pt.name', 'ASC')
                ->select('products.*');
                break;

            case 'name_desc':
                $query->join('product_translations as pt', function ($join) {
                    $join->on('products.id', '=', 'pt.product_id')
                         ->where('pt.locale', app()->getLocale());
                })->orderBy('pt.name', 'DESC')
                ->select('products.*');
                break;

            case 'newest':
                $query->orderBy('created_at', 'DESC');
                break;

            default:
                $query->orderBy('ord', 'ASC')->orderBy('created_at', 'DESC');
                break;
        }
    }

    public function productDetails($id)
    {
        $product = Product::with('translation', 'activeDiscounts')->find($id);
        abort_if(empty($product), 404);
        $related_products = Product::with('translation')->where('category_id', $product->category_id)->where('id', '!=', $product->id)->get();
        return view('site::pages.products.product_details', compact('product', 'related_products'));
    }



    //--------------------------------------------------
    public function carts()
    {
        $user = Auth::guard('site')->user();
    
        if (!$user) {   // لو مفيش يوزر
            return redirect()->route('login');
        }
    
        $carts = Cart::with('product')
                    ->where('user_id', $user->id)
                    ->get();
    
        return view('site::pages.carts', compact('carts'));
    }
}
