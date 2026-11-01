<?php

namespace App\Http\Controllers;

use App\Models\FortuneCookie;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $fortuneCookieCount = FortuneCookie::count();

        return view('home', [
            'fortuneCookieCount' => $fortuneCookieCount,
        ]);
    }
}
