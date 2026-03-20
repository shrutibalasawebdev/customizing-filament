<?php

namespace App\Filament\App\Resources\BookUsers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BookUsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    ImageColumn::make( name: 'book.image')
                        ->imageWidth( width: 80)
                        ->imageHeight( height: 'auto')
                        ->grow( condition: false),
                    Stack::make([
                        TextColumn::make( name: 'book.title')
                            ->size( size: TextSize::Large)
                            ->weight( weight: FontWeight::SemiBold)
                            ->searchable(),
                        TextColumn::make( name: 'book.author')
                            ->color( color: 'primary')
                            ->searchable(),
                    ])->space(1)
//                     View::make('filament.app.resources.books.book-info')
                ])
            ])->contentGrid([
                'default' => 1,
                'md' => 2,
                'xl' => 3
            ])->emptyStateHeading(
                function($livewire) {
                    return match ($livewire->activeTab) {
                        'requested' => 'You have not requested any books yet.',
                        'borrowed' => 'You have not borrowed any books yet.',
                        'returned' => 'You have not returned any books yet.',
                        default => 'No books found.',
                    };
                }
            )->emptyStateIcon('heroicon-o-book-open')
            ->searchPlaceholder('Search by title or author')
            ->paginated([10]);
    }
}
