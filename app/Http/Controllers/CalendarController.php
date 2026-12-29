<?php

namespace App\Http\Controllers;

use App\Support\SampleBoard;
use Inertia\Inertia;
use Inertia\Response;

class CalendarController extends Controller
{
    /**
     * Lịch hạn hoàn thành theo tháng.
     */
    public function index(): Response
    {
        return Inertia::render('calendar/Index', [
            'board' => SampleBoard::get(),
        ]);
    }
}
