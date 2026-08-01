<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function index() {
        return view('register');
    }

    public function registerNewUser(RegisterRequest $request)
    {
        // dd($request->all());

        $newUser = User::query()->create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password
        ]);

        // dd($newUser);

        Auth::login($newUser);

        return redirect()->route('site.dashboard');

    }
}
