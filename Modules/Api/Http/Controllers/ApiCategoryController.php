<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Models\Product;
use App\Http\Resources\ProductCollection;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class ApiCategoryController extends Controller
{
    use ApiResponse;

    public function index(Request $request, $id = null)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar','en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $parentId = $id ?? $request->input('parent_id');

            $query = Category::withTranslation()
                ->where('is_active', 1)
                ->whereNull('deleted_at');

            if ($parentId === null || $parentId === '') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $parentId);
            }

            $categories = $query
                ->with([
                    'sub_categories' => function ($q) {
                        $q->withTranslation();
                    },
                    'sub_categories.sub_categories' => function ($q) {
                        $q->withTranslation();
                    },
                ])
                ->get();
            if ($categories->isEmpty()) {
                return $this->error((object) [], __('ms_lang.No results'));
            }

            return $this->success(CategoryResource::collection($categories), __('ms_lang.Categories'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch categories'), 500);
        }
    }

    //--------------------------------------------------------------------
    public function show($id, Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar','en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $category = Category::withTranslation()
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->with([
                    'sub_categories' => function ($q) {
                        $q->withTranslation();
                    },
                    'sub_categories.sub_categories' => function ($q) {
                        $q->withTranslation();
                    },
                    'parent_category' => function ($q) {
                        $q->withTranslation();
                    },
                ])
                ->where('id', $id)
                ->first();

            if (!$category) {
                return $this->error((object) [], __('ms_lang.No results'));
            }

            return $this->success(new \App\Http\Resources\CategoryResource($category), __('ms_lang.Category'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch categories'), 500);
        }
    }

    //--------------------------------------------------------------------
    public function getCategoryProducts($categoryId, Request $request)
    {
        try {
            // dd('ss');
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar','en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $perPage = (int) $request->query('per_page', 10);

            $products = Product::withTranslation()
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->where('category_id', $categoryId)
                ->orderBy('ord')
                ->paginate($perPage);
            // dd($products);
            if ($products->isEmpty()) {
                return $this->error((object) [], __('ms_lang.No results'));
            }

            return $this->success(new ProductCollection($products), __('ms_lang.Products'));
        } catch (\Throwable $e) {
            // dd($e->getMessage());
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }


    //---------------------------------------------------------------------
}
