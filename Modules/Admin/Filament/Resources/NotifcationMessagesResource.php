<?php

namespace Modules\Admin\Filament\Resources;

use Modules\Admin\Filament\Resources\NotifcationMessagesResource\Pages;
use Modules\Admin\Filament\Resources\NotifcationMessagesResource\RelationManagers;
use App\Models\NotifcationMessages;
use App\Models\Notification;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NotifcationMessagesResource extends Resource
{
    protected static ?string $model = Notification::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?int $navigationSort = 23;

    public static function getModelLabel(): string
    {
        return __('ms_lang.notifications');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.notifications');
    }


    public static function getNavigationLabel(): string
    {
        return __('ms_lang.notifications');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make([
                    TextInput::make('title')
                        ->required()
                        ->label(__('ms_lang.Notification Title')),

                    Textarea::make('details')
                        ->required()
                        ->label(__('ms_lang.Notification Details'))
                        ->columnSpanFull(),

                    Checkbox::make('send_to_all')
                        ->label(__('ms_lang.Send to all users?'))
                        ->reactive()
                        ->afterStateUpdated(function ($set, $state) {
                            $set('user_ids', $state ? User::pluck('id')->toArray() : []);
                        }),

                    Select::make('user_ids')
                        ->label(__('ms_lang.Select Users'))
                        ->options(User::all()->pluck('name', 'id'))
                        ->multiple()
                        ->searchable()
                        ->hidden(fn($get) => $get('send_to_all'))
                        ->required()
                        ->rules([
                            function ($get) {
                                return function (string $attribute, $value, $fail) use ($get) {
                                    if (!$get('send_to_all') && empty($value)) {
                                        $fail('Please select at least one user or choose "Send to all"');
                                    }
                                };
                            },
                        ]),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label(__('ms_lang.title')),
                TextColumn::make('title_en')->label(__('ms_lang.title')),
                TextColumn::make('details')->limit(50)->label(__('ms_lang.details')),
                TextColumn::make('details_en')->limit(50)->label(__('ms_lang.details')),
                TextColumn::make('created_at')->dateTime()->label(__('ms_lang.created_at')),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),

                Action::make('toggle_status')
                    ->label(fn($record) => $record->is_active == 'N' ? 'Activate' : 'Deactivate')
                    ->color(fn($record) => $record->is_active == 'Y' ? 'danger' : 'success')
                    ->action(function ($record) {
                        $record->is_active = $record->is_active === 'Y' ? 'N' : 'Y';
                        $record->save();
                    })
                    ->icon(fn($record) => $record->is_active ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle'),

                Action::make('resend')
                    ->label('Resend')
                    ->color('primary')
                    ->icon('heroicon-o-paper-airplane')
                    ->action(function ($record) {}),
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
            'index' => Pages\ListNotifcationMessages::route('/'),
            'create' => Pages\CreateNotifcationMessages::route('/create'),
            'edit' => Pages\EditNotifcationMessages::route('/{record}/edit'),
        ];
    }
}
