<?php

namespace App\Filament\Resources\TiketBantuans\Pages;

use App\Filament\Resources\TiketBantuans\TiketBantuanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTiketBantuans extends ListRecords
{
    protected static string $resource = TiketBantuanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
