<?php

namespace Modules\Admin\Filament\Resources;

use Modules\Admin\Filament\Resources\ChatRoomResource\Pages;
use Modules\Admin\Filament\Resources\ChatRoomResource\RelationManagers;
use App\Models\ChatRoom;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ChatRoomResource extends Resource
{
    protected static ?string $model = ChatRoom::class;

    protected static ?string $navigationIcon = 'heroicon-s-chat-bubble-left-right'; // غرف الدردشة
    protected static ?int $navigationSort = 12;

     public static function getModelLabel(): string
    {
        return __('ms_lang.chat_rooms');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.chat_rooms');
    }


    public static function getNavigationLabel(): string
    {
        return __('ms_lang.chat_rooms');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('type')
                    ->label(__('ms_lang.Type'))
                    ->options([
                        'user' => 'مستخدمين',
                        'support' => 'دعم فني',
                        'public' => 'عامة',
                    ])
                    ->required(),
                TextInput::make('name')
                    ->label(__('ms_lang.Name'))
                    ->maxLength(255)
                    ->nullable(),
                
                Select::make('created_by')
                    ->label(__('ms_lang.Created By'))
                    ->relationship('creator', 'name')
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
             ->columns([
                TextColumn::make('id')
                ->sortable(),
                TextColumn::make('type')
                ->label(__('ms_lang.Type'))
                ->sortable(),
                TextColumn::make('name')
                ->label(__('ms_lang.Name'))
                ->searchable(),
                TextColumn::make('creator.name')
                ->label(__('ms_lang.Created By')    )
                ->searchable(),
                TextColumn::make('created_at')
                ->label(__('ms_lang.Created At'))
                ->dateTime()
                ->sortable(),
            ])
            ->filters([
                //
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListChatRooms::route('/'),
            'create' => Pages\CreateChatRoom::route('/create'),
            'edit' => Pages\EditChatRoom::route('/{record}/edit'),
        ];
    }
}
