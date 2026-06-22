<?php

namespace Modules\Admin\Filament\Resources;

use Modules\Admin\Filament\Resources\ArtMinResource\Pages;
use Modules\Admin\Filament\Resources\ArtMinResource\RelationManagers;
use App\Models\ArtMin;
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
use Illuminate\Support\Facades\App;

class ArtMinResource extends Resource
{
    use ResourceTranslatable;
    protected static ?string $model = ArtMin::class;

    protected static ?string $navigationIcon = 'heroicon-s-chart-bar'; // الإحصائيات أو التقارير
    protected static ?int $navigationSort = 10;
    protected static bool $shouldRegisterNavigation = false;

    public static function canAccess(): bool
    {
        return false;
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.art_mins');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.art_mins');
    }


    public static function getNavigationLabel(): string
    {
        return __('ms_lang.art_mins');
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
                            ->default(ArtMin::max('ord') + 1),
                        Forms\Components\Select::make('category_id')
                            ->label(__('ms_lang.Category'))
                            ->options(function () {
                                $locale = app()->getLocale();
                                return \App\Models\Category::with(['translations' => function ($query) use ($locale) {
                                    $query->where('locale', $locale);
                                }])->get()->pluck('translations.0.name', 'id');
                            })
                            ->searchable()
                            ->required()
                            ->label(__('ms_lang.Category'))
                            ->default(null),
                        Forms\Components\TextInput::make($tab->makeName('name'))
                            ->label(__('ms_lang.name'))
                            ->maxLength(125)
                            ->required($tab->isMainLocale())
                            ->label(__('ms_lang.Name'))
                            ->default(null),
                        Forms\Components\DatePicker::make('date')
                            ->label(__('ms_lang.Date')),

                        Forms\Components\Textarea::make('details')
                            ->label(__('ms_lang.Details'))
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('img')
                            ->label(__('ms_lang.Image'))
                            ->columnSpanFull(),
                        Forms\Components\Toggle::make('is_active')
                            ->label(__('ms_lang.is_active'))
                            ->required()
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
                Tables\Columns\TextColumn::make('category.name')
                    ->label(__('ms_lang.Category'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('ord')
                    ->label(__('ms_lang.Ord'))
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('translations.name')
                    ->label(__('ms_lang.Name'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('img_thumbnail')
                    ->label(__('ms_lang.Image'))
                    ->searchable(),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label(__('ms_lang.is_active')),
                Tables\Columns\TextColumn::make('date')
                    ->label(__('ms_lang.Date'))
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('deleted_at')
                    ->label(__('ms_lang.deleted_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
                Tables\Columns\TextColumn::make('added_by.name')
                    ->label(__('ms_lang.added_by'))
                    ->sortable(),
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
            'index' => Pages\ListArtMins::route('/'),
            'create' => Pages\CreateArtMin::route('/create'),
            'view' => Pages\ViewArtMin::route('/{record}'),
            'edit' => Pages\EditArtMin::route('/{record}/edit'),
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
