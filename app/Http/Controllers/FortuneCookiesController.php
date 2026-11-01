<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class FortuneCookiesController extends Controller
{
    public function index(): View
    {

        return view('fortune_cookies', [
            'cookieCount' => \App\Models\FortuneCookie::count(),
        ]);
    }
}
