/**
 * notes.js — Notes + Tasks panel interactivity
 * Exact port of React NotesSection.jsx
 * Communicates with /api/notes/{key} via Fetch API
 */

(function () {
    if (!document.getElementById('notes-textarea')) return; // Not on schedule page

    // ─── State ──────────────────────────────────────────────────────
    let currentDate = new Date();
    let startDate   = new Date();
    let endDate     = null;
    let noteContent = '';
    let tasks       = [];
    let isSaved     = false;
    let activeTaskId = null;

    // ─── Elements ───────────────────────────────────────────────────
    const textarea      = document.getElementById('notes-textarea');
    const contextTitle  = document.getElementById('notes-context-title');
    const saveBtn       = document.getElementById('notes-save-btn');
    const saveBtnLabel  = document.getElementById('save-btn-label');
    const saveIconDisk  = document.getElementById('save-icon-disk');
    const saveIconCheck = document.getElementById('save-icon-check');
    const taskList      = document.getElementById('task-list');
    const taskListWrap  = document.getElementById('task-list');
    const newTaskInput  = document.getElementById('new-task-input');
    const addTaskBtn    = document.getElementById('add-task-btn');
    const progressWrap  = document.getElementById('progress-bar-wrap');
    const progressFill  = document.getElementById('progress-fill');
    const progressLabel = document.getElementById('progress-label');
    const notesMainView = document.getElementById('notes-main-view');
    const taskDetailView= document.getElementById('task-detail-view');
    const notesHeaderMain = document.getElementById('notes-header-main');
    const notesHeaderTask = document.getElementById('notes-header-task');
    const backFromTaskBtn = document.getElementById('back-from-task-btn');
    const taskDetailCheck = document.getElementById('task-detail-check');
    const taskDetailText  = document.getElementById('task-detail-text');
    const taskDescTA      = document.getElementById('task-description-textarea');

    // ─── Storage Key (matches original NotesSection.jsx) ────────────
    function getStorageKey() {
        function fmt(d) {
            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const dd = String(d.getDate()).padStart(2, '0');
            return `${y}-${m}-${dd}`;
        }
        if (startDate && endDate) {
            return `calendar-notes-${fmt(startDate)}-to-${fmt(endDate)}`;
        } else if (startDate) {
            return `calendar-notes-${fmt(startDate)}`;
        }
        return `calendar-notes-${currentDate.getFullYear()}-${String(currentDate.getMonth() + 1).padStart(2,'0')}`;
    }

    function getContextTitle() {
        function fmtShort(d) {
            return new Intl.DateTimeFormat('en-US', { month: 'short', day: 'numeric' }).format(d);
        }
        if (startDate && endDate) {
            return `${fmtShort(startDate)} - ${fmtShort(endDate)}`;
        } else if (startDate) {
            return `${fmtShort(startDate)} Notes`;
        }
        return `${new Intl.DateTimeFormat('en-US', { month: 'long' }).format(currentDate)} Notes`;
    }

    // ─── API ────────────────────────────────────────────────────────
    async function fetchNote() {
        try {
            const key = getStorageKey();
            const res = await fetch(`/api/notes/${key}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.CSRF_TOKEN,
                },
                credentials: 'same-origin',
            });
            const data = await res.json();
            noteContent = data.content || '';
            tasks = data.tasks || [];
            if (textarea) textarea.value = noteContent;
            renderTasks();
            updateProgress();
            markUnsaved();
            setActiveTask(null);
        } catch (e) {
            console.error('Failed to fetch note', e);
        }
    }

    async function saveNote() {
        try {
            const key = getStorageKey();
            await fetch(`/api/notes/${key}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.CSRF_TOKEN,
                },
                credentials: 'same-origin',
                body: JSON.stringify({ content: noteContent, tasks }),
            });
            markSaved();
        } catch (e) {
            console.error('Failed to save note', e);
        }
    }

    // ─── UI Helpers ─────────────────────────────────────────────────
    function markSaved() {
        isSaved = true;
        if (saveBtnLabel) saveBtnLabel.textContent = 'Saved';
        saveIconDisk?.classList.add('hidden');
        saveIconCheck?.classList.remove('hidden');
        setTimeout(() => {
            isSaved = false;
            if (saveBtnLabel) saveBtnLabel.textContent = 'Save';
            saveIconDisk?.classList.remove('hidden');
            saveIconCheck?.classList.add('hidden');
        }, 2000);
    }

    function markUnsaved() {
        isSaved = false;
        if (saveBtnLabel) saveBtnLabel.textContent = 'Save';
        saveIconDisk?.classList.remove('hidden');
        saveIconCheck?.classList.add('hidden');
    }

    function updateContextTitle() {
        if (contextTitle) contextTitle.textContent = getContextTitle();
    }

    function updateProgress() {
        const total     = tasks.length;
        const completed = tasks.filter(t => t.completed).length;
        const pct       = total > 0 ? Math.round((completed / total) * 100) : 0;

        if (progressWrap) {
            progressWrap.classList.toggle('hidden', total === 0);
        }
        if (progressFill) progressFill.style.width = `${pct}%`;
        if (progressLabel) progressLabel.textContent = `${pct}% (${completed}/${total})`;
    }

    // ─── Task Rendering ─────────────────────────────────────────────
    function renderTasks() {
        if (!taskList) return;

        taskList.classList.toggle('hidden', tasks.length === 0);
        taskList.innerHTML = '';

        tasks.forEach((t, idx) => {
            const row = document.createElement('div');
            row.className = `flex items-center gap-3 group p-1.5 rounded-lg transition-colors hover:bg-stone-50 dark:hover:bg-stone-700/50${idx < tasks.length - 1 ? ' border-b border-stone-50/50' : ''}`;

            // Checkbox
            const checkBtn = document.createElement('button');
            checkBtn.className = 'w-4 h-4 rounded flex-shrink-0 border flex items-center justify-center transition-colors';
            checkBtn.style.cssText = t.completed
                ? 'background:#60867a;border-color:#60867a;color:white;'
                : 'border-color:#d6d3d1;background:white;';
            if (t.completed) {
                checkBtn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>`;
            }
            checkBtn.onclick = () => toggleTask(t.id);

            // Label
            const label = document.createElement('span');
            label.className = `text-sm flex-1 transition-colors cursor-pointer ${t.completed ? 'text-stone-400 font-medium line-through' : 'text-stone-700 dark:text-stone-200 font-medium'}`;
            label.style.color = t.completed ? '#a8a29e' : '';
            label.title = 'Click to add details';
            label.textContent = t.text;
            label.onclick = () => setActiveTask(t.id);

            // Delete button
            const delBtn = document.createElement('button');
            delBtn.className = 'opacity-0 group-hover:opacity-100 p-1 text-stone-400 hover:text-red-500 hover:bg-red-50 rounded transition-all focus:opacity-100';
            delBtn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>`;
            delBtn.setAttribute('aria-label', 'Delete task');
            delBtn.onclick = () => deleteTask(t.id);

            row.appendChild(checkBtn);
            row.appendChild(label);
            row.appendChild(delBtn);
            taskList.appendChild(row);
        });
    }

    // ─── Task Operations ────────────────────────────────────────────
    window.notesPage = {
        addTask(e) {
            e.preventDefault();
            const text = newTaskInput?.value?.trim();
            if (!text) return;
            tasks.push({
                id: Date.now().toString(),
                text,
                description: '',
                completed: false,
            });
            if (newTaskInput) newTaskInput.value = '';
            if (addTaskBtn) addTaskBtn.disabled = true;
            renderTasks();
            updateProgress();
            markUnsaved();
        }
    };

    function toggleTask(id) {
        tasks = tasks.map(t => t.id === id ? { ...t, completed: !t.completed } : t);
        renderTasks();
        updateProgress();
        markUnsaved();
        // Update detail view if open
        const active = tasks.find(t => t.id === activeTaskId);
        if (active && taskDetailText) {
            taskDetailText.className = `text-base font-medium flex-1 ${active.completed ? 'text-stone-400 line-through' : 'text-stone-800 dark:text-stone-100'}`;
            if (taskDetailCheck) {
                taskDetailCheck.style.cssText = active.completed
                    ? 'background:#60867a;border-color:#60867a;color:white;'
                    : 'border-color:#d6d3d1;background:white;';
                taskDetailCheck.innerHTML = active.completed
                    ? `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>`
                    : '';
            }
        }
    }

    function deleteTask(id) {
        tasks = tasks.filter(t => t.id !== id);
        renderTasks();
        updateProgress();
        markUnsaved();
    }

    // ─── Task Detail View ────────────────────────────────────────────
    function setActiveTask(id) {
        activeTaskId = id;

        if (id) {
            const t = tasks.find(t => t.id === id);
            if (!t) return;

            notesMainView?.classList.add('hidden');
            taskDetailView?.classList.remove('hidden');
            taskDetailView?.classList.add('flex');
            notesHeaderMain?.classList.add('hidden');
            notesHeaderTask?.classList.remove('hidden');
            notesHeaderTask?.classList.add('flex');

            if (taskDetailText) {
                taskDetailText.textContent = t.text;
                taskDetailText.className = `text-base font-medium flex-1 ${t.completed ? 'text-stone-400 line-through' : 'text-stone-800 dark:text-stone-100'}`;
            }
            if (taskDetailCheck) {
                taskDetailCheck.style.cssText = t.completed
                    ? 'background:#60867a;border-color:#60867a;color:white;'
                    : 'border-color:#d6d3d1;background:white;';
                taskDetailCheck.innerHTML = t.completed
                    ? `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>`
                    : '';
                taskDetailCheck.onclick = () => toggleTask(id);
            }
            if (taskDescTA) {
                taskDescTA.value = t.description || '';
                taskDescTA.oninput = (e) => {
                    tasks = tasks.map(t => t.id === id ? { ...t, description: e.target.value } : t);
                    markUnsaved();
                };
            }
        } else {
            notesMainView?.classList.remove('hidden');
            taskDetailView?.classList.add('hidden');
            taskDetailView?.classList.remove('flex');
            notesHeaderMain?.classList.remove('hidden');
            notesHeaderTask?.classList.add('hidden');
            notesHeaderTask?.classList.remove('flex');
        }
    }

    backFromTaskBtn?.addEventListener('click', () => {
        setActiveTask(null);
        saveNote();
    });

    // ─── Textarea + Save ────────────────────────────────────────────
    textarea?.addEventListener('input', (e) => {
        noteContent = e.target.value;
        markUnsaved();
    });

    saveBtn?.addEventListener('click', saveNote);

    // Add task input enable/disable
    newTaskInput?.addEventListener('input', (e) => {
        if (addTaskBtn) addTaskBtn.disabled = !e.target.value.trim();
    });

    // ─── Listen for Calendar Date Changes ───────────────────────────
    window.addEventListener('calendarDateChange', (e) => {
        currentDate = e.detail.currentDate;
        startDate   = e.detail.startDate;
        endDate     = e.detail.endDate;
        updateContextTitle();
        fetchNote();
    });

    // ─── Init ───────────────────────────────────────────────────────
    updateContextTitle();
    fetchNote();
})();
