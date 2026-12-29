<?php

namespace App\Http\Controllers;

use App\Support\SampleBoard;
use Inertia\Inertia;
use Inertia\Response;

class DocumentController extends Controller
{
    /**
     * Tài liệu của các dự án.
     */
    public function index(): Response
    {
        return Inertia::render('documents/Index', [
            'board' => SampleBoard::get(),
        ]);
    }
}
