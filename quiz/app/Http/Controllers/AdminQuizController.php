<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class AdminQuizController extends Controller
{
    public function index(Request $request)
    {
        $quiz = Quiz::withCount('questions')->where('is_active', true)->firstOrFail();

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
