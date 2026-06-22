<?php

namespace Modules\Admin\Filament\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Nette\Utils\ImageColor;

class OrderDetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'orderDetails';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('product_id')
                    ->relationship('product', 'name')
                    ->label(__('ms_lang.Product'))
                    ->required(),
                
                Forms\Components\TextInput::make('quantity')
                    ->label(__('ms_lang.Quantity'))
                    ->numeric()
                    ->required(),
                Forms\Components\TextInput::make('price')
                    ->label(__('ms_lang.Price'))
                    ->numeric()
                    ->required(),
                Forms\Components\TextInput::make('total')
                    ->label(__('ms_lang.Total'))
                    ->numeric()
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('product.name')
                    ->label(__('ms_lang.Product')),
                ImageColumn::make('product.img')
                    ->label(__('ms_lang.Image Product'))
                    ->circular(),
                Tables\Columns\TextColumn::make('amount')
                    ->label(__('ms_lang.Quantity')),
                Tables\Columns\TextColumn::make('price')
                    ->label(__('ms_lang.Price')),
                Tables\Columns\TextColumn::make('total_price')
                    ->label(__('ms_lang.Total')),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                // Tables\Actions\ViewAction::make(),
                // Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
