<?php

namespace App\Http\Controllers;

use App\Support\SampleBoard;
use Inertia\Inertia;
use Inertia\Response;

class NotificationController extends Controller
{
    /**
     * Thông báo về việc trễ hạn, đến hạn, chờ duyệt.
     */
    public function index(): Response
    {
        return Inertia::render('notifications/Index', [
            'board' => SampleBoard::get(),
        ]);
    }
}
