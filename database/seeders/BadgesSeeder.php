<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Badge;
use App\Models\BadgeRequirement;
use App\Models\Subject;

class BadgesSeeder extends Seeder
{
    public function run(): void
    {
        $tiu = Subject::where('name', 'TIU')->first();
        $tpa = Subject::where('name', 'TPA')->first();

        $badge1 = Badge::firstOrCreate([
            'name' => 'Juara TIU',
            'description' => 'Berhasil menjawab 10 soal TIU dengan benar.',
            'icon_url' => '/badges/tiu_master.png',
        ]);

        $badge2 = Badge::firstOrCreate([
            'name' => 'Pewaris TPA',
            'description' => 'Mengerjakan semua soal TPA.',
            'icon_url' => '/badges/tpa_master.png',
        ]);

        if ($tiu) {
            BadgeRequirement::firstOrCreate([
                'badge_id' => $badge1->id,
                'requirement_type' => 'correct_answers',
                'value' => 10,
                'subject_id' => $tiu->id,
            ]);
        }

        if ($tpa) {
            BadgeRequirement::firstOrCreate([
                'badge_id' => $badge2->id,
                'requirement_type' => 'total_questions',
                'value' => 1,
                'subject_id' => $tpa->id,
            ]);
        }
    }
}
