<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RequestLaguResource\Pages;
use App\Filament\Resources\RequestLaguResource\RelationManagers;
use App\Models\RequestLagu;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RequestLaguResource extends Resource
{
    protected static ?string $model = RequestLagu::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('lagu')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('pesan')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('created_at')
                ->label('Waktu Masuk')
                ->dateTime('d M Y, H:i')
                ->sortable(),
            Tables\Columns\TextColumn::make('nama')
                ->label('Nama Pengirim')
                ->searchable(),
            Tables\Columns\TextColumn::make('lagu')
                ->label('Request Lagu')
                ->searchable(),
            Tables\Columns\TextColumn::make('pesan')
                ->label('Pesan/Salam')
                ->wrap() // Biar pesannya turun ke bawah kalau kepanjangan
                ->searchable(),
        ])
        ->defaultSort('created_at', 'desc'); // Otomatis urutkan dari yang paling baru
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
            'index' => Pages\ListRequestLagus::route('/'),
            'create' => Pages\CreateRequestLagu::route('/create'),
            'edit' => Pages\EditRequestLagu::route('/{record}/edit'),
        ];
    }
}
