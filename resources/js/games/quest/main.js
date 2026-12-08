import { QuestApi } from './api.js';
import { QuestAudio } from './audio.js';
import { QuestEngine } from './engine.js';
import { QuestState } from './state.js';
import { QuestUI } from './ui.js';

function bootPancasilaQuest() {
    const canvas = document.getElementById('questCanvas');
    const initialState = window.__QUEST_INITIAL_STATE__;
    const routes = window.__QUEST_ROUTES__;

    if (!canvas || !initialState || !routes) {
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const minimapCanvas = document.getElementById('questMinimap');

    const state = new QuestState(initialState);
    const api = new QuestApi(routes, csrfToken);
    const audio = new QuestAudio();
    const ui = new QuestUI({ state, api, audio });
    const engine = new QuestEngine({ canvas, minimapCanvas, state, api, audio, ui });

    ui.attachEngine(engine);
    engine.start();

    window.addEventListener('beforeunload', () => {
        engine.persistPosition();
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootPancasilaQuest);
} else {
    bootPancasilaQuest();
}
