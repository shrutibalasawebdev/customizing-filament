<?php

namespace App\Filament\App\Resources\BookUsers\Pages;

use App\Filament\App\Resources\BookUsers\BookUserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListBookUsers extends ListRecords
{
    protected static string $resource = BookUserResource::class;

    public function getTabs(): array
    {
        return [
            'requested' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'requested'))
                ->icon('heroicon-o-clock')
                ->badge(
                    fn () => auth()->user()->books()->where('status', 'requested')->count()
                ),
            'borrowed' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'borrowed'))
                ->icon('heroicon-o-book-open')
                ->badge(
                    fn () => auth()->user()->books()->where('status', 'borrowed')->count()
                ),
            'returned' => Tab::make()
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'returned'))
                ->icon('heroicon-o-check-circle')
                ->badge(
                    fn () => auth()->user()->books()->where('status', 'returned')->count()
                ),
        ];
    }
}
