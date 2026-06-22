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

class AdvertisingResource extends Resource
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

                    TextInput::make('name')
                        ->label(__('ms_lang.Name'))
                        ->maxLength(125)
                        ->default(null)
                        ->required($tab->isMainLocale()),
                    Textarea::make('details')
                        ->label(__('ms_lang.Details'))
                        ->default(null),
                    Forms\Components\SpatieMediaLibraryFileUpload::make('silders')
                        ->label(__('ms_lang.img'))
                        ->collection('silders')
                        ->conversion('thumb')
                        ->nullable()
                        ->columnSpanFull(),

                    Toggle::make('is_active')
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
                Tables\Columns\SpatieMediaLibraryImageColumn::make('silders')
                    ->label(__('ms_lang.img'))
                    ->collection('silders')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('type')
                    ->sortable()
                    ->searchable(),


                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'banner' => 'Banner',
                        'sidebar' => 'Sidebar',
                        'popup' => 'Popup',
                        'inline' => 'Inline',
                    ]),
                Tables\Filters\Filter::make('is_active')
                    ->label('Active')
                    ->query(fn (Builder $query): Builder => $query->where('is_active', true)),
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
            'index' => ListAdvertisings::route('/'),
          //  'create' => Pages\CreateAdvertising::route('/create'),
           // 'edit' => Pages\EditAdvertising::route('/{record}/edit'),
        ];
    }
}
