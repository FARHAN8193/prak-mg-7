<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PembelianResource\Pages;
use App\Filament\Resources\PembelianResource\RelationManagers;
use App\Models\Pembelian;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;



class PembelianResource extends Resource
{
    protected static ?string $model = Pembelian::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\Card::make()
                ->schema([
                    // Pilih Pembeli
                    Forms\Components\Select::make('pembeli_id')
                        ->relationship('pembeli', 'nama') // Asumsi kolom nama ada di tabel pembeli
                        ->required()
                        ->searchable(),

                    // Tanggal Transaksi
                    Forms\Components\DatePicker::make('tanggal_pembelian')
                        ->default(now())
                        ->required(),

                    // Input Harga
                    Forms\Components\TextInput::make('total_harga')
                        ->numeric()
                        ->prefix('Rp')
                        ->required(),

                    // Catatan Tambahan
                    Forms\Components\Textarea::make('catatan')
                        ->columnSpanFull(),
                ])->columns(2)
        ]);    }

    // ✅ TAMBAHKAN DI SINI (STEP 5)
    protected static function mutateFormDataBeforeCreate(array $data): array
    {
        $total = collect($data['details'])->sum(function ($item) {
            return $item['qty'] * $item['harga'];
        });

        $data['total'] = $total;

        return $data;
    }

    // ✅ BIAR SAAT EDIT JUGA KEHITUNG
    protected static function mutateFormDataBeforeSave(array $data): array
    {
        $total = collect($data['details'])->sum(function ($item) {
            return $item['qty'] * $item['harga'];
        });

        $data['total'] = $total;

        return $data;
    }

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('pembeli.nama')
                ->label('Pembeli'),

            Tables\Columns\TextColumn::make('tanggal'),

            Tables\Columns\TextColumn::make('total')
                ->money('IDR'),
        ])
        ->filters([
            //
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ]);
}
public static function getPages(): array
{
    return [
        'index' => Pages\ListPembelians::route('/'),
        'create' => Pages\CreatePembelian::route('/create'),
        'edit' => Pages\EditPembelian::route('/{record}/edit'),
    ];
}
}