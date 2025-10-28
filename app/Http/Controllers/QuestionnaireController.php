<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Answer;

class QuestionnaireController extends Controller
{
    // Display all questions
    public function index()
    {
        $questions = Question::all(); // fetch all questions
        return view('questions.index', compact('questions'));
    }

    // Store submitted answers
    public function store(Request $request)
    {
        // Loop through answers submitted from form
        foreach ($request->answers as $question_id => $answer_text) {
            Answer::create([
                'question_id' => $question_id,
                'answer_text' => $answer_text,
            ]);
        }

        return redirect()->back()->with('success', 'Answers submitted successfully!');
    }
}
