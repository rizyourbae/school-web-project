<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProgramResource\Pages;
use App\Models\Program;
use App\Support\ImageUploadOptimizer;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class ProgramResource extends Resource
{
    protected static ?string $model = Program::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationGroup = 'Beranda & Profil';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Program Unggulan';

    protected static ?string $modelLabel = 'Program Unggulan';

    public static function getPluralLabel(): string
    {
        return 'Program Unggulan';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Detail Program')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Program')
                            ->required(),
                        Select::make('type')
                            ->label('Tipe Program')
                            ->options([
                                'reguler' => 'Reguler',
                                'manpk' => 'MAN PK',
                            ])
                            ->required(),
                        TextInput::make('badge')
                            ->label('Badge (Opsional)')
                            ->placeholder('Contoh: Reguler, MAN PK'),
                        TextInput::make('order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->nullable()
                            ->columnSpanFull(),
                        FileUpload::make('image')
                            ->label('Gambar Program')
                            ->image()
                            ->imageEditor()
                            ->directory('uploads/program')
                            ->disk('public')
                            ->imagePreviewHeight('150')
                            ->maxSize(5120)
                            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string => ImageUploadOptimizer::saveAsWebp($file, 'uploads/program', maxWidth: 1000))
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
                    ->label('Gambar')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('name')
                    ->label('Nama Program')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Tipe Program')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'reguler' => 'Reguler',
                        'manpk' => 'MAN PK',
                        default => $state,
                    }),
                TextColumn::make('badge')
                    ->label('Badge')
                    ->limit(20),
                TextColumn::make('order')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->defaultSort('order')
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipe Program')
                    ->options([
                        'reguler' => 'Reguler',
                        'manpk' => 'MAN PK',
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
            'index' => Pages\ListPrograms::route('/'),
            'create' => Pages\CreateProgram::route('/create'),
            'edit' => Pages\EditProgram::route('/{record}/edit'),
        ];
    }
}
