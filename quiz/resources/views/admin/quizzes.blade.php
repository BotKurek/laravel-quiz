@extends('layouts.app')

@section('title', 'Panel Administratora • ' . $quiz['title'])

@section('content')
    <div class="flex items-center justify-between pb-6 border-b border-slate-800">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-xs font-semibold mb-2">
                ✓ Autoryzacja pomyślna (Middleware: CheckAdminAccess)
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Panel Administratora</h1>
            <p class="text-slate-400 text-sm">Strefa chroniona – dostęp przyznany z parametrem administratora.</p>
        </div>
        <a href="{{ route('quiz.index') }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold transition">
            &larr; Wróć do quizu
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 space-y-1">
            <span class="text-xs uppercase tracking-wider text-slate-500 font-bold">Własny Middleware</span>
            <div class="text-lg font-bold text-emerald-400">CheckAdminAccess</div>
            <p class="text-xs text-slate-400">Blokuje nieautoryzowane żądania kodem 403 Forbidden</p>
        </div>
        <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 space-y-1">
            <span class="text-xs uppercase tracking-wider text-slate-500 font-bold">Logowanie Zdarzeń</span>
            <div class="text-lg font-bold text-violet-400">storage/logs/laravel.log</div>
            <p class="text-xs text-slate-400">Zapisano adres IP, metodę i URL żądania</p>
        </div>
    </div>

    <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-semibold text-white">Aktywny quiz w aplikacji</h2>
            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                {{ $quiz->is_active ? 'Aktywny' : 'Nieaktywny' }}
            </span>
        </div>

        <div class="p-4 rounded-xl bg-slate-950/60 border border-slate-800 flex items-center justify-between">
            <div class="space-y-1">
                <div class="font-semibold text-white text-sm">🎮 {{ $quiz['title'] }}</div>
                <div class="text-xs text-slate-400">Kategoria: {{ $quiz['category'] }} • {{ $quiz['questions_count'] }} pytania jednokrotnego wyboru</div>
            </div>
            <span class="text-xs font-mono text-slate-500 bg-slate-900 px-2 py-1 rounded border border-slate-800">
                GET /quiz
            </span>
        </div>
    </div>
@endsection
