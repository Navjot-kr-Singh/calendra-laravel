/**
 * events-page.js — Events page CRUD interactivity
 * Exact port of React EventsPage.jsx
 * Communicates with /api/events
 */

(function () {
    if (!document.getElementById('events-page')) return;

    // ─── State ──────────────────────────────────────────────────────
    let events      = [];
    let editingId   = null;
    let isActiveState = true;

    // ─── Elements ───────────────────────────────────────────────────
    const loading      = document.getElementById('events-loading');
    const emptyState   = document.getElementById('events-empty');
    const eventsGrid   = document.getElementById('events-grid');
    const modal        = document.getElementById('event-modal');
    const modalTitle   = document.getElementById('modal-title');
    const eventForm    = document.getElementById('event-form');
    const editingIdField = document.getElementById('editing-event-id');
    const nameInput    = document.getElementById('event-name');
    const durationInput= document.getElementById('event-duration');
    const descInput    = document.getElementById('event-description');
    const activeToggle = document.getElementById('active-toggle');
    const activeKnob   = document.getElementById('active-knob');

    // ─── API helpers ────────────────────────────────────────────────
    const headers = () => ({
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
    });

    async function apiFetch(url, opts = {}) {
        const res = await fetch(url, {
            ...opts,
            headers: { ...headers(), ...(opts.headers || {}) },
            credentials: 'same-origin',
        });
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        return res.json();
    }

    // ─── Render ─────────────────────────────────────────────────────
    function showLoading() {
        loading?.classList.remove('hidden');
        emptyState?.classList.add('hidden');
        emptyState?.classList.remove('flex');
        eventsGrid?.classList.add('hidden');
        eventsGrid?.classList.remove('grid');
    }

    function showEmpty() {
        loading?.classList.add('hidden');
        emptyState?.classList.remove('hidden');
        emptyState?.classList.add('flex');
        eventsGrid?.classList.add('hidden');
        eventsGrid?.classList.remove('grid');
    }

    function showGrid() {
        loading?.classList.add('hidden');
        emptyState?.classList.add('hidden');
        emptyState?.classList.remove('flex');
        eventsGrid?.classList.remove('hidden');
        eventsGrid?.classList.add('grid');
    }

    function renderEvents() {
        if (!eventsGrid) return;
        eventsGrid.innerHTML = '';

        events.forEach(event => {
            const card = document.createElement('div');
            card.className = 'bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group';

            const inactiveBar = event.isActive ? '' : `<div class="absolute top-0 left-0 w-full h-1 bg-gray-300"></div>`;

            card.innerHTML = `
                ${inactiveBar}
                <div class="flex flex-col gap-4">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-1">${escHtml(event.name)}</h3>
                        <p class="text-gray-500 font-medium">${event.duration} mins</p>
                    </div>
                    <p class="text-gray-600 line-clamp-3 min-h-[4.5rem]">
                        ${event.description ? escHtml(event.description) : 'No description provided.'}
                    </p>
                    <div class="flex items-center gap-3 mt-4">
                        <button
                            class="copy-link-btn flex-1 flex items-center justify-center gap-2 px-4 py-3 bg-gray-50 text-gray-700 rounded-xl font-bold border border-gray-200 hover:bg-gray-100 transition-colors"
                            data-id="${event._id}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                            </svg>
                            Copy Link
                        </button>
                        <button
                            class="edit-btn px-4 py-3 bg-blue-50 text-blue-700 rounded-xl font-bold border border-blue-100 hover:bg-blue-100 transition-colors"
                            data-id="${event._id}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                        </button>
                        <button
                            class="delete-btn px-4 py-3 bg-red-50 text-red-600 rounded-xl font-bold border border-red-100 hover:bg-red-100 transition-colors"
                            data-id="${event._id}"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/>
                            </svg>
                        </button>
                    </div>
                </div>
            `;

            // Event listeners for buttons
            card.querySelector('.copy-link-btn').onclick = () => {
                const url = `${window.location.origin}/book/${event._id}`;
                navigator.clipboard.writeText(url).catch(() => {});
            };
            card.querySelector('.edit-btn').onclick = () => openEditModal(event);
            card.querySelector('.delete-btn').onclick = () => deleteEvent(event._id);

            eventsGrid.appendChild(card);
        });
    }

    // ─── XSS helper ─────────────────────────────────────────────────
    function escHtml(str) {
        return (str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // ─── Fetch ──────────────────────────────────────────────────────
    async function fetchEvents() {
        showLoading();
        try {
            const data = await apiFetch('/api/events');
            events = Array.isArray(data.data) ? data.data : (Array.isArray(data) ? data : []);
            events.length === 0 ? showEmpty() : showGrid();
            renderEvents();
        } catch (e) {
            console.error('Failed to fetch events', e);
            showEmpty();
        }
    }

    // ─── Modal ──────────────────────────────────────────────────────
    function openModal() {
        modal?.classList.remove('hidden');
    }

    function closeModal() {
        modal?.classList.add('hidden');
        editingId = null;
        if (editingIdField) editingIdField.value = '';
        if (nameInput) nameInput.value = '';
        if (durationInput) durationInput.value = '30';
        if (descInput) descInput.value = '';
        setActiveToggle(true);
        if (modalTitle) modalTitle.textContent = 'New Event';
    }

    function openEditModal(event) {
        editingId = event._id;
        if (editingIdField) editingIdField.value = event._id;
        if (nameInput) nameInput.value = event.name;
        if (durationInput) durationInput.value = event.duration;
        if (descInput) descInput.value = event.description || '';
        setActiveToggle(event.isActive !== false);
        if (modalTitle) modalTitle.textContent = 'Edit Event';
        openModal();
    }

    function setActiveToggle(active) {
        isActiveState = active;
        if (activeToggle) {
            activeToggle.style.background = active ? '#1a1a1a' : '#e5e7eb';
            activeToggle.dataset.active = active ? 'true' : 'false';
        }
        if (activeKnob) {
            activeKnob.style.transform = active ? 'translateX(1.5rem)' : '';
        }
    }

    // ─── Form Submit ─────────────────────────────────────────────────
    eventForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            name:        nameInput?.value?.trim(),
            duration:    parseInt(durationInput?.value || '30'),
            description: descInput?.value?.trim() || '',
            is_active:   isActiveState,
        };

        try {
            if (editingId) {
                const updated = await apiFetch(`/api/events/${editingId}`, {
                    method: 'PATCH',
                    body: JSON.stringify(payload),
                });
                events = events.map(ev => ev._id === editingId ? updated : ev);
            } else {
                const created = await apiFetch('/api/events', {
                    method: 'POST',
                    body: JSON.stringify(payload),
                });
                events.unshift(created);
            }
            closeModal();
            events.length === 0 ? showEmpty() : showGrid();
            renderEvents();
        } catch (err) {
            console.error('Failed to save event', err);
        }
    });

    async function deleteEvent(id) {
        if (!window.confirm('Are you sure you want to delete this event?')) return;
        try {
            await apiFetch(`/api/events/${id}`, { method: 'DELETE' });
            events = events.filter(ev => ev._id !== id);
            events.length === 0 ? showEmpty() : showGrid();
            renderEvents();
        } catch (err) {
            console.error('Failed to delete event', err);
        }
    }

    // ─── Expose toggle to Blade inline ---------------------------
    window.eventsPage = {
        toggleActive(btn) {
            const next = btn.dataset.active !== 'true';
            setActiveToggle(next);
        }
    };

    // ─── Wire up buttons ─────────────────────────────────────────────
    document.getElementById('create-event-btn')?.addEventListener('click', () => {
        closeModal();
        openModal();
    });
    document.getElementById('empty-create-btn')?.addEventListener('click', () => {
        closeModal();
        openModal();
    });
    document.getElementById('modal-close-btn')?.addEventListener('click', closeModal);
    document.getElementById('modal-cancel-btn')?.addEventListener('click', closeModal);

    // Close modal on backdrop click
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });

    // ─── Init ────────────────────────────────────────────────────────
    fetchEvents();
})();
