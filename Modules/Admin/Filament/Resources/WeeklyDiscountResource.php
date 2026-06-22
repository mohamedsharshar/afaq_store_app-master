<?php

namespace Modules\Admin\Filament\Resources;

use Modules\Admin\Filament\Resources\WeeklyDiscountResource\Pages;
use Modules\Admin\Filament\Resources\WeeklyDiscountResource\RelationManagers;
use App\Models\WeeklyDiscount;
use App\Models\Product;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Carbon;

class WeeklyDiscountResource extends Resource
{
    protected static ?string $model = WeeklyDiscount::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationGroup = 'العروض و الخصومات';

    protected static ?int $navigationSort = 6;

    public static function getModelLabel(): string
    {
        return __('ms_lang.weekly_discount');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.weekly_discount');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.weekly_discount');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('ms_lang.basic_information'))
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label(__('ms_lang.title'))
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\DateTimePicker::make('start_date')
                            ->label(__('ms_lang.start_date'))
                            ->required()
                            ->native(false)
                            ->minDate(now()->startOfDay()),

                        Forms\Components\DateTimePicker::make('end_date')
                            ->label(__('ms_lang.end_date'))
                            ->required()
                            ->native(false)
                            ->minDate(fn(Forms\Get $get) => $get('start_date') ? Carbon::parse($get('start_date')) : now()),

                        Forms\Components\Toggle::make('status')
                            ->label(__('ms_lang.status'))
                            ->default(true)
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make(__('ms_lang.discount_items'))
                    ->schema([
                        Forms\Components\Repeater::make('weeklyDiscountItems')
                            ->label('')
                            ->relationship('weeklyDiscountItems')
                            ->schema([
                                Forms\Components\Select::make('item_id')
                                    ->label(__('ms_lang.item'))
                                    ->options(function () {
                                        return Product::with(['translations' => function ($query) {
                                                $query->where('locale', app()->getLocale());
                                            }])
                                            ->where('is_active', true)
                                            ->get()
                                            ->mapWithKeys(function ($product) {
                                                $name = $product->translations->first()?->name
                                                        ?: $product->name
                                                        ?: "Product #{$product->id}";
                                                return [$product->id => $name];
                                            })
                                            ->toArray();
                                    })
                                    ->required()
                                    ->searchable()
                                    ->preload(),

                                Forms\Components\TextInput::make('discount')
                                    ->label(__('ms_lang.discount_percentage'))
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->suffix('%')
                                    ->required(),
                            ])
                            ->columns(3)
                            ->defaultItems(1)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label(__('ms_lang.title'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('start_date')
                    ->label(__('ms_lang.start_date'))
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('end_date')
                    ->label(__('ms_lang.end_date'))
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('weeklyDiscountItems')
                    ->label(__('ms_lang.items_count'))
                    ->badge()
                    ->getStateUsing(fn($record) => $record->weeklyDiscountItems->count())
                    ->sortable(),

                Tables\Columns\IconColumn::make('status')
                    ->label(__('ms_lang.status'))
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
            ])
            ->filters([
                Tables\Filters\Filter::make('active')
                    ->label(__('ms_lang.active_discounts'))
                    ->query(fn(Builder $query): Builder => $query->where('status', true)
                        ->where('start_date', '<=', now())
                        ->where('end_date', '>=', now())),

                Tables\Filters\Filter::make('upcoming')
                    ->label(__('ms_lang.upcoming_discounts'))
                    ->query(fn(Builder $query): Builder => $query->where('status', true)
                        ->where('start_date', '>', now())),

                Tables\Filters\Filter::make('expired')
                    ->label(__('ms_lang.expired_discounts'))
                    ->query(fn(Builder $query): Builder => $query->where('end_date', '<', now())),

                Tables\Filters\SelectFilter::make('status')
                    ->label(__('ms_lang.status'))
                    ->options([
                        '1' => __('ms_lang.active'),
                        '0' => __('ms_lang.inactive'),
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //    RelationManagers\WeeklyDiscountItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWeeklyDiscounts::route('/'),
            'create' => Pages\CreateWeeklyDiscount::route('/create'),
            'edit' => Pages\EditWeeklyDiscount::route('/{record}/edit'),
        ];
    }
}
