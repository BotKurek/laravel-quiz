<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuestionRequest;
use App\Http\Requests\StoreQuizRequest;
use App\Models\Quiz;
use Illuminate\Http\Request;

class AdminQuizController extends Controller
{
    public function index(Request $request)
    {
        $quizzes = Quiz::withCount('questions')->latest()->get();

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Panel administratora: lista quizów.',
                'quizzes' => $quizzes,
                'access_granted' => true,
            ]);
        }

        return view('admin.quizzes', [
            'quizzes' => $quizzes,
        ]);
    }

    public function create()
    {
        return view('admin.create-quiz');
    }

    public function store(StoreQuizRequest $request)
    {
        $validated = $request->validated();

        $quiz = Quiz::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.quiz', ['admin' => 1])
            ->with('success', "Quiz „{$quiz->title}” został dodany! Możesz teraz dodać do niego pytania.");
    }

    public function createQuestion(Quiz $quiz)
    {
        $quiz->load('questions');

        return view('admin.create-question', [
            'quiz' => $quiz,
        ]);
    }

    public function storeQuestion(StoreQuestionRequest $request, Quiz $quiz)
    {
        $validated = $request->validated();

        $quiz->questions()->create([
            'question' => $validated['question'],
            'options' => $validated['options'],
            'correct' => $validated['correct'],
        ]);

        return redirect()
            ->route('admin.quiz.questions.create', ['quiz' => $quiz, 'admin' => 1])
            ->with('success', 'Nowe pytanie zostało dodane do quizu.');
    }
}
