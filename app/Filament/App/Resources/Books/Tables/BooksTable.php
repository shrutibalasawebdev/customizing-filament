<?php

namespace App\Filament\App\Resources\Books\Tables;

use App\Filament\Tables\Columns\RatingColumn;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BooksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    ImageColumn::make( name: 'image')
                        ->imageWidth( width: 80)
                        ->imageHeight( height: 'auto')
                        ->grow( condition: false),
                    Stack::make([
                        Stack::make([
                            TextColumn::make( name: 'title')
                                ->size( size: TextSize::Large)
                                ->weight( weight: FontWeight::SemiBold)
                                ->searchable(),
                            TextColumn::make( name: 'author')
                                ->color( color: 'primary')
                                ->searchable(),
                        ]),
                        RatingColumn::make( name: 'average_rating'),
                        TextColumn::make('status')
                            ->state(fn($record) => $record?->currentBorrow?->status)
                            ->formatStateUsing(
                                function($state) {
                                    return match ($state) {
                                        'requested' => 'Requested',
                                        'borrowed' => 'Currently Reading',
                                        'returned' => 'Read Before',
                                        default => null,
                                    };
                                }
                            )
                        ->badge()
                        ->colors([
                            'warning' => 'requested',
                            'success' => 'borrowed',
                            'gray' => 'returned',
                        ])
                    ])->space(3)
//                     View::make('filament.app.resources.books.book-info')
                ])
            ])->contentGrid([
                'default' => 1,
                'md' => 2,
                'xl' => 3
            ])
            ->searchPlaceholder('Search by title or author')
            ->paginated([12]);
    }
}
