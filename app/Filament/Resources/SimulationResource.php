<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SimulationResource\Pages;
use App\Filament\Resources\SimulationResource\RelationManagers;
use App\Livewire\QuestionPicker;
use App\Models\Question;
use App\Models\Simulation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Collection;
use Livewire\Component;

class SimulationResource extends Resource
{
    protected static ?string $model = Simulation::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
     protected static ?string $navigationGroup = 'Ujian';
    protected static ?string $navigationLabel = 'Simulasi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('duration')
                        ->numeric()
                        ->required()
                        ->suffix('menit')
                        ->label('Durasi'),
                ]),

                Forms\Components\Textarea::make('description')
                    ->nullable()
                    ->maxLength(65535)
                    ->columnSpanFull(),

                // GRUP UNTUK MEMILIH SOAL
                Forms\Components\Fieldset::make('Daftar Soal')
                    ->schema([
                    Forms\Components\Hidden::make('question_list')
                        ->live()
                        ->dehydrated(true)
                        ->reactive()
                        ->default([])
                        ->afterStateHydrated(fn ($state, callable $set) => $set('question_list', $state ?? [])),

                    // // 2. AREA UNTUK MENAMPILKAN SOAL YANG DIPILIH (TERLIHAT)
                    Forms\Components\View::make('filament.forms.components.selected-questions-display')
                        ->label('Soal yang sudah dipilih')
                        ->columnSpanFull()
                        // Mengambil data soal dari database berdasarkan ID yang tersimpan
                        // di 'question_list' dan mengirimkannya ke file view.
                        ->viewData(function (Get $get): array {
                            $questionIds = $get('question_list') ?? []; // Gunakan null coalesce untuk keamanan

                            if (empty($questionIds)) {
                                // Jika tidak ada ID, langsung kembalikan array dengan collection kosong
                                return ['questions' => collect()];
                            }

                            // Jika ada ID, cari datanya di database
                            $questions = Question::with('topic.subject')
                                ->whereIn('id', $questionIds)
                                ->get();

                            // Kembalikan array dengan hasil query
                            return ['questions' => $questions];
                        })
                        // PENTING: Agar komponen ini di-update saat state berubah
                        ->live()
                        ->reactive()
                       ,


                        Forms\Components\Livewire::make(QuestionPicker::class, fn (Get $get) => [
                            'selected' => $get('question_list'),
                        ])->statePath('question_list')->columnspanfull(),
                    ]),


                Forms\Components\Fieldset::make('Aturan Skor')
                    ->schema([
                        Forms\Components\TextInput::make('correct_score')
                            ->label('Skor Jawaban Benar')->numeric()->default(4)->required(),
                        Forms\Components\TextInput::make('incorrect_score')
                            ->label('Skor Jawaban Salah')->numeric()->default(-1)->required(),
                        Forms\Components\TextInput::make('unanswered_score')
                            ->label('Skor Tidak Dijawab')->numeric()->default(0)->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('duration')
                    ->sortable()
                    ->suffix('menit'),
                Tables\Columns\TextColumn::make('correct_score')
                    ->label('Skor Benar')
                    ->sortable(),
                Tables\Columns\TextColumn::make('incorrect_score')
                    ->label('Skor Salah')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSimulations::route('/'),
            'create' => Pages\CreateSimulation::route('/create'),
            'view' => Pages\ViewSimulation::route('/{record}'),
            'edit' => Pages\EditSimulation::route('/{record}/edit'),
        ];
    }
}
