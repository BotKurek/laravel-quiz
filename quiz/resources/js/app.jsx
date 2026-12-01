import React from 'react';
import { createRoot } from 'react-dom/client';
import QuizPlayer from './components/QuizPlayer';
import AdminQuizList from './components/AdminQuizList';

function mountComponent(elementId, Component) {
    const container = document.getElementById(elementId);
    if (!container) {
        return;
    }

    const props = container.dataset.props ? JSON.parse(container.dataset.props) : {};
    createRoot(container).render(
        <React.StrictMode>
            <Component {...props} />
        </React.StrictMode>
    );
}

mountComponent('quiz-player-root', QuizPlayer);
mountComponent('admin-quiz-list-root', AdminQuizList);
