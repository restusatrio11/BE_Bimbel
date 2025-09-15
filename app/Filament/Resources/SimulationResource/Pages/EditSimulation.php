<?php

namespace App\Filament\Resources\SimulationResource\Pages;

use App\Filament\Resources\SimulationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSimulation extends EditRecord
{
    protected static string $resource = SimulationResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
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

    //customize redirect after create
    public function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
