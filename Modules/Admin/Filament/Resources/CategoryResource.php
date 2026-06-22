<?php

namespace Modules\Admin\Filament\Resources;

use Modules\Admin\Filament\Resources\CategoryResource\Pages;
use Modules\Admin\Filament\Resources\CategoryResource\RelationManagers;
use App\Models\Category;
use CactusGalaxy\FilamentAstrotomic\Forms\Components\TranslatableTabs;
use CactusGalaxy\FilamentAstrotomic\Resources\Concerns\ResourceTranslatable;
use CactusGalaxy\FilamentAstrotomic\TranslatableTab;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\App;

class CategoryResource extends Resource
{
    use ResourceTranslatable;
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-s-folder-open';
    protected static ?int $navigationSort = 2;
    public static function getModelLabel(): string
    {
        return __('ms_lang.Categories');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.Categories');
    }


    public static function getNavigationLabel(): string
    {
        return __('ms_lang.Categories');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('ms_lang.general_info'))
                    ->schema([
                        TextInput::make('ord')
                            ->required()
                            ->numeric()
                            ->default(Category::max('ord') + 1)
                            ->label(__('ms_lang.ord')),

                        Select::make('parent_id')
                            ->relationship('parent_category', 'name')
                            ->label(__('ms_lang.Parent Category'))
                            ->options(function () {
                                return Category::where('is_active', 1)
                                    ->whereNull('parent_id')
                                    ->with('translations')
                                    ->get()
                                    ->pluck('name', 'id');
                            })
                            ->nullable()
                            ->searchable()
                            ->preload(),

                        Forms\Components\SpatieMediaLibraryFileUpload::make('img')
                            ->label(__('ms_lang.Logo'))
                            ->collection('categories')
                            ->conversion('thumb')
                            ->nullable()
                            ->columnSpanFull(),

                        Toggle::make('is_active')
                            ->label(__('ms_lang.is_active'))
                            ->required()
                            ->default(true),
                    ])
                    ->columns(2),

                TranslatableTabs::make()
                    ->localeTabSchema(fn(TranslatableTab $tab) => [
                        TextInput::make($tab->makeName('name'))
                            ->label(__('ms_lang.Name'))
                            ->maxLength(125)
                            ->required($tab->isMainLocale()),

                        Textarea::make($tab->makeName('details'))
                            ->label(__('ms_lang.Details'))
                            ->nullable()
                            ->columnSpanFull(),
                    ])
                    ->makeNameUsing(fn(string $name, string $locale) => "{$name}:{$locale}")
                    ->columnSpanFull()
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // ImageColumn::make('img')
                //     ->circular()
                //     ->size(50)
                //     ->label(__('ms_lang.images')),
                Tables\Columns\TextColumn::make('ord')
                    ->sortable()
                    ->label(__('ms_lang.ord'))
                    ->numeric(),
                Tables\Columns\SpatieMediaLibraryImageColumn::make('img')
                    ->label(__('ms_lang.Logo'))
                    ->collection('categories')
                    ->conversion('thumb')
                    ->circular(),

                Tables\Columns\TextColumn::make('translation.name')
                    ->sortable()
                    ->searchable()
                    ->label(__('ms_lang.Category')),


                Tables\Columns\TextColumn::make('parent_category.translation.name')
                    ->label(__('ms_lang.Parent Category'))
                    ->formatStateUsing(fn($state) => $state ?? '-')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('translation.details')
                    ->sortable()
                    ->label(__('ms_lang.Details')),


                ToggleColumn::make('is_active')
                    ->sortable()
                    ->label(__('ms_lang.Status')),



            ])

            ->filters([
                Tables\Filters\TrashedFilter::make(),
                Tables\Filters\Filter::make('is_active')
                    ->label(__('ms_lang.is_active'))
                    ->query(fn(Builder $query): Builder => $query->where('is_active', true)),

                Tables\Filters\Filter::make('parent_categories')
                    ->label(__('ms_lang.parent_categories'))
                    ->query(fn(Builder $query): Builder => $query->whereNull('parent_id')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'view' => Pages\ViewCategory::route('/{record}'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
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
