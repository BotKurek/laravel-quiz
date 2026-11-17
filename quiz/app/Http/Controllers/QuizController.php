<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index()
    {
        $quiz = Quiz::with('questions')->where('is_active', true)->firstOrFail();

        return view('quiz', [
            'quiz' => $quiz,
            'questions' => $quiz->questions,
            'result' => session('quiz_result'),
        ]);
    }

    public function submit(Request $request)
    {
        $quiz = Quiz::with('questions')->where('is_active', true)->firstOrFail();
        $answers = $request->input('answers', []);
        $score = 0;
        $total = $quiz->questions->count();

        foreach ($quiz->questions as $q) {
            if (isset($answers[$q->id]) && $answers[$q->id] === $q->correct) {
                $score++;
            }
        }

        return redirect()->route('quiz.index')->with('quiz_result', [
            'score' => $score,
            'total' => $total,
            'percentage' => $total > 0 ? round(($score / $total) * 100) : 0,
            'answers' => $answers,
        ]);
    }
}
