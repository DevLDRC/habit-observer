<?php

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders today and year tabs on the habits dashboard with today active by default', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('habits.index'));

    $response->assertOk()
        ->assertSee('Meus Habitos')
        ->assertSee('data-habit-tab="today"', false)
        ->assertSee('data-habit-tab="year"', false)
        ->assertSee('aria-selected="true"', false)
        ->assertSee('id="tab-panel-today"', false)
        ->assertSee('id="tab-panel-year"', false)
        ->assertSee('ring-2 ring-inset ring-slate-950', false)
        ->assertSee('data-today="true"', false);
});

it('activates the year tab and filters heatmap data by selected year', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $habitOne = Habit::factory()->for($user)->create();
    $habitTwo = Habit::factory()->for($user)->create();
    $otherHabit = Habit::factory()->for($otherUser)->create();

    HabitLog::create([
        'user_id' => $user->id,
        'habit_id' => $habitOne->id,
        'completed_at' => '2025-05-10',
    ]);

    HabitLog::create([
        'user_id' => $user->id,
        'habit_id' => $habitTwo->id,
        'completed_at' => '2025-05-10',
    ]);

    HabitLog::create([
        'user_id' => $user->id,
        'habit_id' => $habitOne->id,
        'completed_at' => '2025-05-11',
    ]);

    // Log from another year and another user should not be counted in 2025 for $user
    HabitLog::create([
        'user_id' => $user->id,
        'habit_id' => $habitOne->id,
        'completed_at' => '2024-03-15',
    ]);

    HabitLog::create([
        'user_id' => $otherUser->id,
        'habit_id' => $otherHabit->id,
        'completed_at' => '2025-05-10',
    ]);

    $response = $this->actingAs($user)->get(route('habits.index', [
        'tab' => 'year',
        'year' => 2025,
    ]));

    $response->assertOk()
        ->assertViewHas('activeTab', 'year')
        ->assertViewHas('selectedYear', 2025)
        ->assertViewHas('availableYears', fn ($years) => $years->contains(2025) && $years->contains(2024))
        ->assertSee('3</span>', false)
        ->assertSee('em 2025')
        ->assertSee('data-date="2025-05-10" data-count="2"', false)
        ->assertSee('data-date="2025-05-11" data-count="1"', false)
        ->assertSee('10/05/2025: 2 hábitos concluídos')
        ->assertSee('11/05/2025: 1 hábito concluído');
});
