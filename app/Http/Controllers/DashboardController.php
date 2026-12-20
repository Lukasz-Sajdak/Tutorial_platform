<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->orderBy('name')
            ->get();

        return view('dashboard', compact('categories'));
    }
}