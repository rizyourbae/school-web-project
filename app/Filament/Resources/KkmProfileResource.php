<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Concerns\InteractsWithSingletonResource;
use App\Filament\Resources\KkmProfileResource\Pages;
use App\Filament\Resources\KkmProfileResource\RelationManagers\KkmTimelinesRelationManager;
use App\Models\KkmProfile;
use App\Support\Filament\OptimizedImageUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KkmProfileResource extends Resource
{
    use InteractsWithSingletonResource;

    protected static ?string $model = KkmProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationGroup = 'KKM-MA';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Profil KKM-MA';

    protected static ?string $modelLabel = 'Profil KKM-MA';

    public static function getPluralLabel(): string
    {
        return 'Profil KKM-MA';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('KkmProfileTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tabs\Tab::make('Tentang & Sambutan')
                            ->schema([
                                Toggle::make('show_sambutan')
                                    ->label('Tampilkan Bagian Sambutan')
                                    ->default(true),
                                RichEditor::make('sambutan')
                                    ->label('Sambutan / Pengantar KKM-MA')
                                    ->nullable(),
                            ]),
                        Tabs\Tab::make('Visi & Misi')
                            ->schema([
                                Toggle::make('show_visi_misi')
                                    ->label('Tampilkan Bagian Visi & Misi')
                                    ->default(true),
                                RichEditor::make('visi')
                                    ->label('Visi KKM-MA')
                                    ->nullable(),
                                RichEditor::make('misi')
                                    ->label('Misi KKM-MA')
                                    ->nullable(),
                            ]),
                        Tabs\Tab::make('Infografis Anggota & Pengurus')
                            ->schema([
                                Toggle::make('show_pimpinan')
                                    ->label('Tampilkan Pengurus Inti KKM-MA')
                                    ->default(true),
                                Toggle::make('show_sejarah')
                                    ->label('Tampilkan Infografis Anggota KKM-MA')
                                    ->default(true),
                                OptimizedImageUpload::make('gambar_sejarah', 'kkm-profiles', maxWidth: 1600)
                                    ->label('Poster / Infografis Anggota KKM-MA se-Kota Samarinda')
                                    ->openable()
                                    ->downloadable()
                                    ->nullable(),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                IconColumn::make('show_sambutan')->label('Sambutan')->boolean(),
                IconColumn::make('show_visi_misi')->label('Visi Misi')->boolean(),
                IconColumn::make('show_pimpinan')->label('Pengurus')->boolean(),
                IconColumn::make('show_sejarah')->label('Infografis')->boolean(),
                TextColumn::make('updated_at')->label('Diperbarui')->dateTime('d M Y, H:i'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            KkmTimelinesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKkmProfiles::route('/'),
            'create' => Pages\CreateKkmProfile::route('/create'),
            'edit' => Pages\EditKkmProfile::route('/{record}/edit'),
        ];
    }
}
