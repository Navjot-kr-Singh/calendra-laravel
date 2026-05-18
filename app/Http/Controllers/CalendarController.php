<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CalendarController extends Controller
{
    /**
     * Renders the Events page (replaces React EventsPage component).
     */
    public function events(): View
    {
        return view('events.index');
    }

    /**
     * Renders the Schedule/WallCalendar page.
     */
    public function schedule(): View
    {
        return view('schedule.index');
    }
}
