<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('about');
    }

    public function features(): View
    {
        return view('features');
    }

    public function support(): View
    {
        return view('support');
    }
}
