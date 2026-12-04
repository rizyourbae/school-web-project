<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeacherResource\Pages;
use App\Models\Teacher;
use App\Support\ImageUploadOptimizer;
use Filament\Forms\Components\FileUpload;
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
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class TeacherResource extends Resource
{
    protected static ?string $model = Teacher::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'SDM & Fasilitas';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'Guru & Staff';

    protected static ?string $navigationLabel = 'Guru & Staff';

    public static function getPluralLabel(): string
    {
        return 'Guru & Staff';
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Data Guru / Staff')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama')
                            ->required(),
                        Select::make('category')
                            ->label('Kategori Bidang')
                            ->options([
                                'Umum' => 'Umum',
                                'Agama' => 'Agama',
                                'IPA' => 'IPA',
                                'IPS' => 'IPS',
                                'Bahasa' => 'Bahasa',
                                'BK' => 'BK',
                                'Staf Tata Usaha' => 'Staf Tata Usaha',
                            ])
                            ->searchable()
                            ->required(),
                        TextInput::make('position')
                            ->label('Jabatan')
                            ->nullable()
                            ->placeholder('Contoh: Wali Kelas X / Pembina / Waka / Staf TU / Kepala'),
                        TextInput::make('subject')
                            ->label('Mapel')
                            ->nullable()
                            ->placeholder('Mapel Yang Diampu (Kosongkan Untuk Staf)'),
                        FileUpload::make('photo')
                            ->label('Foto')
                            ->image()
                            ->directory('uploads/guru_staf')
                            ->disk('public')
                            ->imageEditor()
                            ->imagePreviewHeight('150')
                            ->maxSize(5120)
                            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => ImageUploadOptimizer::saveAsWebp($file, 'uploads/guru_staf', maxWidth: 800))
                            ->nullable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('position')
                    ->label('Jabatan')
                    ->searchable(),
                TextColumn::make('subject')
                    ->label('Mapel')
                    ->searchable(),
                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->sortable(),
            ])
            ->defaultSort('name')
            ->filters([
                SelectFilter::make('category')
                    ->label('Kategori Bidang')
                    ->options([
                        'Umum' => 'Umum',
                        'Agama' => 'Agama',
                        'IPA' => 'IPA',
                        'IPS' => 'IPS',
                        'Bahasa' => 'Bahasa',
                        'BK' => 'BK',
                        'Staf Tata Usaha' => 'Staf Tata Usaha',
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

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTeachers::route('/'),
            'create' => Pages\CreateTeacher::route('/create'),
            'edit' => Pages\EditTeacher::route('/{record}/edit'),
        ];
    }
}
