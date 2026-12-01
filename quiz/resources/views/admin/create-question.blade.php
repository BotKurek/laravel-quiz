@extends('layouts.app')

@section('title', 'Dodaj pytanie • ' . $quiz->title)

@section('content')
    <div class="flex items-center justify-between gap-4 pb-6 border-b border-slate-800">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-violet-500/10 text-violet-400 border border-violet-500/20 text-xs font-semibold mb-2">
                ❓ Zarządzanie pytaniami
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">{{ $quiz->title }}</h1>
            <p class="text-slate-400 text-sm">Dodaj nowe pytanie jednokrotnego wyboru do tego quizu.</p>
        </div>
        <a href="{{ route('admin.quiz', ['admin' => 1]) }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold transition shrink-0">
            &larr; Panel admina
        </a>
    </div>

    @if (session('success'))
        <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-sm font-medium">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm space-y-1">
            <div class="font-semibold">Popraw błędy w formularzu pytania:</div>
            <ul class="list-disc list-inside text-xs space-y-0.5 opacity-90">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.quiz.questions.store', ['quiz' => $quiz, 'admin' => 1]) }}" method="POST" novalidate class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-5">
        @csrf

        <div class="space-y-1.5">
            <label for="question" class="block text-sm font-medium text-slate-200">
                Treść pytania <span class="text-rose-400">*</span>
            </label>
            <input
                type="text"
                id="question"
                name="question"
                value="{{ old('question') }}"
                placeholder="np. W którym roku wydano grę Cyberpunk 2077?"
                class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-violet-500 {{ $errors->has('question') ? 'border-rose-500' : 'border-slate-800' }}"
            >
            @error('question')
                <p class="text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach (['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D'] as $key => $label)
                <div class="space-y-1.5">
                    <label for="option_{{ $key }}" class="block text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Odpowiedź {{ $label }} <span class="text-rose-400">*</span>
                    </label>
                    <input
                        type="text"
                        id="option_{{ $key }}"
                        name="options[{{ $key }}]"
                        value="{{ old("options.{$key}") }}"
                        placeholder="Treść opcji {{ $label }}"
                        class="w-full px-3.5 py-2 rounded-xl bg-slate-950 border text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-violet-500 {{ $errors->has("options.{$key}") ? 'border-rose-500' : 'border-slate-800' }}"
                    >
                    @error("options.{$key}")
                        <p class="text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </div>

        <div class="space-y-1.5">
            <label for="correct" class="block text-sm font-medium text-slate-200">
                Poprawna odpowiedź <span class="text-rose-400">*</span>
            </label>
            <select
                id="correct"
                name="correct"
                class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border text-sm text-white focus:outline-none focus:ring-2 focus:ring-violet-500 {{ $errors->has('correct') ? 'border-rose-500' : 'border-slate-800' }}"
            >
                <option value="">-- Wybierz poprawną opcję --</option>
                @foreach (['a' => 'Odpowiedź A', 'b' => 'Odpowiedź B', 'c' => 'Odpowiedź C', 'd' => 'Odpowiedź D'] as $key => $label)
                    <option value="{{ $key }}" {{ old('correct') === $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('correct')
                <p class="text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white text-sm font-semibold shadow-lg shadow-violet-600/30 transition">
                Dodaj pytanie
            </button>
        </div>
    </form>

    <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-3">
        <h2 class="text-sm font-semibold text-white">Obecne pytania w tym quizie ({{ $quiz->questions->count() }})</h2>
        @forelse ($quiz->questions as $idx => $item)
            <div class="p-3.5 rounded-xl bg-slate-950/60 border border-slate-800 text-xs text-slate-300 flex items-start justify-between gap-3">
                <div>
                    <span class="text-violet-400 font-bold mr-1">{{ $idx + 1 }}.</span>
                    {{ $item->question }}
                </div>
                <span class="px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 font-mono shrink-0">
                    {{ strtoupper($item->correct) }}
                </span>
            </div>
        @empty
            <p class="text-xs text-slate-500">Ten quiz nie ma jeszcze żadnych pytań. Dodaj pierwsze powyżej!</p>
        @endforelse
    </div>
@endsection
