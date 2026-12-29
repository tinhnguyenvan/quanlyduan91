<?php

namespace App\Http\Controllers;

use App\Support\SampleBoard;
use Inertia\Inertia;
use Inertia\Response;

class DepartmentController extends Controller
{
    /**
     * Phòng ban và khối lượng việc.
     */
    public function index(): Response
    {
        return Inertia::render('departments/Index', [
            'board' => SampleBoard::get(),
        ]);
    }
}
