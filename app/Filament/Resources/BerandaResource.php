<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BerandaResource\Pages;
use App\Filament\Resources\Concerns\InteractsWithSingletonResource;
use App\Models\Beranda;
use App\Support\Filament\OptimizedImageUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BerandaResource extends Resource
{
    use InteractsWithSingletonResource;

    protected static ?string $model = Beranda::class;

    protected static ?string $navigationIcon = 'heroicon-o-home-modern';

    protected static ?string $navigationGroup = 'Beranda & Profil';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Pengaturan Beranda';

    protected static ?string $modelLabel = 'Pengaturan Beranda';

    public static function getPluralLabel(): string
    {
        return 'Pengaturan Beranda';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Hero & Judul Utama')
                    ->columns(2)
                    ->schema([
                        OptimizedImageUpload::make('header', 'documents/gambar', maxWidth: 1600, recommendedRatio: '16:9')
                            ->label('Header Website')
                            ->nullable()
                            ->columnSpanFull(),
                        TextInput::make('judul_1')
                            ->label('Judul Pertama')
                            ->required(),
                        TextInput::make('judul_2')
                            ->label('Judul Kedua')
                            ->required(),
                    ]),

                Section::make('Poin Keunggulan Madrasah')
                    ->columns(2)
                    ->schema([
                        TextInput::make('keterangan_1')
                            ->label('Keterangan 1')
                            ->required(),
                        TextInput::make('keterangan_2')
                            ->label('Keterangan 2')
                            ->required(),
                        TextInput::make('keterangan_3')
                            ->label('Keterangan 3')
                            ->required(),
                        TextInput::make('keterangan_4')
                            ->label('Keterangan 4')
                            ->required(),
                    ]),

                Section::make('Visi, Misi & Nilai')
                    ->columns(1)
                    ->schema([
                        Textarea::make('visi_depan')
                            ->label('Isi Visi')
                            ->rows(2)
                            ->required(),
                        Textarea::make('misi_depan')
                            ->label('Isi Misi')
                            ->rows(2)
                            ->required(),
                        Textarea::make('nilai_depan')
                            ->label('Isi Nilai')
                            ->rows(2)
                            ->required(),
                    ]),

                Section::make('Banner Pengumuman Penting')
                    ->description('Tampilkan strip pengumuman mendesak (misalnya info SPMB, libur, atau jadwal ujian) di beranda.')
                    ->columns(2)
                    ->schema([
                        Toggle::make('announcement_active')
                            ->label('Aktifkan Banner Pengumuman')
                            ->default(false)
                            ->columnSpanFull(),
                        TextInput::make('announcement_title')
                            ->label('Label / Judul Singkat')
                            ->placeholder('Contoh: Info SPMB 2026')
                            ->maxLength(120),
                        TextInput::make('announcement_label')
                            ->label('Teks Tombol CTA (Opsional)')
                            ->placeholder('Contoh: Lihat Panduan')
                            ->maxLength(80),
                        TextInput::make('announcement_text')
                            ->label('Isi Pengumuman')
                            ->placeholder('Pendaftaran jalur MAN PK dan Reguler dibuka mulai...')
                            ->maxLength(400)
                            ->columnSpanFull(),
                        TextInput::make('announcement_url')
                            ->label('Tautan Tujuan (Opsional)')
                            ->placeholder('https://ppdb.man2samarinda.sch.id/ atau /spmb')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('header')
                    ->label('Header Website')
                    ->disk('public')
                    ->width(100)
                    ->height(60)
                    ->toggleable(),
                TextColumn::make('judul_1')
                    ->label('Judul Pertama')
                    ->limit(30)
                    ->toggleable(),
                TextColumn::make('judul_2')
                    ->label('Judul Kedua')
                    ->limit(30)
                    ->toggleable(),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y, H:i')
                    ->toggleable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBerandas::route('/'),
            'create' => Pages\CreateBeranda::route('/create'),
            'edit' => Pages\EditBeranda::route('/{record}/edit'),
        ];
    }
}
