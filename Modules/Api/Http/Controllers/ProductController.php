<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductCollection;
use App\Http\Resources\SaleCollection;
use App\Http\Resources\SaleResource;
use App\Models\Favorite;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\Sale;
use App\Models\WeeklyDiscount;
use App\Models\WeeklyDiscountItems;
use App\Models\Advertising;
use App\Models\Coupon;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    use ApiResponse;

    public function getProducts(Request $request)
    {
        try {

            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $perPage = (int) $request->query('per_page', 10);

            $query = Product::withTranslation()
                ->with('category.translations')
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->orderBy('ord');

            if ($request->filled('category_id')) {
                $query->where('category_id', $request->integer('category_id'));
            }

            if ($request->filled('search')) {
                $search = $request->query('search');
                $query->where(function ($q) use ($search) {
                    $q->whereTranslationLike('name', "%$search%")
                        ->orWhereTranslationLike('description', "%$search%")
                        ->orWhereHas('category', function ($categoryQuery) use ($search) {
                            $categoryQuery->whereHas('translations', function ($translationQuery) use ($search) {
                                $translationQuery->where('name', 'LIKE', "%$search%");
                            });
                        });
                });
            }


            $apiUserId = Auth::guard('api')->id();
            if ($apiUserId) {
                $query->with(['is_favorite' => function ($query) use ($apiUserId) {
                    $query->where('user_id', $apiUserId);
                }]);
            }

            $products = $query->paginate($perPage);

            if ($products->isEmpty()) {
                return $this->error((object) [], __('ms_lang.No results'));
            }

            return $this->success(new ProductCollection($products), __('ms_lang.Products'));
        } catch (\Throwable $e) {
            return $this->error((object) [], $e->getMessage(), 500);
        }
    }
    //-----------------------------------------------------------------------
    public function searchProducts(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $perPage = (int) $request->query('per_page', 10);
            $search = $request->query('param', '');

            if (empty($search)) {
                return $this->error((object) [], __('ms_lang.Search query is required'), 200);
            }
            // dd($search);
            $query = Product::withTranslation()
                ->with('category.translations')
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->where(function ($q) use ($search) {
                    $q->whereTranslationLike('name', "%$search%")
                        ->orWhere('sku', $search)
                        ->orWhereTranslationLike('description', "%$search%")
                        ->orWhereHas('category', function ($categoryQuery) use ($search) {
                            $categoryQuery->whereHas('translations', function ($translationQuery) use ($search) {
                                $translationQuery->where('name', 'LIKE', "%$search%");
                            });
                        });
                })
                ->orderBy('ord');

            $products = $query->paginate($perPage);

            if ($products->isEmpty()) {
                return $this->error((object) [], __('ms_lang.No results found for your search'));
            }

            return $this->success(new ProductCollection($products), __('ms_lang.Search Results'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }

    //-----------------------------------------------------------------------
    public function debugSearch(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $search = $request->query('param', '');

            // Test category search directly
            $categoryResults = \App\Models\Category::whereHas('translations', function ($query) use ($search) {
                $query->where('name', 'LIKE', "%$search%");
            })->with('translations')->get();

            // Test product search
            $productResults = Product::withTranslation()
                ->with('category.translations')
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->where(function ($q) use ($search) {
                    $q->whereTranslationLike('name', "%$search%")
                        ->orWhereTranslationLike('description', "%$search%")
                        ->orWhereHas('category', function ($categoryQuery) use ($search) {
                            $categoryQuery->whereHas('translations', function ($translationQuery) use ($search) {
                                $translationQuery->where('name', 'LIKE', "%$search%");
                            });
                        });
                })
                ->get();

            return response()->json([
                'search_term' => $search,
                'locale' => $locale,
                'category_results' => $categoryResults,
                'product_results' => $productResults,
                'category_count' => $categoryResults->count(),
                'product_count' => $productResults->count()
            ]);
        } catch (\Throwable $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    //-----------------------------------------------------------------------
    public function showProduct(Request $request, int $id)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $product = Product::withTranslation()
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->find($id);

            if (!$product) {
                return $this->error((object) [], __('ms_lang.Not Found'), 200);
            }

            return $this->success(new ProductResource($product), __('ms_lang.Product'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }

    //-----------------------------------------------------------------------
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'coupon_id' => ['nullable', 'integer', 'exists:coupons,id'],
                'discount_type' => ['nullable', 'in:value,rate'],
                'discount' => ['nullable', 'numeric', 'min:0'],
                'client_notes' => ['nullable', 'string'],
                'address' => ['required', 'string'],
                'payment_type' => ['required', 'string'],
                'items' => ['required', 'array', 'min:1'],
                'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
                'items.*.price' => ['required', 'numeric', 'min:0'],
                'items.*.amount' => ['required', 'integer', 'min:1'],
                'items.*.parent_id' => ['nullable', 'integer'],
            ]);

            $userId = Auth::guard('api')->user()->id ?? $request->user_id;

            if (!$userId) {
                return $this->error((object) [], __('ms_lang.Unauthenticated'), 200);
            }

            $items = $validated['items'];

            $priceBeforeDiscount = 0;
            foreach ($items as $item) {
                $priceBeforeDiscount += ((float) $item['price']) * ((int) $item['amount']);
            }

            $couponId = null;
            $discountType = $validated['discount_type'] ?? 'value';
            $discountValue = (float) ($validated['discount'] ?? 0);
            // dd($discountType);
            $calculatedDiscount = 0;
            // if ($discountType === 'value') {
            //     $calculatedDiscount = min($discountValue, $priceBeforeDiscount);
            // } elseif ($discountType === 'rate') {
            //     $calculatedDiscount = max(0, min(100, $discountValue)) * $priceBeforeDiscount / 100;
            // }
            if (!empty($validated['coupon_id'])) {
                $coupon = Coupon::find($validated['coupon_id']);

                if ($coupon) {
                    $couponValidation = $this->validateCoupon($coupon, $userId);

                    if ($couponValidation['valid']) {
                        $couponId = $coupon->id;

                        if ($coupon->type === 'fixed') {
                            $calculatedDiscount = min($coupon->value, $priceBeforeDiscount);
                            $discountType = 'value';
                        } elseif ($coupon->type === 'percentage') {
                            $calculatedDiscount = max(0, min(100, $coupon->value)) * $priceBeforeDiscount / 100;
                            $discountType = 'rate';
                        }

                        $coupon->increment('users_used');
                    } else {
                        return $this->error((object) [], $couponValidation['message'], 200);
                    }
                }
            } else {
                if ($discountType === 'fixed') {
                    $calculatedDiscount = min($discountValue, $priceBeforeDiscount);
                } elseif ($discountType === 'percentage') {
                    $calculatedDiscount = max(0, min(100, $discountValue)) * $priceBeforeDiscount / 100;
                }
            }

            $totalPrice = max(0, $priceBeforeDiscount - $calculatedDiscount);

            $createdOrder = DB::transaction(function () use ($validated, $userId, $priceBeforeDiscount, $discountType, $calculatedDiscount, $totalPrice, $items, $couponId) {
                $lastOrderNum = Order::orderByDesc('id')->value('order_num');
                $nextOrderNum = is_numeric($lastOrderNum) ? (string) (((int) $lastOrderNum) + 1) : '1';

                $order = Order::create([
                    // 'order_num' => $nextOrderNum,
                    'user_id' => $userId,
                    'coupon_id' => $couponId,
                    'price_before_discount' => $priceBeforeDiscount,
                    'discount_type' => $discountType,
                    'discount' => $calculatedDiscount,
                    'total_price' => $totalPrice,
                    'platform_money' => 0,
                    'provider_money' => 0,
                    'payment_stats' => 'not_paid',
                    'status' => 'pending',
                    'address'=>$validated['address'] ?? null,
                    'payment_type'=>$validated['payment_type'] ?? null,
                    'client_notes' => $validated['client_notes'] ?? null,
                ]);

                foreach ($items as $item) {
                    $lineTotal = ((float) $item['price']) * ((int) $item['amount']);
                    OrderDetail::create([
                        'order_id' => $order->id,
                        'parent_id' => $item['parent_id'] ?? null,
                        'product_id' => $item['product_id'],
                        'price' => $item['price'],
                        'amount' => $item['amount'],
                        'total_price' => $lineTotal,
                        'status' => 'pending',
                    ]);
                }

                return $order->load(['orderDetails.product']);
            });

            return $this->success($createdOrder, __('ms_lang.Order created successfully'));
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return $this->error($ve->errors(), __('ms_lang.Validation Failed'), 200);
        } catch (\Throwable $e) {
            return $this->error((object) [], $e, 500);
        }
    }

    private function validateCoupon($coupon, $userId)
    {
        if (!$coupon->is_active || $coupon->deleted_at) {
            return [
                'valid' => false,
                'message' => __('ms_lang.Coupon is no longer active')
            ];
        }

        if ($coupon->expiry_date && Carbon::now()->gt(Carbon::parse($coupon->expiry_date))) {
            return [
                'valid' => false,
                'message' => __('ms_lang.Coupon has expired')
            ];
        }

        if ($coupon->max_users > 0 && $coupon->users_used >= $coupon->max_users) {
            return [
                'valid' => false,
                'message' => __('ms_lang.Coupon usage limit reached')
            ];
        }

        // $userCouponUsage = Order::where('user_id', $userId)
        //     ->where('coupon_id', $coupon->id)
        //     ->count();
        //
        // if ($userCouponUsage) {
        //     return [
        //         'valid' => false,
        //         'message' => __('ms_lang.You have already used this coupon')
        //     ];
        // }

        return ['valid' => true];
    }

    //-----------------------------------------------------------------------
    public function save_order(Request $request)
    {
        return $this->store($request);
    }
    //-----------------------------------------------------------------------
    public function getSales(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $perPage = (int) $request->query('per_page', 10);

            $query = Sale::withTranslation()
                ->with(['products.translations', 'products.media'])
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->orderBy('ord');


            if ($request->filled('search')) {
                $search = $request->query('search');
                $query->whereTranslationLike('name', "%$search%");
            }

            $sales = $query->paginate($perPage);
            // dd($sales);
            if ($sales->isEmpty()) {
                return $this->error((object) [], __('ms_lang.No results'));
            }

            return $this->success(new SaleCollection($sales), __('ms_lang.Sales'));
        } catch (\Throwable $e) {
            // dd($e);
            return $this->error($e, __('ms_lang.Unable to fetch data'), 200);
        }
    }
    //-----------------------------------------------------------------------
    public function showSale(Request $request, int $id)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $sale = Sale::withTranslation()
                ->with(['products.translations', 'products.media'])
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->find($id);

            if (!$sale) {
                return $this->error((object) [], __('ms_lang.Not Found'), 200);
            }

            return $this->success(new SaleResource($sale), __('ms_lang.Sale'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }

    //-----------------------------------------------------------------------
    public function filterProducts(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $perPage = (int) $request->query('per_page', 10);

            $query = Product::withTranslation()
                ->with('category.translations')
                ->where('is_active', 1)
                ->whereNull('deleted_at');


            if ($request->filled('category_id')) {
                $categoryId = $request->integer('category_id');
                $query->where('category_id', $categoryId);
            }

            if ($request->filled('category_ids')) {
                $categoryIds = is_array($request->input('category_ids'))
                    ? $request->input('category_ids')
                    : explode(',', $request->input('category_ids'));
                $query->whereIn('category_id', array_map('intval', $categoryIds));
            }


            if ($request->filled('min_price')) {
                $minPrice = (float) $request->query('min_price');
                $query->where(function ($q) use ($minPrice) {
                    $q->where('price', '>=', $minPrice)
                        ->orWhere('selling_price', '>=', $minPrice)
                        ->orWhere('sale_price', '>=', $minPrice);
                });
            }

            if ($request->filled('max_price')) {
                $maxPrice = (float) $request->query('max_price');
                $query->where(function ($q) use ($maxPrice) {
                    $q->where('price', '<=', $maxPrice)
                        ->orWhere('selling_price', '<=', $maxPrice)
                        ->orWhere('sale_price', '<=', $maxPrice);
                });
            }


            if ($request->filled('price_field')) {
                $priceField = $request->query('price_field');
                $allowedFields = ['price', 'selling_price', 'sale_price'];

                if (in_array($priceField, $allowedFields)) {
                    if ($request->filled('min_price')) {
                        $query->where($priceField, '>=', (float) $request->query('min_price'));
                    }
                    if ($request->filled('max_price')) {
                        $query->where($priceField, '<=', (float) $request->query('max_price'));
                    }
                }
            }


            if ($request->filled('search')) {
                $search = $request->query('search');
                $query->where(function ($q) use ($search) {
                    $q->whereTranslationLike('name', "%$search%")
                        ->orWhereTranslationLike('description', "%$search%")
                        ->orWhereHas('category', function ($categoryQuery) use ($search) {
                            $categoryQuery->whereHas('translations', function ($translationQuery) use ($search) {
                                $translationQuery->where('name', 'LIKE', "%$search%");
                            });
                        });
                });
            }


            if ($request->filled('sort_price')) {
                $sortDirection = strtolower($request->query('sort_price')) === 'desc' ? 'desc' : 'asc';
                $query->orderBy('price', $sortDirection);
            } else {
                $query->orderBy('ord');
            }

            $products = $query->paginate($perPage);

            if ($products->isEmpty()) {
                return $this->error((object) [], __('ms_lang.No results found for the applied filters'));
            }

            return $this->success(new ProductCollection($products), __('ms_lang.Filtered Products'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }

    //-----------------------------------------------------------------------
    public function addFavorite(Request $request)
    {
        try {
            $validated = $request->validate([
                'product_id' => ['required', 'integer', 'exists:products,id'],
            ]);

            $userId = Auth::guard('api')->user()->id;

            if (!$userId) {
                return $this->error((object) [], __('ms_lang.Unauthenticated'), 200);
            }

            // Check if product is already favorited
            $existingFavorite = Favorite::where('user_id', $userId)
                ->where('product_id', $validated['product_id'])
                ->first();

            if ($existingFavorite) {
                return $this->error((object) [], __('ms_lang.Product already in favorites'), 200);
            }

            // Check if product is active
            $product = Product::where('id', $validated['product_id'])
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->first();

            if (!$product) {
                return $this->error((object) [], __('ms_lang.Product not found or inactive'), 200);
            }

            $favorite = Favorite::create([
                'user_id' => $userId,
                'product_id' => $validated['product_id'],
            ]);

            return $this->success($favorite, __('ms_lang.Product added to favorites successfully'));
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return $this->error($ve->errors(), __('ms_lang.Validation Failed'), 200);
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to add to favorites'), 500);
        }
    }

    //-----------------------------------------------------------------------
    public function removeFavorite(Request $request)
    {
        try {
            $validated = $request->validate([
                'product_id' => ['required', 'integer', 'exists:products,id'],
            ]);

            $userId = Auth::guard('api')->user()->id;

            if (!$userId) {
                return $this->error((object) [], __('ms_lang.Unauthenticated'), 200);
            }

            $favorite = Favorite::where('user_id', $userId)
                ->where('product_id', $validated['product_id'])
                ->first();

            if (!$favorite) {
                return $this->error((object) [], __('ms_lang.Product not in favorites'), 200);
            }

            $favorite->delete();

            return $this->success((object) [], __('ms_lang.Product removed from favorites successfully'));
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return $this->error($ve->errors(), __('ms_lang.Validation Failed'), 200);
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to remove from favorites'), 500);
        }
    }

    //-----------------------------------------------------------------------
    public function getFavorites(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $userId = Auth::guard('api')->user()->id;

            if (!$userId) {
                return $this->error((object) [], __('ms_lang.Unauthenticated'), 200);
            }

            $perPage = (int) $request->query('per_page', 10);

            // Get favorite product IDs first
            $favoriteIds = Favorite::where('user_id', $userId)
                ->pluck('product_id')
                ->toArray();

            if (empty($favoriteIds)) {
                return $this->error((object) [], __('ms_lang.No favorites found'));
            }

            // Get products with pagination
            $products = Product::withTranslation()
                ->with('category.translations')
                ->whereIn('id', $favoriteIds)
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->orderByRaw('FIELD(id, ' . implode(',', $favoriteIds) . ')')
                ->paginate($perPage);

            if ($products->isEmpty()) {
                return $this->error((object) [], __('ms_lang.No favorites found'));
            }

            return $this->success(new ProductCollection($products), __('ms_lang.Favorite Products'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch favorites'), 500);
        }
    }

    //-----------------------------------------------------------------------
    public function toggleFavorite(Request $request)
    {
        try {
            $validated = $request->validate([
                'product_id' => ['required', 'integer', 'exists:products,id'],
            ]);

            $userId = Auth::guard('api')->user()->id;

            if (!$userId) {
                return $this->error((object) [], __('ms_lang.Unauthenticated'), 200);
            }


            $product = Product::where('id', $validated['product_id'])
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->first();

            if (!$product) {
                return $this->error((object) [], __('ms_lang.Product not found or inactive'), 200);
            }

            $existingFavorite = Favorite::where('user_id', $userId)
                ->where('product_id', $validated['product_id'])
                ->first();

            if ($existingFavorite) {
                $existingFavorite->delete();
                $message = __('ms_lang.Product removed from favorites');
                $is_favorite = false;
            } else {
                Favorite::create([
                    'user_id' => $userId,
                    'product_id' => $validated['product_id'],
                ]);
                $message = __('ms_lang.Product added to favorites');
                $is_favorite = true;
            }

            return $this->success([
                'is_favorite' => $is_favorite,
                'product_id' => $validated['product_id']
            ], $message);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return $this->error($ve->errors(), __('ms_lang.Validation Failed'), 200);
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to toggle favorite'), 500);
        }
    }
    //-----------------------------------------------------------------------
    public function getWeeklyDiscount(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $weekly = WeeklyDiscount::with(['items.product.translations', 'items.product.media'])
                ->active()
                ->orderByDesc('id')
                ->first();

            if (!$weekly) {
                return $this->error((object) [], __('ms_lang.No results'));
            }

            $products = $weekly->items->pluck('product')->filter()->values();

            return $this->success([
                'weekly_discount' => [
                    'id' => $weekly->id,
                    'status' => (bool) $weekly->status,
                    'start_date' => $weekly->start_date,
                    'end_date' => $weekly->end_date,
                ],
                'products' => ProductResource::collection($products),
            ], __('ms_lang.Success'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }
    //-----------------------------------------------------------------------
    public function getWeeklyDiscountProducts(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $perPage = (int) $request->query('per_page', 8);

            $itemsQuery = WeeklyDiscountItems::with(['product.translations', 'product.media', 'weeklyDiscount'])
                ->active()
                ->whereHas('product', function ($q) {
                    $q->where('is_active', 1)->whereNull('deleted_at');
                })
                ->orderByDesc('id');

            $items = $itemsQuery->paginate($perPage);

            if ($items->isEmpty()) {
                return $this->error((object) [], __('ms_lang.No results'));
            }

            // Map to products and attach discount on the fly
            $products = $items->getCollection()->map(function ($item) {
                $product = $item->product;
                if ($product) {
                    // Attach runtime attribute for resource
                    $product->setAttribute('active_discount', (object) ['discount' => $item->discount]);
                }
                return $product;
            })->filter()->values();

            // Replace the paginator collection with products for consistent meta
            $items->setCollection($products);

            return $this->success(new ProductCollection($items), __('ms_lang.Products'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }
    //-----------------------------------------------------------------------
    public function searchAndFilterProducts(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $perPage = (int) $request->query('per_page', 10);

            $query = Product::withTranslation()
                ->with('category.translations')
                ->where('is_active', 1)
                ->whereNull('deleted_at');
          //  dd($request->filled('search') ,$request->filled('param'));
            if ($request->filled('search') || $request->filled('param')) {
                $search = $request->query('search') ?: $request->query('param');
                $query->where(function ($q) use ($search) {
                    $q->whereTranslationLike('name', "%$search%")
                        ->orWhereTranslationLike('description', "%$search%")
                        ->orWhereHas('category', function ($categoryQuery) use ($search) {
                            $categoryQuery->whereHas('translations', function ($translationQuery) use ($search) {
                                $translationQuery->where('name', 'LIKE', "%$search%");
                            });
                        });
                });
            }


            if ($request->filled('category_id')) {
                $categoryId = $request->integer('category_id');
                $query->where('category_id', $categoryId);
            }

            if ($request->filled('category_ids')) {
                $categoryIds = is_array($request->input('category_ids'))
                    ? $request->input('category_ids')
                    : explode(',', $request->input('category_ids'));
                $query->whereIn('category_id', array_map('intval', $categoryIds));
            }


            if ($request->filled('min_price')) {
                $minPrice = (float) $request->query('min_price');
                $query->where(function ($q) use ($minPrice) {
                    $q->where('price', '>=', $minPrice)
                        ->orWhere('selling_price', '>=', $minPrice)
                        ->orWhere('sale_price', '>=', $minPrice);
                });
            }

            if ($request->filled('max_price')) {
                $maxPrice = (float) $request->query('max_price');
                $query->where(function ($q) use ($maxPrice) {
                    $q->where('price', '<=', $maxPrice)
                        ->orWhere('selling_price', '<=', $maxPrice)
                        ->orWhere('sale_price', '<=', $maxPrice);
                });
            }


            if ($request->filled('price_field')) {
                $priceField = $request->query('price_field');
                $allowedFields = ['price', 'selling_price', 'sale_price'];

                if (in_array($priceField, $allowedFields)) {
                    if ($request->filled('min_price')) {
                        $query->where($priceField, '>=', (float) $request->query('min_price'));
                    }
                    if ($request->filled('max_price')) {
                        $query->where($priceField, '<=', (float) $request->query('max_price'));
                    }
                }
            }


            // Sorting functionality
            if ($request->filled('sort_by')) {
                $sortBy = $request->query('sort_by');
                $sortDirection = strtolower($request->query('sort_direction', 'asc'));

                // Validate sort direction
                $sortDirection = in_array($sortDirection, ['asc', 'desc']) ? $sortDirection : 'asc';

                $allowedSortFields = ['price', 'selling_price', 'sale_price', 'name', 'created_at', 'updated_at', 'id'];

                if (in_array($sortBy, $allowedSortFields)) {
                    if (in_array($sortBy, ['price', 'selling_price', 'sale_price'])) {
                        $query->orderBy($sortBy, $sortDirection);
                    } elseif ($sortBy === 'name') {
                        $query->orderByTranslation('name', $sortDirection);
                    } else {
                        $query->orderBy($sortBy, $sortDirection);
                    }
                } else {
                    $query->orderBy('id');
                }
            } elseif ($request->filled('sort_price')) {
                // Backward compatibility for sort_price parameter
                $sortDirection = strtolower($request->query('sort_price'));
                $sortDirection = in_array($sortDirection, ['asc', 'desc']) ? $sortDirection : 'asc';
                $query->orderBy('price', $sortDirection);
            } else {
                $query->orderBy('id');
            }

            // Add favorites for authenticated users
            $apiUserId = Auth::guard('api')->id();
            if ($apiUserId) {
                $query->with(['is_favorite' => function ($query) use ($apiUserId) {
                    $query->where('user_id', $apiUserId);
                }]);
            }

            $products = $query->paginate($perPage);

            if ($products->isEmpty()) {
                $message = $request->filled('search') || $request->filled('param')
                    ? __('ms_lang.No results found for your search')
                    : __('ms_lang.No results found for the applied filters');
                return $this->error((object) [], $message);
            }

            $message = $request->filled('search') || $request->filled('param')
                ? __('ms_lang.Search Results')
                : __('ms_lang.Filtered Products');

            return $this->success(new ProductCollection($products), $message);
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }

    //-----------------------------------------------------------------------
    public function getSliders(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $sliders = Advertising::withTranslation()
                ->where('type', 1)
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->orderBy('ord')
                ->get();

            if ($sliders->isEmpty()) {
                return $this->error((object) [], __('ms_lang.No results'));
            }

            $data = $sliders->map(function ($ad) {
                return [
                    'id' => $ad->id,
                    'name' => (string) ($ad->translation->name ?? ''),
                    'details' => (string) ($ad->translation->details ?? ''),
                    'url' => $ad->url_l ?? null,
                    'image' => $ad->getFirstMediaUrl('silders') ?: null,
                ];
            });

            return $this->success($data, __('ms_lang.Sliders'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }
    //-----------------------------------------------------------------------
}
