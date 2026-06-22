<?php

namespace Modules\Admin\Filament\Resources;

use Modules\Admin\Filament\Resources\BookingResource\Pages;
use App\Models\Booking;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;
    protected static ?string $navigationIcon = 'heroicon-s-calendar'; // الحجوزات
    protected static ?int $navigationSort = 11;
    public static function getModelLabel(): string
    {
        return __('ms_lang.Bookings');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.Bookings');
    }


    public static function getNavigationLabel(): string
    {
        return __('ms_lang.Bookings');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('user_id')
                ->label(__('ms_lang.User'))
                ->relationship('user', 'name')
                ->required(),

                Select::make('admin_id')
                ->label(__('ms_lang.Admin'))
                ->relationship('admin', 'name')
                ->nullable(),

                Select::make('chat_room_id')
                ->label(__('ms_lang.Chat Room'))
                ->relationship('chatRoom', 'name')
                ->nullable(),
                TextInput::make('start_time')
                ->label(__('ms_lang.Start Time'))
                ->type('datetime-local')
                ->required(),
                TextInput::make('end_time')
                ->label(__('ms_lang.End Time'))
                ->type('datetime-local')
                ->required(),
                Select::make('status')
                ->label(__('ms_lang.Status'))
                ->options([
                    'pending' => 'قيد الانتظار',
                    'confirmed' => 'مؤكد',
                    'cancelled' => 'ملغي',
                    'finished' => 'منتهي',
                ])->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                ->sortable(),
                TextColumn::make('user.name')
                ->label(__('ms_lang.user'))
                ->searchable(),
                TextColumn::make('admin.name')
                ->label(__('ms_lang.Admin'))
                ->searchable(),
                TextColumn::make('chatRoom.name')
                ->label(__('ms_lang.Chat Room'))
                ->searchable(),
                TextColumn::make('start_time')
                ->label(__('ms_lang.Start Time'))
                ->dateTime()
                ->sortable(),
                TextColumn::make('end_time')
                ->label(__('ms_lang.End Time'))
                ->dateTime()
                ->sortable(),
                TextColumn::make('status')
                ->label(__('ms_lang.Status'))
                ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('chat')
                    ->label('دردشة')
                    ->url(fn($record) => $record->chat_room_id ? url('/chat-room/' . $record->chat_room_id) : null)
                    ->openUrlInNewTab(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBooking::route('/create'),
            'edit' => Pages\EditBooking::route('/{record}/edit')
        ];
    }
}
