<?php

namespace Database\Factories;

use App\Models\Habit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Habit>
 */
class HabitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $habitMocks = [
            'Drink Water',
            'Exercise',
            'Read a Book',
            'Meditate',
            'Sleep Early',
            'Eat Healthy',
            'Practice Gratitude',
            'Learn a New Skill',
            'Write in Journal',
            'Limit Screen Time'
        ];

        return [
            'user_id' => '1',
            'name' => $this->faker->unique()->randomElement($habitMocks),
        ];
    }
}
