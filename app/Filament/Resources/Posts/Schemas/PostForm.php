<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Models\Category;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use \Illuminate\Support\Str;
use \Filament\Forms\Components\RichEditor;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Hidden field - auto-assigned to current user
                // Cannot be tampered with - always uses authenticated user's ID
                TextInput::make('user_id')
                    ->default(fn () => auth()->id())
                    ->required()
                    ->hidden()
                    ->disabled() // Prevents client-side tampering
                    ->dehydrated() // Still saves to database
                    ->dehydrateStateUsing(fn ($state, $record) => 
                        // On create: use current user
                        // On edit: keep original owner (admins can't change ownership)
                        $record?->user_id ?? auth()->id()
                    ),

                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, callable $set, $get) {
                        // Auto-generate slug from title if slug is empty
                        if (empty($get('slug'))) {
                            $set('slug', Str::slug($state));
                        }
                    }),

                TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->helperText('Auto-generated from title, but you can customize it'),

                // Category selector with create option
                Select::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->unique('categories', 'name')
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('slug', Str::slug($state));
                            }),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique('categories', 'slug'),
                    ])
                    ->helperText('Select existing or create a new category'),

                RichEditor::make('content')
                    ->required()
                    ->columnSpanFull()
                    ->toolbarButtons([
                        'bold',
                        'italic',
                        'underline',
                        'strike',
                        'link',
                        'h2',
                        'h3',
                        'bulletList',
                        'orderedList',
                        'blockquote',
                        'codeBlock',
                        'attachFiles',
                    ])
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('posts/images')
                    ->fileAttachmentsVisibility('public')
                    ->helperText('Upload images directly in the editor (max 2.5MB)'),

                FileUpload::make('featured_image')
                    ->image()
                    ->disk('public')
                    ->directory('posts/featured')
                    ->visibility('public')
                    ->imageEditor()
                    ->acceptedFileTypes(['image/jpeg', 'image/jpg', 'image/png', 'image/webp'])
                    ->maxSize(2560) // 2.5 MB in KB
                    ->helperText('Cover image (JPG, PNG, WebP only, max 2.5MB)'),

                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                    ])
                    ->default('draft')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set, $get) {
                        // Auto-set published_at when status changes to published
                        if ($state === 'published' && empty($get('published_at'))) {
                            $set('published_at', now());
                        }
                    }),

                DateTimePicker::make('published_at')
                    ->label('Publish Date & Time')
                    ->nullable()
                    ->helperText('Leave empty for drafts'),
            ]);
    }
}
