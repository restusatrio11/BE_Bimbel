<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DailyChallengeResource\Pages;
use App\Filament\Resources\DailyChallengeResource\RelationManagers;
use App\Livewire\QuestionPicker;
use App\Models\DailyChallenge;
use App\Models\Question;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DailyChallengeResource extends Resource
{
    protected static ?string $model = DailyChallenge::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
     protected static ?string $navigationGroup = 'Ujian';
    protected static ?string $navigationLabel = 'Tantangan Harian';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\DatePicker::make('start_date')
                    ->required(),
                Forms\Components\DatePicker::make('end_date')
                    ->required(),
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
                Forms\Components\TextInput::make('points_reward')
                    ->label('Poin Hadiah')
                    ->numeric()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID Tantangan')
                    ->sortable(),
                Tables\Columns\TextColumn::make('start_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('end_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('points_reward')
                    ->label('Poin Hadiah')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\Filter::make('active_now')
                    ->label('Aktif Sekarang')
                    ->query(fn ($query) => $query->whereDate('start_date', '<=', now())->whereDate('end_date', '>=', now()))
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
            'index' => Pages\ListDailyChallenges::route('/'),
            'create' => Pages\CreateDailyChallenge::route('/create'),
            'view' => Pages\ViewDailyChallenge::route('/{record}'),
            'edit' => Pages\EditDailyChallenge::route('/{record}/edit'),
        ];
    }
}
