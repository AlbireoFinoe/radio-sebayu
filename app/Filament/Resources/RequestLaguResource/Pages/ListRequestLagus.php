<?php

namespace App\Filament\Resources\RequestLaguResource\Pages;

use App\Filament\Resources\RequestLaguResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRequestLagus extends ListRecords
{
    protected static string $resource = RequestLaguResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
