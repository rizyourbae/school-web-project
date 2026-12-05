<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KkmLeaderResource\Pages;
use App\Models\KkmLeader;
use App\Support\Filament\OptimizedImageUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KkmLeaderResource extends Resource
{
    protected static ?string $model = KkmLeader::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'KKM-MA';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Pengurus KKM-MA';

    protected static ?string $modelLabel = 'Pengurus KKM-MA';

    public static function getPluralLabel(): string
    {
        return 'Pengurus KKM-MA';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Data Pengurus KKM-MA')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nama')
                            ->label('Nama Lengkap & Gelar')
                            ->required()
                            ->maxLength(150),
                        TextInput::make('jabatan')
                            ->label('Jabatan')
                            ->placeholder('Contoh: Ketua KKM-MA / Sekretaris Jenderal')
                            ->required()
                            ->maxLength(150),
                        OptimizedImageUpload::make('foto', 'uploads/kkm/leaders', maxWidth: 800, recommendedRatio: '3:4')
                            ->label('Foto Pengurus')
                            ->nullable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jabatan')
                    ->label('Jabatan')
                    ->badge()
                    ->color('success')
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListKkmLeaders::route('/'),
            'create' => Pages\CreateKkmLeader::route('/create'),
            'edit' => Pages\EditKkmLeader::route('/{record}/edit'),
        ];
    }
}
