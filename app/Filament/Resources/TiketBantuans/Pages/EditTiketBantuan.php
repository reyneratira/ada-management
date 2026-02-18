<?php

namespace App\Filament\Resources\TiketBantuans\Pages;

use App\Filament\Resources\TiketBantuans\TiketBantuanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTiketBantuan extends EditRecord
{
    protected static string $resource = TiketBantuanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
