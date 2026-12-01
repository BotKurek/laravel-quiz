@extends('layouts.app')

@section('title', 'Panel Administratora • Lista quizów')

@section('content')
    <div class="flex items-center justify-between gap-4 pb-6 border-b border-slate-800">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-xs font-semibold mb-2">
                ✓ Autoryzacja pomyślna (Middleware: CheckAdminAccess)
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Panel Administratora</h1>
            <p class="text-slate-400 text-sm">Dodawaj nowe quizy i pytania – lista jest filtrowana na żywo przez React.</p>
        </div>
        <a href="{{ route('quiz.index') }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold transition shrink-0">
            &larr; Wróć do quizu
        </a>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-sm font-medium">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 space-y-1">
            <span class="text-xs uppercase tracking-wider text-slate-500 font-bold">Własny Middleware</span>
            <div class="text-lg font-bold text-emerald-400">CheckAdminAccess</div>
            <p class="text-xs text-slate-400">Blokuje nieautoryzowane żądania kodem 403 Forbidden</p>
        </div>
        <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 space-y-1">
            <span class="text-xs uppercase tracking-wider text-slate-500 font-bold">Quizy w bazie</span>
            <div class="text-lg font-bold text-violet-400">{{ $quizzes->count() }}</div>
            <p class="text-xs text-slate-400">Pobierane przez Eloquent ORM (SQLite / PDO)</p>
        </div>
    </div>

    @php
        $adminListProps = [
            'createQuizUrl' => route('admin.quiz.create', ['admin' => 1]),
            'quizzes' => $quizzes->map(fn ($q) => [
                'id' => $q->id,
                'title' => $q->title,
                'category' => $q->category,
                'is_active' => (bool) $q->is_active,
                'questions_count' => $q->questions_count,
                'add_questions_url' => route('admin.quiz.questions.create', ['quiz' => $q, 'admin' => 1]),
                'preview_url' => route('quiz.show', $q),
            ])->values()->all(),
        ];
    @endphp

    <!-- Interaktywny komponent React (AdminQuizList) -->
    <div id="admin-quiz-list-root" data-props="{{ json_encode($adminListProps, JSON_UNESCAPED_UNICODE) }}"></div>
@endsection
