<?php

namespace Modules\Admin\Filament\Resources;

use App\Filament\Resources\AdvertisingResource\Pages;
use App\Models\Advertising;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use CactusGalaxy\FilamentAstrotomic\Forms\Components\TranslatableTabs;
use CactusGalaxy\FilamentAstrotomic\Resources\Concerns\ResourceTranslatable;
use CactusGalaxy\FilamentAstrotomic\TranslatableTab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Modules\Admin\Filament\Resources\AdvertisingResource\Pages\ListAdvertisings;
use Modules\Admin\Filament\Resources\SlidersResource\Pages\CreateSliders;
use Modules\Admin\Filament\Resources\SlidersResource\Pages\EditSliders;
use Modules\Admin\Filament\Resources\SlidersResource\Pages\ListSliders;

class SlidersResource extends Resource
{
    use ResourceTranslatable;
    protected static ?string $model = Advertising::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getModelLabel(): string
    {
        return __('ms_lang.sliders');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.sliders');
    }


    public static function getNavigationLabel(): string
    {
        return __('ms_lang.sliders');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TranslatableTabs::make()
                    ->localeTabSchema(fn(TranslatableTab $tab) => [
                        Forms\Components\TextInput::make($tab->makeName('name'))
                            ->label(__('ms_lang.title'))
                            ->required($tab->isMainLocale())
                            ->maxLength(255),

                        Forms\Components\Textarea::make($tab->makeName('details'))
                            ->label(__('ms_lang.Details'))
                            ->nullable()
                            ->columnSpanFull(),
                    ])
                    ->makeNameUsing(fn(string $name, string $locale) => "{$name}:{$locale}")
                    ->columnSpanFull()
                    ->columns(1),

                Forms\Components\Section::make(__('ms_lang.general_info'))
                    ->schema([
                        Forms\Components\TextInput::make('ord')
                            ->label(__('ms_lang.ord'))
                            ->required()
                            ->numeric()
                            ->default(Advertising::max('ord') + 1),

                        Forms\Components\Toggle::make('is_active')
                            ->required()
                            ->label(__('ms_lang.is_active'))
                            ->default(true),
                    ])
                    ->columns(2),
                Forms\Components\Section::make(__('ms_lang.image'))
                    ->schema([
                        Forms\Components\SpatieMediaLibraryFileUpload::make('img')
                            ->label(__('ms_lang.img'))
                            ->collection('silders')
                            ->conversion('thumb')
                            ->nullable()
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Hidden::make('type')
                    ->default(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ord')
                    ->numeric()
                    ->label(__('ms_lang.Ord'))
                    ->sortable(),

                Tables\Columns\SpatieMediaLibraryImageColumn::make('silders')
                    ->label(__('ms_lang.img'))
                    ->collection('silders')
                    ->circular(),

                Tables\Columns\TextColumn::make('translation.name')
                    ->label(__('ms_lang.name'))
                    ->sortable()
                    ->searchable(),




                Tables\Columns\IconColumn::make('is_active')
                    ->label(__('ms_lang.status'))
                    ->boolean(),


            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
                Tables\Filters\Filter::make('is_active')
                    ->label('Active')
                    ->query(fn(Builder $query): Builder => $query->where('is_active', true)),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ForceDeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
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
            'index' => ListSliders::route('/'),
            'create' => CreateSliders::route('/create'),
            'edit' => EditSliders::route('/{record}/edit'),
        ];
    }
}
