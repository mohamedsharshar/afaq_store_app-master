<?php

namespace Modules\Admin\Filament\Resources;

use App\Models\BlogComment;
use CactusGalaxy\FilamentAstrotomic\Forms\Components\TranslatableTabs;
use CactusGalaxy\FilamentAstrotomic\Resources\Concerns\ResourceTranslatable;
use CactusGalaxy\FilamentAstrotomic\TranslatableTab;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Modules\Admin\Filament\Resources\BlogResource\Pages;
use Modules\Admin\Filament\Resources\BlogResource\RelationManagers;
use App\Models\Blog;
use App\Models\BlogTag;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists\Components\Actions;
use Filament\Infolists\Components\Actions\Action;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Section;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class BlogResource extends Resource
{
    use ResourceTranslatable;

    protected static ?string $model = Blog::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'الموقع';
    protected static ?int $navigationSort = 17;

    public static function getModelLabel(): string
    {
        return __('ms_lang.Blog Post');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.Blog Posts');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.Blog Posts');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make(__('ms_lang.blog_content'))
                    ->schema([
                        TranslatableTabs::make()
                            ->localeTabSchema(fn(TranslatableTab $tab) => [
                                Forms\Components\TextInput::make($tab->makeName('title'))
                                    ->label(__('ms_lang.Title'))
                                    ->required($tab->isMainLocale())
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, callable $set) use ($tab) {
                                        if ($tab->isMainLocale()) {
                                            $set('slug', Str::slug($state));
                                        }
                                    }),

                                Forms\Components\Textarea::make($tab->makeName('excerpt'))
                                    ->label(__('ms_lang.Excerpt'))
                                    ->rows(3)
                                    ->maxLength(500),

                                Forms\Components\RichEditor::make($tab->makeName('content'))
                                    ->required($tab->isMainLocale())
                                    ->columnSpanFull()
                                    ->label(__('ms_lang.Content'))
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
                            ->columnSpan(2),

                        Forms\Components\Section::make(__('ms_lang.blog_details'))
                            ->schema([
                                Forms\Components\TextInput::make('slug')
                                    ->label(__('ms_lang.Slug'))
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true)
                                    ->dehydrated(true)
                                    ->disabled(fn($get) => !$get('title')),

                                Forms\Components\Select::make('category_id')
                                    ->label(__('ms_lang.Category'))
                                    ->relationship(
                                        name: 'category',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn(Builder $query) => $query->where('is_active', true)
                                    )
                                    ->getOptionLabelFromRecordUsing(fn(Category $record) => $record->translate()?->name ?? $record->id)
                                    ->searchable()
                                    ->preload()
                                    ->options(function () {
                                        return Category::where('is_active', true)
                                            ->with('translation')
                                            ->get()
                                            ->mapWithKeys(function ($category) {
                                                return [$category->id => $category->translation?->name ?? "Category #{$category->id}"];
                                            });
                                    })
                                    ->required(),

                                Forms\Components\Select::make('tags')
                                    ->label(__('ms_lang.Tags'))
                                    ->relationship(
                                        name: 'tags',
                                        titleAttribute: 'name',
                                    )
                                    ->getOptionLabelFromRecordUsing(fn(BlogTag $record) => $record->translate(app()->getLocale())?->name ?: $record->id)
                                    ->multiple()
                                    ->searchable()
                                    ->preload(),

                                Forms\Components\TextInput::make('author_name')
                                    ->label(__('ms_lang.Author Name'))
                                    ->required()
                                    ->maxLength(255)
                                    ->default(fn() => auth()->user()->name),

                                Forms\Components\DatePicker::make('published_date')
                                    ->label(__('ms_lang.Published Date'))
                                    ->required()
                                    ->default(now()),

                                Forms\Components\Toggle::make('is_featured')
                                    ->label(__('ms_lang.Featured Post'))
                                    ->default(false),

                                Forms\Components\Toggle::make('is_published')
                                    ->label(__('ms_lang.Published'))
                                    ->default(true),
                            ])
                            ->columnSpan(1),
                    ])
                    ->columns(3),

                Forms\Components\Section::make(__('ms_lang.blog_media'))
                    ->schema([
                        Forms\Components\Grid::make()
                            ->schema([
                                Forms\Components\SpatieMediaLibraryFileUpload::make('featured_image')
                                    ->label(__('ms_lang.Featured Image'))
                                    ->collection('featured_image')
                                    ->image()
                                    ->imageEditor()
                                    ->columnSpan(1),

                                Forms\Components\SpatieMediaLibraryFileUpload::make('gallery_images')
                                    ->label(__('ms_lang.Gallery Images'))
                                    ->collection('gallery_images')
                                    ->multiple()
                                    ->image()
                                    ->imageEditor()
                                    ->columnSpan(1),
                            ])
                            ->columns(2),
                    ]),

                Forms\Components\Section::make(__('ms_lang.SEO_settings'))
                    ->schema([
                        TranslatableTabs::make()
                            ->localeTabSchema(fn(TranslatableTab $tab) => [
                                Forms\Components\TextInput::make($tab->makeName('meta_title'))
                                    ->label(__('ms_lang.Meta Title'))
                                    ->maxLength(255),

                                Forms\Components\Textarea::make($tab->makeName('meta_description'))
                                    ->label(__('ms_lang.Meta Description'))
                                    ->rows(2)
                                    ->maxLength(500),
                            ])
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\SpatieMediaLibraryImageColumn::make('featured_image')
                    ->label(__('ms_lang.Image'))
                    ->collection('featured_image')
                    ->circular()
                    ->size(50),

                Tables\Columns\TextColumn::make('translation.title')
                    ->label(__('ms_lang.Title'))
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHas('translations', function ($q) use ($search) {
                            $q->where('title', 'like', "%{$search}%");
                        });
                    })
                    ->sortable(query: function (Builder $query, string $direction): Builder {
                        return $query->join('blog_translations', 'blogs.id', '=', 'blog_translations.blog_id')
                            ->where('blog_translations.locale', app()->getLocale())
                            ->orderBy('blog_translations.title', $direction);
                    }),

                Tables\Columns\TextColumn::make('category.translation.name')
                    ->label(__('ms_lang.Category'))
                    ->sortable(query: function (Builder $query, string $direction): Builder {
                        return $query->join('categories', 'blogs.category_id', '=', 'categories.id')
                            ->join('category_translations', function ($join) {
                                $join->on('categories.id', '=', 'category_translations.category_id')
                                    ->where('category_translations.locale', app()->getLocale());
                            })
                            ->orderBy('category_translations.name', $direction);
                    })
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHas('category.translations', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        });
                    }),

                Tables\Columns\TextColumn::make('author_name')
                    ->label(__('ms_lang.Author'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('published_date')
                    ->label(__('ms_lang.Published'))
                    ->date()
                    ->sortable(),



                Tables\Columns\IconColumn::make('is_published')
                    ->label(__('ms_lang.Published'))
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('comments_count')
                    ->label(__('ms_lang.Comments'))
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('ms_lang.Created'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label(__('ms_lang.Category'))
                    ->relationship('category', 'name')
                    ->getOptionLabelFromRecordUsing(fn(Category $record) => $record->translate()?->name ?? $record->id)
                    ->searchable()
                    ->preload(),

                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label(__('ms_lang.Featured')),

                Tables\Filters\TernaryFilter::make('is_published')
                    ->label(__('ms_lang.Published')),

                Tables\Filters\Filter::make('published_date')
                    ->form([
                        Forms\Components\DatePicker::make('published_from')
                            ->label(__('ms_lang.Published From')),
                        Forms\Components\DatePicker::make('published_until')
                            ->label(__('ms_lang.Published Until')),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['published_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('published_date', '>=', $date),
                            )
                            ->when(
                                $data['published_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('published_date', '<=', $date),
                            );
                    }),

                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
                Tables\Actions\ForceDeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                    Tables\Actions\BulkAction::make('publish')
                        ->label(__('ms_lang.Publish Selected'))
                        ->action(function ($records) {
                            $records->each->update(['is_published' => true]);
                        })
                        ->icon('heroicon-m-check'),
                    Tables\Actions\BulkAction::make('unpublish')
                        ->label(__('ms_lang.Unpublish Selected'))
                        ->action(function ($records) {
                            $records->each->update(['is_published' => false]);
                        })
                        ->icon('heroicon-m-x-mark'),
                ]),
            ])
            ->defaultSort('published_date', 'desc');
    }

    public static function getRelations(): array
    {
        return [
                RelationManagers\CommentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBlogs::route('/'),
            'create' => Pages\CreateBlog::route('/create'),
            //  'view' => Pages\ViewBlog::route('/{record}'),
            'edit' => Pages\EditBlog::route('/{record}/edit'),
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
