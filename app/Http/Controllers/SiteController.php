<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class SiteController extends Controller
{
    public function index(): View {

        // return view("index", [
        //     'name' => $name,
        //     'habits' => $habits
        // ]);

        return view("index");
    }

    public function dashboard(): View {

        $habits = Auth::user()->habits;

        return view('dashboard', compact('habits'));
    }
}
