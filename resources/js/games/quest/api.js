export class QuestApi {
    constructor(routes, csrfToken) {
        this.routes = routes;
        this.csrfToken = csrfToken;
    }

    async request(url, method = 'GET', body = null) {
        const headers = {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        };
        if (method !== 'GET') {
            headers['Content-Type'] = 'application/json';
            headers['X-CSRF-TOKEN'] = this.csrfToken;
        }

        const res = await fetch(url, {
            method,
            headers,
            credentials: 'same-origin',
            body: body ? JSON.stringify(body) : null,
        });

        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            throw new Error(data.message || 'Gagal terhubung ke server.');
        }
        return data;
    }

    savePosition(payload) {
        return this.request(this.routes.savePosition, 'POST', payload);
    }

    talkNpc(npcSlug, line = '') {
        const url = this.routes.talkNpcTemplate.replace('__NPC__', encodeURIComponent(npcSlug));
        return this.request(url, 'POST', { line });
    }

    submitPuzzle(puzzleSlug, answers) {
        const url = this.routes.submitPuzzleTemplate.replace('__PUZZLE__', encodeURIComponent(puzzleSlug));
        return this.request(url, 'POST', { answers });
    }

    submitBoss(stage, answers) {
        return this.request(this.routes.submitBoss, 'POST', { stage, answers });
    }

    restoreHearts() {
        return this.request(this.routes.restoreHearts, 'POST', {});
    }
}
