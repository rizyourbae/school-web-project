<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DownloadResource\Pages;
use App\Models\Download;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class DownloadResource extends Resource
{
    protected static ?string $model = Download::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-arrow-down';

    protected static ?string $navigationGroup = 'Publikasi & Media';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Pusat Unduhan';

    protected static ?string $modelLabel = 'Dokumen Unduhan';

    public static function getPluralLabel(): string
    {
        return 'Pusat Unduhan';
    }

    /**
     * @return array<string, string>
     */
    public static function categoryOptions(): array
    {
        return [
            'Kalender Akademik' => 'Kalender Akademik',
            'Brosur SPMB' => 'Brosur SPMB / PPDB',
            'Jadwal Ujian' => 'Jadwal Ujian',
            'Tata Tertib' => 'Tata Tertib Madrasah',
            'Surat Edaran' => 'Surat Edaran',
            'Lainnya' => 'Dokumen Lainnya',
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function resolveFileSize(array $data): array
    {
        $path = $data['file_path'] ?? null;
        if (is_string($path) && $path !== '' && Storage::disk('public')->exists($path)) {
            $data['file_size'] = Storage::disk('public')->size($path);
        }

        return $data;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Detail Dokumen Resmi')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Dokumen')
                            ->required()
                            ->maxLength(200),
                        Select::make('category')
                            ->label('Kategori Dokumen')
                            ->options(self::categoryOptions())
                            ->required(),
                        Textarea::make('description')
                            ->label('Keterangan Singkat')
                            ->rows(2)
                            ->nullable()
                            ->columnSpanFull(),
                        FileUpload::make('file_path')
                            ->label('Berkas Dokumen')
                            ->disk('public')
                            ->directory('uploads/downloads')
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/msword',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'image/webp',
                                'image/jpeg',
                                'image/png',
                            ])
                            ->maxSize(10240)
                            ->helperText('Format PDF, Word, Excel, atau gambar (maks. 10 MB).')
                            ->required()
                            ->columnSpanFull(),
                        Toggle::make('is_active')
                            ->label('Tampilkan untuk Publik')
                            ->default(true)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Dokumen')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->sortable(),
                TextColumn::make('formatted_size')
                    ->label('Ukuran'),
                TextColumn::make('download_count')
                    ->label('Unduhan')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->defaultSort('id', 'desc')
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
            'index' => Pages\ListDownloads::route('/'),
            'create' => Pages\CreateDownload::route('/create'),
            'edit' => Pages\EditDownload::route('/{record}/edit'),
        ];
    }
}
