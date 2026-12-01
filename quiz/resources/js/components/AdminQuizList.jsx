import React, { useMemo, useState } from 'react';

export default function AdminQuizList({ quizzes = [], createQuizUrl }) {
    const [search, setSearch] = useState('');
    const [statusFilter, setStatusFilter] = useState('all');

    const counts = useMemo(() => ({
        all: quizzes.length,
        active: quizzes.filter((q) => q.is_active).length,
        inactive: quizzes.filter((q) => !q.is_active).length,
    }), [quizzes]);

    const filteredQuizzes = useMemo(() => {
        const query = search.trim().toLowerCase();

        return quizzes.filter((quiz) => {
            const matchesStatus =
                statusFilter === 'all' ||
                (statusFilter === 'active' && quiz.is_active) ||
                (statusFilter === 'inactive' && !quiz.is_active);

            const matchesQuery =
                query === '' ||
                quiz.title.toLowerCase().includes(query) ||
                quiz.category.toLowerCase().includes(query);

            return matchesStatus && matchesQuery;
        });
    }, [quizzes, search, statusFilter]);

    return (
        <div className="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-4">
            <div className="flex flex-wrap items-center justify-between gap-4">
                <h2 className="text-base font-semibold text-white">Quizy w aplikacji</h2>
                <a
                    href={createQuizUrl}
                    className="px-4 py-2 rounded-xl bg-violet-600 hover:bg-violet-500 text-white text-xs font-semibold transition shadow-lg shadow-violet-600/20"
                >
                    + Dodaj nowy quiz
                </a>
            </div>

            {/* Wyszukiwarka i filtry React */}
            <div className="flex flex-col sm:flex-row gap-3">
                <input
                    type="text"
                    value={search}
                    onChange={(e) => setSearch(e.target.value)}
                    placeholder="Szukaj quizu po tytule lub kategorii..."
                    className="flex-1 px-3.5 py-2 rounded-xl bg-slate-950 border border-slate-800 text-xs text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-violet-500"
                />

                <div className="inline-flex rounded-xl bg-slate-950 p-1 border border-slate-800 text-xs font-semibold shrink-0">
                    {[
                        ['all', `Wszystkie (${counts.all})`],
                        ['active', `Aktywne (${counts.active})`],
                        ['inactive', `Szkice (${counts.inactive})`],
                    ].map(([key, label]) => (
                        <button
                            key={key}
                            type="button"
                            onClick={() => setStatusFilter(key)}
                            className={`px-2.5 py-1 rounded-lg transition cursor-pointer ${
                                statusFilter === key
                                    ? 'bg-violet-600 text-white'
                                    : 'text-slate-400 hover:text-white'
                            }`}
                        >
                            {label}
                        </button>
                    ))}
                </div>
            </div>

            <div className="space-y-3">
                {filteredQuizzes.length > 0 ? (
                    filteredQuizzes.map((quiz) => (
                        <div
                            key={quiz.id}
                            className="p-4 rounded-xl bg-slate-950/60 border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                        >
                            <div className="space-y-1">
                                <div className="flex items-center gap-2 flex-wrap">
                                    <span className="font-semibold text-white text-sm">
                                        🎮 {quiz.title}
                                    </span>
                                    <span
                                        className={`px-2 py-0.5 rounded-full text-[11px] font-semibold border ${
                                            quiz.is_active
                                                ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20'
                                                : 'bg-slate-800 text-slate-400 border-slate-700'
                                        }`}
                                    >
                                        {quiz.is_active ? 'Aktywny' : 'Nieaktywny'}
                                    </span>
                                </div>
                                <div className="text-xs text-slate-400">
                                    Kategoria: {quiz.category} • Liczba pytań: {quiz.questions_count}
                                </div>
                            </div>

                            <div className="flex items-center gap-2 shrink-0">
                                <a
                                    href={quiz.add_questions_url}
                                    className="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-violet-300 text-xs font-semibold transition"
                                >
                                    + Pytania
                                </a>
                                {quiz.is_active && (
                                    <a
                                        href={quiz.preview_url}
                                        className="px-3 py-1.5 rounded-lg bg-slate-800/70 hover:bg-slate-700 text-slate-300 text-xs font-medium transition"
                                    >
                                        Podgląd
                                    </a>
                                )}
                            </div>
                        </div>
                    ))
                ) : (
                    <div className="p-6 rounded-xl bg-slate-950/60 border border-slate-800 text-center text-slate-400 text-sm">
                        {quizzes.length === 0
                            ? 'Brak quizów w bazie. Kliknij „+ Dodaj nowy quiz”, aby utworzyć pierwszy.'
                            : 'Brak quizów pasujących do wybranego filtra.'}
                    </div>
                )}
            </div>
        </div>
    );
}
