<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Answer;

class QuestionController extends Controller
{
    // Display all questions
    public function index()
    {
        $questions = Question::all();
        return view('questionnaire.index', compact('questions'));
    }

    // Store user answers
    public function store(Request $request)
    {
        $validated = $request->validate([
            'answers' => 'required|array',
            'answers.*' => 'nullable|string',
        ]);

        foreach ($validated['answers'] as $question_id => $answer_text) {
            Answer::create([
                'question_id' => $question_id,
                'answer_text' => $answer_text,
            ]);
        }

        return redirect()->back()->with('success', 'Thank you for answering the questionnaire!');
    }
}
