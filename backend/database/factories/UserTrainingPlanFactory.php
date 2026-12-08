<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\UserTrainingPlan;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserTrainingPlan>
 */
class UserTrainingPlanFactory extends Factory
{
    protected $model = UserTrainingPlan::class;

    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'training_plan_id' => \App\Models\TrainingPlan::factory(),
            'status' => fake()->randomElement(['active', 'completed', 'dropped']),
        ];
    }
}
