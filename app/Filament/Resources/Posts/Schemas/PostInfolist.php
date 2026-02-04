<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Models\Post;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PostInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title')
                    ->weight('bold')
                    ->size('lg'),
                TextEntry::make('user.name')
                    ->label('Author'),
                TextEntry::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'published' => 'success',
                    }),
                TextEntry::make('likes_count')
                    ->label('Total Likes')
                    ->state(fn (Post $record): int => $record->likes()->count())
                    ->icon('heroicon-o-heart')
                    ->color('danger'),
                TextEntry::make('published_at')
                    ->dateTime()
                    ->placeholder('Not published yet'),
                ImageEntry::make('featured_image')
                    ->disk('public')
                    ->visibility('public')
                    ->columnSpanFull(),
                TextEntry::make('content')
                    ->html() // Render HTML from rich text editor
                    ->columnSpanFull()
                    ->prose(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
