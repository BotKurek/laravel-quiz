@extends('layouts.app')

@section('title', 'Dodaj nowy quiz • Panel Administratora')

@section('content')
    <div class="flex items-center justify-between gap-4 pb-6 border-b border-slate-800">
        <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-violet-500/10 text-violet-400 border border-violet-500/20 text-xs font-semibold mb-2">
                📝 Formularz dodawania quizu
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Nowy quiz</h1>
            <p class="text-slate-400 text-sm">Wypełnij pola poniżej. Wszystkie dane podlegają walidacji w klasie StoreQuizRequest.</p>
        </div>
        <a href="{{ route('admin.quiz', ['admin' => 1]) }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold transition shrink-0">
            &larr; Panel admina
        </a>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm space-y-1">
            <div class="font-semibold">Popraw błędy w formularzu:</div>
            <ul class="list-disc list-inside text-xs space-y-0.5 opacity-90">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.quiz.store', ['admin' => 1]) }}" method="POST" novalidate class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-5">
        @csrf

        <div class="space-y-1.5">
            <label for="title" class="block text-sm font-medium text-slate-200">
                Tytuł quizu <span class="text-rose-400">*</span>
            </label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
                placeholder="np. Quiz o serii Wiedźmin"
                class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-violet-500 {{ $errors->has('title') ? 'border-rose-500' : 'border-slate-800' }}"
            >
            @error('title')
                <p class="text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-1.5">
            <label for="category" class="block text-sm font-medium text-slate-200">
                Kategoria <span class="text-rose-400">*</span>
            </label>
            <input
                type="text"
                id="category"
                name="category"
                value="{{ old('category') }}"
                placeholder="np. Gry RPG"
                class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-violet-500 {{ $errors->has('category') ? 'border-rose-500' : 'border-slate-800' }}"
            >
            @error('category')
                <p class="text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-1.5">
            <label for="description" class="block text-sm font-medium text-slate-200">
                Opis quizu <span class="text-rose-400">*</span>
            </label>
            <textarea
                id="description"
                name="description"
                rows="3"
                placeholder="Krótki opis czego dotyczą pytania (min. 10 znaków)..."
                class="w-full px-4 py-2.5 rounded-xl bg-slate-950 border text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-violet-500 {{ $errors->has('description') ? 'border-rose-500' : 'border-slate-800' }}"
            >{{ old('description') }}</textarea>
            @error('description')
                <p class="text-xs text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-3 p-3.5 rounded-xl bg-slate-950/60 border border-slate-800 cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                class="rounded text-violet-600 focus:ring-violet-500"
                {{ old('is_active', '1') ? 'checked' : '' }}
            >
            <div>
                <div class="text-sm font-medium text-slate-200">Quiz aktywny (widoczny dla graczy)</div>
                <div class="text-xs text-slate-400">Odznacz, jeśli chcesz zapisać quiz jako szkic.</div>
            </div>
        </label>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="{{ route('admin.quiz', ['admin' => 1]) }}" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-sm font-medium transition">
                Anuluj
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-violet-600 hover:bg-violet-500 text-white text-sm font-semibold shadow-lg shadow-violet-600/30 transition">
                Zapisz quiz
            </button>
        </div>
    </form>
@endsection
