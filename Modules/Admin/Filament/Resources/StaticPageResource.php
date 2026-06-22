<?php

namespace Modules\Admin\Filament\Resources;

use Modules\Admin\Filament\Resources\StaticPageResource\Pages;
use Modules\Admin\Filament\Resources\StaticPageResource\RelationManagers;
use App\Models\StaticPage;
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

class StaticPageResource extends Resource
{
    use ResourceTranslatable;
    protected static ?string $model = StaticPage::class;

    protected static ?string $navigationIcon = 'heroicon-s-document-text'; // الصفحات الثابتة
    protected static ?int $navigationSort = 7;

    public static function getModelLabel(): string
    {
        return __('ms_lang.static_pages');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.static_pages');
    }


    public static function getNavigationLabel(): string
    {
        return __('ms_lang.static_pages');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('ms_lang.general_info'))
                    ->schema([
                        Forms\Components\TextInput::make('ord')
                            ->label(__('ms_lang.ord'))
                            ->required()
                            ->numeric()
                            ->default(0),

                        Forms\Components\Select::make('type')
                            ->label(__('ms_lang.type'))
                            ->options(StaticPage::getTypeOptions())
                            ->required()
                            ->searchable()
                            ->preload(),

                        Forms\Components\Toggle::make('is_active')
                            ->required()
                            ->label(__('ms_lang.is_active')),
                    ])
                    ->columns(2),

                TranslatableTabs::make()
                    ->localeTabSchema(fn(TranslatableTab $tab) => [
                        Forms\Components\TextInput::make($tab->makeName('name'))
                            ->label(__('ms_lang.title'))
                            ->required($tab->isMainLocale())
                            ->maxLength(255),

                        Forms\Components\RichEditor::make($tab->makeName('details'))
                            ->required($tab->isMainLocale())
                            ->columnSpanFull()
                            ->label(__('ms_lang.Details'))
                            ->toolbarButtons([
                                'blockquote',
                                'bold',
                                'bulletList',
                                'codeBlock',
                                'h2',
                                'h3',
                                'italic',
                                'link',
                                'orderedList',
                                'redo',
                                'strike',
                                'underline',
                                'undo',
                            ]),
                    ])
                    ->makeNameUsing(fn(string $name, string $locale) => "{$name}:{$locale}")
                    ->columnSpanFull()
                    ->columns(1),

                // Forms\Components\Section::make(__('ms_lang.image'))
                //     ->schema([
                //         Forms\Components\FileUpload::make('img')
                //             ->image()
                //             ->disk('public')
                //             ->directory('uploads')
                //             ->label(__('ms_lang.Image'))
                //             ->columnSpanFull(),
                //     ]),
                Forms\Components\Section::make(__('ms_lang.image'))
                    ->schema([
                        Forms\Components\SpatieMediaLibraryFileUpload::make('img')
                            ->label(__('ms_lang.img'))
                            ->collection('static_pages')
                            ->conversion('thumb')
                            ->nullable()
                            ->columnSpanFull(),
                    ]),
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

                Tables\Columns\TextColumn::make('type')
                    ->label(__('ms_lang.type'))
                    ->formatStateUsing(fn($state) => StaticPage::getTypeLabel($state))
                    ->searchable()
                    ->sortable()
                    ->default('__'),

                Tables\Columns\TextColumn::make('translations.name')
                    ->sortable()
                    ->label(__('ms_lang.title'))
                    ->default('__'),

                // Tables\Columns\ImageColumn::make('img')
                //     ->label(__('ms_lang.Image'))
                //     ->default('__'),
                Tables\Columns\SpatieMediaLibraryImageColumn::make('static_pages')
                    ->label(__('ms_lang.img'))
                    ->collection('static_pages')
                    ->circular(),

                // Tables\Columns\TextColumn::make('img')
                //     ->label(__('ms_lang.Image'))
                //     ->formatStateUsing(function ($state, $record) {
                //         if ($record->type === 'why_we_are_the_best') {
                //             // return $state;
                //             return '<span><i class="fal fa-tshirt"></i></span>';
                //             // return "<span style='font-size: 24px;'><i class='{$state}'></i></span>";
                //         }
                //         elseif ($state) {
                //             return "<img src='".asset("uploads/{$state}")."' alt='Image' style='max-width: 50px; max-height: 50px;' />";
                //         }
                //         else {
                //             return "__";
                //         }
                //     })
                //     ->html()  // هذه الدالة موجودة في TextColumn وليست في Column
                //     ->default('__'),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label(__('ms_lang.is_active')),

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
                Tables\Filters\SelectFilter::make('type')
                    ->label(__('ms_lang.type'))
                    ->options(StaticPage::getTypeOptions()),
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
            'index' => Pages\ListStaticPages::route('/'),
            'create' => Pages\CreateStaticPage::route('/create'),
            'view' => Pages\ViewStaticPage::route('/{record}'),
            'edit' => Pages\EditStaticPage::route('/{record}/edit'),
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
