<?php

namespace App\Http\Controllers;

use App\Support\SampleBoard;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    /**
     * Danh sách dự án.
     */
    public function index(): Response
    {
        return Inertia::render('projects/Index', [
            'board' => SampleBoard::get(),
        ]);
    }
}
