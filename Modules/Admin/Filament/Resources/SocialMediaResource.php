<?php

namespace Modules\Admin\Filament\Resources;

use Modules\Admin\Filament\Resources\SocialMediaResource\Pages;
use Modules\Admin\Filament\Resources\SocialMediaResource\RelationManagers;
use App\Models\SocialMedia;
use CactusGalaxy\FilamentAstrotomic\Forms\Components\TranslatableTabs;
use CactusGalaxy\FilamentAstrotomic\Resources\Concerns\ResourceTranslatable;
use CactusGalaxy\FilamentAstrotomic\TranslatableTab;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SocialMediaResource extends Resource
{
    use ResourceTranslatable;
    protected static ?string $model = SocialMedia::class;
    protected static ?int $navigationSort = 20;
    protected static ?string $navigationGroup = 'الموقع';
    protected static ?string $navigationIcon = 'heroicon-s-share'; 

     public static function getModelLabel(): string
    {
        return __('ms_lang.Social Media Management');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.Social Media Management');
    }


    public static function getNavigationLabel(): string
    {
        return __('ms_lang.Social Media Management');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('ord')
                    ->required()
                    ->numeric()
                    ->label(__('ms_lang.Ord'))
                    ->default(SocialMedia::max('ord') + 1),
                Forms\Components\TextInput::make('ord_footer')
                    ->required()
                    ->numeric()
                    ->label(__('ms_lang.Ord Footer'))
                    ->default(SocialMedia::max('ord_footer') + 1),
                // Forms\Components\TextInput::make('name')
                //     ->maxLength(125)
                //     ->label(__('ms_lang.Name'))
                //     ->default(null),
                // Forms\Components\Select::make('image_type')
                //     ->options([
                //         'image' => 'Image',
                //         'icon' => 'Icon',
                //     ])
                //     ->required()
                //     ->label(__('ms_lang.Image Type'))
                //     ->default('icon')
                //     ->searchable()
                //     ->live(),
                Forms\Components\TextInput::make('image')
                    ->label(__('ms_lang.Icon'))
                    ->placeholder('مثال: fab fa-facebook, fas fa-heart')
                    ->helperText('أدخل كود Font Awesome أو أي كود أيقونة آخر')
                    ->maxLength(255),
                Forms\Components\TextInput::make('url_link')
                    ->label(__('ms_lang.URL Link'))
                    ->maxLength(255)
                    ->default(null),
                Forms\Components\Toggle::make('is_active')
                    ->label(__('ms_lang.is_active'))
                    ->default(true),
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
                Tables\Columns\TextColumn::make('ord_footer')
                    ->numeric()
                    ->label(__('ms_lang.Ord Footer'))
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label(__('ms_lang.Name')),

                // Tables\Columns\TextColumn::make('image_type')
                // ->label(__('ms_lang.Image Type'))
                // ,
                Tables\Columns\TextColumn::make('url_link')
                    ->label(__('ms_lang.URL Link'))
                    ->searchable(),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label(__('ms_lang.is_active')),
                Tables\Columns\TextColumn::make('added_by.name')
                    ->label(__('ms_lang.Added By'))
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
                Tables\Columns\TextColumn::make('deleted_at')
                ->label(__('ms_lang.Deleted At'))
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
            'index' => Pages\ListSocialMedia::route('/'),
            'create' => Pages\CreateSocialMedia::route('/create'),
            'view' => Pages\ViewSocialMedia::route('/{record}'),
            'edit' => Pages\EditSocialMedia::route('/{record}/edit'),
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
