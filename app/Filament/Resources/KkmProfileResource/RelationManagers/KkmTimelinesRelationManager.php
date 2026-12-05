<?php

namespace App\Filament\Resources\KkmProfileResource\RelationManagers;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KkmTimelinesRelationManager extends RelationManager
{
    protected static string $relationship = 'timelines';

    protected static ?string $title = 'Linimasa KKM-MA';

    protected static ?string $modelLabel = 'Linimasa';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('tahun')
                    ->label('Tahun')
                    ->required()
                    ->maxLength(20),
                Textarea::make('deskripsi')
                    ->label('Keterangan')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('tahun')
            ->columns([
                TextColumn::make('tahun')->label('Tahun')->badge()->sortable(),
                TextColumn::make('deskripsi')->label('Keterangan')->wrap(),
            ])
            ->defaultSort('tahun', 'asc')
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('Tambah Linimasa'),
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
}
