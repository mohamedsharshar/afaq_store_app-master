<?php

namespace Modules\Admin\Filament\Resources;

use App\Models\Category;
use Modules\Admin\Filament\Resources\ProductResource\Pages;
use Modules\Admin\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use CactusGalaxy\FilamentAstrotomic\Forms\Components\TranslatableTabs;
use CactusGalaxy\FilamentAstrotomic\Resources\Concerns\ResourceTranslatable;
use CactusGalaxy\FilamentAstrotomic\TranslatableTab;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\App;

class ProductResource extends Resource
{
    use ResourceTranslatable;
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-s-cube';
    protected static ?int $navigationSort = 3;

    public static function getModelLabel(): string
    {
        return __('ms_lang.Products');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.Products');
    }


    public static function getNavigationLabel(): string
    {
        return __('ms_lang.Products');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TranslatableTabs::make()
                    ->localeTabSchema(fn(TranslatableTab $tab) => [
                        Forms\Components\TextInput::make('ord')
                            ->label(__('ms_lang.order'))
                            ->required()
                            ->numeric()
                            ->default(Product::max('ord') + 1)
                            ->label(__('ms_lang.Ord')),
                        TextInput::make('type')
                            ->required()
                            ->label(__('ms_lang.Type')),
                        Forms\Components\Select::make('category_id')
                            ->label(__('ms_lang.Category'))
                            ->relationship('category', 'name')
                            ->options(Category::where('is_active', 1)->whereNotNull('parent_id')->get()->pluck('translation.name', 'id'))
                            ->default(null)
                            ->required()
                            ->label(__('ms_lang.Category')),
                        Forms\Components\TextInput::make('name')
                            ->maxLength(125)
                            ->default(null)
                            ->required($tab->isMainLocale())
                            ->label(__('ms_lang.Name')),
                        Forms\Components\Textarea::make('description')
                            ->default(null)
                            ->required($tab->isMainLocale())
                            ->label(__('ms_lang.Description')),
                        SpatieMediaLibraryFileUpload::make('product_image')
                            ->label(__('ms_lang.images'))
                            ->image()
                            ->collection('product_image')
                            ->label(__('ms_lang.Product image')),
                        Forms\Components\Toggle::make('is_active')
                            ->label(__('ms_lang.is_active'))
                            ->required()
                            ->default(true),

                        Forms\Components\TextInput::make('barcode')
                            ->label(__('ms_lang.barcode'))
                            ->maxLength(255)
                            ->integer()
                            ->default(null)
                            ->label(__('ms_lang.Barcode')),
                        Forms\Components\TextInput::make('sku')
                            ->label(__('ms_lang.SKU'))
                            ->integer()
                            ->maxLength(255)
                            ->default(null),
                        Forms\Components\TextInput::make('brand')
                            ->label(__('ms_lang.brand'))
                            ->maxLength(255)
                            ->default(null)
                            ->label(__('ms_lang.Brand')),
                        Forms\Components\TextInput::make('unit')
                            ->label(__('ms_lang.unit'))
                            ->maxLength(255)
                            ->default(null)
                            ->label(__('ms_lang.Unit')),
                        Forms\Components\TextInput::make('selling_price')
                            ->required()
                            ->numeric()

                            ->step(0.01)
                            ->label(__('ms_lang.Selling Price')),
                        Forms\Components\TextInput::make('sale_price')
                            ->default(null)
                            ->step(0.01)
                            ->numeric()
                            ->label(__('ms_lang.Sale Price')),
                        Forms\Components\TextInput::make('stock_quantity')
                            ->default(null)
                            ->label(__('ms_lang.Stock Quantity')),
                        Forms\Components\DatePicker::make('expiry_date')
                            ->label(__('ms_lang.Expiry Date'))
                            ->columnSpanFull(),
                        SpatieMediaLibraryFileUpload::make('product_images')
                            ->label(__('ms_lang.images'))
                            ->image()
                            ->columnSpanFull()
                            ->multiple()
                            ->collection('product_images')
                            ->label(__('ms_lang.Product Images')),
                        Forms\Components\Toggle::make('is_active')
                            ->label(__('ms_lang.is_active'))
                            ->required()
                            ->default(true),
                    ])
                    ->activeTab(array_search(App::getLocale(), config('translatable.locales')) + 1)
                    ->columnSpanFull()
                    ->columns(2),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('translation.name')
                    ->searchable()
                    ->label(__('ms_lang.Name')),

                Tables\Columns\TextColumn::make('barcode')
                    ->searchable()
                    ->label(__('ms_lang.Barcode')),

                Tables\Columns\TextColumn::make('selling_price')
                    ->sortable()
                    ->label(__('ms_lang.Selling Price'))
                    ->formatStateUsing(fn($state) => $state ?? '0.00'), // أو العملة المناسبة

                Tables\Columns\TextColumn::make('sale_price')
                    ->sortable()
                    ->label(__('ms_lang.Sale Price'))
                    ->formatStateUsing(function ($state, $record) {
                        $discount = get_product_discount($record->id);
                        //dd($discount, $record->selling_price);

                        if ($discount > 0) {
                            $discountedPrice = $record->selling_price - ($record->selling_price * ($discount / 100));
                            return number_format($discountedPrice, 2);
                        }

                        return $record->selling_price ? number_format($record->selling_price, 2) : '0.00';
                    }),

                // الخصم والسعر القطاعي
                Tables\Columns\TextColumn::make('retail_sale_percentage')
                    ->label(__('ms_lang.Retail Sale Percentage'))
                    ->formatStateUsing(fn($state) => $state ?? '0.00')
                    ->suffix('%'),

                Tables\Columns\TextColumn::make('retail_sale_price')
                    ->formatStateUsing(fn($state) => number_format($state ?? 0, 2))
                    ->label(__('ms_lang.Retail Sale Price')),

                // الخصم والسعر نصف الجملي
                Tables\Columns\TextColumn::make('semi_whole_sale_percentage')
                    ->label(__('ms_lang.Semi Whole Sale Percentage'))
                    ->formatStateUsing(fn($state) => $state ?? '0.00')
                    ->suffix('%'),

                Tables\Columns\TextColumn::make('semi_whole_sale_price')
                    ->label(__('ms_lang.Semi Whole Sale Price'))
                    ->formatStateUsing(fn($state) => $state ?? '0.00'),

                // الخصم والسعر الجملي
                Tables\Columns\TextColumn::make('whole_sale_discount')
                    ->label(__('ms_lang.Whole Sale Discount'))
                    ->formatStateUsing(fn($state) => $state ?? '0.00')
                    ->suffix('%'),

                Tables\Columns\TextColumn::make('whole_sale_price')
                    ->label(__('ms_lang.Whole Sale Price'))
                    ->formatStateUsing(fn($state) => $state ?? '0.00'),

                // خصم وسعر جملة الجملي
                Tables\Columns\TextColumn::make('bulk_whole_sale_discount')
                    ->label(__('ms_lang.Bulk Whole Sale Discount'))
                    ->formatStateUsing(fn($state) => $state ?? '0.00')
                    ->suffix('%'),

                Tables\Columns\TextColumn::make('bulk_whole_sale_price')
                    ->label(__('ms_lang.Bulk Whole Sale Price'))
                    ->formatStateUsing(fn($state) => $state ?? '0.00'),

                // الشركة المنتجة والمادة الفعالة
                Tables\Columns\TextColumn::make('manufacturer.name') // افترضت وجود علاقة
                    ->label(__('ms_lang.Manufacturer'))
                    ->searchable(),

                Tables\Columns\TextColumn::make('active_ingredient')
                    ->label(__('ms_lang.Active Ingredient'))
                    ->searchable(),

                // مجموعة الصنف وموقع الصنف
                Tables\Columns\TextColumn::make('category.translation.name') // افترضت وجود علاقة
                    ->label(__('ms_lang.Category'))
                    ->searchable(),

                Tables\Columns\TextColumn::make('location.name') // افترضت وجود علاقة
                    ->label(__('ms_lang.Location'))
                    ->searchable(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label(__('ms_lang.is_active')),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }
    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'view' => Pages\ViewProduct::route('/{record}'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
