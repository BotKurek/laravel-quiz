@extends('layouts.app')

@section('title', $quiz->title)

@section('content')
    @if ($quizzes->count() > 1)
        <nav class="flex flex-wrap justify-center gap-2">
            @foreach ($quizzes as $item)
                <a
                    href="{{ route('quiz.show', $item) }}"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition border {{ $item->id === $quiz->id ? 'bg-violet-600 border-violet-500 text-white' : 'bg-slate-900 border-slate-800 text-slate-400 hover:text-white hover:border-slate-700' }}"
                >
                    🎮 {{ $item->title }}
                </a>
            @endforeach
        </nav>
    @endif

    <!-- Nagłówek quizu z danymi przekazanymi z kontrolera -->
    <header class="text-center space-y-2">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-violet-500/10 text-violet-400 border border-violet-500/20 text-xs font-semibold">
            🎮 {{ $quiz->category }} • Liczba pytań: {{ $questions->count() }}
        </div>
        <h1 class="text-3xl font-bold text-white tracking-tight">{{ $quiz->title }}</h1>
        <p class="text-slate-400 text-sm">{{ $quiz->description }}</p>
    </header>

    <!-- Błędy walidacji formularza quizu -->
    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm text-center">
            Zaznacz odpowiedź na wszystkie pytania przed zatwierdzeniem quizu.
        </div>
    @endif

    <!-- Wynik po przesłaniu -->
    @if ($result)
        <div class="p-5 rounded-2xl border {{ $result['percentage'] >= 75 ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-300' : 'bg-amber-500/10 border-amber-500/30 text-amber-300' }} text-center space-y-1">
            <div class="text-lg font-bold">
                Twój wynik: {{ $result['score'] }} / {{ $result['total'] }} ({{ $result['percentage'] }}%)
            </div>
            <p class="text-xs opacity-90">
                {{ $result['percentage'] >= 75 ? 'Świetny wynik! Znasz się na grach!' : 'Niezła próba! Możesz spróbować ponownie.' }}
            </p>
        </div>
    @endif

    <!-- Formularz z dynamiczną listą pytań -->
    <form action="{{ route('quiz.submit', $quiz) }}" method="POST" novalidate class="space-y-5">
        @csrf

        @forelse ($questions as $index => $question)
            @include('partials.question', [
                'index' => $index,
                'question' => $question,
                'result' => $result,
            ])
        @empty
            <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 text-center text-slate-400 text-sm space-y-2">
                <p>Brak pytań w tym quizie.</p>
                <a href="{{ route('admin.quiz.questions.create', ['quiz' => $quiz, 'admin' => 1]) }}" class="inline-block text-violet-400 hover:underline text-xs font-semibold">
                    + Dodaj pytania w panelu administratora
                </a>
            </div>
        @endforelse

        @if ($questions->isNotEmpty())
            <div class="pt-2 text-center">
                <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-semibold shadow-lg shadow-violet-600/30 transition">
                    {{ $result ? 'Rozwiąż ponownie' : 'Zatwierdź odpowiedzi' }}
                </button>
            </div>
        @endif
    </form>
@endsection
