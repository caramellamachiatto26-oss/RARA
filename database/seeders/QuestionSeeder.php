<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
        ['text' => 'What is your favorite past time?'],
        ['text' => 'Can you set up Laravel?'],
        ['text' => 'Are you inlove right now?'],


    ];


        Question::insert($questions);
    }
}