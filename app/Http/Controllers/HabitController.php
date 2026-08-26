<?php

namespace App\Http\Controllers;

use App\Http\Requests\HabitRequest;
use App\Models\Habit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HabitController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('habits.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HabitRequest $request)
    {
        $validatedDatas = $request->validated();

        Auth::user()->habits()->create($validatedDatas);

        $habitName = $validatedDatas['name'];

        return redirect()
            ->route('site.dashboard')
            ->with('success', "Hábito \"$habitName\" criado com sucesso!");

    }

    /**
     * Display the specified resource.
     */
    public function show(Habit $habit)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Habit $habit)
    {
        return view('habits.edit', compact('habit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HabitRequest $request, Habit $habit)
    {
        if ($habit->user_id !== Auth::id()) {
            abort(403, 'Voce não tem permissão sobre este hábito.');
        }

        $habit->update($request->all());

        return redirect()
            ->route('site.dashboard')
            ->with('success', "Hábito \"{$habit->name}\" foi salvo com sucesso!");

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Habit $habit)
    {
        if ($habit->user_id !== Auth::id()) {
            abort(403, 'Voce não tem permissão sobre este hábito.');
        }

        $habit->delete($habit->id);

        return redirect()
            ->route('site.dashboard')
            ->with('success', "Hábito \"{$habit->name}\" foi deletado com sucesso!");

    }
}
