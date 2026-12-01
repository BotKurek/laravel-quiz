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

    @php
        $questionErrors = [];
        foreach ($questions as $q) {
            if ($errors->has("answers.{$q->id}")) {
                $questionErrors[$q->id] = $errors->first("answers.{$q->id}");
            }
        }
        if ($errors->has('answers') && empty($questionErrors)) {
            $questionErrors['form'] = $errors->first('answers');
        }

        $quizPlayerProps = [
            'questions' => $questions->map(function ($q) use ($result) {
                $optionPairs = [];
                foreach ($q->shuffled_options as $key => $label) {
                    $optionPairs[] = [$key, $label];
                }

                return [
                    'id' => $q->id,
                    'question' => $q->question,
                    'options' => $optionPairs,
                    'correct' => $result ? $q->correct : null,
                ];
            })->values()->all(),
            'submitUrl' => route('quiz.submit', $quiz),
            'csrfToken' => csrf_token(),
            'result' => $result,
            'oldAnswers' => (object) old('answers', []),
            'errors' => (object) $questionErrors,
            'addQuestionUrl' => route('admin.quiz.questions.create', ['quiz' => $quiz, 'admin' => 1]),
        ];
    @endphp

    <!-- Interaktywny komponent React (QuizPlayer) -->
    <div id="quiz-player-root" data-props="{{ json_encode($quizPlayerProps, JSON_UNESCAPED_UNICODE) }}"></div>
@endsection
