<?php

use App\Http\Controllers\AdminQuizController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

Route::get('/', [QuizController::class, 'index'])->name('quiz.index');
Route::get('/quiz/{quiz?}', [QuizController::class, 'index'])->name('quiz.show');
Route::post('/quiz/{quiz}/submit', [QuizController::class, 'submit'])->name('quiz.submit');

// Trasy administracyjne chronione własnym middleware
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/quiz', [AdminQuizController::class, 'index'])->name('quiz');
    Route::get('/quiz/create', [AdminQuizController::class, 'create'])->name('quiz.create');
    Route::post('/quiz', [AdminQuizController::class, 'store'])->name('quiz.store');
    Route::get('/quiz/{quiz}/questions/create', [AdminQuizController::class, 'createQuestion'])->name('quiz.questions.create');
    Route::post('/quiz/{quiz}/questions', [AdminQuizController::class, 'storeQuestion'])->name('quiz.questions.store');
});
