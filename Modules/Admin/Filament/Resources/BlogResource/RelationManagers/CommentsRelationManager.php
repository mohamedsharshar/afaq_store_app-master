<?php

namespace Modules\Admin\Filament\Resources\BlogResource\RelationManagers;

use App\Models\BlogComment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CommentsRelationManager extends RelationManager
{
    protected static string $relationship = 'comments';

    protected static ?string $recordTitleAttribute = 'name';

    public static function getModelLabel(): string
    {
        return __('ms_lang.comment');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.comments');
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make()
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label(__('ms_lang.Name'))
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('email')
                            ->label(__('ms_lang.Email'))
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Forms\Components\Grid::make()
                    ->schema([
                        Forms\Components\TextInput::make('phone')
                            ->label(__('ms_lang.Phone'))
                            ->tel()
                            ->maxLength(255)
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('subject')
                            ->label(__('ms_lang.Subject'))
                            ->maxLength(255)
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Forms\Components\Textarea::make('comment')
                    ->label(__('ms_lang.Comment'))
                    ->required()
                    ->rows(5)
                    ->columnSpanFull(),

                Forms\Components\Grid::make()
                    ->schema([
                        Forms\Components\Toggle::make('is_approved')
                            ->label(__('ms_lang.Approved'))
                            ->default(false)
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('user_ip')
                            ->label(__('ms_lang.IP Address'))
                            ->ip()
                            ->maxLength(45)
                            ->columnSpan(1),
                    ])
                    ->columns(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label(__('ms_lang.Name'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label(__('ms_lang.Email'))
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label(__('ms_lang.Phone'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('subject')
                    ->label(__('ms_lang.Subject'))
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 50 ? $state : null;
                    }),

                Tables\Columns\TextColumn::make('comment')
                    ->label(__('ms_lang.Comment'))
                    ->limit(100)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 100 ? $state : null;
                    }),

                Tables\Columns\IconColumn::make('is_approved')
                    ->label(__('ms_lang.Approved'))
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('user_ip')
                    ->label(__('ms_lang.IP'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('ms_lang.Created At'))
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
                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label(__('ms_lang.Approved')),

                Tables\Filters\TrashedFilter::make(),

                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label(__('ms_lang.Created From')),
                        Forms\Components\DatePicker::make('created_until')
                            ->label(__('ms_lang.Created Until')),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
            ])
            ->headerActions([

            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
                Tables\Actions\ForceDeleteAction::make(),

                Tables\Actions\Action::make('approve')
                    ->label(__('ms_lang.Approve'))
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(function (BlogComment $record) {
                        $record->update(['is_approved' => true]);
                    })
                    ->hidden(fn(BlogComment $record) => $record->is_approved),

                Tables\Actions\Action::make('disapprove')
                    ->label(__('ms_lang.Disapprove'))
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->action(function (BlogComment $record) {
                        $record->update(['is_approved' => false]);
                    })
                    ->visible(fn(BlogComment $record) => $record->is_approved),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),

                    Tables\Actions\BulkAction::make('approve')
                        ->label(__('ms_lang.Approve Selected'))
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->action(function ($records) {
                            $records->each->update(['is_approved' => true]);
                        }),

                    Tables\Actions\BulkAction::make('disapprove')
                        ->label(__('ms_lang.Disapprove Selected'))
                        ->icon('heroicon-o-x-mark')
                        ->color('danger')
                        ->action(function ($records) {
                            $records->each->update(['is_approved' => false]);
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
