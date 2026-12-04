<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProfileResource\Pages;
use App\Models\Profile;
use App\Support\ImageUploadOptimizer;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ProfileResource extends Resource
{
    protected static ?string $model = Profile::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationGroup = 'Beranda & Profil';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Profil Madrasah';

    protected static ?string $modelLabel = 'Profil Madrasah';

    public static function getPluralLabel(): string
    {
        return 'Profil Madrasah';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Profil')
                    ->tabs([
                        Tabs\Tab::make('Our Story')
                            ->schema([
                                TextInput::make('subjudul')
                                    ->label('Subjudul')
                                    ->required()
                                    ->columnSpanFull()
                                    ->validationMessages([
                                        'required' => 'Wajib diisi',
                                    ]),
                                TextInput::make('judul_besar')
                                    ->label('Judul Besar')
                                    ->required()
                                    ->columnSpanFull()
                                    ->validationMessages([
                                        'required' => 'Wajib diisi',
                                    ]),
                                Textarea::make('deskripsi')
                                    ->label('Deskripsi')
                                    ->required()
                                    ->rows(4)
                                    ->columnSpanFull()
                                    ->validationMessages([
                                        'required' => 'Wajib diisi',
                                    ]),
                            ]),

                        Tabs\Tab::make('Visi & Misi')
                            ->schema([
                                Textarea::make('visi')
                                    ->label('Visi')
                                    ->required()
                                    ->rows(3)
                                    ->columnSpanFull()
                                    ->validationMessages([
                                        'required' => 'Wajib diisi',
                                    ]),
                                Textarea::make('misi')
                                    ->label('Misi')
                                    ->required()
                                    ->rows(4)
                                    ->columnSpanFull()
                                    ->validationMessages([
                                        'required' => 'Wajib diisi',
                                    ]),
                            ]),

                        Tabs\Tab::make('Sambutan')
                            ->schema([
                                TextInput::make('subjudul_sambutan')
                                    ->label('Subjudul Sambutan')
                                    ->required()
                                    ->columnSpanFull()
                                    ->validationMessages([
                                        'required' => 'Wajib diisi',
                                    ]),
                                TextInput::make('judul_sambutan')
                                    ->label('Judul Sambutan')
                                    ->required()
                                    ->columnSpanFull()
                                    ->validationMessages([
                                        'required' => 'Wajib diisi',
                                    ]),
                                Textarea::make('isi_sambutan')
                                    ->label('Isi Sambutan')
                                    ->required()
                                    ->rows(4)
                                    ->columnSpanFull()
                                    ->validationMessages([
                                        'required' => 'Wajib diisi',
                                    ]),
                                FileUpload::make('foto_kepala')
                                    ->label('Foto Kepala Madrasah')
                                    ->directory('uploads/profil')
                                    ->disk('public')
                                    ->image()
                                    ->imageEditor()
                                    ->imagePreviewHeight('150')
                                    ->maxSize(5120)
                                    ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => ImageUploadOptimizer::saveAsWebp($file, 'uploads/profil', maxWidth: 800))
                                    ->openable()
                                    ->downloadable()
                                    ->columnSpanFull()
                                    ->validationMessages([
                                        'required' => 'Wajib diisi',
                                    ]),
                            ]),

                        Tabs\Tab::make('Gambar Profil')
                            ->schema([
                                FileUpload::make('gambar')
                                    ->label('Gambar Utama Profil')
                                    ->directory('uploads/profil')
                                    ->disk('public')
                                    ->image()
                                    ->imageEditor()
                                    ->imagePreviewHeight('150')
                                    ->maxSize(5120)
                                    ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => ImageUploadOptimizer::saveAsWebp($file, 'uploads/profil', maxWidth: 1600))
                                    ->openable()
                                    ->downloadable()
                                    ->columnSpanFull()
                                    ->validationMessages([
                                        'required' => 'Wajib diisi',
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul_besar')->searchable()->sortable(),
                TextColumn::make('subjudul')->limit(30),
                TextColumn::make('updated_at')->dateTime('d M Y, H:i')->label('Terakhir Diperbarui'),
            ])
            ->defaultSort('updated_at', 'desc')
            ->paginationPageOptions([10, 25, 50])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListProfiles::route('/'),
            'create' => Pages\CreateProfile::route('/create'),
            'view' => Pages\ViewProfile::route('/{record}'),
            'edit' => Pages\EditProfile::route('/{record}/edit'),
        ];
    }
}
