<?php

namespace App\Filament\Resources;

use App\Models\KartuKeluarga;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Filament\Resources\KartuKeluargaResource\Pages;

class KartuKeluargaResource extends Resource
{
    protected static ?string $model = KartuKeluarga::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'KARTU KELUARGA';
    protected static ?string $modelLabel = 'KARTU KELUARGA';
    protected static ?string $pluralModelLabel = 'KARTU KELUARGA';

    public static function form(Form $form): Form
    {
        return $form->schema([
            FileUpload::make('foto')
                ->label('Foto KK')
                ->image()
                ->directory('kartu-keluarga')
                ->visibility('public')
                ->required(),

            Forms\Components\TextInput::make('nomor_kk')
                ->label('Nomor KK')
                ->required(),

            Forms\Components\TextInput::make('nama_kepala_keluarga')
                ->label('Nama Kepala Keluarga')
                ->required(),

            Forms\Components\TextInput::make('alamat')
                ->required(),

            Forms\Components\TextInput::make('rt_rw')
                ->label('RT/RW')
                ->required(),

            Forms\Components\TextInput::make('kode_pos')
                ->required(),

            Forms\Components\TextInput::make('desa_kelurahan')
                ->label('Desa / Kelurahan')
                ->required(),

            Forms\Components\TextInput::make('kecamatan')
                ->required(),

            Forms\Components\TextInput::make('kota_kabupaten')
                ->label('Kota / Kabupaten')
                ->required(),

            Forms\Components\TextInput::make('provinsi')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor_kk')->searchable(),
                Tables\Columns\TextColumn::make('nama_kepala_keluarga')->searchable(),
                Tables\Columns\TextColumn::make('alamat'),
                Tables\Columns\TextColumn::make('rt_rw'),
                Tables\Columns\TextColumn::make('kecamatan'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKartuKeluargas::route('/'),
            'create' => Pages\CreateKartuKeluarga::route('/create'),
            'edit' => Pages\EditKartuKeluarga::route('/{record}/edit'),
        ];

    }
    public static function canCreate(): bool
    {
    return true;

    }

    public static function canViewAny(): bool
    {
    return true;

    }
}