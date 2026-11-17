<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminQuizController extends Controller
{
    public function index(Request $request)
    {
        $quiz = [
            'title' => 'Quiz o Grach Wideo',
            'category' => 'Gry komputerowe',
            'questions_count' => 4,
            'status' => 'Aktywny',
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Panel administratora: aktywny quiz o grach wideo.',
                'quiz' => $quiz,
                'access_granted' => true,
            ]);
        }

        return view('admin.quizzes', [
            'quiz' => $quiz,
        ]);
    }
}
