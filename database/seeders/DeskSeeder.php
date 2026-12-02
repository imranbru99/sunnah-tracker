<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SunnahAct::query()->updateOrCreate(
            ['sunnah_name' => 'Sunnah 1'],
            [
                'sunnah_name' => 'Sunnah 1',
                'acted_on' => '2026-12-02',
                'kept' => true,
                'hadith_ref' => 'Hadith 1',
                'streak' => 3,
                'time_of_day' => 'morning',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\SunnahAct::query()->updateOrCreate(
            ['sunnah_name' => 'Sunnah 2'],
            [
                'sunnah_name' => 'Sunnah 2',
                'acted_on' => '2026-12-03',
                'kept' => false,
                'hadith_ref' => 'Hadith 2',
                'streak' => 7,
                'time_of_day' => 'day',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\SunnahAct::query()->updateOrCreate(
            ['sunnah_name' => 'Sunnah 3'],
            [
                'sunnah_name' => 'Sunnah 3',
                'acted_on' => '2026-12-04',
                'kept' => true,
                'hadith_ref' => 'Hadith 3',
                'streak' => 11,
                'time_of_day' => 'evening',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Sunnahmark Masjid',
                'reach' => 'desk1@sunnah-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Sunnahmark Masjid',
                'reach' => 'desk2@sunnah-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Sunnahmark Masjid',
                'reach' => 'desk3@sunnah-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
