<?php
namespace App\Livewire;

use Livewire\Component;
use Filament\Tables;
use App\Models\Question;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class QuestionPicker extends Component implements HasForms,HasTable
{
    use InteractsWithTable,InteractsWithForms;

    public $selected = [];

     public $state = [];

    // Tambahkan listener untuk event questionsUpdated
    protected $listeners = ['questionsUpdated' => 'updatedTableSelection'];

    public function mount($selected = [])
    {
        $this->selected = $selected ?? [];
        $this->form->fill();
    }

    // Method yang akan dipanggil saat event questionsUpdated diterima
    public function updatedTableSelection($questionids)
    {
        $this->selected = $questionids;

        // dd($questionids);

        $this->form->fill([
            'question_list' =>  $this->selected,
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Question::query())
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('subject.name')
                    ->label('Mata Pelajaran')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('topic.name')
                    ->label('Jenis Soal')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('text')
                    ->label('Isi Soal')
                    ->limit(100)
                    ->html(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('subject')
                    ->label('Filter Mata Pelajaran')
                    ->relationship('topic.subject', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                // ...
            ])
            ->bulkActions([
                Tables\Actions\BulkAction::make('pilih')
                    ->label('Tambahkan Soal Terpilih')
                    ->requiresConfirmation(false)
                    ->action(function (Collection $records) {
                        $newlySelectedIds = $records->pluck('id')->toArray();
                        $existingIds = $this->selected ?? [];
                        $allSelectedIds = array_unique(array_merge($existingIds, $newlySelectedIds));

                        // Mengirim event ke induk dengan data yang sudah diperbarui
                        // Menggunakan emitUp agar event naik ke komponen induk
                        // $this->emitUp('questionsUpdated', $allSelectedIds);

                        // Tidak perlu dispatch lagi karena sudah ditangani oleh induk
                        $this->dispatch('questionsUpdated', $allSelectedIds);

                    })
                    ->deselectRecordsAfterCompletion(),
            ]);
    }

    public function render(): View
    {
        return view('livewire.question-picker');
    }
}
