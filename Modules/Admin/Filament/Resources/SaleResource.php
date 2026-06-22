<?php

namespace Modules\Admin\Filament\Resources;

use App\Models\Product;
use Filament\Forms\Components\Repeater;
use Modules\Admin\Filament\Resources\SaleResource\Pages;
use Modules\Admin\Filament\Resources\SaleResource\RelationManagers;
use App\Models\Sale;
use CactusGalaxy\FilamentAstrotomic\Forms\Components\TranslatableTabs;
use CactusGalaxy\FilamentAstrotomic\Resources\Concerns\ResourceTranslatable;
use CactusGalaxy\FilamentAstrotomic\TranslatableTab;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\App;

class SaleResource extends Resource
{
    use ResourceTranslatable;
    protected static ?string $model = Sale::class;

    protected static ?string $navigationIcon = 'heroicon-s-currency-dollar';
    protected static ?int $navigationSort = 6;
 protected static ?string $navigationGroup = 'العروض و الخصومات';
    public static function getModelLabel(): string
    {
        return __('ms_lang.Sales');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.Sales');
    }


    public static function getNavigationLabel(): string
    {
        return __('ms_lang.Sales');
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
                            ->label(__('ms_lang.Ord'))
                            ->default(Sale::max('ord') + 1),
                        Forms\Components\TextInput::make($tab->makeName('name'))
                            ->label(__('ms_lang.name'))
                            ->maxLength(125)
                            ->default(null)
                            ->required($tab->isMainLocale())
                            ->label(__('ms_lang.Name')),

                        Forms\Components\TextInput::make('price')
                            ->label(__('ms_lang.Price'))
                            ->required()
                            ->numeric()
                            ->label(__('ms_lang.Price'))
                            ->default(null)
                            ->step(0.01),
                        Forms\Components\Textarea::make('details')
                            ->required($tab->isMainLocale())
                            ->maxLength(1000)
                            ->label(__('ms_lang.Details'))
                            ->default(null),
                        Forms\Components\DatePicker::make('ends_at')
                            ->label(__('ms_lang.Ends At')),
                        Forms\Components\TextInput::make('user_added')
                            ->maxLength(255)
                            ->label(__('ms_lang.User Added'))
                            ->default(null)
                            ->default(null),
                      
                        SpatieMediaLibraryFileUpload::make('sale_images')
                            ->image()
                            ->label(__('ms_lang.Sale Images'))
                            ->columnSpanFull(),
                        Forms\Components\Select::make('products')
                            ->relationship('products')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->options(
                                Product::where('is_active', 1)->get()->pluck('name', 'id')
                            )
                            ->label(__('ms_lang.Products'))
                            ->columnSpanFull(),
                        Forms\Components\Toggle::make('is_active')
                            ->required()
                            ->label(__('ms_lang.is_active'))
                            ->default(true),
                    ])
                    ->makeNameUsing(fn(string $name, string $locale) => "{$name}:{$locale}")
                    ->columnSpanFull()
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('img')
                    ->label(__('ms_lang.Image'))
                    ->circular()
                    ->size(50)
                    ->defaultImageUrl(url('/flags/logo.jpg')),
                Tables\Columns\TextColumn::make('name')
                    ->label(__('ms_lang.Name'))
                    ->searchable()
                    ->sortable()
                    ->limit(30),
                Tables\Columns\TextColumn::make('price')
                    ->label(__('ms_lang.Price'))
                
                    ->sortable(),
                Tables\Columns\TextColumn::make('products_count')
                    ->label(__('ms_lang.Products Count'))
                    ->counts('products')
                    ->sortable(),
                Tables\Columns\TextColumn::make('ord')
                    ->label(__('ms_lang.Order'))
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('ends_at')
                    ->label(__('ms_lang.Ends At'))
                    ->date()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('added_by.name')
                    ->label(__('ms_lang.Added By'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label(__('ms_lang.Active'))
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('ms_lang.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label(__('ms_lang.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('deleted_at')
                    ->label(__('ms_lang.deleted_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListSales::route('/'),
            'create' => Pages\CreateSale::route('/create'),
            'view' => Pages\ViewSale::route('/{record}'),
            'edit' => Pages\EditSale::route('/{record}/edit'),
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
