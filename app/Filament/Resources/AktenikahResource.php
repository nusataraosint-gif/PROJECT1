<?php

namespace App\Filament\Resources;

use App\Models\Aktenikah;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;

use Filament\Tables\Columns\TextColumn;

use App\Filament\Resources\AktenikahResource\Pages;

class AktenikahResource extends Resource
{
    protected static ?string $model = Aktenikah::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'AKTE NIKAH';
    protected static ?string $modelLabel = 'AKTE NIKAH';
    protected static ?string $pluralModelLabel = 'AKTE NIKAH';

    public static function form(Form $form): Form
    {
        return $form
        ->schema([

            Section::make('Data Suami')
            ->schema([

                TextInput::make('nik_suami')
                    ->maxLength(16),

                TextInput::make('nama_suami')
                    ->required(),

                DatePicker::make('tanggal_lahir_suami'),

                TextInput::make('pekerjaan_suami')

            ])->columns(2),

            Section::make('Data Istri')
            ->schema([

                TextInput::make('nik_istri')
                    ->maxLength(16),

                TextInput::make('nama_istri')
                    ->required(),

                DatePicker::make('tanggal_lahir_istri'),

                TextInput::make('pekerjaan_istri')

            ])->columns(2),

            Section::make('Data Pernikahan')
            ->schema([

                TextInput::make('nomor_akta'),

                DatePicker::make('tanggal_pencatatan'),

                DatePicker::make('tanggal_pernikahan'),

                TextInput::make('tempat_pernikahan')

            ])->columns(2),

            Section::make('Data Administrasi')
            ->schema([

                TextInput::make('desa'),

                TextInput::make('kecamatan'),

                TextInput::make('kabupaten'),

                TextInput::make('provinsi')

            ])->columns(2),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([

            TextColumn::make('nama_suami')
                ->searchable(),

            TextColumn::make('nama_istri')
                ->searchable(),

            TextColumn::make('tanggal_pernikahan'),

            TextColumn::make('tempat_pernikahan')

        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAktenikahs::route('/'),
            'create' => Pages\CreateAktenikah::route('/create'),
            'edit' => Pages\EditAktenikah::route('/{record}/edit'),
        ];
    }
}