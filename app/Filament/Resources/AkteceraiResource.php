<?php

namespace App\Filament\Resources;

use App\Models\Aktecerai;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;

use Filament\Tables\Columns\TextColumn;

use App\Filament\Resources\AkteceraiResource\Pages;

class AkteceraiResource extends Resource
{
    protected static ?string $model = Aktecerai::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'AKTE CERAI';
    protected static ?string $modelLabel = 'AKTE CERAI';
    protected static ?string $pluralModelLabel = 'AKTE CERAI';

    public static function form(Form $form): Form
    {
        return $form
        ->schema([

            Section::make('Data Suami')
            ->schema([

                TextInput::make('nama_suami')
                    ->required()

            ]),

            Section::make('Data Istri')
            ->schema([

                TextInput::make('nama_istri')
                    ->required()

            ]),

            Section::make('Data Pernikahan')
            ->schema([

                DatePicker::make('tanggal_pernikahan'),

            ]),

            Section::make('Data Perceraian')
            ->schema([

                TextInput::make('nomor_akta'),

                DatePicker::make('tanggal_pencatatan'),

                DatePicker::make('tanggal_perceraian'),

                TextInput::make('nomor_putusan_pengadilan')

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

            TextColumn::make('tanggal_perceraian'),

            TextColumn::make('nomor_putusan_pengadilan')

        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAktecerais::route('/'),
            'create' => Pages\CreateAktecerai::route('/create'),
            'edit' => Pages\EditAktecerai::route('/{record}/edit'),
        ];
    }
}