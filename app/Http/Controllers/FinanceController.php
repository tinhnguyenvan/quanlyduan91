<?php

namespace App\Http\Controllers;

use App\Support\SampleBoard;
use Inertia\Inertia;
use Inertia\Response;

class FinanceController extends Controller
{
    /**
     * Thu chi và ngân sách.
     */
    public function index(): Response
    {
        return Inertia::render('finance/Index', [
            'board' => SampleBoard::get(),
        ]);
    }
}
