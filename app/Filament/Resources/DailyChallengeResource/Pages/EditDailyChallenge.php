<?php

namespace App\Filament\Resources\DailyChallengeResource\Pages;

use App\Filament\Resources\DailyChallengeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDailyChallenge extends EditRecord
{
    protected static string $resource = DailyChallengeResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }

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
}
