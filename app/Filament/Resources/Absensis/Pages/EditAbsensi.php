<?php

namespace App\Filament\Resources\Absensis\Pages;

use App\Filament\Resources\Absensis\AbsensiResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;

class EditAbsensi extends EditRecord
{
    protected static string $resource = AbsensiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    public function mount(int | string $record): void
    {
        // 1. Set Session RLS agar database mengenali siapa yang login
        $userId = auth()->id();
        if ($userId) {
            DB::statement("SELECT set_config('app.current_user_id', ?, false)", [$userId]);
        }

        // 2. Panggil parent::mount agar Filament lanjut mengambil data record
        parent::mount($record);
    }
}
