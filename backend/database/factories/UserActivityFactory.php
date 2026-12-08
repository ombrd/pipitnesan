<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\UserActivity;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserActivity>
 */
class UserActivityFactory extends Factory
{
    protected $model = UserActivity::class;

    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'training_plan_id' => \App\Models\TrainingPlan::factory(),
            'exercise_id' => \App\Models\Exercise::factory(),
            'notes' => fake()->sentence(),
        ];
    }
}
