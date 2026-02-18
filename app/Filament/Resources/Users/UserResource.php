<?php

namespace App\Filament\Resources\Users;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 3; // Urutan ke-3 di grup ini

    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::UserGroup;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->password()
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context): bool => $context === 'create'),

                // Field Role
                Select::make('role')
                    ->options(function () {
                        // Opsi dasar
                        $roles = [
                            'admin' => 'Admin',
                            'koordinator' => 'Koordinator',
                            'karyawan' => 'Karyawan',
                        ];

                        // HANYA Owner asli yang boleh melihat opsi 'Owner'
                        // dan mengangkat orang lain jadi Owner
                        if (auth()->user()->role === 'owner') {
                            $roles['owner'] = 'Owner';
                        }

                        return $roles;
                    })
                    ->required()
                    ->native(false)
                    ->live(),

                Select::make('region_id')
                    ->relationship('region', 'name')
                    ->label('Wilayah')
                    ->searchable()
                    ->preload()
                    ->required(fn ($get) => ! $get('role') === 'owner')
                    ->helperText('Wajib diisi sesuai penempatan user di region masing-masing'),

                // Field Cabang
                Select::make('cabang_id')
                    ->relationship('cabang', 'name')
                    ->label('Penempatan Cabang')
                    ->searchable()
                    ->preload()
                    ->required(fn ($get) => ! in_array($get('role'), ['admin', 'owner']))
                    ->helperText('Wajib diisi sesuai penempatan user di cabang masing-masing')
                    ->disabled(fn ($get) => ! in_array($get('role'), ['koordinator_cabang', 'karyawan'])),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->searchable()
                    ->icon('heroicon-m-envelope'),
                TextColumn::make('role')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'owner' => 'info',
                        'admin' => 'danger',
                        'koordinator_cabang' => 'warning',
                        'karyawan' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('cabang.name')
                    ->label('Cabang')
                    ->placeholder('Wilayah')
                    ->sortable(),

                TextColumn::make('region.name')
                    ->label('Wilayah')
                    ->placeholder('Pusat')
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
