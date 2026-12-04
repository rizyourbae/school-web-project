<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExtracurricularResource\Pages;
use App\Models\Extracurricular;
use App\Support\Filament\OptimizedImageUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ExtracurricularResource extends Resource
{
    protected static ?string $model = Extracurricular::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationGroup = 'SDM & Fasilitas';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Ekstrakurikuler';

    protected static ?string $modelLabel = 'Ekstrakurikuler';

    public static function getPluralLabel(): string
    {
        return 'Ekstrakurikuler';
    }

    /**
     * @return array<int, string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'category', 'coach', 'location'];
    }

    /**
     * @return array<string, string>
     */
    public static function getGlobalSearchResultDetails(Model $record): array
    {
        /** @var Extracurricular $record */
        return [
            'Kategori' => $record->category ?: '-',
            'Pembina' => $record->coach ?: '-',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function categoryOptions(): array
    {
        return [
            'Keagamaan' => 'Keagamaan',
            'Kepemimpinan & Bela Negara' => 'Kepemimpinan & Bela Negara',
            'Akademik & Sains' => 'Akademik & Sains',
            'Olahraga' => 'Olahraga',
            'Seni & Budaya' => 'Seni & Budaya',
            'Kemanusiaan' => 'Kemanusiaan',
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Detail Ekstrakurikuler')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Ekstrakurikuler')
                            ->required()
                            ->maxLength(150),
                        Select::make('category')
                            ->label('Kategori')
                            ->options(self::categoryOptions())
                            ->searchable()
                            ->required(),
                        TextInput::make('coach')
                            ->label('Nama Pembina')
                            ->maxLength(150)
                            ->nullable(),
                        TextInput::make('schedule')
                            ->label('Jadwal Latihan')
                            ->placeholder('Contoh: Sabtu, 15.00 - 17.00 WITA')
                            ->maxLength(150)
                            ->nullable(),
                        TextInput::make('location')
                            ->label('Lokasi Latihan')
                            ->placeholder('Contoh: Lapangan Utama / Aula')
                            ->maxLength(150)
                            ->nullable(),
                        TextInput::make('order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0),
                        Textarea::make('description')
                            ->label('Deskripsi Singkat')
                            ->rows(3)
                            ->nullable()
                            ->columnSpanFull(),
                        OptimizedImageUpload::make('image', 'uploads/ekskul', maxWidth: 1200, recommendedRatio: '16:10')
                            ->label('Foto Kegiatan')
                            ->nullable()
                            ->columnSpanFull(),
                        Toggle::make('is_active')
                            ->label('Tampilkan di Halaman Publik')
                            ->default(true)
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
                    ->width(64)
                    ->height(44),
                TextColumn::make('name')
                    ->label('Ekstrakurikuler')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->sortable(),
                TextColumn::make('coach')
                    ->label('Pembina')
                    ->limit(25),
                TextColumn::make('schedule')
                    ->label('Jadwal')
                    ->limit(25),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->defaultSort('order')
            ->reorderable('order')
            ->filters([
                SelectFilter::make('category')
                    ->label('Kategori')
                    ->options(self::categoryOptions()),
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
            'index' => Pages\ListExtracurriculars::route('/'),
            'create' => Pages\CreateExtracurricular::route('/create'),
            'edit' => Pages\EditExtracurricular::route('/{record}/edit'),
        ];
    }
}
