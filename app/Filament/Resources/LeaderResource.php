<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeaderResource\Pages;
use App\Models\Leader;
use App\Support\ImageUploadOptimizer;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class LeaderResource extends Resource
{
    protected static ?string $model = Leader::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    protected static ?string $navigationGroup = 'SDM & Fasilitas';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Pimpinan Madrasah';

    protected static ?string $modelLabel = 'Pimpinan Madrasah';

    public static function getPluralLabel(): string
    {
        return 'Pimpinan Madrasah';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Data Pimpinan')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nama')
                            ->label('Nama')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('jenis_guru')
                            ->label('Jenis Guru')
                            ->maxLength(100),
                        TextInput::make('jabatan')
                            ->label('Jabatan')
                            ->required()
                            ->maxLength(100)
                            ->columnSpanFull(),
                        FileUpload::make('foto')
                            ->label('Foto Pimpinan')
                            ->image()
                            ->disk('public')
                            ->directory('uploads/profil')
                            ->imageEditor()
                            ->imagePreviewHeight('150')
                            ->maxSize(5120)
                            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => ImageUploadOptimizer::saveAsWebp($file, 'uploads/profil', maxWidth: 800))
                            ->nullable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')->disk('public')->circular()->label('Foto'),
                TextColumn::make('nama')->searchable()->sortable(),
                TextColumn::make('jenis_guru')->label('Jenis Guru')->searchable(),
                TextColumn::make('jabatan')->label('Jabatan')->limit(40)->wrap(),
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
            'index' => Pages\ListLeaders::route('/'),
            'create' => Pages\CreateLeader::route('/create'),
            'edit' => Pages\EditLeader::route('/{record}/edit'),
        ];
    }
}
