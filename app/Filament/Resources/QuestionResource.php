<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuestionResource\Api\Transformers\QuestionTransformer;
use App\Filament\Resources\QuestionResource\Pages;
use App\Models\Question;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuestionResource extends Resource
{
    protected static ?string $model = Question::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';
    protected static ?string $navigationGroup = 'Bank Soal';
    protected static ?string $navigationLabel = 'Pertanyaan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('subject_id')
                    ->label('Mata Pelajaran')
                    ->relationship('subject', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                  Forms\Components\Select::make('topic_id')
                    ->relationship('topic', 'name')
                    ->required(),

                Forms\Components\Textarea::make('text')
                    ->label('Pertanyaan')
                    ->required()
                    ->rows(4)
                    ->placeholder('Masukkan teks pertanyaan...')
                    ->columnSpanFull(),

                 Forms\Components\KeyValue::make('answer_options')
                    ->label('Opsi Jawaban')
                    ->helperText('Contoh: A: Jawaban A, B: Jawaban B, dst.')
                    ->required(),

                Forms\Components\TextInput::make('correct_answer')
                    ->label('Jawaban Benar')
                    ->helperText('Masukkan kunci jawaban, misal "A", "B", "C", atau "D".')
                    ->required()
                    ->maxLength(10),

                Forms\Components\Textarea::make('explanation')
                    ->label('Penjelasan (opsional)')
                    ->rows(3)
                    ->placeholder('Tambahkan penjelasan atau pembahasan jawaban...')
                    ->columnSpanFull(),


            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('text')
                    ->label('Pertanyaan')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->text)
                    ->searchable(),

                Tables\Columns\TextColumn::make('correct_answer')
                    ->label('Jawaban Benar')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('subject.name')
                    ->label('Mata Pelajaran')
                    ->sortable()
                    ->badge(),

                    Tables\Columns\TextColumn::make('topic.name')
                    ->label('Topik')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diupdate')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('subject_id')
                    ->label('Mata Pelajaran')
                    ->relationship('subject', 'name')
                    ->searchable(),

                    Tables\Filters\SelectFilter::make('topic__id')
                    ->label('Mata Pelajaran')
                    ->relationship('topic', 'name')
                    ->searchable(),

            ])
            ->actions([
                Tables\Actions\ViewAction::make(), // ✅ bisa lihat detail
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
            // Bisa ditambahkan RelationManager untuk jawaban multiple-choice misalnya
        ];
    }

    public static function getApiTransformer()
    {
        return QuestionTransformer::class;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuestions::route('/'),
            'create' => Pages\CreateQuestion::route('/create'),
            'edit' => Pages\EditQuestion::route('/{record}/edit'),
        ];
    }
}
