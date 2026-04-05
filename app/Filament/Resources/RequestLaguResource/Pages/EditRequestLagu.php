<?php

namespace App\Filament\Resources\RequestLaguResource\Pages;

use App\Filament\Resources\RequestLaguResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRequestLagu extends EditRecord
{
    protected static string $resource = RequestLaguResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
