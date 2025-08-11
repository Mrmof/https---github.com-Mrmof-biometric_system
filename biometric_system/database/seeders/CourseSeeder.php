<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use function PHPSTORM_META\type;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'code' => 'GSP 101',
                'title' => 'USE OF ENGLISH 1',
                'unit' => 2,
                'type' => 'CORE'
            ],
            [
                'code' => 'GSP 207',
                'title' => 'LOGIC, PHILOSOPHY AND HUMAN EXISTENCE',
                'unit' => 2,
                'type' => 'CORE'
            ],
            [
                'code' => 'GSP 111',
                'title' => 'USE OF LIBRARY & STUDY SKILLS',
                'unit' => 2,
                'type' => 'CORE'
            ],
            [
                'code' => 'MTH 211',
                'title' => 'SETS, LOGIC AND ALGEBRA',
                'unit' => 3,
                'type' => 'ELECTIVE'
            ]
        ];

        foreach($courses as $course ){
            Course::create($course);
        }
    }
}
