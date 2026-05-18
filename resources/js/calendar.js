/**
 * calendar.js — Full calendar interactivity
 * Exact port of CalendarGrid.jsx + HeroImage.jsx + useCustomEvents.js
 * Uses window.HOLIDAYS (injected via Blade) + /api/calendar-events
 */

(function () {
    if (!document.getElementById('calendar-grid')) return; // Not on schedule page

    // ─── Constants ──────────────────────────────────────────────────
    const EVENT_COLORS = {
        pine:   { dot: '#60867a', badge: '#e5ebe8' },
        blue:   { dot: '#3b82f6', badge: '#dbeafe' },
        purple: { dot: '#a855f7', badge: '#f3e8ff' },
        orange: { dot: '#f97316', badge: '#ffedd5' },
    };

    const MONTH_QUOTES = [
        'A new beginning.',
        'Embrace the cold, find the warmth.',
        'Spring whispers.',
        'Blossom and bloom.',
        'The sun rises on new adventures.',
        'Radiance and light.',
        'Midsummer dreams.',
        'Golden hours.',
        'Harvest thoughts.',
        'Autumn leaves fall like gold.',
        'Gather and reflect.',
        "Winter's serene slumber.",
    ];

    // ─── State ──────────────────────────────────────────────────────
    let currentDate = new Date();
    let displayDate = new Date();
    let startDate   = new Date();
    let endDate     = null;
    let isAnimating = false;
    let selectedColor = 'pine';
    let customEvents  = []; // Fetched from /api/calendar-events

    // ─── Elements ───────────────────────────────────────────────────
    const grid       = document.getElementById('calendar-grid');
    const monthLabel = document.getElementById('cal-month-label');
    const heroMonth  = document.getElementById('hero-month-name');
    const heroQuote  = document.getElementById('hero-month-quote');
    const tooltip    = document.getElementById('cal-tooltip');

    const addEventPanel  = document.getElementById('add-event-panel');
    const addEventBtn    = document.getElementById('cal-add-event-btn');
    const addEventClose  = document.getElementById('add-event-close');
    const newEventName   = document.getElementById('new-event-name');
    const newEventDate   = document.getElementById('new-event-date');

    const prevBtn = document.getElementById('cal-prev-btn');
    const nextBtn = document.getElementById('cal-next-btn');

    // ─── Helpers ────────────────────────────────────────────────────
    function fmt(d) {
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');
        return `${y}-${m}-${dd}`;
    }

    function sameDay(a, b) {
        return a && b && fmt(a) === fmt(b);
    }

    function isWeekend(d) {
        return d.getDay() === 0 || d.getDay() === 6;
    }

    function getHoliday(d) {
        const key = fmt(d);
        return (window.HOLIDAYS || []).find(h => h.date === key) || null;
    }

    function getCustomEvents(d) {
        return customEvents.filter(e => e.date === fmt(d));
    }

    function getDaysInMonth(date) {
        const start = new Date(date.getFullYear(), date.getMonth(), 1);
        // Start of the week containing the 1st
        const from = new Date(start);
        from.setDate(from.getDate() - from.getDay());

        const end = new Date(date.getFullYear(), date.getMonth() + 1, 0);
        const to = new Date(end);
        to.setDate(to.getDate() + (6 - to.getDay()));

        const days = [];
        const cur = new Date(from);
        while (cur <= to) {
            days.push(new Date(cur));
            cur.setDate(cur.getDate() + 1);
        }
        return days;
    }

    function monthName(d) {
        return new Intl.DateTimeFormat('en-US', { month: 'long', year: 'numeric' }).format(d);
    }

    function isBetween(d, start, end) {
        if (!start || !end) return false;
        const ds = fmt(d), ss = fmt(start), se = fmt(end);
        return ds > ss && ds < se;
    }

    // ─── API Calls ──────────────────────────────────────────────────
    async function apiGet(url) {
        const res = await fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': window.CSRF_TOKEN,
            },
            credentials: 'same-origin',
        });
        return res.json();
    }

    async function apiPost(url, data) {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': window.CSRF_TOKEN,
            },
            credentials: 'same-origin',
            body: JSON.stringify(data),
        });
        return res.json();
    }

    async function apiDelete(url) {
        const res = await fetch(url, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': window.CSRF_TOKEN,
            },
            credentials: 'same-origin',
        });
        return res.json();
    }

    async function loadCustomEvents() {
        try {
            const data = await apiGet('/api/calendar-events');
            customEvents = Array.isArray(data.data) ? data.data : (Array.isArray(data) ? data : []);
            renderGrid();
        } catch (e) {
            console.error('Failed to load calendar events', e);
        }
    }

    // ─── Render ─────────────────────────────────────────────────────
    function renderHero() {
        const month = currentDate.getMonth();
        if (heroMonth) heroMonth.textContent = new Intl.DateTimeFormat('en-US', { month: 'long' }).format(currentDate);
        if (heroQuote) heroQuote.textContent = MONTH_QUOTES[month] || 'Time moves forward.';
    }

    function renderGrid() {
        if (!grid) return;

        const days = getDaysInMonth(displayDate);
        const curMonthStart = new Date(displayDate.getFullYear(), displayDate.getMonth(), 1);

        if (monthLabel) {
            monthLabel.textContent = new Intl.DateTimeFormat('en-US', { month: 'long', year: 'numeric' }).format(displayDate);
        }

        grid.innerHTML = '';

        days.forEach(day => {
            const isCurrentMonth = day.getMonth() === displayDate.getMonth();
            const isSelStart = sameDay(day, startDate);
            const isSelEnd   = sameDay(day, endDate);
            const isSelected = isSelStart || isSelEnd;
            const between    = !isSelStart && !isSelEnd && isBetween(day, startDate, endDate);
            const weekend    = isWeekend(day);
            const holiday    = isCurrentMonth ? getHoliday(day) : null;
            const evts       = isCurrentMonth ? getCustomEvents(day) : [];
            const hasEvents  = holiday || evts.length > 0;

            // Tooltip text
            const parts = [];
            if (holiday) parts.push(holiday.name);
            evts.forEach(e => parts.push(e.name));
            const tooltipText = parts.join(' • ');

            // Build cell
            const cell = document.createElement('div');
            cell.className = 'relative flex flex-col items-center py-0.5 rounded-sm';
            if (weekend && isCurrentMonth && !isSelected) {
                cell.style.background = 'rgba(250,250,249,0.8)';
            }

            // Range highlight
            if (between) {
                const bg = document.createElement('div');
                bg.className = 'absolute inset-0 pointer-events-none';
                bg.style.background = '#f4f6f5';
                cell.appendChild(bg);
            }
            if (isSelStart && endDate && !isSelEnd) {
                const bg = document.createElement('div');
                bg.className = 'absolute pointer-events-none';
                bg.style.cssText = 'top:0;bottom:0;right:0;left:50%;background:#f4f6f5;';
                cell.appendChild(bg);
            }
            if (isSelEnd && startDate && !isSelStart) {
                const bg = document.createElement('div');
                bg.className = 'absolute pointer-events-none';
                bg.style.cssText = 'top:0;bottom:0;left:0;right:50%;background:#f4f6f5;';
                cell.appendChild(bg);
            }

            // Date button
            const btnWrap = document.createElement('div');
            btnWrap.className = 'relative';

            const btn = document.createElement('button');
            btn.className = 'relative h-9 w-9 rounded-full flex items-center justify-center font-medium text-sm transition-all duration-200 z-10';
            btn.textContent = day.getDate();

            // Color classes
            if (!isCurrentMonth) {
                btn.style.color = '#d6d3d1';
            } else if (isSelected) {
                btn.style.cssText = 'background:#4c6b61;color:white;box-shadow:0 4px 6px rgba(76,107,97,0.3);transform:scale(1.05);';
            } else if (between) {
                btn.style.cssText = 'color:#354742;font-weight:600;';
            } else if (holiday?.type === 'national') {
                btn.style.color = '#dc2626';
                btn.style.fontWeight = '700';
            } else if (weekend) {
                btn.style.color = '#78716c';
            } else {
                btn.style.color = '#44403c';
            }

            // Today highlight
            if (sameDay(day, new Date()) && !isSelected) {
                btn.style.borderBottom = '2px solid #60867a';
                btn.style.fontWeight = '700';
            }

            // Hover
            if (!isSelected) {
                btn.onmouseenter = () => { btn.style.background = '#f5f5f4'; };
                btn.onmouseleave = () => { btn.style.background = ''; };
            }

            // Click handler
            btn.onclick = (e) => handleDateClick(e, day);

            // Tooltip
            if (tooltipText) {
                btn.onmouseenter = (e) => {
                    if (!isSelected) btn.style.background = '#f5f5f4';
                    const rect = btn.getBoundingClientRect();
                    tooltip.style.left = (rect.left + rect.width / 2) + 'px';
                    tooltip.style.top  = (rect.top) + 'px';
                    tooltip.textContent = tooltipText;
                    tooltip.style.display = 'block';
                };
                btn.onmouseleave = () => {
                    if (!isSelected) btn.style.background = '';
                    tooltip.style.display = 'none';
                };
            }

            btnWrap.appendChild(btn);
            cell.appendChild(btnWrap);

            // Event dots
            if (isCurrentMonth && hasEvents) {
                const dots = document.createElement('div');
                dots.className = 'flex items-center gap-0.5 mt-0.5 z-10';

                if (holiday) {
                    const dot = document.createElement('span');
                    dot.style.cssText = `width:6px;height:6px;border-radius:50%;display:inline-block;background:${holiday.type === 'national' ? '#ef4444' : '#fbbf24'};`;
                    dots.appendChild(dot);
                }

                evts.slice(0, 2).forEach(ev => {
                    const dot = document.createElement('span');
                    dot.style.cssText = `width:6px;height:6px;border-radius:50%;display:inline-block;background:${EVENT_COLORS[ev.color]?.dot || '#60867a'};`;
                    dots.appendChild(dot);
                });

                if (evts.length > 2) {
                    const plus = document.createElement('span');
                    plus.style.cssText = 'font-size:8px;color:#a8a29e;line-height:1;';
                    plus.textContent = `+${evts.length - 2}`;
                    dots.appendChild(plus);
                }

                cell.appendChild(dots);
            }

            grid.appendChild(cell);
        });
    }

    // ─── Date Click ─────────────────────────────────────────────────
    function handleDateClick(e, day) {
        if (e.shiftKey && startDate) {
            if (day < startDate) { endDate = startDate; startDate = day; }
            else { endDate = day; }
        } else {
            startDate = day;
            endDate = null;
        }
        renderGrid();

        // Notify notes.js about date change
        window.dispatchEvent(new CustomEvent('calendarDateChange', {
            detail: { currentDate, startDate, endDate }
        }));
    }

    // ─── Month Navigation with 3D Flip ──────────────────────────────
    function triggerTransition(newDate, dir) {
        if (isAnimating) return;
        isAnimating = true;
        grid.classList.add(dir > 0 ? 'grid-exit-left' : 'grid-exit-right');

        setTimeout(() => {
            displayDate = newDate;
            renderGrid();
            grid.classList.remove('grid-exit-left', 'grid-exit-right');
            grid.classList.add(dir > 0 ? 'grid-enter-right' : 'grid-enter-left');

            requestAnimationFrame(() => requestAnimationFrame(() => {
                grid.classList.remove('grid-enter-right', 'grid-enter-left');
                grid.classList.add('grid-active');
                setTimeout(() => {
                    grid.classList.remove('grid-active');
                    isAnimating = false;
                }, 350);
            }));
        }, 250);
    }

    function prevMonth() {
        const d = new Date(currentDate.getFullYear(), currentDate.getMonth() - 1, 1);
        currentDate = d;
        renderHero();
        triggerTransition(d, -1);
    }

    function nextMonth() {
        const d = new Date(currentDate.getFullYear(), currentDate.getMonth() + 1, 1);
        currentDate = d;
        renderHero();
        triggerTransition(d, 1);
    }

    prevBtn?.addEventListener('click', prevMonth);
    nextBtn?.addEventListener('click', nextMonth);

    // ─── Add Event Panel ─────────────────────────────────────────────
    addEventBtn?.addEventListener('click', () => {
        addEventPanel?.classList.toggle('hidden');
        if (newEventDate) {
            newEventDate.value = fmt(startDate || new Date());
        }
    });

    addEventClose?.addEventListener('click', () => {
        addEventPanel?.classList.add('hidden');
    });

    // Expose color selection to inline onclick
    window.calendarPage = {
        selectColor(color, btn) {
            selectedColor = color;
            document.querySelectorAll('.color-dot').forEach(d => {
                d.style.outline = '';
                d.style.transform = '';
            });
            btn.style.outline = '2px solid #78716c';
            btn.style.transform = 'scale(1.1)';
        },

        async saveCustomEvent() {
            const name = newEventName?.value?.trim();
            const date = newEventDate?.value;
            if (!name || !date) return;

            try {
                const result = await apiPost('/api/calendar-events', {
                    name, date, color: selectedColor
                });
                // Add to local array and re-render
                if (result.id) {
                    customEvents.push(result);
                }
                if (newEventName) newEventName.value = '';
                if (newEventDate) newEventDate.value = '';
                addEventPanel?.classList.add('hidden');
                renderGrid();
            } catch (e) {
                console.error('Failed to save event', e);
            }
        }
    };

    // ─── Init ───────────────────────────────────────────────────────
    renderHero();
    renderGrid();
    loadCustomEvents();

    // Notify notes on init
    window.dispatchEvent(new CustomEvent('calendarDateChange', {
        detail: { currentDate, startDate, endDate }
    }));
})();
