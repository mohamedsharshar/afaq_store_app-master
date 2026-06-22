<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\SaleResource;
use App\Http\Resources\SaleCollection;
use App\Models\Sale;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    use ApiResponse;

    public function getSales(Request $request)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $perPage = (int) $request->query('per_page', 10);

            $query = Sale::withTranslation()
                ->where('is_active', 1)
                ->whereNull('deleted_at')
                ->orderBy('ord');

            if ($request->filled('search')) {
                $search = $request->query('search');
                $query->whereTranslationLike('name', "%$search%");
            }

            $sales = $query->paginate($perPage);

            if ($sales->isEmpty()) {
                return $this->error((object) [], __('ms_lang.No results'));
            }

            return $this->success(new SaleCollection($sales), __('ms_lang.Sales'));
        } catch (\Throwable $e) {
            return $this->error((object) [], __('ms_lang.Unable to fetch data'), 500);
        }
    }

    public function showSale(Request $request, int $id)
    {
        try {
            $requestedLocale = strtolower((string) $request->header('lang'));
            $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');
            app()->setLocale($locale);

            $sale = Sale::withTranslation()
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
}
