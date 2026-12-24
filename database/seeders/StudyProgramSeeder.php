<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use App\Support\SampleData;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SampleData::studyPrograms() as $program) {
            StudyProgram::query()->create($program);
        }
    }
}
