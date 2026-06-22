<?php

namespace Modules\Admin\Filament\Resources;

use App\Models\Category;
use App\Models\Order;
use CactusGalaxy\FilamentAstrotomic\Forms\Components\TranslatableTabs;
use CactusGalaxy\FilamentAstrotomic\TranslatableTab;
use Modules\Admin\Filament\Resources\OrdersResource\Pages;
use Modules\Admin\Filament\Resources\OrdersResource\RelationManagers;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\Admin\Filament\Resources\OrderResource\RelationManagers\OrderDetailsRelationManager;

class OrdersResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-s-receipt-refund'; // الطلبات
    protected static ?int $navigationSort = 4;

    public static function getModelLabel(): string
    {
        return __('ms_lang.Orders');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.Orders');
    }


    public static function getNavigationLabel(): string
    {
        return __('ms_lang.Orders');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('order_num')
                    ->label(__('ms_lang.Order Number'))
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('user_id')
                    ->label(__('ms_lang.Customer'))
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),

                Forms\Components\Select::make('coupon_id')
                    ->label(__('ms_lang.Coupon'))
                    ->relationship('coupon', 'code')
                    ->searchable()
                    ->nullable(),

                Forms\Components\TextInput::make('price_before_discount')
                    ->label(__('ms_lang.Price Before Discount'))
                    ->required(),

                Forms\Components\Select::make('discount_type')
                    ->label(__('ms_lang.Discount Type'))
                    ->options([
                        'value' => __('ms_lang.Value'),
                        'rate' => __('ms_lang.Rate'),
                    ])
                    ->required(),

                Forms\Components\TextInput::make('discount')
                    ->label(__('ms_lang.Discount'))
                    ->required(),

                Forms\Components\TextInput::make('total_price')
                    ->label(__('ms_lang.Total Price'))
                    ->required(),

                Forms\Components\TextInput::make('platform_money')
                    ->label(__('ms_lang.Platform Share'))
                    ->required(),

                Forms\Components\TextInput::make('provider_money')
                    ->label(__('ms_lang.Provider Share'))
                    ->required(),

                Forms\Components\Select::make('payment_stats')
                    ->label(__('ms_lang.Payment Status'))
                    ->options([
                        'paid' => __('ms_lang.Paid'),
                        'not_paid' => __('ms_lang.Not Paid'),
                    ])
                    ->required(),

                Forms\Components\Select::make('status')
                    ->label(__('ms_lang.Status'))
                    ->options([
                        'pending' => __('ms_lang.Pending'),
                        'packed' => __('ms_lang.Packed'),
                        'shipped' => __('ms_lang.Shipped'),
                        'delivered' => __('ms_lang.Delivered'),
                        'paused' => __('ms_lang.Paused'),
                        'canceled' => __('ms_lang.Canceled'),
                    ])
                    ->required(),

                Forms\Components\Textarea::make('client_notes')
                    ->label(__('ms_lang.Client Notes'))
                    ->rows(4)
                    ->nullable(),
            ]);
    }
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_num')
                    ->label(__('ms_lang.Order Number'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label(__('ms_lang.Customer'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('coupon.code')
                    ->label(__('ms_lang.Coupon'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('price_before_discount')
                    ->label(__('ms_lang.Price Before Discount'))

                    ->sortable(),

                Tables\Columns\TextColumn::make('discount_type')
                    ->label(__('ms_lang.Discount Type'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('discount')
                    ->label(__('ms_lang.Discount'))

                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('total_price')
                    ->label(__('ms_lang.Total Price'))

                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_stats')
                    ->label(__('ms_lang.Payment Status'))
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'paid' => 'success',
                        'not_paid' => 'danger',
                    }),

                Tables\Columns\SelectColumn::make('status')
                    ->label(__('ms_lang.Status'))
                    ->options([
                        'pending' => __('ms_lang.Pending'),
                        'packed' => __('ms_lang.Packed'),
                        'shipped' => __('ms_lang.Shipped'),
                        'delivered' => __('ms_lang.Delivered'),
                        'paused' => __('ms_lang.Paused'),
                        'canceled' => __('ms_lang.Canceled'),
                    ])
                    ->sortable()
                    ->rules(['required'])
                    ->afterStateUpdated(fn($state, $record) => $record->save()),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('ms_lang.Created At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            OrderDetailsRelationManager::class

        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'view' => Pages\ViewOrder::route('/{record}'),
            // 'create' => Pages\CreateOrders::route('/create'),
            // 'edit' => Pages\EditOrders::route('/{record}/edit'),
        ];
    }
}
