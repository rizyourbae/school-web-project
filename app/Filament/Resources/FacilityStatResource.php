<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FacilityStatResource\Pages;
use App\Models\FacilityStat;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FacilityStatResource extends Resource
{
    protected static ?string $model = FacilityStat::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationGroup = 'SDM & Fasilitas';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Statistik Fasilitas';

    protected static ?string $modelLabel = 'Statistik Fasilitas';

    public static function getPluralLabel(): string
    {
        return 'Statistik Fasilitas';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Statistik Fasilitas')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')->label('Judul')->required(),
                        TextInput::make('value')->label('Nilai')->numeric()->nullable(),
                        TextInput::make('suffix')->label('Sufiks')->nullable(),
                        TextInput::make('subtitle')->label('Subjudul')->nullable(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Judul'),
                TextColumn::make('value')->label('Nilai'),
                TextColumn::make('suffix')->label('Sufiks'),
                TextColumn::make('subtitle')->label('Subjudul'),
            ])
            ->filters([])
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

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFacilityStats::route('/'),
            'create' => Pages\CreateFacilityStat::route('/create'),
            'edit' => Pages\EditFacilityStat::route('/{record}/edit'),
        ];
    }
}
