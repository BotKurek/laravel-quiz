<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(?Quiz $quiz = null)
    {
        $quizzes = Quiz::where('is_active', true)->orderBy('id')->get();

        if ($quiz && $quiz->exists) {
            abort_unless($quiz->is_active, 404);
            $quiz->load('questions');
        } else {
            $quiz = Quiz::with('questions')->where('is_active', true)->orderBy('id')->firstOrFail();
        }

        return view('quiz', [
            'quiz' => $quiz,
            'quizzes' => $quizzes,
            'questions' => $quiz->questions,
            'result' => session('quiz_result'),
        ]);
    }

    public function submit(Request $request, Quiz $quiz)
    {
        abort_unless($quiz->is_active, 404);
        $quiz->load('questions');

        $rules = [
            'answers' => ['required', 'array'],
        ];
        $messages = [
            'answers.required' => 'Zaznacz odpowiedzi na pytania przed wysłaniem quizu.',
        ];

        foreach ($quiz->questions as $question) {
            $rules["answers.{$question->id}"] = ['required', 'in:a,b,c,d'];
            $messages["answers.{$question->id}.required"] = 'Zaznacz odpowiedź na to pytanie.';
            $messages["answers.{$question->id}.in"] = 'Wybrano nieprawidłową opcję odpowiedzi.';
        }

        $validated = $request->validate($rules, $messages);
        $answers = $validated['answers'];
        $score = 0;
        $total = $quiz->questions->count();

        foreach ($quiz->questions as $q) {
            if (isset($answers[$q->id]) && $answers[$q->id] === $q->correct) {
                $score++;
            }
        }

        return redirect()->route('quiz.show', $quiz)->with('quiz_result', [
            'score' => $score,
            'total' => $total,
            'percentage' => $total > 0 ? round(($score / $total) * 100) : 0,
            'answers' => $answers,
        ]);
    }
}
