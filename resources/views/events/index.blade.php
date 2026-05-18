@extends('layouts.app')

@section('title', 'Events — Calendra')
@section('meta_description', 'Manage your scheduling events on Calendra.')

@section('content')
{{--
    Events page — pixel-perfect replica of React EventsPage.jsx
    All CRUD operations via AJAX (axios) calling /api/events
--}}
<div class="min-h-screen bg-[#f8fafc] flex flex-col font-sans" id="events-page">
    <x-navbar />

    <main class="flex-1 max-w-7xl mx-auto w-full p-8">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-12">
            <h1 class="text-5xl font-black text-gray-900 tracking-tight">Events</h1>
            <button
                id="create-event-btn"
                class="flex items-center gap-2 bg-[#1e4eb8] text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 transition-all active:scale-95"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Create Event
            </button>
        </div>

        {{-- Loading state --}}
        <div id="events-loading" class="flex justify-center py-20">
            <div class="animate-spin rounded-full h-12 w-12 border-4 border-blue-600 border-t-transparent"></div>
        </div>

        {{-- Empty state --}}
        <div id="events-empty" class="hidden flex-col items-center justify-center py-24 text-center">
            <div class="w-24 h-24 bg-gray-100 rounded-2xl flex items-center justify-center mb-6 border-2 border-gray-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
            </div>
            <p class="text-xl text-gray-500 font-medium mb-8 max-w-sm">
                You do not have any events yet. Create your first event to get started!
            </p>
            <button
                id="empty-create-btn"
                class="flex items-center gap-2 bg-[#1e4eb8] text-white px-8 py-4 rounded-2xl font-bold shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all active:scale-95"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                New Event
            </button>
        </div>

        {{-- Events grid --}}
        <div id="events-grid" class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {{-- Cards are rendered by events-page.js --}}
        </div>
    </main>

    {{-- ── Modal ── --}}
    <div id="event-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 backdrop-blur-sm">
        <div class="bg-white w-full max-w-lg rounded-[2.5rem] p-10 shadow-2xl animate-in relative">

            {{-- Close --}}
            <button id="modal-close-btn" class="absolute top-8 right-8 p-2 text-gray-400 hover:text-gray-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>

            <h2 id="modal-title" class="text-3xl font-black text-gray-900 mb-8">New Event</h2>

            <form id="event-form" class="flex flex-col gap-8">
                <input type="hidden" id="editing-event-id" value="">

                {{-- Name --}}
                <div class="flex flex-col gap-2">
                    <label class="text-lg font-bold text-gray-800" for="event-name">Event Name</label>
                    <input
                        type="text" id="event-name" required
                        placeholder="e.g. 15 Minute Meeting"
                        class="w-full px-6 py-4 bg-gray-50 border-2 border-transparent focus:border-blue-500 focus:bg-white rounded-2xl outline-none transition-all text-gray-800 font-medium"
                    >
                    <p class="text-gray-400 font-medium text-sm">The name users will see when booking</p>
                </div>

                {{-- Duration --}}
                <div class="flex flex-col gap-2">
                    <label class="text-lg font-bold text-gray-800" for="event-duration">Duration</label>
                    <input
                        type="number" id="event-duration" required value="30" min="5" max="480"
                        class="w-full px-6 py-4 bg-gray-50 border-2 border-transparent focus:border-blue-500 focus:bg-white rounded-2xl outline-none transition-all text-gray-800 font-medium"
                    >
                    <p class="text-gray-400 font-medium text-sm">In minutes</p>
                </div>

                {{-- Description --}}
                <div class="flex flex-col gap-2">
                    <label class="text-lg font-bold text-gray-800" for="event-description">Description</label>
                    <textarea
                        id="event-description"
                        placeholder="Optional description of the event"
                        class="w-full px-6 py-4 bg-gray-50 border-2 border-transparent focus:border-blue-500 focus:bg-white rounded-2xl outline-none transition-all text-gray-800 font-medium min-h-[120px] resize-none"
                    ></textarea>
                </div>

                {{-- Active toggle --}}
                <div class="flex items-center gap-4">
                    <button
                        type="button"
                        id="active-toggle"
                        data-active="true"
                        class="w-14 h-8 rounded-full relative transition-colors bg-[#1a1a1a]"
                        onclick="window.eventsPage.toggleActive(this)"
                    >
                        <div id="active-knob" class="absolute top-1 left-1 w-6 h-6 bg-white rounded-full transition-transform translate-x-6"></div>
                    </button>
                    <div>
                        <p class="text-lg font-bold text-gray-800 leading-none mb-1">Active</p>
                        <p class="text-gray-400 font-medium text-sm">Inactive events will not be visible for users to book</p>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-4 mt-4">
                    <button type="button" id="modal-cancel-btn"
                        class="px-8 py-4 rounded-2xl font-bold text-gray-500 hover:bg-gray-50 transition-colors">
                        Cancel
                    </button>
                    <button type="submit"
                        class="bg-[#1e4eb8] text-white px-10 py-4 rounded-2xl font-bold shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all active:scale-95">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
