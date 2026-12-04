<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BerandaResource\Pages;
use App\Models\Beranda;
use App\Support\ImageUploadOptimizer;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class BerandaResource extends Resource
{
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
                        FileUpload::make('header')
                            ->label('Header Website')
                            ->disk('public')
                            ->directory('documents/gambar')
                            ->image()
                            ->imageEditor()
                            ->imagePreviewHeight('150')
                            ->maxSize(5120)
                            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => ImageUploadOptimizer::saveAsWebp($file, 'documents/gambar', maxWidth: 1600))
                            ->nullable()
                            ->columnSpanFull(),
                        TextInput::make('judul_1')
                            ->label('Judul Pertama')
                            ->required(),
                        TextInput::make('judul_2')
                            ->label('Judul Kedua')
                            ->required(),
                    ]),

                Section::make('Poin Keunggulan (Why Choose Us)')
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
            'index' => Pages\ListBerandas::route('/'),
            'create' => Pages\CreateBeranda::route('/create'),
            'edit' => Pages\EditBeranda::route('/{record}/edit'),
        ];
    }
}
