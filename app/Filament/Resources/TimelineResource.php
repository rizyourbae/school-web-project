<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TimelineResource\Pages;
use App\Models\Timeline;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TimelineResource extends Resource
{
    protected static ?string $model = Timeline::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'Beranda & Profil';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Linimasa Sejarah';

    protected static ?string $modelLabel = 'Linimasa Sejarah';

    public static function getPluralLabel(): string
    {
        return 'Linimasa Sejarah';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Data Linimasa')
                ->columns(2)
                ->schema([
                    Select::make('profile_id')
                        ->label('Profil Madrasah')
                        ->relationship('profile', 'judul_besar')
                        ->required()
                        ->searchable()
                        ->preload(),
                    TextInput::make('tahun')
                        ->label('Tahun')
                        ->required()
                        ->numeric()
                        ->minValue(1900)
                        ->maxValue((int) date('Y') + 10),
                    Textarea::make('keterangan')
                        ->label('Keterangan')
                        ->required()
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('profile.judul_besar')->label('Profil'),
                TextColumn::make('tahun')->sortable()->searchable(),
                TextColumn::make('keterangan')->limit(50)->wrap(),
                TextColumn::make('updated_at')->label('Diperbarui')->dateTime('d M Y, H:i'),
            ])
            ->defaultSort('tahun', 'asc')
            ->paginated([10, 25, 50])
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
            'index' => Pages\ListTimelines::route('/'),
            'create' => Pages\CreateTimeline::route('/create'),
            'edit' => Pages\EditTimeline::route('/{record}/edit'),
        ];
    }
}
