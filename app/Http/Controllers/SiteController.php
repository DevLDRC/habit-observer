<?php

namespace App\Http\Controllers;

class SiteController extends Controller
{
    public function index() {

        $name = 'Lucas';
        $habits = ['Read', 'Play basketball', 'Programming'];

        // return view("index", [
        //     'name' => $name,
        //     'habits' => $habits
        // ]);

        return view("index", compact('name', 'habits'));
    }

    public function dashboard() {
        return view('dashboard');
    }
}
