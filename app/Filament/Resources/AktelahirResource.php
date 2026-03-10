<?php

namespace App\Filament\Resources;

use App\Models\Aktelahir;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;

use Filament\Tables\Columns\TextColumn;

use App\Filament\Resources\AktelahirResource\Pages;

class AktelahirResource extends Resource
{
    protected static ?string $model = Aktelahir::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'AKTE KELAHIRAN';
    protected static ?string $modelLabel = 'AKTE KELAHIRAN';
    protected static ?string $pluralModelLabel = 'AKTE KELAHIRAN';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Section::make('Data Bayi')
                ->schema([

                    TextInput::make('nama_lengkap')
                        ->required(),

                    Select::make('jenis_kelamin')
                        ->options([
                            'Laki-laki'=>'Laki-laki',
                            'Perempuan'=>'Perempuan'
                        ])
                        ->required(),

                    DatePicker::make('tanggal_lahir')
                        ->required(),

                    TextInput::make('anak_ke')
                        ->numeric(),

                    Select::make('tempat_dilahirkan')
                        ->options([
                            'Rumah'=>'Rumah',
                            'Rumah Sakit'=>'Rumah Sakit',
                            'Puskesmas'=>'Puskesmas',
                            'Bidan'=>'Bidan',
                            'Lainnya'=>'Lainnya'
                        ])

                ])->columns(2),

                Section::make('Data Ibu')
                ->schema([

                    TextInput::make('nik_ibu')->maxLength(16),

                    TextInput::make('nama_ibu'),

                    DatePicker::make('tanggal_lahir_ibu'),

                    TextInput::make('pekerjaan_ibu'),

                    Textarea::make('alamat_ibu')

                ])->columns(2),

                Section::make('Data Ayah')
                ->schema([

                    TextInput::make('nik_ayah')->maxLength(16),

                    TextInput::make('nama_ayah'),

                    DatePicker::make('tanggal_lahir_ayah'),

                    TextInput::make('pekerjaan_ayah'),

                    Textarea::make('alamat_ayah')

                ])->columns(2),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('nama_lengkap')
                    ->searchable(),

                TextColumn::make('jenis_kelamin'),

                TextColumn::make('tanggal_lahir'),

                TextColumn::make('nama_ibu'),

                TextColumn::make('nama_ayah'),

            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAktelahirs::route('/'),
            'create' => Pages\CreateAktelahir::route('/create'),
            'edit' => Pages\EditAktelahir::route('/{record}/edit'),
        ];
    }
}