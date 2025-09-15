<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Subject;

class QuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $tiu = Subject::where('name', 'TIU')->first();
        $twk = Subject::where('name', 'TWK')->first();
        $tpa = Subject::where('name', 'TPA')->first();

        $questionsData = [
            [
                'text' => 'Berapakah 2 + 2?',
                'correct_answer' => '4',
                'explanation' => 'Ini adalah soal aritmetika dasar.',
                'subject_id' => $tiu->id,
            ],
            [
                'text' => 'Berapakah ibu kota Indonesia?',
                'correct_answer' => 'Jakarta',
                'explanation' => 'Jakarta adalah ibu kota dari Republik Indonesia.',
                'subject_id' => $twk->id,
            ],
            [
                'text' => 'Manakah yang tidak termasuk kelompoknya?',
                'correct_answer' => 'Apel',
                'explanation' => 'Apel adalah buah, sedangkan yang lain adalah sayuran.',
                'subject_id' => $tpa->id,
            ],
        ];

        foreach ($questionsData as $data) {
            Question::firstOrCreate($data);
        }
    }
}
