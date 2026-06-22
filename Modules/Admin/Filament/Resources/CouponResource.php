<?php

namespace Modules\Admin\Filament\Resources;

use Modules\Admin\Filament\Resources\CouponResource\Pages;
use Modules\Admin\Filament\Resources\CouponResource\RelationManagers;
use App\Models\Coupon;
use CactusGalaxy\FilamentAstrotomic\Resources\Concerns\ResourceTranslatable;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use CactusGalaxy\FilamentAstrotomic\Forms\Components\TranslatableTabs;
use CactusGalaxy\FilamentAstrotomic\TranslatableTab;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CouponResource extends Resource
{
    use ResourceTranslatable;
    protected static ?string $model = Coupon::class;

    protected static ?string $navigationIcon = 'heroicon-s-ticket';
    protected static ?string $navigationGroup = 'العروض و الخصومات';

    protected static ?int $navigationSort = 5;

    public static function getModelLabel(): string
    {
        return __('ms_lang.Coupons');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.Coupons');
    }


    public static function getNavigationLabel(): string
    {
        return __('ms_lang.Coupons');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TranslatableTabs::make()
                    ->localeTabSchema(fn(TranslatableTab $tab) => [
                        Forms\Components\Section::make()
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label(__('ms_lang.Name'))
                                    ->required($tab->isMainLocale())
                                    ->maxLength(255)
                                    ->default(null)
                                    ->required(),
                                Forms\Components\TextInput::make('max_users')
                                    ->required()
                                    ->label(__('ms_lang.Max Users'))
                                    ->default(null),
                                Forms\Components\TextInput::make('discount')
                                    ->label(__('ms_lang.Discount'))
                                    ->default(null)
                                    ->required(),
                                Forms\Components\Select::make('discount_type')
                                    ->required()
                                    ->label(__('ms_lang.Discount Type'))
                                    ->options([
                                        'percentage' => 'نسبة مئوية',
                                        'fixed' => 'قيمة ثابتة'
                                    ])
                                    ->default('percentage'),
                                Forms\Components\TextInput::make('code')
                                    ->maxLength(255)
                                    ->default(null)
                                    ->required($tab->isMainLocale())
                                    ->label(__('ms_lang.Code'))
                                    ->required(),

                                DatePicker::make('expiry_date')
                                    ->default(null)
                                    ->minDate(now())
                                    ->label(__('ms_lang.Expiry Date'))
                                    ->required(),

                                Forms\Components\Toggle::make('is_active')
                                    ->default(1)
                                    ->label(__('ms_lang.is_active'))
                                    ->required(),

                            ])->columns(2),
                    ])
                    ->makeNameUsing(fn(string $name, string $locale) => "{$name}:{$locale}")
                    ->columnSpanFull()
                    ->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label(__('ms_lang.Name')),
                Tables\Columns\TextColumn::make('max_users')
                    ->sortable()
                    ->label(__('ms_lang.Max Users')),
                Tables\Columns\TextColumn::make('users_used')

                    ->sortable()
                    ->label(__('ms_lang.Users Used')),
                Tables\Columns\TextColumn::make('discount')
                    ->getStateUsing(fn($record) => $record->discount_type == 'percentage' ? $record->discount . '%' : $record->discount)
                    ->sortable()

                    ->label(__('ms_lang.Discount')),
                Tables\Columns\TextColumn::make('code')
                    ->searchable()
                    ->label(__('ms_lang.Code')),
                Tables\Columns\TextColumn::make('added_by.name')
                    ->searchable()
                    ->label(__('ms_lang.Added By')),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label(__('ms_lang.is_active')),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('ms_lang.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->label(__('ms_lang.Created At'))
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label(__('ms_lang.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->label(__('ms_lang.Updated At'))
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('deleted_at')
                    ->label(__('ms_lang.deleted_at'))
                    ->dateTime()
                    ->sortable()
                    ->label(__('ms_lang.Deleted At'))
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('expiry_date')
                    ->dateTime()
                    ->sortable()
                    ->label(__('ms_lang.Expiry Date'))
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
            'index' => Pages\ListCoupons::route('/'),
            'create' => Pages\CreateCoupon::route('/create'),
            'view' => Pages\ViewCoupon::route('/{record}'),
            'edit' => Pages\EditCoupon::route('/{record}/edit'),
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
