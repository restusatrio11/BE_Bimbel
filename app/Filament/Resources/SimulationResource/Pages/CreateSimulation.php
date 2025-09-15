<?php

namespace App\Filament\Resources\SimulationResource\Pages;

use App\Filament\Resources\SimulationResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Concerns\InteractsWithTable;

class CreateSimulation extends CreateRecord
{
    // use InteractsWithTable;

    protected static string $resource = SimulationResource::class;
    protected static bool $canCreateAnother = false;


    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected $listeners = ['questionsUpdated' => 'setQuestions'];

public function setQuestions($ids)
    {
        // Get the current form state
        $currentState = $this->form->getState();

        // Merge the new 'question_list' value into the current state
        $newState = array_merge($currentState, [
            'question_list' => $ids,
        ]);

        // Fill the form with the new merged state
        $this->form->fill($newState);
    }

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        

        // Kode di bawah ini tidak akan dijalankan setelah dd()
        return parent::handleRecordCreation($data);
    }
}
