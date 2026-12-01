@extends('layouts.app')

@section('title', 'Panel Administratora • Lista quizów')

@section('content')
    <div class="flex items-center justify-between gap-4 pb-6 border-b border-slate-800">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-xs font-semibold mb-2">
                ✓ Autoryzacja pomyślna (Middleware: CheckAdminAccess)
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Panel Administratora</h1>
            <p class="text-slate-400 text-sm">Dodawaj nowe quizy i pytania – dane są walidowane po stronie serwera.</p>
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

    <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-4">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-base font-semibold text-white">Quizy w aplikacji</h2>
            <a href="{{ route('admin.quiz.create', ['admin' => 1]) }}" class="px-4 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white text-xs font-semibold transition shadow-lg shadow-violet-600/20">
                + Dodaj nowy quiz
            </a>
        </div>

        <div class="space-y-3">
            @forelse ($quizzes as $quiz)
                <div class="p-4 rounded-xl bg-slate-950/60 border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-semibold text-white text-sm">🎮 {{ $quiz->title }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $quiz->is_active ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-slate-800 text-slate-400 border border-slate-700' }}">
                                {{ $quiz->is_active ? 'Aktywny' : 'Nieaktywny' }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-400">
                            Kategoria: {{ $quiz->category }} • Liczba pytań: {{ $quiz->questions_count }}
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('admin.quiz.questions.create', ['quiz' => $quiz, 'admin' => 1]) }}" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-violet-300 text-xs font-semibold transition">
                            + Pytania
                        </a>
                        @if ($quiz->is_active)
                            <a href="{{ route('quiz.show', $quiz) }}" class="px-3 py-1.5 rounded-lg bg-slate-800/70 hover:bg-slate-700 text-slate-300 text-xs font-medium transition">
                                Podgląd
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-6 rounded-xl bg-slate-950/60 border border-slate-800 text-center text-slate-400 text-sm">
                    Brak quizów w bazie. Kliknij „+ Dodaj nowy quiz”, aby utworzyć pierwszy.
                </div>
            @endforelse
        </div>
    </div>
@endsection
