<?php

namespace App\Filament\Resources\Absensis;

use App\Filament\Exports\AbsensiExporter;
use App\Filament\Resources\Absensis\Pages\CreateAbsensi;
use App\Filament\Resources\Absensis\Pages\EditAbsensi;
use App\Filament\Resources\Absensis\Pages\ListAbsensis;
use App\Models\Absensi;
use App\Models\Cabang;
use BackedEnum;
use Filament\Actions\ExportAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AbsensiResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'Operasional';

    protected static ?int $navigationSort = 1; // Urutan ke-1 di grup ini

    protected static ?string $model = Absensi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Clock;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data & Lokasi')
                    ->components([
                        // 1. FILTER CABANG (Auto-Input Lat/Long)
                        Select::make('cabang_filter')
                            ->label('Pilih Cabang')
                            ->options(function () {
                                $user = auth()->user();

                                // 1. Jika Owner, tampilkan SEMUA cabang
                                if ($user->role === 'owner') {
                                    return Cabang::pluck('name', 'id');
                                }

                                // 2. Jika Admin, tampilkan cabang Sesuai Region-nya
                                if ($user->role === 'admin') {
                                    return Cabang::query()
                                        ->where('region_id', $user->region_id)
                                        ->pluck('name', 'id');
                                }

                                // 3. Jika Koordinator, tampilkan cabang dia saja (opsional)
                                if ($user->role === 'koordinator_cabang') {
                                    return Cabang::query()
                                        ->where('id', $user->cabang_id)
                                        ->pluck('name', 'id');
                                }

                                return [];
                            })
                            ->searchable()
                            ->preload()
                            ->live()
                            ->dehydrated(false)
                            ->afterStateHydrated(function ($component, $state, ?Model $record) {
                                if ($record && $record->user_id) {
                                    $user = $record->user;
                                    if ($user && $user->cabang_id) {
                                        $component->state($user->cabang_id);
                                    }
                                }
                            })
                            ->afterStateUpdated(function ($state, $set) {
                                // Reset user saat ganti cabang
                                $set('user_id', null);

                                // AUTO-INPUT LOGIC:
                                if ($state) {
                                    // Ambil data cabang berdasarkan ID yang dipilih
                                    $cabang = Cabang::find($state);

                                    if ($cabang) {
                                        // Asumsi nama kolom di tabel cabang adalah 'latitude' & 'longitude'
                                        // Sesuaikan jika nama kolomnya beda (misal: 'lat', 'long')
                                        $set('lokasi_lat', $cabang->latitude ?? 0);
                                        $set('lokasi_long', $cabang->longitude ?? 0);
                                    }
                                }
                            }),

                        // 2. INPUT USER (Filtered)
                        Select::make('user_id')
                            ->label('Karyawan')
                            ->relationship(
                                name: 'user',
                                titleAttribute: 'name',
                                modifyQueryUsing: function (Builder $query, $get) {
                                    $cabangId = $get('cabang_filter');
                                    if (! $cabangId) {
                                        return $query->whereNull('id');
                                    }

                                    return $query->where('cabang_id', $cabangId);
                                }
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->disabled(fn ($get) => ! $get('cabang_filter'))
                            ->placeholder(fn ($get) => $get('cabang_filter') ? 'Pilih Karyawan...' : 'Pilih Cabang Dahulu'),

                        // 3. LATITUDE (Auto-Input)
                        TextInput::make('lokasi_lat')
                            ->label('Latitude')
                            ->numeric()
                            ->required()
                            ->readOnly(),

                        // 4. LONGITUDE (Auto-Input)
                        TextInput::make('lokasi_long')
                            ->label('Longitude')
                            ->numeric()
                            ->required()
                            ->readOnly(),

                    ])->columns(2),

                Section::make('Detail Kehadiran')
                    ->components([
                        DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->default(now())
                            ->required(),

                        Select::make('status')
                            ->options([
                                'hadir' => 'Hadir',
                                'izin' => 'Izin',
                                'sakit' => 'Sakit',
                                'alpha' => 'Alpha',
                                'cuti' => 'Cuti',
                            ])
                            ->default('hadir')
                            ->live()
                            ->required(),

                        TimePicker::make('jam_masuk')
                            ->label('Jam Masuk')
                            ->seconds(false)
                            ->required(condition: fn ($get) => $get('status') === 'hadir'),

                        TimePicker::make('jam_keluar')
                            ->label('Jam Keluar')
                            ->seconds(false),

                        Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Nama Karyawan')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('tanggal')
                    ->date()
                    ->sortable(),
                TextColumn::make('jam_masuk')
                    ->label('Jam Masuk')
                    ->time()
                    ->sortable(),
                TextColumn::make('jam_keluar')
                    ->label('Jam Keluar')
                    ->time()
                    ->sortable(),
                TextColumn::make('status')
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'hadir' => 'success',
                        'izin' => 'warning',
                        'sakit' => 'primary',
                        'alpha' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Filter::make('rentang_tanggal')
                    ->form([
                        DatePicker::make('dari_tanggal')->label('Dari Tanggal'),
                        DatePicker::make('sampai_tanggal')->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari_tanggal'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '>=', $date))
                            ->when(
                                $data['sampai_tanggal'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '<=', $date));
                    }),
            ])
            ->headerActions([
                ExportAction::make()
                    ->exporter(AbsensiExporter::class)
                    ->label('Download Laporan Absensi')
                    ->color('success')
                    ->icon('heroicon-o-arrow-down-tray'),
                // Action::make('cek_rls')
                //     ->label('Cek RLS')
                //     ->action(function () {
                //         // Cek user yang sedang aktif di DB via Session Variable
                //         $dbUser = DB::scalar("SELECT current_setting('app.current_user_id', true)");

                //         $isSuper = DB::scalar('SELECT rolbypassrls FROM pg_roles WHERE rolname = current_user');

                //         $count = Absensi::count();

                //         Notification::make()
                //             ->title('Diagnosa RLS')
                //             ->body(
                //                 'ID User: '.($dbUser ?? 'NULL')."\n".
                //                 'Bypass RLS: '.($isSuper ? 'YA (BAHAYA)' : 'TIDAK')."\n".
                //                 'Data Terlihat: '.$count.' Baris'
                //             )
                //             ->persistent()
                //             ->send();
                //     })
                //     ->color('secondary')
                //     ->icon('heroicon-o-shield-check'),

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
            'index' => ListAbsensis::route('/'),
            'create' => CreateAbsensi::route('/create'),
            'edit' => EditAbsensi::route('/{record}/edit'),
        ];
    }
}
