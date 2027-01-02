<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\FortuneCookie;
use App\Models\Category;
use App\Models\User;

class FortuneCookiesController extends Controller
{
    public function index(): View
    {
        // Amount of cookies
        $cookieCount = FortuneCookie::count();

        // Get categories and users for the filters
        $categories = Category::all();
        $users = User::all();

        // Start with all fortune cookies
        $query = FortuneCookie::query();

        // Filter by category
        if (request('category')) {
            $query->where('category_id', request('category'));
        }

        // Filter by creator, maybe I should remove this later...
        if (request('user')) {
            $query->where('user_id', request('user'));
        }

        // Search by creator's name -> and also categories (if I have time and it's not too hard)?
        if (request('search')) {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'LIKE', '%' . request('search') . '%');
            });
        }

        // Get the filtered cookies
        $fortuneCookies = $query->get();

        // Send everything to the view
        return view('fortune_cookies', [
            'cookieCount' => $cookieCount,
            'fortuneCookies' => $fortuneCookies,
            'categories' => $categories,
            'users' => $users,
        ]);
    }
}
