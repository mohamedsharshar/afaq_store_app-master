<?php

namespace Modules\Admin\Filament\Resources;

use App\Models\CountryCity;
use Modules\Admin\Filament\Resources\SettingMsResource\Pages;
use App\Models\SettingMs;
use CactusGalaxy\FilamentAstrotomic\Forms\Components\TranslatableTabs;
use CactusGalaxy\FilamentAstrotomic\Resources\Concerns\ResourceTranslatable;
use CactusGalaxy\FilamentAstrotomic\TranslatableTab;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SettingMsResource extends Resource
{
    use ResourceTranslatable;

    protected static ?string $model = SettingMs::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog';
    protected static bool $shouldRegisterNavigation = false;
    protected static ?string $navigationGroup = 'الموقع';
    protected static ?int $navigationSort = 19;

    public static function getModelLabel(): string
    {
        return __('ms_lang.Platform Settings');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.Platform Settings');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.Platform Settings');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('ms_lang.Basic Information'))
                    ->schema([
                        Forms\Components\Select::make('type')
                            ->label(__('ms_lang.Type'))
                            ->options([
                                0 => __('ms_lang.Default'),
                                1 => __('ms_lang.Head Office'),
                                2 => __('ms_lang.Branch'),
                            ])
                            ->default(0)
                            ->required(),

                        TranslatableTabs::make()
                            ->localeTabSchema(fn(TranslatableTab $tab) => [
                                Forms\Components\TextInput::make($tab->makeName('name'))
                                    ->maxLength(125)
                                    ->label(__('ms_lang.Name'))
                                    ->nullable(),
                            ])
                            ->columnSpanFull(),

                        Forms\Components\Select::make('country_id')
                            ->label(__('ms_lang.Country'))
                            ->options(CountryCity::whereNull("parent_id")->get()->pluck('translation.name', 'id'))
                            ->default(0)
                            ->searchable(),

                        Forms\Components\Toggle::make('is_active')
                            ->label(__('ms_lang.is_active'))
                            ->default(true)
                            ->required(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make(__('ms_lang.Contact Information'))
                    ->schema([
                        Forms\Components\TextInput::make('hotline_phone')
                            ->label(__('ms_lang.Hotline Phone'))
                            ->maxLength(20)
                            ->tel()
                            ->nullable(),

                        Forms\Components\TextInput::make('mobile')
                            ->label(__('ms_lang.Mobile'))
                            ->maxLength(20)
                            ->nullable(),

                        Forms\Components\TextInput::make('mobile2')
                            ->label(__('ms_lang.Mobile 2'))
                            ->maxLength(20)
                            ->nullable(),

                        Forms\Components\TextInput::make('whatsapp')
                            ->label(__('ms_lang.WhatsApp'))
                            ->maxLength(20)
                            ->nullable(),

                        Forms\Components\TextInput::make('email')
                            ->label(__('ms_lang.Email'))
                            ->maxLength(250)
                            ->email()
                            ->nullable(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make(__('ms_lang.Location Information'))
                    ->schema([
                        Forms\Components\Textarea::make('google_map')
                            ->label(__('ms_lang.Google Map'))
                            ->nullable()
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('latitude')
                            ->label(__('ms_lang.Latitude'))
                            ->maxLength(45)
                            ->nullable(),

                        Forms\Components\TextInput::make('longitude')
                            ->label(__('ms_lang.Longitude'))
                            ->maxLength(45)
                            ->nullable(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make(__('ms_lang.Media'))
                    ->schema([
                        Forms\Components\SpatieMediaLibraryFileUpload::make('logo')
                            ->label(__('ms_lang.Logo'))
                            ->collection('logos')
                            ->conversion('thumb')
                            ->nullable()
                            ->columnSpanFull()
                            ->helperText(__('ms_lang.Upload your company logo')),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\SpatieMediaLibraryImageColumn::make('logo')
                    ->label(__('ms_lang.Logo'))
                    ->collection('logos')
                    ->circular(),

                Tables\Columns\TextColumn::make('translations.name')
                    ->searchable()
                    ->label(__('ms_lang.Name')),

                Tables\Columns\TextColumn::make('type')
                    ->label(__('ms_lang.Type'))
                    ->formatStateUsing(fn($state) => match ($state) {
                        0 => __('ms_lang.Default'),
                        1 => __('ms_lang.Head Office'),
                        2 => __('ms_lang.Branch'),
                        default => $state,
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('country.name')
                    ->label(__('ms_lang.Country'))
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('hotline_phone')
                    ->label(__('ms_lang.Hotline Phone'))
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('mobile')
                    ->label(__('ms_lang.Mobile'))
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('whatsapp')
                    ->label(__('ms_lang.WhatsApp'))
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('email')
                    ->label(__('ms_lang.Email'))
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label(__('ms_lang.is_active'))
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('ms_lang.Created At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label(__('ms_lang.Updated At'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label(__('ms_lang.Type'))
                    ->options([
                        0 => __('ms_lang.Default'),
                        1 => __('ms_lang.Head Office'),
                        2 => __('ms_lang.Branch'),
                    ]),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label(__('ms_lang.is_active')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettingMs::route('/'),
            'create' => Pages\CreateSettingMs::route('/create'),
            'edit' => Pages\EditSettingMs::route('/{record}/edit'),
        ];
    }
}
