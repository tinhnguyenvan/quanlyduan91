<?php

namespace App\Http\Controllers;

use App\Support\SampleBoard;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Trang Tổng quan.
     */
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', [
            'board' => SampleBoard::get(),
        ]);
    }
}
