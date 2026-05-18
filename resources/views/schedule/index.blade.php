@extends('layouts.app')

@section('title', 'My Schedule — Calendra')
@section('meta_description', 'Your interactive wall calendar — notes, tasks, holidays, and events.')

@section('content')
{{--
    Schedule page — pixel-perfect replica of React WallCalendar.jsx
    Layout: [Left: HeroImage + Moments] [Center: CalendarGrid] [Right: NotesSection]
    All interactivity handled by resources/js/calendar.js + notes.js
--}}
<div class="min-h-screen bg-[#f0f2f5] flex flex-col font-sans tracking-normal">
    <x-navbar />

    <div class="flex-1 w-full max-w-7xl mx-auto p-4 sm:p-6 lg:p-8 flex items-start justify-center">
        <div class="bg-white dark:bg-stone-900 rounded-2xl w-full max-w-6xl flex flex-col md:flex-row overflow-hidden border border-stone-200/60 dark:border-stone-700/60 ring-1 ring-black/5 dark:ring-white/5"
             style="box-shadow: var(--shadow-calendar);">

            {{-- ── Left pane: Hero Image + Moments & Memories ── --}}
            <div class="w-full md:w-1/3 lg:w-[35%] flex-shrink-0 bg-stone-50 dark:bg-stone-800 border-r border-stone-200 dark:border-stone-700">

                {{-- Hero Image --}}
                <div class="relative w-full h-48 sm:h-64 md:h-[28rem] rounded-t-2xl md:rounded-l-2xl md:rounded-tr-none overflow-hidden group">
                    <img
                        src="{{ asset('images/hero_image.png') }}"
                        alt="Calendar hero scenery"
                        class="w-full h-full object-cover transition-transform duration-[20s] ease-linear group-hover:scale-110"
                    >
                    <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-transparent to-black/60 pointer-events-none"></div>
                    <div class="absolute bottom-6 left-6 right-6">
                        <h2 id="hero-month-name" class="text-white text-3xl md:text-5xl font-serif font-medium drop-shadow-md"></h2>
                        <p id="hero-month-quote" class="text-white/90 text-sm md:text-base font-medium mt-1 tracking-wide font-sans"></p>
                    </div>
                </div>

                {{-- Moments & Memories text --}}
                <div class="hidden md:block p-8">
                    <h3 class="text-xl font-serif text-stone-800 dark:text-stone-100 mb-2">Moments &amp; Memories</h3>
                    <p class="text-stone-500 dark:text-stone-400 text-sm leading-relaxed">
                        Capture your month. Select dates on the calendar to pinpoint specific moments, or write general thoughts in your notes section.
                    </p>
                </div>
            </div>

            {{-- ── Right pane: CalendarGrid + Notes ── --}}
            <div class="w-full md:w-2/3 lg:w-[65%] flex flex-col lg:flex-row">

                {{-- Calendar Grid --}}
                <div class="w-full lg:w-3/5">
                    <div class="p-6 md:p-8 flex flex-col h-full bg-white dark:bg-stone-900 z-10 w-full relative min-h-[400px]">

                        {{-- Calendar Header --}}
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h2 id="cal-month-label" class="text-2xl font-serif font-semibold text-stone-800 dark:text-stone-100"></h2>
                            </div>
                            <div class="flex items-center gap-1">
                                {{-- Add Event button --}}
                                <button id="cal-add-event-btn"
                                    class="p-2 rounded-full hover:bg-pine-100 dark:hover:bg-pine-900/40 transition-colors text-pine-600 dark:text-pine-400 active:scale-95"
                                    title="Add custom event" style="color: #60867a;">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                                    </svg>
                                </button>
                                <button id="cal-prev-btn" aria-label="Previous month"
                                    class="p-2 rounded-full hover:bg-stone-100 dark:hover:bg-stone-800 transition-colors text-stone-500 dark:text-stone-400 hover:text-stone-800 active:scale-95">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <polyline points="15 18 9 12 15 6"/>
                                    </svg>
                                </button>
                                <button id="cal-next-btn" aria-label="Next month"
                                    class="p-2 rounded-full hover:bg-stone-100 dark:hover:bg-stone-800 transition-colors text-stone-500 dark:text-stone-400 hover:text-stone-800 active:scale-95">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <polyline points="9 18 15 12 9 6"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Add Event Panel (hidden by default) --}}
                        <div id="add-event-panel" class="hidden mb-4 p-3 rounded-xl border border-stone-200 dark:border-stone-800 bg-stone-50 dark:bg-stone-950/30 flex flex-col gap-2 animate-in" style="border-color: #cbdad4; background-color: #f4f6f5;">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-semibold uppercase tracking-wider flex items-center gap-1.5" style="color: #40564f;">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                                    </svg>
                                    Add Event
                                </span>
                                <button id="add-event-close" class="text-stone-400 hover:text-stone-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="flex flex-col gap-2">
                                <input type="text" id="new-event-name" placeholder="Event name..."
                                    class="px-3 py-1.5 text-sm bg-white dark:bg-stone-800 border border-stone-200 dark:border-stone-700 rounded-md focus:outline-none focus:ring-1 text-stone-700 dark:text-stone-300"
                                    style="--tw-ring-color: #60867a;">
                                <input type="date" id="new-event-date"
                                    class="px-3 py-1.5 text-sm bg-white dark:bg-stone-800 border border-stone-200 dark:border-stone-700 rounded-md focus:outline-none focus:ring-1 text-stone-700 dark:text-stone-300">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs text-stone-500">Color:</span>
                                    <button type="button" data-color="pine"   class="color-dot w-5 h-5 rounded-full ring-2 ring-transparent transition-all" style="background:#60867a;" onclick="window.calendarPage.selectColor('pine',  this)"></button>
                                    <button type="button" data-color="blue"   class="color-dot w-5 h-5 rounded-full ring-2 ring-transparent transition-all" style="background:#3b82f6;" onclick="window.calendarPage.selectColor('blue',  this)"></button>
                                    <button type="button" data-color="purple" class="color-dot w-5 h-5 rounded-full ring-2 ring-transparent transition-all" style="background:#a855f7;" onclick="window.calendarPage.selectColor('purple',this)"></button>
                                    <button type="button" data-color="orange" class="color-dot w-5 h-5 rounded-full ring-2 ring-transparent transition-all" style="background:#f97316;" onclick="window.calendarPage.selectColor('orange',this)"></button>
                                    <button id="save-event-btn" class="ml-auto px-3 py-1 text-xs font-medium text-white rounded-md transition-colors" style="background:#4c6b61;" onclick="window.calendarPage.saveCustomEvent()">
                                        Save
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Legend --}}
                        <div class="flex items-center gap-3 mb-4 flex-wrap">
                            <span class="flex items-center gap-1 text-xs text-stone-500 dark:text-stone-400">
                                <span class="w-2 h-2 rounded-full bg-red-500 inline-block"></span> National
                            </span>
                            <span class="flex items-center gap-1 text-xs text-stone-500 dark:text-stone-400">
                                <span class="w-2 h-2 rounded-full bg-amber-400 inline-block"></span> Holiday
                            </span>
                            <span class="flex items-center gap-1 text-xs text-stone-500 dark:text-stone-400">
                                <span class="w-2 h-2 rounded-full inline-block" style="background:#60867a;"></span> Event
                            </span>
                            <span class="flex items-center gap-1 text-xs text-stone-400 dark:text-stone-500">
                                <span class="w-2 h-2 rounded-full bg-stone-300 dark:bg-stone-600 inline-block"></span> Weekend
                            </span>
                        </div>

                        {{-- Week day headers --}}
                        <div class="grid grid-cols-7 mb-2" id="weekday-headers">
                            @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $day)
                                <div class="text-center text-xs font-semibold uppercase tracking-wider py-1 rounded text-stone-400">{{ $day }}</div>
                            @endforeach
                        </div>

                        {{-- Calendar Grid (rendered by calendar.js) --}}
                        <div class="calendar-grid-wrap flex-1">
                            <div id="calendar-grid" class="calendar-grid grid grid-cols-7 gap-y-1 gap-x-0 relative"></div>
                        </div>
                    </div>
                </div>

                {{-- Notes & Tasks Panel --}}
                <div class="w-full lg:w-2/5 flex flex-col bg-stone-50 dark:bg-stone-900 border-t md:border-t-0 md:border-l border-stone-200 dark:border-stone-700">

                    {{-- Notes Header --}}
                    <div class="p-4 md:p-6 border-b border-stone-200 dark:border-stone-700 bg-stone-100 dark:bg-stone-800 flex items-center justify-between transition-colors">
                        <div id="notes-header-main" class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="color:#60867a;">
                                <path d="M15.172 7l-6.586 6.586a2 2 0 1 0 2.828 2.828l6.414-6.586a4 4 0 0 0-5.656-5.656l-6.415 6.585a6 6 0 1 0 8.486 8.486L20.5 13"/>
                            </svg>
                            <h3 id="notes-context-title" class="font-serif text-lg font-semibold text-stone-800 dark:text-stone-100"></h3>
                        </div>
                        <div id="notes-header-task" class="hidden flex items-center gap-2">
                            <button id="back-from-task-btn" class="p-1 -ml-1 text-stone-500 hover:text-stone-800 transition-colors rounded hover:bg-stone-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <polyline points="19 12 5 12"/><polyline points="12 19 5 12 12 5"/>
                                </svg>
                            </button>
                            <h3 class="font-serif text-lg font-semibold text-stone-800 dark:text-stone-100">Task Details</h3>
                        </div>
                        <button id="notes-save-btn" class="flex items-center gap-1.5 text-sm font-medium px-3 py-1.5 rounded-md transition-colors" style="color:#40564f; background:#e5ebe8;">
                            <svg id="save-icon-disk" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                            </svg>
                            <svg id="save-icon-check" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                            </svg>
                            <span id="save-btn-label">Save</span>
                        </button>
                    </div>

                    {{-- Notes Body (rendered by notes.js) --}}
                    <div id="notes-body" class="flex-1 p-4 md:p-6 bg-stone-50 dark:bg-stone-900 relative overflow-y-auto flex flex-col gap-6">

                        {{-- Main view (tasks + notes textarea) --}}
                        <div id="notes-main-view" class="flex flex-col gap-3 relative z-10 w-full">

                            {{-- Progress bar (hidden until tasks exist) --}}
                            <div id="progress-bar-wrap" class="hidden w-full mb-1">
                                <div class="flex justify-between text-xs text-stone-500 mb-1.5 font-medium">
                                    <span>Today's Progress</span>
                                    <span id="progress-label">0% (0/0)</span>
                                </div>
                                <div class="w-full bg-stone-200 dark:bg-stone-700 rounded-full h-1.5 overflow-hidden">
                                    <div id="progress-fill" class="h-1.5 rounded-full transition-all duration-300" style="width: 0%; background:#60867a;"></div>
                                </div>
                            </div>

                            {{-- Add task form --}}
                            <form id="add-task-form" class="flex gap-2" onsubmit="window.notesPage.addTask(event)">
                                <input type="text" id="new-task-input" placeholder="Add a new task..."
                                    class="flex-1 px-3 py-1.5 text-sm bg-white dark:bg-stone-800 border border-stone-200 dark:border-stone-700 rounded-md focus:outline-none text-stone-700 dark:text-stone-300 placeholder-stone-400 transition-colors"
                                    style="--tw-ring-color: #60867a;">
                                <button type="submit" id="add-task-btn" disabled
                                    class="p-1.5 rounded-md transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                                    style="background:#e5ebe8; color:#40564f;">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                                    </svg>
                                </button>
                            </form>

                            {{-- Task list --}}
                            <div id="task-list" class="hidden flex-col gap-1.5 mt-1 border border-stone-100 dark:border-stone-700 bg-white dark:bg-stone-800 p-3 rounded-xl shadow-sm"></div>

                            {{-- Notes textarea section --}}
                            <div class="flex-1 relative min-h-[200px] w-full border-t border-stone-200/80 dark:border-stone-700/80 pt-6 mt-4">
                                <div class="flex items-center gap-2 mb-2 relative z-10 px-1">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-stone-400">Notes &amp; Reflections</span>
                                </div>
                                {{-- Lined notebook effect --}}
                                <div class="absolute top-12 bottom-0 left-0 right-0 pointer-events-none opacity-20 dark:opacity-10"
                                     style="background-image: repeating-linear-gradient(transparent, transparent 31px, #a8a29e 31px, #a8a29e 32px); margin-top: 4px;"></div>
                                <textarea id="notes-textarea"
                                    placeholder="Jot down notes, goals, or important events here..."
                                    class="w-full min-h-[150px] bg-transparent resize-none outline-none text-stone-700 dark:text-stone-300 placeholder:text-stone-400 font-sans z-10 relative pt-1"
                                    style="line-height: 32px; height: calc(100% - 2rem);"></textarea>
                            </div>
                        </div>

                        {{-- Task detail view (hidden by default) --}}
                        <div id="task-detail-view" class="hidden flex-col h-full gap-4 relative z-10">
                            <div id="task-detail-header" class="flex items-start gap-3 bg-white dark:bg-stone-800 p-4 rounded-xl border border-stone-200 dark:border-stone-700 shadow-sm">
                                <button id="task-detail-check" class="w-5 h-5 mt-0.5 rounded flex-shrink-0 border flex items-center justify-center transition-colors border-stone-300 dark:border-stone-600 bg-white dark:bg-stone-700">
                                </button>
                                <div id="task-detail-text" class="text-base font-medium flex-1 text-stone-800 dark:text-stone-100"></div>
                            </div>
                            <div class="flex-1 flex flex-col relative w-full border-t border-stone-200/80 dark:border-stone-700/80 pt-4">
                                <div class="flex items-center gap-2 mb-2 relative z-10 px-1">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-stone-400">Description / Details</span>
                                </div>
                                <textarea id="task-description-textarea"
                                    placeholder="Add details, subtasks, or links related to this task..."
                                    class="w-full min-h-[250px] bg-transparent resize-none outline-none leading-relaxed text-sm text-stone-700 dark:text-stone-300 placeholder:text-stone-400 font-sans z-10 relative pt-1"
                                ></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Fixed tooltip (portal) --}}
<div id="cal-tooltip" style="display:none; position:fixed; z-index:9999; pointer-events:none; background:#1c1917; color:#f5f5f4; font-size:11px; font-weight:500; padding:4px 10px; border-radius:6px; box-shadow:0 4px 16px rgba(0,0,0,0.4); white-space:nowrap; transform:translate(-50%,-100%);"></div>

{{-- Pass holidays data to JS --}}
<script>
window.HOLIDAYS = @json(config('holidays'));
window.CSRF_TOKEN = '{{ csrf_token() }}';
</script>
@endsection
