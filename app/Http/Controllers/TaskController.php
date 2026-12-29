<?php

namespace App\Http\Controllers;

use App\Support\SampleBoard;
use Inertia\Inertia;
use Inertia\Response;

class TaskController extends Controller
{
    /**
     * Danh sách tất cả công việc.
     */
    public function index(): Response
    {
        return Inertia::render('tasks/Index', [
            'board' => SampleBoard::get(),
        ]);
    }
}
