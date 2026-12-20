<?php

namespace App\Http\Controllers;

use App\Models\Tutorial;
use Illuminate\View\View;

class TutorialController extends Controller
{
    public function index(): View
    {
        $tutorials = Tutorial::with(['user', 'category'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('tutorials.index', compact('tutorials'));
    }
}