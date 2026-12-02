<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\HebrewLesson::query()->updateOrCreate(
            ['lesson_title' => 'Lesson 1'],
            [
                'lesson_title' => 'Lesson 1',
                'focus_text' => 'Focus 1',
                'taught_on' => '2026-12-02',
                'homework' => 'Homework 1',
                'level' => 'letters',
                'ready' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\HebrewLesson::query()->updateOrCreate(
            ['lesson_title' => 'Lesson 2'],
            [
                'lesson_title' => 'Lesson 2',
                'focus_text' => 'Focus 2',
                'taught_on' => '2026-12-03',
                'homework' => 'Homework 2',
                'level' => 'vowels',
                'ready' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\HebrewLesson::query()->updateOrCreate(
            ['lesson_title' => 'Lesson 3'],
            [
                'lesson_title' => 'Lesson 3',
                'focus_text' => 'Focus 3',
                'taught_on' => '2026-12-04',
                'homework' => 'Homework 3',
                'level' => 'siddur',
                'ready' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Alephbet Shul',
                'reach' => 'desk1@hebrew-learning.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Alephbet Shul',
                'reach' => 'desk2@hebrew-learning.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Alephbet Shul',
                'reach' => 'desk3@hebrew-learning.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
