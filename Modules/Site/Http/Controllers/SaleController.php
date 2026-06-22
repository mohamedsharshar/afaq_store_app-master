<?php

namespace Modules\Site\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::active()
                    ->with(['activeProducts' => function($query) {
                        $query->with(['media', 'translation', 'category'])
                                ->where('is_active', true)
                                ->orderBy('created_at', 'desc');
                    }])
                    ->withCount(['activeProducts'])
                    ->orderBy('ord')
                    ->get();

        return view('site::pages.sales.index', compact('sales'));
    }

    public function products($id)
    {
        $sale = Sale::active()
                    ->with(['activeProducts' => function($query) {
                        $query->with(['media', 'translation', 'category'])
                                ->where('is_active', true);
                    }])
                    ->findOrFail($id);

        $products = $sale->activeProducts()->paginate(12);

        return view('site::pages.sales.products', compact('sale', 'products'));
    }
}
