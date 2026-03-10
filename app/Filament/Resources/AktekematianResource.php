<?php

namespace App\Filament\Resources;

use App\Models\Aktekematian;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;

use Filament\Tables\Columns\TextColumn;

use App\Filament\Resources\AktekematianResource\Pages;

class AktekematianResource extends Resource
{
    protected static ?string $model = Aktekematian::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'AKTE KEMATIAN';
    protected static ?string $modelLabel = 'AKTE KEMATIAN';
    protected static ?string $pluralModelLabel = 'AKTE KEMATIAN';

    public static function form(Form $form): Form
    {
        return $form
        ->schema([

            Section::make('Data Almarhum')
            ->schema([

                TextInput::make('nik'),

                TextInput::make('nama_lengkap'),

                Select::make('jenis_kelamin')
                ->options([
                    'Laki-laki'=>'Laki-laki',
                    'Perempuan'=>'Perempuan'
                ]),

                DatePicker::make('tanggal_lahir')

            ])->columns(2),

            Section::make('Data Kematian')
            ->schema([

                DatePicker::make('tanggal_kematian'),

                TextInput::make('tempat_kematian'),

                TextInput::make('sebab_kematian')

            ])->columns(2),

            Section::make('Data Pelapor')
            ->schema([

                TextInput::make('nama_pelapor'),

                TextInput::make('hubungan_pelapor'),

                Textarea::make('alamat_pelapor')

            ])->columns(2)

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([

            TextColumn::make('nama_lengkap')->searchable(),

            TextColumn::make('nik'),

            TextColumn::make('tanggal_kematian'),

            TextColumn::make('tempat_kematian')

        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAktekematians::route('/'),
            'create' => Pages\CreateAktekematian::route('/create'),
            'edit' => Pages\EditAktekematian::route('/{record}/edit'),
        ];
    }
}