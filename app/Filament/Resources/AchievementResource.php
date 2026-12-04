<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AchievementResource\Pages;
use App\Models\Achievement;
use App\Support\Filament\OptimizedImageUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AchievementResource extends Resource
{
    protected static ?string $model = Achievement::class;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static ?string $navigationGroup = 'SDM & Fasilitas';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Prestasi Siswa';

    protected static ?string $modelLabel = 'Prestasi Siswa';

    public static function getPluralLabel(): string
    {
        return 'Prestasi Siswa';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Detail Prestasi Madrasah')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Nama Kejuaraan / Prestasi')
                            ->required()
                            ->maxLength(200)
                            ->columnSpanFull(),
                        TextInput::make('student_name')
                            ->label('Nama Siswa / Tim')
                            ->maxLength(150)
                            ->nullable(),
                        TextInput::make('rank')
                            ->label('Peringkat / Medali')
                            ->placeholder('Contoh: Juara 1 / Medali Emas')
                            ->maxLength(80)
                            ->nullable(),
                        Select::make('level')
                            ->label('Tingkat')
                            ->options([
                                'Kota/Kabupaten' => 'Kota/Kabupaten',
                                'Provinsi' => 'Provinsi',
                                'Nasional' => 'Nasional',
                                'Internasional' => 'Internasional',
                            ])
                            ->required(),
                        TextInput::make('year')
                            ->label('Tahun')
                            ->numeric()
                            ->default((int) date('Y'))
                            ->minValue(2000)
                            ->maxValue((int) date('Y') + 1)
                            ->required(),
                        TextInput::make('organizer')
                            ->label('Penyelenggara')
                            ->maxLength(150)
                            ->nullable(),
                        TextInput::make('category')
                            ->label('Bidang')
                            ->placeholder('Contoh: Akademik / Sains / Keagamaan / Olahraga')
                            ->maxLength(80)
                            ->nullable(),
                        OptimizedImageUpload::make('image', 'uploads/prestasi', maxWidth: 1200, recommendedRatio: '4:3')
                            ->label('Foto Dokumentasi / Sertifikat')
                            ->nullable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Foto')
                    ->disk('public')
                    ->width(60)
                    ->height(44),
                TextColumn::make('title')
                    ->label('Prestasi')
                    ->limit(36)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('student_name')
                    ->label('Siswa / Tim')
                    ->limit(25)
                    ->searchable(),
                TextColumn::make('rank')
                    ->label('Peringkat')
                    ->badge()
                    ->color('success'),
                TextColumn::make('level')
                    ->label('Tingkat')
                    ->badge()
                    ->color('warning')
                    ->sortable(),
                TextColumn::make('year')
                    ->label('Tahun')
                    ->sortable(),
            ])
            ->defaultSort('year', 'desc')
            ->filters([
                SelectFilter::make('level')
                    ->label('Tingkat')
                    ->options([
                        'Kota/Kabupaten' => 'Kota/Kabupaten',
                        'Provinsi' => 'Provinsi',
                        'Nasional' => 'Nasional',
                        'Internasional' => 'Internasional',
                    ]),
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
            'index' => Pages\ListAchievements::route('/'),
            'create' => Pages\CreateAchievement::route('/create'),
            'edit' => Pages\EditAchievement::route('/{record}/edit'),
        ];
    }
}
