<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\HadithCard::query()->updateOrCreate(
            ['hadith_title' => 'Opening words 1'],
            [
                'hadith_title' => 'Opening words 1',
                'collection' => 'bukhari',
                'grade_name' => 'sahih',
                'studied_on' => '2026-12-02',
                'number_ref' => 'Number 1',
                'memorized' => true,
                'lesson' => 'Notes for lesson on record 1.'
            ]
        );
        \App\Models\HadithCard::query()->updateOrCreate(
            ['hadith_title' => 'Opening words 2'],
            [
                'hadith_title' => 'Opening words 2',
                'collection' => 'muslim',
                'grade_name' => 'hasan',
                'studied_on' => '2026-12-03',
                'number_ref' => 'Number 2',
                'memorized' => false,
                'lesson' => 'Notes for lesson on record 2.'
            ]
        );
        \App\Models\HadithCard::query()->updateOrCreate(
            ['hadith_title' => 'Opening words 3'],
            [
                'hadith_title' => 'Opening words 3',
                'collection' => 'abudawud',
                'grade_name' => 'daif',
                'studied_on' => '2026-12-04',
                'number_ref' => 'Number 3',
                'memorized' => true,
                'lesson' => 'Notes for lesson on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Hadithlamp Masjid',
                'reach' => 'desk1@hadith-of-the-day.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Hadithlamp Masjid',
                'reach' => 'desk2@hadith-of-the-day.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Hadithlamp Masjid',
                'reach' => 'desk3@hadith-of-the-day.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
