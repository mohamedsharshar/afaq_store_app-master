<?php

namespace Modules\Site\Livewire\Site\Components;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class ProductFilters extends Component
{
    use WithPagination;

    public $category = '';
    public $in_stock = false;
    public $on_sale = false;
    public $medicine = false;
    public $search = '';
    public $brand = '';
    public $sort = '';
    public $per_page = 12;
    public $view_mode = 'grid';

    protected $queryString = [
        'category' => ['except' => ''],
        'in_stock' => ['except' => false],
        'on_sale' => ['except' => false],
        'medicine' => ['except' => false],
        'search' => ['except' => ''],
        'brand' => ['except' => ''],
        'sort' => ['except' => ''],
        'per_page' => ['except' => 12],
    ];

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->fill(request()->only([
            'min_price', 'max_price', 'category', 'in_stock',
            'on_sale', 'medicine', 'search', 'brand', 'sort', 'per_page'
        ]));
    }

    public function setViewMode($mode)
    {
        $this->view_mode = $mode;
    }

    public function setCategory($categoryId)
    {
        $this->category = $categoryId;
        // $this->resetPage();
    }

    public function updated($property)
    {
        if (!in_array($property, ['view_mode'])) {
            $this->resetPage();
        }
        $this->dispatch('filtersUpdated');
    }

    public function applyFilters()
    {
        // $this->resetPage();
        $this->dispatch('filtersApplied');
    }

    public function resetFilters()
    {
        $this->reset([ 'category', 'in_stock',
            'on_sale', 'medicine', 'search', 'brand', 'sort'
        ]);
        // $this->resetPage();
        $this->dispatch('filtersReset');
    }

    public function render()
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

        $this->applyProductFilters($query);
        $this->applyProductSorting($query);

        $products = $query->paginate($this->per_page);

        $categories = Category::withTranslation()
            ->where('is_active', 1)
            ->whereNull('deleted_at')
            ->whereNull('parent_id')
            ->withCount('products')
            ->with(['sub_categories' => function ($query) {
                $query->withTranslation()
                    ->where('is_active', 1)
                    ->whereNull('deleted_at')
                    ->withCount('products')
                    ->orderBy('ord');
            }])
            ->orderBy('ord')
            ->get()
            ->map(function ($category) {
                $category->total_products_count = $this->getCategoryProductsCount($category->id);
                return $category;
            });

        $top_rated_products = Product::with([
                'translation' => function ($query) {
                    $query->where('locale', app()->getLocale());
                },
                'media'
            ])
            ->where('is_active', 1)
            ->orderBy('views', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->take(3)
            ->get();

        $priceRange = Product::where('is_active', 1)
            ->selectRaw('MIN(COALESCE(sale_price, selling_price, price)) as min_price')
            ->selectRaw('MAX(COALESCE(sale_price, selling_price, price)) as max_price')
            ->first();

        return view('site::livewire.site.components.product-filters', compact(
            'products', 'categories', 'top_rated_products', 'priceRange'
        ));
    }

    private function getCategoryProductsCount($categoryId)
    {
        $categoryIds = $this->getCategoryIdsRecursive($categoryId);

        return Product::whereIn('category_id', $categoryIds)
            ->where('is_active', 1)
            ->count();
    }

    private function getCategoryIdsRecursive($categoryId)
    {
        $categoryId = (int) $categoryId;

        if (empty($categoryId)) {
            return [];
        }

        $categoryIds = [$categoryId];

        $subCategories = Category::where('parent_id', $categoryId)
            ->where('is_active', 1)
            ->whereNull('deleted_at')
            ->pluck('id')
            ->toArray();

        foreach ($subCategories as $subCategoryId) {
            $categoryIds = array_merge(
                $categoryIds,
                $this->getCategoryIdsRecursive($subCategoryId)
            );
        }

        return $categoryIds;
    }

    private function applyProductFilters($query)
    {
        if ($this->category !== '' && $this->category !== null) {
            // $query->where('category_id', $this->category);

            $categoryIds = $this->getCategoryIdsRecursive($this->category);
            $query->whereIn('category_id', $categoryIds);
        }

        if ($this->in_stock) {
            $query->where('stock_quantity', '>', 0);
        }

        if ($this->on_sale) {
            $query->whereNotNull('sale_price')
                ->whereColumn('sale_price', '<', 'selling_price');
        }

        if ($this->medicine) {
            $query->where('medicine', 1);
        }

        if ($this->search !== '' && $this->search !== null) {
            $searchTerm = '%' . $this->search . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->whereHas('translation', function ($translationQuery) use ($searchTerm) {
                    $translationQuery->where('name', 'like', $searchTerm)
                                    ->orWhere('description', 'like', $searchTerm);
                })
                ->orWhere('sku', 'like', $searchTerm)
                ->orWhere('code', 'like', $searchTerm)
                ->orWhere('brand', 'like', $searchTerm);
            });
        }

        if ($this->brand !== '' && $this->brand !== null) {
            $query->where('brand', $this->brand);
        }
    }

    private function applyProductSorting($query)
    {
        // dd($this->sort);
        switch ($this->sort) {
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
}
