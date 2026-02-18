<?php

namespace App\Filament\Resources\TiketBantuans;

use App\Filament\Resources\TiketBantuans\Pages\CreateTiketBantuan;
use App\Filament\Resources\TiketBantuans\Pages\EditTiketBantuan;
use App\Filament\Resources\TiketBantuans\Pages\ListTiketBantuans;
use App\Filament\Resources\TiketBantuans\Schemas\TiketBantuanForm;
use App\Filament\Resources\TiketBantuans\Tables\TiketBantuansTable;
use App\Models\TiketBantuan;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TiketBantuanResource extends Resource
{
    protected static string | \UnitEnum | null $navigationGroup = 'Operasional';
    protected static ?int $navigationSort = 2; // Urutan ke-2 di grup ini
    protected static ?string $model = TiketBantuan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Lifebuoy;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Pelapor')
                    ->required(),
                Select::make('kategori')
                    ->options([
                        'teknis' => 'Masalah Teknis',
                        'akun' => 'Masalah Akun',
                        'lainnya' => 'Lainnya',
                    ])
                    ->required(),
                Textarea::make('deskripsi')
                    ->required()
                    ->columnSpanFull()
                    ->label('Deskripsi Masalah'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Pelapor')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('kategori')
                    ->badge(),
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime()
                    ->sortable(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTiketBantuans::route('/'),
            'create' => CreateTiketBantuan::route('/create'),
            'edit' => EditTiketBantuan::route('/{record}/edit'),
        ];
    }
}
