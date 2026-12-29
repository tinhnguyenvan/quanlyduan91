<?php

namespace App\Http\Controllers;

use App\Support\SampleBoard;
use Inertia\Inertia;
use Inertia\Response;

class PersonController extends Controller
{
    /**
     * Nhân sự và khối lượng việc.
     */
    public function index(): Response
    {
        return Inertia::render('people/Index', [
            'board' => SampleBoard::get(),
        ]);
    }
}
