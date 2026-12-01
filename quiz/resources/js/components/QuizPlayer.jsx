import React, { useEffect, useState } from 'react';

function formatTime(totalSeconds) {
    const minutes = String(Math.floor(totalSeconds / 60)).padStart(2, '0');
    const seconds = String(totalSeconds % 60).padStart(2, '0');
    return `${minutes}:${seconds}`;
}

export default function QuizPlayer({
    questions = [],
    submitUrl,
    csrfToken,
    result = null,
    oldAnswers = {},
    errors = {},
    addQuestionUrl,
}) {
    const initialAnswers = Object.keys(oldAnswers).length > 0
        ? oldAnswers
        : (result?.answers ?? {});

    const [answers, setAnswers] = useState(initialAnswers);
    const [mode, setMode] = useState('all');
    const [currentIndex, setCurrentIndex] = useState(0);
    const [elapsedSeconds, setElapsedSeconds] = useState(0);

    const totalQuestions = questions.length;
    const answeredCount = questions.filter((q) => Boolean(answers[q.id])).length;
    const progressPercent = totalQuestions > 0 ? Math.round((answeredCount / totalQuestions) * 100) : 0;
    const hasErrors = Object.keys(errors).length > 0;

    useEffect(() => {
        if (result || totalQuestions === 0) {
            return undefined;
        }

        const timer = setInterval(() => {
            setElapsedSeconds((prev) => prev + 1);
        }, 1000);

        return () => clearInterval(timer);
    }, [result, totalQuestions]);

    const handleSelect = (questionId, optionKey) => {
        setAnswers((prev) => ({
            ...prev,
            [questionId]: optionKey,
        }));
    };

    const handleReset = () => {
        setAnswers({});
        setCurrentIndex(0);
        setElapsedSeconds(0);
    };

    if (totalQuestions === 0) {
        return (
            <div className="p-6 rounded-2xl bg-slate-900 border border-slate-800 text-center text-slate-400 text-sm space-y-2">
                <p>Brak pytań w tym quizie.</p>
                <a href={addQuestionUrl} className="inline-block text-violet-400 hover:underline text-xs font-semibold">
                    + Dodaj pytania w panelu administratora
                </a>
            </div>
        );
    }

    const visibleQuestions = mode === 'step' ? [questions[currentIndex]] : questions;

    return (
        <div className="space-y-5">
            {/* Pasek sterowania React: tryb widoku, licznik czasu i postęp */}
            <div className="p-4 rounded-2xl bg-slate-900 border border-slate-800 space-y-3">
                <div className="flex flex-wrap items-center justify-between gap-3">
                    <div className="inline-flex rounded-xl bg-slate-950 p-1 border border-slate-800 text-xs font-semibold">
                        <button
                            type="button"
                            onClick={() => setMode('all')}
                            className={`px-3 py-1.5 rounded-lg transition cursor-pointer ${
                                mode === 'all'
                                    ? 'bg-violet-600 text-white'
                                    : 'text-slate-400 hover:text-white'
                            }`}
                        >
                            Wszystkie pytania
                        </button>
                        <button
                            type="button"
                            onClick={() => setMode('step')}
                            className={`px-3 py-1.5 rounded-lg transition cursor-pointer ${
                                mode === 'step'
                                    ? 'bg-violet-600 text-white'
                                    : 'text-slate-400 hover:text-white'
                            }`}
                        >
                            Krok po kroku
                        </button>
                    </div>

                    <div className="flex items-center gap-3 text-xs">
                        {!result && (
                            <span className="px-2.5 py-1 rounded-lg bg-slate-950 border border-slate-800 text-slate-300 font-mono">
                                ⏱️ {formatTime(elapsedSeconds)}
                            </span>
                        )}
                        <span className="text-slate-400 font-medium">
                            Postęp: <strong className="text-white">{answeredCount}/{totalQuestions}</strong> ({progressPercent}%)
                        </span>
                        {answeredCount > 0 && (
                            <button
                                type="button"
                                onClick={handleReset}
                                className="text-slate-400 hover:text-rose-400 transition cursor-pointer"
                            >
                                Wyczyść
                            </button>
                        )}
                    </div>
                </div>

                <div className="w-full h-2 rounded-full bg-slate-950 overflow-hidden border border-slate-800/80">
                    <div
                        className="h-full bg-gradient-to-r from-violet-600 to-fuchsia-500 transition-all duration-300"
                        style={{ width: `${progressPercent}%` }}
                    />
                </div>
            </div>

            {hasErrors && (
                <div className="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm text-center">
                    Zaznacz odpowiedź na wszystkie pytania przed zatwierdzeniem quizu.
                </div>
            )}

            {result && (
                <div
                    className={`p-5 rounded-2xl border text-center space-y-1 ${
                        result.percentage >= 75
                            ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-300'
                            : 'bg-amber-500/10 border-amber-500/30 text-amber-300'
                    }`}
                >
                    <div className="text-lg font-bold">
                        Twój wynik: {result.score} / {result.total} ({result.percentage}%)
                    </div>
                    <p className="text-xs opacity-90">
                        {result.percentage >= 75
                            ? 'Świetny wynik! Znasz się na grach!'
                            : 'Niezła próba! Możesz spróbować ponownie.'}
                    </p>
                </div>
            )}

            <form action={submitUrl} method="POST" noValidate className="space-y-5">
                <input type="hidden" name="_token" value={csrfToken} />

                {/* Ukryte pola zapewniają wysłanie wszystkich odpowiedzi także w trybie Krok po kroku */}
                {questions.map((q) =>
                    answers[q.id] ? (
                        <input
                            key={`hidden-${q.id}`}
                            type="hidden"
                            name={`answers[${q.id}]`}
                            value={answers[q.id]}
                        />
                    ) : null
                )}

                {visibleQuestions.map((question) => {
                    const questionIndex = questions.findIndex((item) => item.id === question.id);
                    const selectedKey = answers[question.id] ?? null;
                    const questionError = errors[question.id] ?? null;

                    return (
                        <div
                            key={question.id}
                            className={`p-6 rounded-2xl bg-slate-900 border space-y-4 transition ${
                                questionError ? 'border-rose-500/70' : 'border-slate-800'
                            }`}
                        >
                            <div className="flex items-start gap-3">
                                <span className="w-7 h-7 rounded-lg bg-violet-600/30 text-violet-300 text-xs font-bold flex items-center justify-center shrink-0">
                                    {questionIndex + 1}
                                </span>
                                <h2 className="text-base font-semibold text-white pt-0.5">
                                    {question.question}
                                </h2>
                            </div>

                            <div className="space-y-2 pl-10">
                                {question.options.map(([key, label]) => {
                                    const isSelected = selectedKey === key;
                                    const isCorrect = Boolean(result) && question.correct === key;
                                    const isUserWrong = Boolean(result) && isSelected && !isCorrect;

                                    let optionStyle =
                                        'bg-slate-950/60 border-slate-800 hover:border-slate-700 text-slate-300';
                                    if (isCorrect) {
                                        optionStyle = 'bg-emerald-500/10 border-emerald-500 text-emerald-300';
                                    } else if (isUserWrong) {
                                        optionStyle = 'bg-rose-500/10 border-rose-500 text-rose-300';
                                    } else if (isSelected) {
                                        optionStyle = 'bg-violet-600/15 border-violet-500 text-white';
                                    }

                                    return (
                                        <button
                                            key={key}
                                            type="button"
                                            onClick={() => handleSelect(question.id, key)}
                                            className={`w-full flex items-center justify-between gap-3 p-3 rounded-xl border text-left transition text-sm cursor-pointer ${optionStyle}`}
                                        >
                                            <span className="flex items-center gap-3">
                                                <span
                                                    className={`w-4 h-4 rounded-full border flex items-center justify-center shrink-0 ${
                                                        isSelected
                                                            ? 'border-violet-400 bg-violet-500'
                                                            : 'border-slate-600'
                                                    }`}
                                                >
                                                    {isSelected && (
                                                        <span className="w-1.5 h-1.5 rounded-full bg-white" />
                                                    )}
                                                </span>
                                                <span>{label}</span>
                                            </span>

                                            {isCorrect && (
                                                <span className="text-xs font-semibold text-emerald-400">
                                                    ✓ Poprawna
                                                </span>
                                            )}
                                            {isUserWrong && (
                                                <span className="text-xs font-semibold text-rose-400">
                                                    ✗ Błędna
                                                </span>
                                            )}
                                        </button>
                                    );
                                })}

                                {questionError && (
                                    <p className="text-xs text-rose-400 pt-1">{questionError}</p>
                                )}
                            </div>
                        </div>
                    );
                })}

                {mode === 'step' && (
                    <div className="flex items-center justify-between gap-3">
                        <button
                            type="button"
                            disabled={currentIndex === 0}
                            onClick={() => setCurrentIndex((i) => Math.max(0, i - 1))}
                            className="px-4 py-2 rounded-xl bg-slate-900 border border-slate-800 text-xs font-semibold text-slate-300 hover:bg-slate-800 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer transition"
                        >
                            &larr; Poprzednie
                        </button>

                        <div className="flex items-center gap-1.5">
                            {questions.map((q, idx) => (
                                <button
                                    key={`dot-${q.id}`}
                                    type="button"
                                    onClick={() => setCurrentIndex(idx)}
                                    className={`w-7 h-7 rounded-lg text-xs font-bold transition cursor-pointer border ${
                                        idx === currentIndex
                                            ? 'bg-violet-600 border-violet-500 text-white'
                                            : answers[q.id]
                                                ? 'bg-emerald-500/15 border-emerald-500/40 text-emerald-300'
                                                : 'bg-slate-900 border-slate-800 text-slate-400 hover:text-white'
                                    }`}
                                >
                                    {idx + 1}
                                </button>
                            ))}
                        </div>

                        <button
                            type="button"
                            disabled={currentIndex === totalQuestions - 1}
                            onClick={() => setCurrentIndex((i) => Math.min(totalQuestions - 1, i + 1))}
                            className="px-4 py-2 rounded-xl bg-slate-900 border border-slate-800 text-xs font-semibold text-slate-300 hover:bg-slate-800 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer transition"
                        >
                            Następne &rarr;
                        </button>
                    </div>
                )}

                <div className="pt-2 text-center">
                    <button
                        type="submit"
                        className="w-full sm:w-auto px-8 py-3 rounded-xl bg-violet-600 hover:bg-violet-500 text-white font-semibold shadow-lg shadow-violet-600/30 transition cursor-pointer"
                    >
                        {result ? 'Rozwiąż ponownie' : 'Zatwierdź odpowiedzi'}
                    </button>
                </div>
            </form>
        </div>
    );
}
