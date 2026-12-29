<?php

namespace App\Http\Controllers;

use App\Support\SampleBoard;
use Inertia\Inertia;
use Inertia\Response;

class MoreController extends Controller
{
    /**
     * Trang "Thêm" trên điện thoại: lối vào các mục quản lý.
     */
    public function index(): Response
    {
        return Inertia::render('more/Index', [
            'board' => SampleBoard::get(),
        ]);
    }
}
